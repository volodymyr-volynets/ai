<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Data;

use Object\Import;

class Providers extends Import
{
    public $data = [
        'features' => [
            'options' => [
                'pk' => ['ai_feature_tenant_id', 'ai_feature_code'],
                'model' => '\Numbers\AI\SDK\Model\Features',
                'method' => 'save_insert_new'
            ],
            'data' => [
                [
                    'ai_feature_tenant_id' => null,
                    'ai_feature_code' => 'TEXT',
                    'ai_feature_name' => 'Text',
                    'ai_feature_inactive' => 0
                ],
                [
                    'ai_feature_tenant_id' => null,
                    'ai_feature_code' => 'IMAGES',
                    'ai_feature_name' => 'Images',
                    'ai_feature_inactive' => 0
                ],
                [
                    'ai_feature_tenant_id' => null,
                    'ai_feature_code' => 'TTS',
                    'ai_feature_name' => 'Text To Speech',
                    'ai_feature_inactive' => 0
                ],
                [
                    'ai_feature_tenant_id' => null,
                    'ai_feature_code' => 'STT',
                    'ai_feature_name' => 'Speech To Text',
                    'ai_feature_inactive' => 0
                ],
                [
                    'ai_feature_tenant_id' => null,
                    'ai_feature_code' => 'SEARCH',
                    'ai_feature_name' => 'Search',
                    'ai_feature_inactive' => 0
                ],
            ]
        ],
        'providers' => [
            'options' => [
                'pk' => ['ai_provider_tenant_id', 'ai_provider_code'],
                'model' => '\Numbers\AI\SDK\Model\Collection\Providers',
                'method' => 'save_insert_new'
            ],
            'data' => [
                [
                    'ai_provider_tenant_id' => null,
                    'ai_provider_code' => 'OPEN_AI',
                    'ai_provider_name' => 'OpenAI',
                    'ai_provider_icon' => 'fa-brands fa-openai',
                    'ai_provider_weight' => 1000,
                    'ai_provider_default' => 1,
                    'ai_provider_api_model' => '\Numbers\AI\SDK\Classes\Provider\OpenAI',
                    'ai_provider_inactive' => 0,
                    '\Numbers\AI\SDK\Model\Provider\Features' => [
                        [
                            'ai_provfeatu_ai_feature_code' => 'TEXT',
                            'ai_provfeatu_inactive' => 0
                        ],
                        [
                            'ai_provfeatu_ai_feature_code' => 'IMAGES',
                            'ai_provfeatu_inactive' => 0
                        ],
                        [
                            'ai_provfeatu_ai_feature_code' => 'TTS',
                            'ai_provfeatu_inactive' => 0
                        ],
                        [
                            'ai_provfeatu_ai_feature_code' => 'STT',
                            'ai_provfeatu_inactive' => 0
                        ]
                    ]
                ],
                [
                    'ai_provider_tenant_id' => null,
                    'ai_provider_code' => 'TAVILY',
                    'ai_provider_name' => 'Tavily',
                    'ai_provider_icon' => 'fa-regular fa-square',
                    'ai_provider_weight' => 1000,
                    'ai_provider_default' => 0,
                    'ai_provider_api_model' => '\Numbers\AI\SDK\Classes\Provider\Tavily',
                    'ai_provider_api_url' => 'https://api.tavily.com',
                    'ai_provider_inactive' => 0,
                    '\Numbers\AI\SDK\Model\Provider\Features' => [
                        [
                            'ai_provfeatu_ai_feature_code' => 'SEARCH',
                            'ai_provfeatu_inactive' => 0
                        ]
                    ]
                ]
            ]
        ],
        'models' => [
            'options' => [
                'pk' => ['ai_model_tenant_id', 'ai_model_code'],
                'model' => '\Numbers\AI\SDK\Model\Models',
                'method' => 'save_insert_new'
            ],
            'data' => [
                [
                    'ai_model_tenant_id' => null,
                    'ai_model_code' => 'OPEN_AI::GPT_5.4',
                    'ai_model_ai_provider_code' => 'OPEN_AI',
                    'ai_model_name' => 'OpenAI GPT-5.4',
                    'ai_model_provider_name' => 'gpt-5.4',
                    'ai_model_provider_version' => '5.4',
                    'ai_model_weight' => 1000,
                    'ai_model_default' => 1,
                    'ai_model_text' => 1,
                    'ai_model_embedding' => 0,
                    'ai_model_image' => 0,
                    'ai_model_sound' => 0,
                    'ai_model_transcript' => 0,
                    'ai_model_inactive' => 0,
                ],
                [
                    'ai_model_tenant_id' => null,
                    'ai_model_code' => 'OPEN_AI::TEXT-EMBEDDING-3-LARGE',
                    'ai_model_ai_provider_code' => 'OPEN_AI',
                    'ai_model_name' => 'OpenAI Text Embedding 3 Large',
                    'ai_model_provider_name' => 'text-embedding-3-large',
                    'ai_model_provider_version' => '3',
                    'ai_model_weight' => 1000,
                    'ai_model_default' => 1,
                    'ai_model_text' => 0,
                    'ai_model_embedding' => 1,
                    'ai_model_image' => 0,
                    'ai_model_sound' => 0,
                    'ai_model_transcript' => 0,
                    'ai_model_inactive' => 0,
                ],
                [
                    'ai_model_tenant_id' => null,
                    'ai_model_code' => 'OPEN_AI::TEXT-EMBEDDING-3-SMALL',
                    'ai_model_ai_provider_code' => 'OPEN_AI',
                    'ai_model_name' => 'OpenAI Text Embedding 3 Small',
                    'ai_model_provider_name' => 'text-embedding-3-small',
                    'ai_model_provider_version' => '3',
                    'ai_model_weight' => 1000,
                    'ai_model_default' => 0,
                    'ai_model_text' => 0,
                    'ai_model_embedding' => 1,
                    'ai_model_image' => 0,
                    'ai_model_sound' => 0,
                    'ai_model_transcript' => 0,
                    'ai_model_deprecated' => 'Deprecated as of October 23, 2026',
                    'ai_model_inactive' => 0,
                ],
                [
                    'ai_model_tenant_id' => null,
                    'ai_model_code' => 'OPEN_AI::GPT_IMAGE_1',
                    'ai_model_ai_provider_code' => 'OPEN_AI',
                    'ai_model_name' => 'OpenAI GPT Image 1',
                    'ai_model_provider_name' => 'gpt-image-1',
                    'ai_model_provider_version' => '1',
                    'ai_model_weight' => 1000,
                    'ai_model_default' => 1,
                    'ai_model_text' => 0,
                    'ai_model_embedding' => 0,
                    'ai_model_image' => 1,
                    'ai_model_sound' => 0,
                    'ai_model_transcript' => 0,
                    'ai_model_inactive' => 0,
                ],
                [
                    'ai_model_tenant_id' => null,
                    'ai_model_code' => 'OPEN_AI::GPT_4O_MINI_TTS',
                    'ai_model_ai_provider_code' => 'OPEN_AI',
                    'ai_model_name' => 'OpenAI GPT 4o-TTS',
                    'ai_model_provider_name' => 'gpt-4o-mini-tts',
                    'ai_model_provider_version' => '1',
                    'ai_model_weight' => 1000,
                    'ai_model_default' => 1,
                    'ai_model_text' => 0,
                    'ai_model_embedding' => 0,
                    'ai_model_image' => 0,
                    'ai_model_sound' => 1,
                    'ai_model_transcript' => 0,
                    'ai_model_inactive' => 0,
                ],
                [
                    'ai_model_tenant_id' => null,
                    'ai_model_code' => 'OPEN_AI::GPT_4O_TRANSCRIBE',
                    'ai_model_ai_provider_code' => 'OPEN_AI',
                    'ai_model_name' => 'OpenAI GPT 4o-transcribe',
                    'ai_model_provider_name' => 'gpt-4o-transcribe',
                    'ai_model_provider_version' => '1',
                    'ai_model_weight' => 1000,
                    'ai_model_default' => 1,
                    'ai_model_text' => 0,
                    'ai_model_embedding' => 0,
                    'ai_model_image' => 0,
                    'ai_model_sound' => 0,
                    'ai_model_transcript' => 1,
                    'ai_model_inactive' => 0,
                ],
            ]
        ],
        'agents' => [
            'options' => [
                'pk' => ['ai_agent_tenant_id', 'ai_agent_code'],
                'model' => '\Numbers\AI\SDK\Model\Agents',
                'method' => 'save_insert_new'
            ],
            'data' => [
                [
                    'ai_agent_tenant_id' => null,
                    'ai_agent_code' => 'AI::EMBEDDINGS',
                    'ai_agent_name' => 'A/I Embeddings',
                    'ai_agent_instructions' => 'This agent would be used to generate embeddings.',
                    'ai_agent_ai_provider_code' => 'OPEN_AI',
                    'ai_agent_ai_model_code' => 'OPEN_AI::TEXT-EMBEDDING-3-LARGE',
                    'ai_agent_assistant_um_user_code' => 'AI_ASSISTANT',
                    'ai_agent_assistant_mention' => null,
                    'ai_agent_weight' => 1000,
                    'ai_agent_default' => 1,
                    'ai_agent_text' => 0,
                    'ai_agent_embedding' => 1,
                    'ai_agent_image' => 0,
                    'ai_agent_sound' => 0,
                    'ai_agent_transcript' => 0,
                    'ai_agent_inactive' => 0
                ],
                [
                    'ai_agent_tenant_id' => null,
                    'ai_agent_code' => 'AI::IMAGE_GENERATION',
                    'ai_agent_name' => 'A/I Image Generation Agent',
                    'ai_agent_instructions' => 'This agent would be used to generate images.',
                    'ai_agent_ai_provider_code' => 'OPEN_AI',
                    'ai_agent_ai_model_code' => 'OPEN_AI::GPT_IMAGE_1',
                    'ai_agent_assistant_um_user_code' => 'AI_ASSISTANT',
                    'ai_agent_assistant_mention' => null,
                    'ai_agent_weight' => 1000,
                    'ai_agent_default' => 1,
                    'ai_agent_text' => 0,
                    'ai_agent_embedding' => 0,
                    'ai_agent_image' => 1,
                    'ai_agent_sound' => 0,
                    'ai_agent_transcript' => 0,
                    'ai_agent_inactive' => 0
                ],
                [
                    'ai_agent_tenant_id' => null,
                    'ai_agent_code' => 'AI::SOUND_GENERATION',
                    'ai_agent_name' => 'A/I Sound Generation Agent',
                    'ai_agent_instructions' => 'This agent would be used to generate sounds.',
                    'ai_agent_ai_provider_code' => 'OPEN_AI',
                    'ai_agent_ai_model_code' => 'OPEN_AI::GPT_4O_MINI_TTS',
                    'ai_agent_assistant_um_user_code' => 'AI_ASSISTANT',
                    'ai_agent_assistant_mention' => null,
                    'ai_agent_weight' => 1000,
                    'ai_agent_default' => 1,
                    'ai_agent_text' => 0,
                    'ai_agent_embedding' => 0,
                    'ai_agent_image' => 0,
                    'ai_agent_sound' => 1,
                    'ai_agent_transcript' => 0,
                    'ai_agent_inactive' => 0
                ],
                [
                    'ai_agent_tenant_id' => null,
                    'ai_agent_code' => 'AI::TRANSCRIBE',
                    'ai_agent_name' => 'A/I Transcription Agent',
                    'ai_agent_instructions' => 'This agent would be used to transcribe audio files.',
                    'ai_agent_ai_provider_code' => 'OPEN_AI',
                    'ai_agent_ai_model_code' => 'OPEN_AI::GPT_4O_TRANSCRIBE',
                    'ai_agent_assistant_um_user_code' => 'AI_ASSISTANT',
                    'ai_agent_assistant_mention' => null,
                    'ai_agent_weight' => 1000,
                    'ai_agent_default' => 1,
                    'ai_agent_text' => 0,
                    'ai_agent_embedding' => 0,
                    'ai_agent_image' => 0,
                    'ai_agent_sound' => 0,
                    'ai_agent_transcript' => 1,
                    'ai_agent_inactive' => 0
                ],
            ]
        ],
        'prompts' => [
            'options' => [
                'pk' => ['ai_prompt_tenant_id', 'ai_prompt_code'],
                'model' => '\Numbers\AI\SDK\Model\Prompts',
                'method' => 'save_insert_new'
            ],
            'data' => [
                [
                    'ai_prompt_tenant_id' => null,
                    'ai_prompt_code' => 'AI::HTML_ONLY_OUTPUT',
                    'ai_prompt_name' => 'A/I HTML Only Output',
                    'ai_prompt_content' => "Return ONLY valid HTML.
- No markdown
- No backticks
- No explanations
- Must be valid and properly nested",
                    'ai_prompt_weight' => 65000,
                    'ai_prompt_module_code' => 'AI',
                    'ai_prompt_inactive' => 0,
                ],
            ]
        ],
    ];
}
