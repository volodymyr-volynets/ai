<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Classes\Agent;

use Numbers\AI\SDK\Classes\Model\BaseModel;
use Numbers\AI\SDK\Classes\Provider\BaseProvider;
use Numbers\AI\SDK\Classes\Provider\ProviderInterface;
use Numbers\Tenants\Tenants\Helper\Sequence;
use Numbers\AI\SDK\Model\Conversation\Messages;
use Numbers\AI\SDK\Model\Conversations;
use Numbers\AI\SDK\Model\Embeddings;
use Numbers\Users\Documents\Base\Base as DocumentsBase;
use Helper\File;
use Numbers\AI\SDK\Model\Settings;

class BaseAgent
{
    /**
     * Agent settings
     *
     * @var array
     */
    protected array $agent_settings = [];

    /**
     * Provider object
     *
     * @var BaseProvider
     */
    protected ProviderInterface $provider_object;

    /**
     * Model object
     *
     * @var BaseModel
     */
    protected BaseModel $model_object;

    /**
     * Constructor
     *
     * @param array $options
     */
    public function __construct(array $options = [])
    {
        // set settings
        $this->agent_settings = $options;
        // create provider object
        $this->provider_object = BaseProvider::fromStatic($this->agent_settings['provider_code']);
        $this->model_object = BaseModel::fromStatic($this->agent_settings['model_code']);
    }

