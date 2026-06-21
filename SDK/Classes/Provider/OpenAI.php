<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Classes\Provider;

use Helper\HTTPRequest;
use Numbers\AI\SDK\Helper\Markdown;

class OpenAI extends BaseProvider
{
    /**
     * Need markdown conversion
     *
     * @var bool
     */
    public $need_markdown_conversion = true;

    /**
     * Construct
     *
     * @param string $provider_code
     * @param array $options
     */
    public function __construct(string $provider_code, array $options = [])
    {
        parent::__construct($provider_code, $options);
    }

    /**
     * Prompt
     *
     * @param array $options
     * @param callable|null $publish
     * @return array
     */
    public function prompt(array $options = [], ?callable $publish = null): array
    {
        $result = [
            'success' => false,
            'error' => [],
            'response_id' => null,
            'content' => [],
            'usage' => null,
            'metadata' => null,
            'have_tools' => false,
            'have_forms' => false,
        ];
        // api
        $api = HTTPRequest::createStatic()
            ->url($options['provider_settings']['ai_provider_api_url'] . '/responses')
            ->header('Authorization', 'Bearer ' . $options['provider_settings']['ai_provider_api_key'])
            ->header('Content-Type', 'application/json')
            ->accept('application/json')
            ->acceptable(HTTPRequest::Status200OK)
            ->body([
                'model' => $options['model'] ?? $options['model_settings']['ai_model_provider_name'],
                'input' => $options['input'],
                'reasoning' => $options['reasoning'] ?? null,
                'instructions' => $options['agent_settings']['instructions'],
                'previous_response_id' => $options['previous_response_id'] ?? null,
                // tools
                'tools' => $options['agent_settings']['tools'] ?? [],
                'tool_choice' => !empty($options['agent_settings']['tools']) ? 'auto' : 'none',
            ], 'JSON')
            ->post()
            ->jsonDecode(true)
            ->result();
        if (isset($api['data']['error']['message'])) {
            $result['error'][] = $api['data']['error']['message'];
        } elseif (!$api['success']) {
            $result['error'] = $api['error'];
        } else {
            $result['success'] = true;
            $result['response_id'] = $api['data']['id'];
            // process output
            foreach ($api['data']['output'] as $v) {
                if (isset($v['content'])) {
                    foreach ($v['content'] as $v2) {
                        $item = [
                            'id' => $v['id'],
                            'type' => $v2['type'],
                            'text' => $v2['text'],
                            'html' => $this->need_markdown_conversion ? Markdown::convertMarkdownToHTML($v2['text']) : null,
                            'role' => $v['role'],
                        ];
                        $result['content'][] = $item;
                        // send publish events
                        if (isset($publish)) {
                            $publish('ai_sdk_model_response', $item);
                        }
                    }
                } elseif ($v['type'] == 'function_call') {
                    $tool_description = $options['agent_settings']['tool_descriptions'][$v['name']]['ai_tool_name'];
                    $is_rag = $options['agent_settings']['tool_descriptions'][$v['name']]['ai_tool_is_rag'];
                    $is_form = $options['agent_settings']['tool_descriptions'][$v['name']]['ai_tool_is_form'];
                    $form_settings_json = $options['agent_settings']['tool_descriptions'][$v['name']]['ai_tool_form_settings_json'];
                    if (is_json($form_settings_json)) {
                        $form_settings_json = json_decode($form_settings_json, true);
                    }
                    if (!$is_form) {
                        $result['have_tools'] = true;
                    }
                    if ($is_form) {
                        $tool_text = loc('NF.Form.ToolCallName', 'Tool Call: {tool_name}', ['tool_name' => $tool_description]);
                        $tool_html = null;
                        $result['have_forms'] = true;
                    } elseif (!$is_rag) {
                        $tool_text = loc('NF.Form.ToolCallName', 'Tool Call: {tool_name}', ['tool_name' => $tool_description]);
                        $tool_html = null;
                    } else {
                        $tool_text  = null;
                        $tool_html = loc('NF.Form.RAGCallName', 'RAG Call: {tool_name}', ['tool_name' => $tool_description]);
                        $tool_arguments = is_json($v['arguments']) ? json_decode($v['arguments'], true) : $v['arguments'];
                        if (!empty($tool_arguments['query'])) {
                            $tool_html .= '<br/>';
                            $tool_html .= loc('NF.Form.RAGQuery', 'RAG Query: {query}', ['query' => $tool_arguments['query']]);
                        }
                    }
                    $form_settings_json['arguments'] = is_json($v['arguments']) ? json_decode($v['arguments'], true) : $v['arguments'];
                    $item = [
                        'id' => $v['id'],
                        'type' => $is_form ? 'form_call' : $v['type'],
                        'text' => $tool_text,
                        'html' => $tool_html,
                        'role' => 'tool',
                        // tool call details
                        'tool_name' => $v['name'],
                        'tool_arguments' => $v['arguments'],
                        'tool_call_id' => $v['call_id'],
                        'tool_calls_json' => json_encode([
                            [
                                'name' => $v['name'],
                                'arguments' => $v['arguments'],
                                'call_id' => $v['call_id']
                            ]
                        ]),
                        // form settings
                        'is_form' => $is_form,
                        'form_settings_json' => $form_settings_json,
                        'form_result_json' => [
                            'type' => 'function_call_output',
                            'call_id' => $v['call_id'],
                            'output' =>  [],
                            'previous_response_id' => $result['response_id'],
                        ]
                    ];
                    // important we do not send content back for forms
                    if (!$is_form) {
                        $result['content'][] = $item;
                    }
                    // send publish events
                    if (isset($publish)) {
                        if ($is_form) {
                            $publish('ai_sdk_model_form_call', $item);
                        } else {
                            $publish('ai_sdk_model_function_call', $item);
                        }
                    }
                }
            }
            $result['usage'] = $api['data']['usage'];
            $result['metadata'] = $api['data']['metadata'];
        }
        // debug
        //$result['debug'] = $api['data'];
        // call tools
        if ($result['have_tools']) {
            $tool_result_input = [];
            foreach ($result['content'] as $v) {
                // only for function calls
                if ($v['type'] != 'function_call') {
                    continue;
                }
                // call function
                $tool_result = \Factory::model($options['agent_settings']['tool_descriptions'][$v['tool_name']]['ai_tool_tool_model'], true)->run(json_decode($v['tool_arguments'], true));
                $tool_result_input[] = [
                    'type' => 'function_call_output',
                    'call_id' => $v['tool_call_id'],
                    'output' =>  json_encode($tool_result),
                ];
                // send publish events
                if (isset($publish)) {
                    $publish('ai_sdk_model_function_result', [
                        'html' => loc('NF.Form.RAGResultRowsCount', 'RAG Result Rows Count: {count}', ['count' => \count($tool_result)]),
                    ]);
                }
            }
            // now we need to call a prompt again
            $options2 = $options;
            $options2['input'] = $tool_result_input;
            $options2['previous_response_id'] = $result['response_id'];
            $tool_prompt_result = $this->prompt($options2);
            if (!$tool_prompt_result['success']) {
                $result['error'] = array_merge($result['error'], $tool_prompt_result['error']);
                return $result;
            } else {
                // merge content
                foreach ($tool_prompt_result['content'] as $v2) {
                    $result['content'][] = $v2;
                }
            }
        }
        return $result;
    }

