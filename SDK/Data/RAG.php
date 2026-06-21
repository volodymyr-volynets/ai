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

class RAG extends Import
{
    public $data = [
        'types' => [
            'options' => [
                'pk' => ['ai_ragtype_tenant_id', 'ai_ragtype_code'],
                'model' => '\Numbers\AI\SDK\Model\RAG\Types',
                'method' => 'save_insert_new'
            ],
            'data' => [
                [
                    'ai_ragtype_tenant_id' => null,
                    'ai_ragtype_code' => 'SM::SEARCHES',
                    'ai_ragtype_name' => 'S/M Searches',
                    'ai_ragtype_description' => 'Searches is used in this RAG.',
                    'ai_ragtype_model' => '\Numbers\AI\SDK\Model\Embeddings',
                    'ai_ragtype_id_field_code' => 'ai_embedding_code',
                    'ai_ragtype_key_field_code' => 'ai_embedding_ai_ragtype_code',
                    'ai_ragtype_content_field_code' => 'ai_embedding_content',
                    'ai_ragtype_embeddings_field_code' => 'ai_embedding_embeddings',
                    'ai_ragtype_inactive' => 0,
                ],
                [
                    'ai_ragtype_tenant_id' => null,
                    'ai_ragtype_code' => 'AI::OTHER',
                    'ai_ragtype_name' => 'A/I Other',
                    'ai_ragtype_description' => 'Othe category RAG.',
                    'ai_ragtype_model' => '\Numbers\AI\SDK\Model\Embeddings',
                    'ai_ragtype_id_field_code' => 'ai_embedding_code',
                    'ai_ragtype_key_field_code' => 'ai_embedding_ai_ragtype_code',
                    'ai_ragtype_content_field_code' => 'ai_embedding_content',
                    'ai_ragtype_embeddings_field_code' => 'ai_embedding_embeddings',
                    'ai_ragtype_inactive' => 0,
                ],
            ]
        ],
    ];
}