    /**
     * Prompt
     *
     * @param mixed $input
     * @param array $options
     * @param callable|null $publish
     * @return array
     */
    public function prompt(mixed $input, array $options = [], ?callable $publish = null): array
    {
        // conversation code
        if (!empty($options['conversation_code'])) {
            $conversation = Conversations::getSingleStatic([
                'where' => [
                    'ai_conversation_tenant_id' => \Tenant::id(),
                    'ai_conversation_code' => $options['conversation_code'],
                ]
            ]);
        }
        if (empty($conversation)) {
            $conversation = [
                'ai_conversation_tenant_id' => \Tenant::id(),
                'ai_conversation_name' => substr(strip_tags2($options['original_prompt'] ?? $input), 0, 120),
                'ai_conversation_code' => $options['conversation_code'] ?? Sequence::nextval('DEFAULT', 'CON', 'AI', \Tenant::id(), true),
            ];
        }
        // generate options
        $options = array_merge_hard([
            'input' => $input,
            'agent_settings' => $this->agent_settings,
            'model_settings' => $this->model_object->getSettings(),
            'provider_settings' => $this->provider_object->getSettings(),
            'previous_response_id' => $options['previous_response_id'] ?? $conversation['ai_conversation_provider_response_id'] ?? null,
            'reasoning' => !empty($options['reasoning']) ? $options['reasoning'] : null,
            'attachments' => $options['attachments'] ?? [],
        ], $options);
        // upload attachments
        if (!empty($options['attachments'])) {
            $file_prompt = [
                'role' => 'user',
                'content' => [
                    [
                        'type' => 'input_text',
                        'text' => $input,
                    ],
                ]
            ];
            $file_model = new DocumentsBase();
            foreach ($options['attachments'] as $k => $v) {
                // see if we have it storage
                $file_contents = [];
                if (isset($v['dt_file_id'])) {
                    $file = $file_model->download($v['dt_file_id'], ['return_with_settings' => true]);
                    $file_contents = [
                        'name' => 'file',
                        'contents' => $file['contents'],
                        'filename' => $v['filename'],
                        'mime' => $file['file']['dt_file_mime'],
                    ];
                } else {
                    throw new \Exception('A/I Agent Prompt: unknown file upload!');
                }
                // upload to LLM in one batch
                if (!$this->provider_object->isFileBase64($file_contents['mime'])) {
                    $options2 = $options;
                    $options2['attachment'] = $file_contents;
                    $attachment_result = $this->provider_object->file($options2, $publish);
                    if (!$attachment_result['success']) {
                        throw new \Exception('A/I Agent Prompt: Cannot upload attachment!');
                    }
                    $file_prompt['content'][] = [
                        'type' => 'input_file',
                        'file_id' =>  $attachment_result['file_id'],
                    ];
                } else {
                    $file_prompt['content'][] = [
                        'type' => 'input_image',
                        'image_url' =>  File::generateBase64String($file_contents['mime'], $file_contents['contents']),
                    ];
                }
            }
            $options['input'] = [$file_prompt];
        }
        // prompt in provider
        $result = $this->provider_object->prompt($options, $publish);
        // save conversation
        $conversation['ai_conversation_provider_response_id'] = $result['response_id'];
        $conversation['ai_conversation_ai_provider_code'] = $options['agent_settings']['provider_code'];
        $conversation['ai_conversation_ai_model_code'] = $options['agent_settings']['model_code'];
        $conversation['ai_conversation_role_code'] = 'user';
        $conversation['ai_conversation_total_token_counter'] = (int) $result['usage']['total_tokens'];
        $conversation['ai_conversation_um_user_id'] = \User::id();
        $conversation['ai_conversation_instructions'] = $this->agent_settings['instructions'];
        if (!empty($result['content'])) {
            $temp_last_key = array_key_last($result['content']);
            $conversation['ai_conversation_role_code'] = $result['content'][$temp_last_key]['role'];
        }
        $conversation['ai_conversation_ai_agent_code'] = $options['agent_settings']['agent_code'];
        $conversation_result = Conversations::collectionStatic()->merge($conversation);
        if (!$conversation_result['success']) {
            throw new \Exception('A/I Agent Prompt: Cannot save conversation!');
        }
        // save messages
        $conversation_messages = [];
        $conversation_messages[] = [
            'ai_convmessage_tenant_id' => \Tenant::id(),
            'ai_convmessage_code' => Sequence::nextval('DEFAULT', 'MES', 'AI', \Tenant::id(), true),
            'ai_convmessage_ai_conversation_code' => $conversation['ai_conversation_code'],
            // user
            'ai_convmessage_um_user_id' => \User::id(),
            'ai_convmessage_um_user_name' => \User::get('name'),
            // provider, model, agent and role
            'ai_convmessage_ai_provider_code' => $options['agent_settings']['provider_code'],
            'ai_convmessage_ai_model_code' => $options['agent_settings']['model_code'],
            'ai_convmessage_role_code' => 'user',
            'ai_convmessage_ai_agent_code' => $options['agent_settings']['agent_code'],
            // content
            'ai_convmessage_content' => (string) $input,
            'ai_convmessage_tool_calls' => null,
            'ai_convmessage_tool_results' => null,
            'ai_convmessage_usage_json' => null,
            'ai_convmessage_metadata_json' => null,
            // last provider response id
            'ai_convmessage_provider_response_id' => $conversation['ai_conversation_provider_response_id'],
            // other
            'ai_convmessage_inactive' => 0
        ];
        foreach ($result['content'] as $v) {
            $conversation_messages[] = [
                'ai_convmessage_tenant_id' => \Tenant::id(),
                'ai_convmessage_code' => Sequence::nextval('DEFAULT', 'MES', 'AI', \Tenant::id(), true),
                'ai_convmessage_ai_conversation_code' => $conversation['ai_conversation_code'],
                // user
                'ai_convmessage_um_user_id' => \User::id(),
                'ai_convmessage_um_user_name' => \User::get('name'),
                // provider, model, agent and role
                'ai_convmessage_ai_provider_code' => $options['agent_settings']['provider_code'],
                'ai_convmessage_ai_model_code' => $options['agent_settings']['model_code'],
                'ai_convmessage_role_code' => $v['role'],
                'ai_convmessage_ai_agent_code' => $options['agent_settings']['agent_code'],
                // content
                'ai_convmessage_content' => $v['text'],
                'ai_convmessage_usage_json' => $result['usage'] ? json_encode($result['usage']) : null,
                'ai_convmessage_metadata_json' => $result['metadata'] ? json_encode($result['metadata']) : null,
                // tools
                'ai_convmessage_ai_tool_tool_name' => $v['tool_name'] ?? null,
                'ai_convmessage_tool_calls_json' => $v['tool_calls_json'] ?? null,
                'ai_convmessage_tool_results_json' => null,
                // last provider response id
                'ai_convmessage_provider_response_id' => $v['id'],
                // other
                'ai_convmessage_inactive' => 0
            ];
        }
        $conversation_message_result = Messages::collectionStatic()->mergeMultiple($conversation_messages);
        if (!$conversation_message_result['success']) {
            throw new \Exception('A/I Agent Prompt: Cannot save conversation messages!');
        }
        return $result;
    }

