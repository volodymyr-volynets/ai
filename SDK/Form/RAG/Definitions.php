<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Form\RAG;

use Object\Form\Wrapper\Base;

class Definitions extends Base
{
    public $form_link = 'ia_rag_definitions';
    public $module_code = 'AI';
    public $title = 'A/I RAG Definitions Form';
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
    ];
    public $rows = [
        'tabs' => [
            'general' => ['order' => 100, 'label_name' => 'General'],
        ]
    ];
    public $elements = [
        'top' => [
            'ai_ragdefin_code' => [
                'ai_ragdefin_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Code', 'domain' => 'code255', 'percent' => 95, 'required' => true, 'navigation' => true],
                'ai_ragdefin_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            'ai_ragdefin_name' => [
                'ai_ragdefin_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 100, 'required' => true, 'percent' => 75],
                'ai_ragdefin_default' => ['order' => 2, 'label_name' => 'Default', 'domain' => 'name', 'null' => true, 'percent' => 25],
            ],
        ],
        'tabs' => [
            'general' => [
                'general' => ['container' => 'general_container', 'order' => 100],
            ],
        ],
        'general_container' => [
            'ai_ragdefin_ai_ragtype_code' => [
                'ai_ragdefin_ai_ragtype_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'RAG Type', 'domain' => 'code255', 'null' => true, 'required' => true, 'percent' => 50, 'method' => 'select', 'options_model' => '\Numbers\AI\SDK\Model\RAG\Types'],
                'ai_ragdefin_order' => ['order' => 2, 'label_name' => 'Order', 'domain' => 'order', 'null' => true, 'required' => true, 'percent' => 50],
            ],
            'ai_ragdefin_description' => [
                'ai_ragdefin_description' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Description', 'domain' => 'description', 'null' => true, 'percent' => 100, 'method' => 'textarea', 'rows' => 3],
            ],
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'AI RAG Definitions',
        'model' => '\Numbers\AI\SDK\Model\RAG\Definitions',
    ];
}
