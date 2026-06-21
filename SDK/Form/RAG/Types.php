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

class Types extends Base
{
    public $form_link = 'ia_rag_types';
    public $module_code = 'AI';
    public $title = 'A/I RAG Types Form';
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
            'ai_ragtype_code' => [
                'ai_ragtype_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Code', 'domain' => 'code255', 'percent' => 95, 'required' => true, 'navigation' => true],
                'ai_ragtype_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            'ai_ragtype_name' => [
                'ai_ragtype_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 95, 'required' => true],
                'ai_ragtype_is_rag' => ['order' => 2, 'label_name' => 'Is RAG', 'type' => 'boolean', 'percent' => 5],
            ],
        ],
        'tabs' => [
            'general' => [
                'general' => ['container' => 'general_container', 'order' => 100],
            ],
        ],
        'general_container' => [
            'ai_ragtype_description' => [
                'ai_ragtype_description' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Description', 'domain' => 'description', 'null' => true, 'percent' => 100, 'method' => 'textarea', 'rows' => 3],
            ],
            'ai_ragtype_model' => [
                'ai_ragtype_model' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Model', 'domain' => 'model', 'null' => true, 'required' => true, 'percent' => 50],
                'ai_ragtype_key_field_code' => ['order' => 2, 'label_name' => 'Key Field', 'domain' => 'field_code', 'null' => true, 'required' => true, 'percent' => 50],
            ],
            'ai_ragtype_content_field_code' => [
                'ai_ragtype_content_field_code' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Content Field', 'domain' => 'field_code', 'null' => true, 'required' => true, 'percent' => 50],
                'ai_ragtype_embeddings_field_code' => ['order' => 2, 'label_name' => 'Embeddings Field', 'domain' => 'field_code', 'null' => true, 'required' => true, 'percent' => 50],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'AI RAG Types',
        'model' => '\Numbers\AI\SDK\Model\RAG\Types',
    ];
}