    /**
     * Image
     *
     * @param mixed $input
     * @param array $options
     * @param callable|null $publish
     * @return array
     */
    public function image(mixed $input, array $options = [], ?callable $publish = null): array
    {
        // conversation code
        if (!empty($options['conversation_code'])) {
            $conversation = Conversations::getSingleStatic([
                'where' => [
                    'ai_conversation_tenant_id' => \Tenant::id(),
                    'ai_conversation_code' => $options['conversation_code'],
                ]
            ]);
        }
        if (empty($conversation)) {
            $conversation = [
                'ai_conversation_tenant_id' => \Tenant::id(),
                'ai_conversation_name' => $input,
                'ai_conversation_code' => $options['conversation_code'] ?? Sequence::nextval('DEFAULT', 'CON', 'AI', \Tenant::id(), true),
            ];
        }
        // generate options
        $options = array_merge_hard([
            'input' => $input,
            'agent_settings' => $this->agent_settings,
            'model_settings' => $this->model_object->getSettings(),
            'provider_settings' => $this->provider_object->getSettings(),
            'previous_response_id' => $conversation['ai_conversation_provider_response_id'] ?? null,
            'reasoning' => !empty($options['reasoning']) ? $options['reasoning'] : null,
            'attachments' => $options['attachments'] ?? [],
        ], $options);
        // upload attachments
        if (!empty($options['attachments'])) {
            $file_prompt = [
                'role' => 'user',
                'content' => [
                    [
                        'type' => 'input_text',
                        'text' => $input,
                    ],
                ]
            ];
            $file_model = new DocumentsBase();
            foreach ($options['attachments'] as $k => $v) {
                // see if we have it storage
                $file_contents = [];
                if (isset($v['dt_file_id'])) {
                    $file = $file_model->download($v['dt_file_id'], ['return_with_settings' => true]);
                    $file_contents = [
                        'name' => 'file',
                        'contents' => $file['contents'],
                        'filename' => $v['filename'],
                        'mime' => $file['file']['dt_file_mime'],
                    ];
                } else {
                    throw new \Exception('A/I Agent Prompt: unknown file upload!');
                }
                // upload to LLM in one batch
                if (!$this->provider_object->isFileBase64($file_contents['mime'])) {
                    $options2 = $options;
                    $options2['attachment'] = $file_contents;
                    $attachment_result = $this->provider_object->file($options2, $publish);
                    if (!$attachment_result['success']) {
                        throw new \Exception('A/I Agent Prompt: Cannot upload attachment!');
                    }
                    $file_prompt['content'][] = [
                        'type' => 'input_file',
                        'file_id' =>  $attachment_result['file_id'],
                    ];
                } else {
                    $file_prompt['content'][] = [
                        'type' => 'input_image',
                        'image_url' =>  File::generateBase64String($file_contents['mime'], $file_contents['contents']),
                    ];
                }
            }
            $options['input'] = [$file_prompt];
        }
        // prompt in provider
        $result = $this->provider_object->image($options, $publish);
        // save conversation
        $conversation['ai_conversation_provider_response_id'] = null;
        $conversation['ai_conversation_ai_provider_code'] = $options['agent_settings']['provider_code'];
        $conversation['ai_conversation_ai_model_code'] = $options['agent_settings']['model_code'];
        $conversation['ai_conversation_role_code'] = 'user';
        $conversation['ai_conversation_total_token_counter'] = (int) $result['usage']['total_tokens'] ?? 0;
        $conversation['ai_conversation_um_user_id'] = \User::id();
        $conversation['ai_conversation_instructions'] = $this->agent_settings['instructions'];
        $conversation['ai_conversation_ai_agent_code'] = $options['agent_settings']['agent_code'];
        $conversation_result = Conversations::collectionStatic()->merge($conversation);
        if (!$conversation_result['success']) {
            throw new \Exception('A/I Agent Prompt: Cannot save conversation!');
        }
        // save messages
        $conversation_messages = [];
        $ai_convmessage_code = Sequence::nextval('DEFAULT', 'MES', 'AI', \Tenant::id(), true);
        $conversation_messages[] = [
            'ai_convmessage_tenant_id' => \Tenant::id(),
            'ai_convmessage_code' => $ai_convmessage_code,
            'ai_convmessage_ai_conversation_code' => $conversation['ai_conversation_code'],
            // user
            'ai_convmessage_um_user_id' => \User::id(),
            'ai_convmessage_um_user_name' => \User::get('name'),
            // provider, model, agent and role
            'ai_convmessage_ai_provider_code' => $options['agent_settings']['provider_code'],
            'ai_convmessage_ai_model_code' => $options['agent_settings']['model_code'],
            'ai_convmessage_role_code' => 'user',
            'ai_convmessage_ai_agent_code' => $options['agent_settings']['agent_code'],
            // content
            'ai_convmessage_content' => (string) $input,
            'ai_convmessage_is_file' => count($result['content']) > 0 ? 1 : 0,
            'ai_convmessage_is_image' => 1,
            // tools
            'ai_convmessage_tool_calls' => null,
            'ai_convmessage_tool_results' => null,
            // usage and metadata
            'ai_convmessage_usage_json' => $result['usage'] ? json_encode($result['usage']) : null,
            'ai_convmessage_metadata_json' => null,
            // last provider response id
            'ai_convmessage_provider_response_id' => $conversation['ai_conversation_provider_response_id'],
            // other
            'ai_convmessage_inactive' => 0
        ];
        // upload generated assets
        $file_model = new DocumentsBase();
        $settings = Settings::getSingleStatic([
            'where' => [
                'ai_setting_tenant_id' => \Tenant::id(),
            ]
        ]);
        if (empty($settings['ai_setting_default_dt_catalog_code'])) {
            throw new \Exception('A/I Agent Image: You must set primary catalog in settings!');
        }
        $catalog = $file_model->fetchCatalogByCode($settings['ai_setting_default_dt_catalog_code']);
        $file_ids = [];
        foreach ($result['content'] as $v) {
            $file_result = $file_model->uploadString($v, $catalog);
            if (!$file_result['success']) {
                throw new \Exception('A/I Agent Image: Could not upload file!');
            }
            $file_ids[] = [
                'file_id' => $file_result['file_id'],
                'file_name' => $file_result['file_name'],
                'file_hash' => $file_result['file_hash'],
            ];
        }
        $result['file_ids'] = $file_ids;
        // generate document array
        $document = [
            'wg_document_tenant_id' => \Tenant::id(),
            'wg_document_ai_convmessage_code' => $ai_convmessage_code,
            'wg_document_id' => null,
            'wg_document_important' => 0,
            'wg_document_public' => 0,
            'wg_document_catalog_code' => $settings['ai_setting_default_dt_catalog_code'],
            'wg_document_readonly' => 1,
            'wg_document_approval_status_id' => 10,
            'wg_document_have_types' => 0,
            'wg_document_needs_transfer' => 0,
            'wg_document_comment' => 'Uploaded in A/I Conversation Image Generation',
            'wg_document_inserted_user_name' => null,
            'wg_document_external_integtype_code' => null,
            'wg_document_external_id' => null,
            'wg_document_metadata_json' => [],
        ];
        $index = 1;
        foreach ($file_ids as $k => $v) {
            $document['wg_document_file_id_' . $index] = $v['file_id'];
            $document['wg_document_filename_' . $index] = $v['file_name'];
            $document['wg_document_metadata_json']['file_id_' . $v['file_id']]['file_url'] = DocumentsBase::generateOpenAccessURL($v['file_id'], false);
            $index++;
        }
        // save messages
        $conversation_message_result = Messages::collectionStatic()->mergeMultiple($conversation_messages);
        if (!$conversation_message_result['success']) {
            throw new \Exception('A/I Agent Image: Cannot save conversation messages!');
        }
        // save document after messages
        $result['documents_data'] = $document;
        $document_result = \Factory::getWidgetModel(Messages::class, 'documents')->collection()->merge($document);
        if (!$document_result['success']) {
            throw new \Exception('A/I Agent Image: Cannot save document!');
        }
        return $result;
    }

