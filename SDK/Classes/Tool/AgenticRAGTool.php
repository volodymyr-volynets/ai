<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Classes\Tool;

use Numbers\AI\SDK\Model\RAG\Types;

class AgenticRAGTool
{
    /**
     * Single RAG
     *
     * @param string $ai_ragtype_code
     * @param string $query
     * @param mixed $maximum_records
     * @param callable|null $filter
     * @param array $options
     * @throws \Exception
     * @return array[]|array{content: array, error: array, success: bool}
     */
    public static function singleRAG(string|array $ai_ragtype_code, string $query, ?int $maximum_records = null, ?callable $filter = null, array $options = []): array
    {
        $result = [
            'success' => false,
            'error' => [],
            'content_array' => [],
            'content_string' => '',
            'content_structured' => [],
        ];
        $rag_type = Types::getSingleStatic([
            'where' => [
                'ai_ragtype_tenant_id' => \Tenant::id(),
                'ai_ragtype_code' => $ai_ragtype_code,
            ]
        ]);
        if (empty($rag_type)) {
            throw new \Exception('RAG Type not found.');
        }
        $rag_result = \Factory::model($rag_type['ai_ragtype_model'], true)->queryBuilder(['alias' => 'a'])
            ->select()
            ->columns([
                $rag_type['ai_ragtype_id_field_code'],
                $rag_type['ai_ragtype_content_field_code'],
            ])
            ->whereMultiple('AND', [
                $rag_type['ai_ragtype_key_field_code'] => $ai_ragtype_code,
            ])
            ->embeddingsSearch('AND', [$rag_type['ai_ragtype_embeddings_field_code']], $query, 'euclidean_distance', null, true, SORT_ASC)
            ->limit($maximum_records ?? $rag_type['ai_ragtype_fetch_counter']);
        if (isset($filter)) {
            $options2 = $options;
            $options2['rag_type'] = $rag_type;
            $options2['query'] = $query;
            $options2['maximum_records'] = $maximum_records ?? $rag_type['ai_ragtype_fetch_counter'];
            $rag_result = $filter($rag_result, $options2);
        }
        $rag_result = $rag_result->query();
        $result['success'] = true;
        $result['content_array'] = array_column($rag_result['rows'], $rag_type['ai_ragtype_content_field_code']);
        $result['content_string'] = implode("\n---\n", $result['content_array']);
        // structured
        foreach ($rag_result['rows'] as $k => $v) {
            $result['content_structured'][] = [
                'content' => $v[$rag_type['ai_ragtype_content_field_code']],
                'source' => $v[$rag_type['ai_ragtype_id_field_code']],
                'score' => $v['embeddings_rank_' . $rag_type['ai_ragtype_embeddings_field_code']],
            ];
        }
        return $result;
    }
}