    /**
     * Embeddings
     *
     * @param array $options
     * @return array
     */
    public function embeddings(array $options = []): array
    {
        $result = [
            'success' => false,
            'error' => [],
            'embeddings' => [],
            'usage' => null,
        ];
        // api
        $api = HTTPRequest::createStatic()
            ->url($options['provider_settings']['ai_provider_api_url'] . '/embeddings')
            ->header('Authorization', 'Bearer ' . $options['provider_settings']['ai_provider_api_key'])
            ->header('Content-Type', 'application/json')
            ->accept('application/json')
            ->acceptable(HTTPRequest::Status200OK)
            ->body([
                'model' => $options['model'] ?? $options['model_settings']['ai_model_provider_name'],
                'input' => $options['input'],
                'instructions' => $options['agent_settings']['instructions'],
            ], 'JSON')
            ->post()
            ->jsonDecode(true)
            ->result();
        if (!$api['success']) {
            $result['error'] = $api['error'];
        } elseif (isset($api['data']['error']['message'])) {
            $result['error'][] = $result['data']['error']['message'];
        } else {
            $result['success'] = true;
            $keys = array_keys($options['input']);
            foreach ($api['data']['data'] as $v) {
                $key = array_shift($keys);
                $result['embeddings'][$key] = $v['embedding'];
            }
            $result['usage'] = $api['data']['usage'];
        }
        // debug
        //$result['debug'] = $api['data'];
        return $result;
    }

    /**
     * File
     *
     * @param array $options
     * @param callable|null $publish
     * @return array
     */
    public function file(array $options = [], ?callable $publish = null): array
    {
        $result = [
            'success' => false,
            'error' => [],
            'data' => [],
            'file_id' => null,
        ];
        // api
        $api = HTTPRequest::createStatic()
            ->url($options['provider_settings']['ai_provider_api_url'] . '/files')
            ->header('Authorization', 'Bearer ' . $options['provider_settings']['ai_provider_api_key'])
            //->header('Content-Type', 'multipart/form-data');
            ->attach('file', $options['attachment']['contents'], $options['attachment']['filename'], $options['attachment']['mime'])
            ->param('purpose', 'assistants', 'POST')
            ->post()
            ->jsonDecode(true)
            ->result();
        if (isset($api['data']['error']['message'])) {
            $result['error'][] = $api['data']['error']['message'];
        } elseif (!$api['success']) {
            $result['error'] = $api['error'];
        } else {
            $result['success'] = true;
            $result['data'] = $api['data'];
            $result['file_id'] = $api['data']['id'];
        }
        return $result;
    }