    /**
     * Sound
     *
     * @param mixed $input
     * @param array $options
     * @param callable|null $publish
     * @return array
     */
    public function sound(mixed $input, array $options = [], ?callable $publish = null): array
    {
        // conversation code
        if (!empty($options['conversation_code'])) {
            $conversation = Conversations::getSingleStatic([
                'where' => [
                    'ai_conversation_tenant_id' => \Tenant::id(),
                    'ai_conversation_code' => $options['conversation_code'],
                ]
            ]);
        }
        if (empty($conversation)) {
            $conversation = [
                'ai_conversation_tenant_id' => \Tenant::id(),
                'ai_conversation_name' => $input,
                'ai_conversation_code' => $options['conversation_code'] ?? Sequence::nextval('DEFAULT', 'CON', 'AI', \Tenant::id(), true),
            ];
        }
        // generate options
        $options = array_merge_hard([
            'input' => $input,
            'agent_settings' => $this->agent_settings,
            'model_settings' => $this->model_object->getSettings(),
            'provider_settings' => $this->provider_object->getSettings(),
            'previous_response_id' => $conversation['ai_conversation_provider_response_id'] ?? null,
            'reasoning' => !empty($options['reasoning']) ? $options['reasoning'] : null,
            'attachments' => $options['attachments'] ?? [],
        ], $options);
        // upload attachments
        if (!empty($options['attachments'])) {
            $file_prompt = [
                'role' => 'user',
                'content' => [
                    [
                        'type' => 'input_text',
                        'text' => $input,
                    ],
                ]
            ];
            $file_model = new DocumentsBase();
            foreach ($options['attachments'] as $k => $v) {
                // see if we have it storage
                $file_contents = [];
                if (isset($v['dt_file_id'])) {
                    $file = $file_model->download($v['dt_file_id'], ['return_with_settings' => true]);
                    $file_contents = [
                        'name' => 'file',
                        'contents' => $file['contents'],
                        'filename' => $v['filename'],
                        'mime' => $file['file']['dt_file_mime'],
                    ];
                } else {
                    throw new \Exception('A/I Agent Prompt: unknown file upload!');
                }
                // upload to LLM in one batch
                if (!$this->provider_object->isFileBase64($file_contents['mime'])) {
                    $options2 = $options;
                    $options2['attachment'] = $file_contents;
                    $attachment_result = $this->provider_object->file($options2, $publish);
                    if (!$attachment_result['success']) {
                        throw new \Exception('A/I Agent Prompt: Cannot upload attachment!');
                    }
                    $file_prompt['content'][] = [
                        'type' => 'input_file',
                        'file_id' =>  $attachment_result['file_id'],
                    ];
                } else {
                    $file_prompt['content'][] = [
                        'type' => 'input_image',
                        'image_url' =>  File::generateBase64String($file_contents['mime'], $file_contents['contents']),
                    ];
                }
            }
            $options['input'] = [$file_prompt];
        }
        // prompt in provider
        $result = $this->provider_object->sound($options, $publish);
        // save conversation
        $conversation['ai_conversation_provider_response_id'] = null;
        $conversation['ai_conversation_ai_provider_code'] = $options['agent_settings']['provider_code'];
        $conversation['ai_conversation_ai_model_code'] = $options['agent_settings']['model_code'];
        $conversation['ai_conversation_role_code'] = 'user';
        $conversation['ai_conversation_total_token_counter'] = (int) $result['usage']['total_tokens'] ?? 0;
        $conversation['ai_conversation_um_user_id'] = \User::id();
        $conversation['ai_conversation_instructions'] = $this->agent_settings['instructions'];
        $conversation['ai_conversation_ai_agent_code'] = $options['agent_settings']['agent_code'];
        $conversation_result = Conversations::collectionStatic()->merge($conversation);
        if (!$conversation_result['success']) {
            throw new \Exception('A/I Agent Prompt: Cannot save conversation!');
        }
        // save messages
        $conversation_messages = [];
        $ai_convmessage_code = Sequence::nextval('DEFAULT', 'MES', 'AI', \Tenant::id(), true);
        $conversation_messages[] = [
            'ai_convmessage_tenant_id' => \Tenant::id(),
            'ai_convmessage_code' => $ai_convmessage_code,
            'ai_convmessage_ai_conversation_code' => $conversation['ai_conversation_code'],
            // user
            'ai_convmessage_um_user_id' => \User::id(),
            'ai_convmessage_um_user_name' => \User::get('name'),
            // provider, model, agent and role
            'ai_convmessage_ai_provider_code' => $options['agent_settings']['provider_code'],
            'ai_convmessage_ai_model_code' => $options['agent_settings']['model_code'],
            'ai_convmessage_role_code' => 'user',
            'ai_convmessage_ai_agent_code' => $options['agent_settings']['agent_code'],
            // content
            'ai_convmessage_content' => (string) $input,
            'ai_convmessage_is_file' => count($result['content']) > 0 ? 1 : 0,
            'ai_convmessage_is_image' => 1,
            // tools
            'ai_convmessage_tool_calls' => null,
            'ai_convmessage_tool_results' => null,
            // usage and metadata
            'ai_convmessage_usage_json' => $result['usage'] ? json_encode($result['usage']) : null,
            'ai_convmessage_metadata_json' => null,
            // last provider response id
            'ai_convmessage_provider_response_id' => $conversation['ai_conversation_provider_response_id'],
            // other
            'ai_convmessage_inactive' => 0
        ];
        // upload generated assets
        $file_model = new DocumentsBase();
        $settings = Settings::getSingleStatic([
            'where' => [
                'ai_setting_tenant_id' => \Tenant::id(),
            ]
        ]);
        if (empty($settings['ai_setting_default_dt_catalog_code'])) {
            throw new \Exception('A/I Agent Image: You must set primary catalog in settings!');
        }
        $catalog = $file_model->fetchCatalogByCode($settings['ai_setting_default_dt_catalog_code']);
        $file_ids = [];
        foreach ($result['content'] as $v) {
            $file_result = $file_model->uploadString($v, $catalog);
            if (!$file_result['success']) {
                throw new \Exception('A/I Agent Image: Could not upload file!');
            }
            $file_ids[] = [
                'file_id' => $file_result['file_id'],
                'file_name' => $file_result['file_name'],
                'file_hash' => $file_result['file_hash'],
            ];
        }
        $result['file_ids'] = $file_ids;
        // generate document array
        $document = [
            'wg_document_tenant_id' => \Tenant::id(),
            'wg_document_ai_convmessage_code' => $ai_convmessage_code,
            'wg_document_id' => null,
            'wg_document_important' => 0,
            'wg_document_public' => 0,
            'wg_document_catalog_code' => $settings['ai_setting_default_dt_catalog_code'],
            'wg_document_readonly' => 1,
            'wg_document_approval_status_id' => 10,
            'wg_document_have_types' => 0,
            'wg_document_needs_transfer' => 0,
            'wg_document_comment' => 'Uploaded in A/I Conversation Image Generation',
            'wg_document_inserted_user_name' => null,
            'wg_document_external_integtype_code' => null,
            'wg_document_external_id' => null,
            'wg_document_metadata_json' => [],
        ];
        $index = 1;
        foreach ($file_ids as $k => $v) {
            $document['wg_document_file_id_' . $index] = $v['file_id'];
            $document['wg_document_filename_' . $index] = $v['file_name'];
            $document['wg_document_metadata_json']['file_id_' . $v['file_id']]['file_url'] = DocumentsBase::generateOpenAccessURL($v['file_id'], false);
            $index++;
        }
        // save messages
        $conversation_message_result = Messages::collectionStatic()->mergeMultiple($conversation_messages);
        if (!$conversation_message_result['success']) {
            throw new \Exception('A/I Agent Image: Cannot save conversation messages!');
        }
        // save document after messages
        $result['documents_data'] = $document;
        $document_result = \Factory::getWidgetModel(Messages::class, 'documents')->collection()->merge($document);
        if (!$document_result['success']) {
            throw new \Exception('A/I Agent Image: Cannot save document!');
        }
        return $result;
    }

