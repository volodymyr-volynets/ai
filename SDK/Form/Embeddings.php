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

class Embeddings extends Base
{
    public $form_link = 'ai_embeddings';
    public $module_code = 'AI';
    public $title = 'A/I Embeddings Form';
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
        'buttons' => ['default_row_type' => 'grid', 'order' => 900],
    ];
    public $rows = [];
    public $elements = [
        'top' => [
            'ai_embedding_code' => [
                'ai_embedding_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Code', 'domain' => 'code255', 'percent' => 95, 'required' => true, 'navigation' => true],
                'ai_embedding_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            'ai_embedding_hash_sha1' => [
                'ai_embedding_hash_sha1' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Hash (Sha1)', 'domain' => 'hash', 'required' => true, 'percent' => 50],
                'ai_embedding_ai_ragtype_code' => ['order' => 2, 'label_name' => 'Key', 'domain' => 'code255', 'null' => true, 'required' => true, 'percent' => 50, 'method' => 'select', 'options_model' => '\Numbers\AI\SDK\Model\RAG\Types'],
            ],
            'ai_embedding_content' => [
                'ai_embedding_content' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Content', 'domain' => 'content', 'required' => true, 'percent' => 100, 'method' => 'textarea', 'rows' => 10],
            ],
            'ai_embedding_ai_model_code' => [
                'ai_embedding_ai_model_code' => ['order' => 1, 'row_order' => 400, 'label_name' => 'A/I Model Code', 'domain' => 'code255', 'null' => true, 'required' => true, 'percent' => 75, 'method' => 'select', 'options_model' => '\Numbers\AI\SDK\Model\Models', 'options_params' => ['ai_model_embedding' => 1]],
                'ai_embedding_total_token_counter' => ['order' => 2, 'label_name' => 'Total Token Counter', 'domain' => 'bigcounter', 'default' => 0, 'percent' => 75],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'AI Embeddings',
        'model' => '\Numbers\AI\SDK\Model\Embeddings',
    ];
}
