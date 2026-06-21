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

class Prompts extends Base
{
    public $form_link = 'ai_prompts';
    public $module_code = 'AI';
    public $title = 'A/I Prompts Form';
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
            'details_key' => '\Numbers\AI\SDK\Model\Prompt\Groups',
            'details_pk' => ['ai_promgrp_ai_group_code'],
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
            'ai_prompt_code' => [
                'ai_prompt_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Code', 'domain' => 'code255', 'percent' => 95, 'required' => true, 'navigation' => true],
                'ai_prompt_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            'ai_prompt_name' => [
                'ai_prompt_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 100, 'required' => true],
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
            'ai_prompt_module_code' => [
                'ai_prompt_module_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Module', 'domain' => 'module_code', 'null' => true, 'required' => true, 'percent' => 50, 'method' => 'select', 'options_model' => '\Numbers\Backend\System\Modules\Model\Modules'],
                'ai_prompt_weight' => ['order' => 2, 'label_name' => 'Weight', 'domain' => 'weight', 'null' => true, 'required' => true],
            ],
            'ai_prompt_content' => [
                'ai_prompt_content' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Prompt Instructions', 'domain' => 'content', 'null' => true, 'required' => true, 'percent' => 100, 'method' => 'textarea', 'rows' => 6],
            ]
        ],
        'groups_container' => [
            'row1' => [
                'ai_promgrp_ai_group_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Group Code', 'domain' => 'code255', 'null' => true, 'percent' => 95, 'required' => true, 'method' => 'select', 'options_model' => '\Numbers\AI\SDK\Model\Groups::optionsActive', 'onchange' => 'this.form.submit();'],
                'ai_promgrp_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'AI Prompts',
        'model' => '\Numbers\AI\SDK\Model\Prompts',
        'details' => [
            '\Numbers\AI\SDK\Model\Prompt\Groups' => [
                'name' => 'AI Prompt Groups',
                'pk' => ['ai_promgrp_tenant_id', 'ai_promgrp_ai_prompt_code', 'ai_promgrp_ai_group_code'],
                'type' => '1M',
                'map' => ['ai_prompt_tenant_id' => 'ai_promgrp_tenant_id', 'ai_prompt_code' => 'ai_promgrp_ai_prompt_code'],
            ],
        ]
    ];
}