    /**
     * Transcript
     *
     * @param mixed $input
     * @param array $options
     * @param callable|null $publish
     * @return array
     */
    public function transcript(mixed $input, array $options = [], ?callable $publish = null): array
    {
        // conversation code
        if (!empty($options['conversation_code'])) {
            $conversation = Conversations::getSingleStatic([
                'where' => [
                    'ai_conversation_tenant_id' => \Tenant::id(),
                    'ai_conversation_code' => $options['conversation_code'],
                ]
            ]);
        }
        if (empty($conversation)) {
            $conversation = [
                'ai_conversation_tenant_id' => \Tenant::id(),
                'ai_conversation_name' => $input,
                'ai_conversation_code' => $options['conversation_code'] ?? Sequence::nextval('DEFAULT', 'CON', 'AI', \Tenant::id(), true),
            ];
        }
        // generate options
        $options = array_merge_hard([
            'input' => $input,
            'agent_settings' => $this->agent_settings,
            'model_settings' => $this->model_object->getSettings(),
            'provider_settings' => $this->provider_object->getSettings(),
            'previous_response_id' => $conversation['ai_conversation_provider_response_id'] ?? null,
            'reasoning' => !empty($options['reasoning']) ? $options['reasoning'] : null,
            'attachments' => $options['attachments'] ?? [],
        ], $options);
        // upload attachments
        if (!empty($options['attachments'])) {
            $file_model = new DocumentsBase();
            foreach ($options['attachments'] as $k => $v) {
                // see if we have it storage
                $file_contents = [];
                if (isset($v['dt_file_id'])) {
                    $file = $file_model->download($v['dt_file_id'], ['return_with_settings' => true]);
                    $options['attachments'][$k]['contents'] = $file['contents'];
                    $options['attachments'][$k]['filename'] = $v['filename'];
                    $options['attachments'][$k]['mime'] = $file['file']['dt_file_mime'];
                } else {
                    throw new \Exception('A/I Agent Prompt: unknown file upload!');
                }
            }
        }
        // prompt in provider
        $result = $this->provider_object->transcript($options, $publish);
        // save conversation
        $conversation['ai_conversation_provider_response_id'] = $result['response_id'];
        $conversation['ai_conversation_ai_provider_code'] = $options['agent_settings']['provider_code'];
        $conversation['ai_conversation_ai_model_code'] = $options['agent_settings']['model_code'];
        $conversation['ai_conversation_role_code'] = 'user';
        $conversation['ai_conversation_total_token_counter'] = (int) $result['usage']['total_tokens'];
        $conversation['ai_conversation_um_user_id'] = \User::id();
        $conversation['ai_conversation_instructions'] = $this->agent_settings['instructions'];
        if (!empty($result['content'])) {
            $temp_last_key = array_key_last($result['content']);
            $conversation['ai_conversation_role_code'] = $result['content'][$temp_last_key]['role'];
        }
        $conversation['ai_conversation_ai_agent_code'] = $options['agent_settings']['agent_code'];
        $conversation_result = Conversations::collectionStatic()->merge($conversation);
        if (!$conversation_result['success']) {
            throw new \Exception('A/I Agent Prompt: Cannot save conversation!');
        }
        // save messages
        $conversation_messages = [];
        $conversation_messages[] = [
            'ai_convmessage_tenant_id' => \Tenant::id(),
            'ai_convmessage_code' => Sequence::nextval('DEFAULT', 'MES', 'AI', \Tenant::id(), true),
            'ai_convmessage_ai_conversation_code' => $conversation['ai_conversation_code'],
            // user
            'ai_convmessage_um_user_id' => \User::id(),
            'ai_convmessage_um_user_name' => \User::get('name'),
            // provider, model, agent and role
            'ai_convmessage_ai_provider_code' => $options['agent_settings']['provider_code'],
            'ai_convmessage_ai_model_code' => $options['agent_settings']['model_code'],
            'ai_convmessage_role_code' => 'user',
            'ai_convmessage_ai_agent_code' => $options['agent_settings']['agent_code'],
            // content
            'ai_convmessage_content' => (string) $input,
            'ai_convmessage_tool_calls' => null,
            'ai_convmessage_tool_results' => null,
            'ai_convmessage_usage_json' => null,
            'ai_convmessage_metadata_json' => null,
            // last provider response id
            'ai_convmessage_provider_response_id' => $conversation['ai_conversation_provider_response_id'],
            // other
            'ai_convmessage_inactive' => 0
        ];
        foreach ($result['content'] as $v) {
            $conversation_messages[] = [
                'ai_convmessage_tenant_id' => \Tenant::id(),
                'ai_convmessage_code' => Sequence::nextval('DEFAULT', 'MES', 'AI', \Tenant::id(), true),
                'ai_convmessage_ai_conversation_code' => $conversation['ai_conversation_code'],
                // user
                'ai_convmessage_um_user_id' => \User::id(),
                'ai_convmessage_um_user_name' => \User::get('name'),
                // provider, model, agent and role
                'ai_convmessage_ai_provider_code' => $options['agent_settings']['provider_code'],
                'ai_convmessage_ai_model_code' => $options['agent_settings']['model_code'],
                'ai_convmessage_role_code' => $v['role'],
                'ai_convmessage_ai_agent_code' => $options['agent_settings']['agent_code'],
                // content
                'ai_convmessage_content' => $v['text'],
                'ai_convmessage_usage_json' => $result['usage'] ? json_encode($result['usage']) : null,
                'ai_convmessage_metadata_json' => $result['metadata'] ? json_encode($result['metadata']) : null,
                // tools
                'ai_convmessage_ai_tool_tool_name' => $v['tool_name'] ?? null,
                'ai_convmessage_tool_calls_json' => $v['tool_calls_json'] ?? null,
                'ai_convmessage_tool_results_json' => null,
                // last provider response id
                'ai_convmessage_provider_response_id' => $v['id'],
                // other
                'ai_convmessage_inactive' => 0
            ];
        }
        $conversation_message_result = Messages::collectionStatic()->mergeMultiple($conversation_messages);
        if (!$conversation_message_result['success']) {
            throw new \Exception('A/I Agent Prompt: Cannot save conversation messages!');
        }
        return $result;
    }

