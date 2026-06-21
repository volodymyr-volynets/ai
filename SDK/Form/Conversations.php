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
use Numbers\Users\Documents\Base\Base as DocumentBase;
use Numbers\AI\SDK\Model\Conversation\Messages;

class Conversations extends Base
{
    public $form_link = 'ai_conversations';
    public $module_code = 'AI';
    public $title = 'A/I Conversations Form';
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
        'messages_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 0,
            'details_key' => '\Numbers\AI\SDK\Model\Conversation\Messages',
            'details_pk' => ['ai_convmessage_code'],
            'order' => 35000,
        ],
        'groups_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\AI\SDK\Model\Conversation\Groups',
            'details_pk' => ['ai_convgrp_ai_group_code'],
            'order' => 35000
        ],
    ];
    public $rows = [
        'tabs' => [
            'general' => ['order' => 100, 'label_name' => 'General'],
            'instructions' => ['order' => 200, 'label_name' => 'Instructions'],
            'messages' => ['order' => 300, 'label_name' => 'Messages'],
            'groups' => ['order' => 400, 'label_name' => 'Groups'],
        ]
    ];
    public $elements = [
        'top' => [
            'ai_conversation_code' => [
                'ai_conversation_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Code', 'domain' => 'code', 'percent' => 95, 'required' => true, 'navigation' => true],
                'ai_conversation_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            'ai_conversation_name' => [
                'ai_conversation_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 100, 'required' => true],
            ],
        ],
        'tabs' => [
            'general' => [
                'general' => ['container' => 'general_container', 'order' => 100],
            ],
            'instructions' => [
                'instructions' => ['container' => 'instructions_container', 'order' => 100],
            ],
            'messages' => [
                'messages' => ['container' => 'messages_container', 'order' => 100],
            ],
            'groups' => [
                'groups' => ['container' => 'groups_container', 'order' => 100],
            ],
        ],
        'general_container' => [
            'ai_conversation_ai_provider_code' => [
                'ai_conversation_ai_provider_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Provider', 'domain' => 'code255', 'null' => true, 'required' => true, 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\AI\SDK\Model\Providers::optionsActive'],
                'ai_conversation_ai_model_code' => ['order' => 2, 'label_name' => 'Model', 'domain' => 'code255', 'null' => true, 'required' => true, 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\AI\SDK\Model\Models::optionsActive'],
                'ai_conversation_role_code' => ['order' => 3, 'label_name' => 'Role', 'domain' => 'lgroup_code', 'null' => true, 'required' => true, 'percent' => 25, 'method' => 'select', 'options_model' => '\Object\Data\Model\Roles::optionsActive'],
                'ai_conversation_ai_agent_code' => ['order' => 4, 'label_name' => 'Agent', 'domain' => 'code255', 'required' => true, 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\AI\SDK\Model\Agents::optionsActive'],
            ],
            'ai_conversation_total_token_counter' => [
                'ai_conversation_total_token_counter' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Total Tokens', 'domain' => 'bigcounter', 'percent' => 25],
                'ai_conversation_um_user_id' => ['order' => 2, 'label_name' => 'U/M User', 'domain' => 'user_id', 'null' => true, 'percent' => 75, 'method' => 'select', 'options_model' => '\Numbers\Users\Users\Model\Users'],
            ],
        ],
        'instructions_container' => [
            'ai_conversation_instructions' => [
                'ai_conversation_instructions' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Prompt & Output Instructions', 'domain' => 'agent_instructions', 'null' => true, 'percent' => 100, 'method' => 'textarea', 'rows' => 10],
            ]
        ],
        'messages_container' => [
            'row1' => [
                'ai_convmessage_inserted_timestamp' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Inserted', 'type' => 'datetime', 'null' => true, 'percent' => 20, 'static' => true],
                'ai_convmessage_ai_provider_code' => ['order' => 2, 'label_name' => 'Provider', 'domain' => 'code255', 'null' => true, 'percent' => 20, 'method' => 'select', 'options_model' => '\Numbers\AI\SDK\Model\Providers', 'static' => true],
                'ai_convmessage_ai_model_code' => ['order' => 3, 'label_name' => 'Model', 'domain' => 'code255', 'null' => true, 'percent' => 20, 'method' => 'select', 'options_model' => '\Numbers\AI\SDK\Model\Models', 'static' => true],
                'ai_convmessage_role_code' => ['order' => 4, 'label_name' => 'Role', 'domain' => 'lgroup_code', 'null' => true, 'percent' => 20, 'method' => 'select', 'options_model' => '\Object\Data\Model\Roles', 'static' => true],
                'ai_convmessage_ai_agent_code' => ['order' => 5, 'label_name' => 'Agent Code', 'domain' => 'code255', 'null' => true, 'percent' => 20, 'method' => 'select', 'options_model' => '\Numbers\AI\SDK\Model\Agents', 'static' => true],
                'ai_convmessage_inactive' => ['order' => 6, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5, 'readonly' => true]
            ],
            'row2' => [
                'ai_convmessage_content' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Content', 'domain' => 'content', 'null' => true, 'custom_renderer' => 'self::renderContent'],
            ],
            'row3' => [
                '__files' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Files', 'custom_renderer' => 'self::renderDocuments'],
            ]
        ],
        'groups_container' => [
            'row1' => [
                'ai_convgrp_ai_group_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Group Code', 'domain' => 'code255', 'null' => true, 'percent' => 95, 'required' => true, 'method' => 'select', 'options_model' => '\Numbers\AI\SDK\Model\Groups::optionsActive', 'onchange' => 'this.form.submit();'],
                'ai_convgrp_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'AI Conversations',
        'model' => '\Numbers\AI\SDK\Model\Conversations',
        'details' => [
            '\Numbers\AI\SDK\Model\Conversation\Messages' => [
                'name' => 'AI Conversation Messages',
                'pk' => ['ai_convmessage_tenant_id', 'ai_convmessage_ai_conversation_code', 'ai_convmessage_code'],
                'type' => '1M',
                'map' => ['ai_conversation_tenant_id' => 'ai_convmessage_tenant_id', 'ai_conversation_code' => 'ai_convmessage_ai_conversation_code'],
                'readonly' => true,
            ],
            '\Numbers\AI\SDK\Model\Conversation\Groups' => [
                'name' => 'AI Conversation Groups',
                'pk' => ['ai_convgrp_tenant_id', 'ai_convgrp_ai_conversation_code', 'ai_convgrp_ai_group_code'],
                'type' => '1M',
                'map' => ['ai_conversation_tenant_id' => 'ai_convgrp_tenant_id', 'ai_conversation_code' => 'ai_convgrp_ai_conversation_code'],
            ],
        ]
    ];

    public function renderContent(& $form, & $options, & $value, & $neighbouring_values)
    {
        if (is_html($value)) {
            return $value;
        } else {
            return nl2br($value) . '';
        }
    }

    public function renderDocuments(& $form, & $options, & $value, & $neighbouring_values)
    {
        if (empty($neighbouring_values['ai_convmessage_is_file'])) {
            return '';
        }
        $documents = \Factory::getWidgetModel(Messages::class, 'documents')->get([
            'where' => [
                'wg_document_tenant_id' => \Tenant::id(),
                'wg_document_ai_convmessage_code' => $neighbouring_values['ai_convmessage_code'],
            ]
        ]);
        if (empty($documents)) {
            return '';
        }
        $result = [];
        foreach ($documents as $k => $v) {
            for ($i = 1; $i <= 30; $i++) {
                if (!isset($v['wg_document_file_id_' . $i])) {
                    continue;
                }
                $result[] = \HTML::a(['href' => DocumentBase::generateURLView($v['wg_document_file_id_' . $i], false, $v['wg_document_filename_' . $i]), 'value' => \HTML::icon(['type' => 'fa-solid fa-link']) . ' ' . $v['wg_document_filename_' . $i]]);
            }
        }
        return implode('<br/>', $result);
    }
}
