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

class Tools extends Base
{
    public $form_link = 'ai_tools';
    public $module_code = 'AI';
    public $title = 'A/I Tools Form';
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
        'groups_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\AI\SDK\Model\Tool\Groups',
            'details_pk' => ['ai_tolgrp_ai_group_code'],
            'order' => 35000
        ],
    ];
    public $rows = [
        'tabs' => [
            'general' => ['order' => 100, 'label_name' => 'General'],
            'groups' => ['order' => 200, 'label_name' => 'Groups'],
        ]
    ];
    public $elements = [
        'top' => [
            'ai_tool_code' => [
                'ai_tool_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Code', 'domain' => 'code255', 'percent' => 95, 'required' => true, 'navigation' => true],
                'ai_tool_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            'ai_tool_name' => [
                'ai_tool_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 100, 'required' => true],
            ],
        ],
        'tabs' => [
            'general' => [
                'general' => ['container' => 'general_container', 'order' => 100],
            ],
            'groups' => [
                'groups' => ['container' => 'groups_container', 'order' => 100],
            ],
        ],
        'general_container' => [
            'ai_tool_description' => [
                'ai_tool_description' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Description', 'domain' => 'description', 'percent' => 100, 'required' => true, 'method' => 'textarea', 'rows' => 3],
            ],
            'ai_tool_tool_model' => [
                'ai_tool_tool_model' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Model (Tool)', 'domain' => 'model', 'null' => true, 'required' => true, 'percent' => 50],
                'ai_tool_tool_name' => ['order' => 2, 'label_name' => 'Name (Tool)', 'domain' => 'code', 'null' => true, 'required' => true, 'percent' => 45, 'placeholder' => 'Name'],
                'ai_tool_is_rag' => ['order' => 3, 'label_name' => 'Is RAG', 'type' => 'boolean', 'percent' => 5],
            ],
            '' => [
                'ai_tool_is_form' => ['order' => 1, 'row_order' => 400, 'label_name' => 'Is Form', 'type' => 'boolean', 'percent' => 5],
                'ai_tool_form_settings_json' => ['order' => 2, 'label_name' => 'Form Settings (JSON)', 'type' => 'json', 'null' => true, 'percent' => 95, 'method' => 'textarea', 'rows' => 3],
            ]
        ],
        'groups_container' => [
            'row1' => [
                'ai_tolgrp_ai_group_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Group Code', 'domain' => 'code255', 'null' => true, 'percent' => 95, 'required' => true, 'method' => 'select', 'options_model' => '\Numbers\AI\SDK\Model\Groups::optionsActive', 'onchange' => 'this.form.submit();'],
                'ai_tolgrp_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'AI Tools',
        'model' => '\Numbers\AI\SDK\Model\Tools',
        'details' => [
            '\Numbers\AI\SDK\Model\Tool\Groups' => [
                'name' => 'AI Tool Groups',
                'pk' => ['ai_tolgrp_tenant_id', 'ai_tolgrp_ai_tool_code', 'ai_tolgrp_ai_group_code'],
                'type' => '1M',
                'map' => ['ai_tool_tenant_id' => 'ai_tolgrp_tenant_id', 'ai_tool_code' => 'ai_tolgrp_ai_tool_code'],
            ],
        ]
    ];
}