    /**
     * Embeddings
     *
     * @param mixed $input
     * @param array $options
     * @return array
     */
    public function embeddings(mixed $input, array $options = []): array
    {
        $result = [
            'success' => false,
            'error' => [],
            'embeddings' => [],
            'records' => [],
        ];
        // convert input
        $converted = false;
        if (!is_array($input)) {
            $converted = true;
            $input = [$input];
        }
        // see if we have it cached
        $new_inputs = [];
        foreach ($input as $k => $v) {
            $existing = Embeddings::getSingleStatic([
                'where' => [
                    'ai_embedding_tenant_id' => \Tenant::id(),
                    'ai_embedding_hash_sha1' => sha1($v . ''),
                ]
            ]);
            if (!empty($existing)) {
                $result['embeddings'][$k] = [
                    'ai_embedding_code' => $existing['ai_embedding_code'],
                    'content' => $v,
                    'embeddings' => $existing['ai_embedding_embeddings'],
                    'embedding_string' => json_encode($existing['ai_embedding_embeddings']),
                ];
            } else {
                $new_inputs[$k] = $v;
            }
        }
        // if everything is cached we return
        if (empty($new_inputs)) {
            $result['success'] = true;
            // if we pass single string
            if ($converted) {
                $result['embeddings'] = current($result['embeddings']);
            }
            return $result;
        }
        // prepare options
        $options = array_merge_hard([
            'input' => $input,
            'agent_settings' => $this->agent_settings,
            'model_settings' => $this->model_object->getSettings(),
            'provider_settings' => $this->provider_object->getSettings(),
        ], $options);
        // embeddings in provider
        $embeddings_result = $this->provider_object->embeddings($options);
        if (!$embeddings_result['success']) {
            $result['error'] = $embeddings_result['error'];
            return $result;
        }
        // save in table for future reuse
        $first_counter = $embeddings_result['usage']['total_tokens'];
        $model = new Embeddings();
        foreach ($embeddings_result['embeddings'] as $k => $v) {
            $result['records'][$k] = [
                'ai_embedding_tenant_id' => \Tenant::id(),
                'ai_embedding_code' => $options['ai_embedding_code'] ?? null,
                'ai_embedding_hash_sha1' => sha1($new_inputs[$k]),
                'ai_embedding_content' => $new_inputs[$k],
                'ai_embedding_embeddings' => json_encode($v),
                'ai_embedding_total_token_counter' => $first_counter,
                'ai_embedding_ai_model_code' => $options['model_settings']['ai_model_code'],
                'ai_embedding_ai_ragtype_code' => $options['ai_embedding_ai_ragtype_code'] ?? 'AI::OTHER',
                'ai_embedding_inactive' => 0,
            ];
            // if we are not saving to standard table
            if (!empty($options['skip_record_saving'])) {
                goto skip_record_saving_label;
            }
            $ai_embedding_code = $options['ai_embedding_code'] ?? Sequence::nextval('DEFAULT', 'EMB', 'AI', \Tenant::id(), true);
            $save_result = $model->collection()->merge([
                'ai_embedding_tenant_id' => \Tenant::id(),
                'ai_embedding_code' => $ai_embedding_code,
                'ai_embedding_hash_sha1' => sha1($new_inputs[$k]),
                'ai_embedding_content' => $new_inputs[$k],
                'ai_embedding_embeddings' => json_encode($v),
                'ai_embedding_total_token_counter' => $first_counter,
                'ai_embedding_ai_model_code' => $options['model_settings']['ai_model_code'],
                'ai_embedding_ai_ragtype_code' => $options['ai_embedding_ai_ragtype_code'] ?? 'AI::OTHER',
                'ai_embedding_inactive' => 0,
            ]);
            if (!$save_result['success']) {
                $result['error'] = $save_result['error'];
                return $result;
            }
            skip_record_saving_label:
                        $first_counter = 0;
            $result['embeddings'][$k] = [
                'ai_embedding_code' => $ai_embedding_code ?? null,
                'content' => $new_inputs[$k],
                'embeddings' => $v,
                'embedding_string' => json_encode($v),
            ];
        }
        // if we pass single string
        if ($converted) {
            $result['embeddings'] = current($result['embeddings']);
            $result['records'] = current($result['records']);
        }
        return $result;
    }
}
