<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Form;

use Object\Form\Wrapper\Base;

class Agents extends Base
{
    public $form_link = 'ai_agents';
    public $module_code = 'AI';
    public $title = 'A/I Agents Form';
    public $options = [
        'segment' => self::SEGMENT_FORM,
        'actions' => [
            'refresh' => true,
            'back' => true,
            'new' => true,
            'import' => true
        ]
    ];
    public $containers = [
        'top' => ['default_row_type' => 'grid', 'order' => 100],
        'tabs' => ['default_row_type' => 'grid', 'order' => 500, 'type' => 'tabs'],
        'buttons' => ['default_row_type' => 'grid', 'order' => 900],
        'tools_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\AI\SDK\Model\Agent\Tools',
            'details_pk' => ['ai_agnttool_ai_tool_code'],
            'order' => 35000,
        ],
        'groups_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\AI\SDK\Model\Agent\Groups',
            'details_pk' => ['ai_agntgrp_ai_group_code'],
            'order' => 35000
        ],
    ];
    public $rows = [
        'tabs' => [
            'general' => ['order' => 100, 'label_name' => 'General'],
            'tools' => ['order' => 200, 'label_name' => 'Tools'],
            'groups' => ['order' => 300, 'label_name' => 'Groups'],
        ]
    ];
    public $elements = [
        'top' => [
            'ai_agent_code' => [
                'ai_agent_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Code', 'domain' => 'code255', 'percent' => 95, 'required' => true, 'navigation' => true],
                'ai_agent_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            'ai_agent_name' => [
                'ai_agent_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 100, 'required' => true],
            ],
        ],
        'tabs' => [
            'general' => [
                'general' => ['container' => 'general_container', 'order' => 100],
            ],
            'tools' => [
                'tools' => ['container' => 'tools_container', 'order' => 100],
            ],
            'groups' => [
                'groups' => ['container' => 'groups_container', 'order' => 100],
            ],
        ],
        'general_container' => [
            'ai_agent_instructions' => [
                'ai_agent_instructions' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Prompt Instructions', 'domain' => 'agent_instructions', 'percent' => 50, 'required' => true, 'method' => 'textarea', 'rows' => 5],
                'ai_agent_output_instruction' => ['order' => 2, 'label_name' => 'Output Instruction', 'domain' => 'agent_instructions', 'null' => true, 'method' => 'textarea', 'rows' => 5],
            ],
            'ai_agent_ai_provider_code' => [
                'ai_agent_ai_provider_code' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Provider', 'domain' => 'code255', 'null' => true, 'required' => true, 'percent' => 15, 'method' => 'select', 'options_model' => '\Numbers\AI\SDK\Model\Providers::optionsActive'],
                'ai_agent_ai_model_code' => ['order' => 2, 'label_name' => 'Model', 'domain' => 'code255', 'null' => true, 'required' => true, 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\AI\SDK\Model\Models::optionsActive', 'options_depends' => ['ai_model_embedding' => 'ai_agent_embedding']],
                'ai_agent_weight' => ['order' => 3, 'label_name' => 'Weight', 'domain' => 'weight', 'null' => true, 'percent' => 10],
                'ai_agent_default' => ['order' => 4, 'label_name' => 'Default', 'type' => 'boolean', 'percent' => 10],
                'ai_agent_text' => ['order' => 5, 'label_name' => 'Text', 'type' => 'boolean', 'default' => 0, 'percent' => 5, 'onchange' => 'this.form.submit();'],
                'ai_agent_embedding' => ['order' => 6, 'label_name' => 'Embeddings', 'type' => 'boolean', 'default' => 0, 'percent' => 5, 'onchange' => 'this.form.submit();'],
                'ai_agent_image' => ['order' => 7, 'label_name' => 'Image', 'type' => 'boolean', 'default' => 0, 'percent' => 5, 'onchange' => 'this.form.submit();'],
                'ai_agent_sound' => ['order' => 8, 'label_name' => 'Sound', 'type' => 'boolean', 'default' => 0, 'percent' => 5, 'onchange' => 'this.form.submit();'],
                'ai_agent_transcript' => ['order' => 9, 'label_name' => 'Transcript', 'type' => 'boolean', 'default' => 0, 'percent' => 5, 'onchange' => 'this.form.submit();'],
            ],
            'ai_agent_assistant_um_user_code' => [
                'ai_agent_assistant_um_user_code' => ['order' => 1, 'row_order' => 600, 'label_name' => 'U/M User Code (Assistant)', 'domain' => 'group_code', 'default' => 'AI_ASSISTANT', 'required' => true, 'percent' => 50, 'method' => 'select', 'options_model' => '\Numbers\Users\Users\DataSource\UsersCodes', 'options_params' => ['user_type' => 50]],
                'ai_agent_assistant_mention' => ['order' => 2, 'label_name' => 'Mention', 'domain' => 'mention', 'null' => true, 'percent' => 50],
            ]
        ],
        'tools_container' => [
            'row1' => [
                'ai_agnttool_ai_tool_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Tool Code', 'domain' => 'code255', 'null' => true, 'required' => true, 'percent' => 95, 'method' => 'select', 'options_model' => '\Numbers\AI\SDK\Model\Tools::optionsActive', 'onchange' => 'this.form.submit();'],
                'ai_agnttool_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ]
        ],
        'groups_container' => [
            'row1' => [
                'ai_agntgrp_ai_group_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Group Code', 'domain' => 'code255', 'null' => true, 'percent' => 80, 'required' => true, 'method' => 'select', 'options_model' => '\Numbers\AI\SDK\Model\Groups::optionsActive', 'onchange' => 'this.form.submit();'],
                'ai_agntgrp_import_tools' => ['order' => 2, 'label_name' => 'Import Tools', 'type' => 'boolean', 'percent' => 15],
                'ai_agntgrp_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'AI Agents',
        'model' => '\Numbers\AI\SDK\Model\Agents',
        'details' => [
            '\Numbers\AI\SDK\Model\Agent\Tools' => [
                'name' => 'AI Agent Tools',
                'pk' => ['ai_agnttool_tenant_id', 'ai_agnttool_ai_agent_code', 'ai_agnttool_ai_tool_code'],
                'type' => '1M',
                'map' => ['ai_agent_tenant_id' => 'ai_agnttool_tenant_id', 'ai_agent_code' => 'ai_agnttool_ai_agent_code']
            ],
            '\Numbers\AI\SDK\Model\Agent\Groups' => [
                'name' => 'AI Agent Groups',
                'pk' => ['ai_agntgrp_tenant_id', 'ai_agntgrp_ai_agent_code', 'ai_agntgrp_ai_group_code'],
                'type' => '1M',
                'map' => ['ai_agent_tenant_id' => 'ai_agntgrp_tenant_id', 'ai_agent_code' => 'ai_agntgrp_ai_agent_code'],
            ],
        ]
    ];
    public $loc = [
        'NF.Error.OneModelPerAgentDefault' => 'Only one default agent can be default!',
    ];

    public function validate(\Object\Form\Base & $form)
    {
        if (!empty($form->values['ai_agent_default'])) {
            $primary = \Numbers\AI\SDK\Model\Agents::getStatic([
                'where' => [
                    'ai_agent_tenant_id' => \Tenant::id(),
                    'ai_agent_default' => 1,
                    // per embedding/image type
                    'ai_agent_text' => $form->values['ai_agent_text'],
                    'ai_agent_embedding' => $form->values['ai_agent_embedding'],
                    'ai_agent_image' => $form->values['ai_agent_image'],
                    'ai_agent_sound' => $form->values['ai_agent_sound'],
                    'ai_agent_transcript' => $form->values['ai_agent_transcript'],
                ],
                'pk' => ['ai_agent_code']
            ]);
            unset($primary[$form->values['ai_agent_code']]);
            if (!empty($primary)) {
                $form->error(DANGER, loc('NF.Error.OneModelPerAgentDefault', 'Only one default agent can be default!'), 'ai_model_default');
            }
        }
    }
}
