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

class ResponseFormats extends Base
{
    public $form_link = 'ai_response_formats';
    public $module_code = 'AI';
    public $title = 'A/I Response Formats Form';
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
            'details_key' => '\Numbers\AI\SDK\Model\ResponseFormat\Groups',
            'details_pk' => ['ai_respfrmgrp_ai_group_code'],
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
            'ai_respform_code' => [
                'ai_respform_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Code', 'domain' => 'code255', 'percent' => 95, 'required' => true, 'navigation' => true],
                'ai_respform_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            'ai_respform_name' => [
                'ai_respform_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 100, 'required' => true],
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
            'ai_respform_description' => [
                'ai_respform_description' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Description', 'domain' => 'description', 'percent' => 100, 'required' => true, 'method' => 'textarea', 'rows' => 3],
            ],
            'ai_respform_format_model' => [
                'ai_respform_format_model' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Model (Tool)', 'domain' => 'model', 'null' => true, 'required' => true, 'percent' => 50],
                'ai_respform_format_name' => ['order' => 2, 'label_name' => 'Name (Tool)', 'domain' => 'code', 'null' => true, 'required' => true, 'percent' => 50, 'placeholder' => 'Name'],
            ],
        ],
        'groups_container' => [
            'row1' => [
                'ai_respfrmgrp_ai_group_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Group Code', 'domain' => 'code255', 'null' => true, 'percent' => 95, 'required' => true, 'method' => 'select', 'options_model' => '\Numbers\AI\SDK\Model\Groups::optionsActive', 'onchange' => 'this.form.submit();'],
                'ai_respfrmgrp_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'AI Response Formats',
        'model' => '\Numbers\AI\SDK\Model\ResponseFormats',
        'details' => [
            '\Numbers\AI\SDK\Model\ResponseFormat\Groups' => [
                'name' => 'AI Response Format Groups',
                'pk' => ['ai_respfrmgrp_tenant_id', 'ai_respfrmgrp_ai_respform_code', 'ai_respfrmgrp_ai_group_code'],
                'type' => '1M',
                'map' => ['ai_respform_tenant_id' => 'ai_respfrmgrp_tenant_id', 'ai_respform_code' => 'ai_respfrmgrp_ai_respform_code'],
            ],
        ]
    ];
}