    /**
     * Image
     *
     * @param array $options
     * @param mixed $publish
     * @return array|array{content: array, data: array, error: array, success: bool, usage: array}
     */
    public function image(array $options = [], ?callable $publish = null): array
    {
        $result = [
            'success' => false,
            'error' => [],
            'content' => [],
            'usage' => [],
        ];
        // api
        $api = HTTPRequest::createStatic()
            ->url($options['provider_settings']['ai_provider_api_url'] . '/images/generations')
            ->header('Authorization', 'Bearer ' . $options['provider_settings']['ai_provider_api_key'])
            ->header('Content-Type', 'application/json')
            ->body([
                'model' => $options['model'] ?? $options['model_settings']['ai_model_provider_name'],
                'prompt' => $options['input'],
                // additional parameters
                'size' => $options['size'] ?? '1024x1024',
                'quality' => $options['quality'] ?? 'high',
            ], 'JSON')
            ->post()
            ->jsonDecode(true)
            ->result();
        if (isset($api['data']['error']['message'])) {
            $result['error'][] = $api['data']['error']['message'];
        } elseif (!$api['success']) {
            $result['error'] = $api['error'];
        } else {
            $result['success'] = true;
            $result['usage'] = $api['data']['usage'];
            foreach ($api['data']['data'] as $k => $v) {
                $decoded = base64_decode($v['b64_json']);
                $result['content'][] = [
                    'name' => 'image_' . $k . '_' . $api['data']['created'] . '.' . $api['data']['output_format'],
                    'type' => self::typeToMime($api['data']['output_format']),
                    'size' => strlen($decoded),
                    'file_string' => $decoded,
                ];
            }
        }
        return $result;
    }

    /**
     * Sound
     *
     * @param array $options
     * @param mixed $publish
     * @return array|array{content: array, data: array, error: array, success: bool, usage: array}
     */
    public function sound(array $options = [], ?callable $publish = null): array
    {
        $result = [
            'success' => false,
            'error' => [],
            'content' => [],
            'usage' => [],
        ];
        // api
        $api = HTTPRequest::createStatic()
            ->url($options['provider_settings']['ai_provider_api_url'] . '/audio/speech')
            ->header('Authorization', 'Bearer ' . $options['provider_settings']['ai_provider_api_key'])
            ->header('Content-Type', 'application/json')
            ->body([
                'model' => $options['model'] ?? $options['model_settings']['ai_model_provider_name'],
                'input' => $options['input'],
                // additional parameters
                'voice' => $options['voice'] ?? 'alloy',
                'format' => 'mp3',
            ], 'JSON')
            ->post()
            ->jsonDecode(true)
            ->result();
        if (isset($api['data']['error']['message'])) {
            $result['error'][] = $api['data']['error']['message'];
        } elseif (!$api['success']) {
            $result['error'] = $api['error'];
        } else {
            $result['success'] = true;
            $result['content'][] = [
                'name' => 'sound_' . 0 . '_' . time() . '.mp3',
                'type' => 'audio/mpeg',
                'size' => strlen($api['data']),
                'file_string' => $api['data'],
            ];
        }
        return $result;
    }

    /**
     * Transcribe
     *
     * @param array $options
     * @param callable|null $publish
     * @return array
     */
    public function transcript(array $options = [], ?callable $publish = null): array
    {
        $result = [
            'success' => false,
            'error' => [],
            'content' => [],
            'usage' => [],
        ];
        // if we have multiple attachments
        foreach ($options['attachments'] as $k => $v) {
            $api = HTTPRequest::createStatic()
                ->url($options['provider_settings']['ai_provider_api_url'] . '/audio/transcriptions')
                ->header('Authorization', 'Bearer ' . $options['provider_settings']['ai_provider_api_key'])
                //->header('Content-Type', 'multipart/form-data');
                ->attach('file', $v['contents'], $v['filename'], $v['mime'])
                ->param('model', $options['model_settings']['ai_model_provider_name'], 'POST')
                ->param('response_format', 'text', 'POST')
                ->post()
                ->jsonDecode(true)
                ->result();

            if (isset($api['data']['error']['message'])) {
                $result['error'][] = $api['data']['error']['message'];
            } elseif (!$api['success']) {
                $result['error'] = $api['error'];
            } else {
                $result['success'] = true;
                $item = [
                    'id' => 'audio_transcriptions_' . time(),
                    'type' => 'text',
                    'text' => $api['data'],
                    'html' => $this->need_markdown_conversion ? Markdown::convertMarkdownToHTML($api['data']) : null,
                    'role' => 'assistant',
                ];
                $result['content'][] = $item;
            }
        }
        return $result;
    }

    /**
     * Is file base64
     *
     * @param string $mime
     * @return bool
     */
    public function isFileBase64(string $mime): bool
    {
        $mimes = [
            'image/png',
            'image/jpeg',
            'image/jpg',
            'image/webp',
            'image/gif',
            'image/bmp',
            'image/tiff',
            'image/heic',
            'image/heif',
            'image/svg+xml',
        ];
        return in_array($mime, $mimes);
    }

    /**
     * Type to mime
     *
     * @param string $typ
     * @return string
     */
    protected function typeToMime(string $type): string
    {
        switch ($type) {
            case 'png':
                return 'image/png';
            default:
                throw new \Exception('OpenAI: unknown output format: ' . $type);
        }
    }
}
