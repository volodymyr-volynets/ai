<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\AI\Data;

use Object\Import;

class Tools extends Import
{
    public $data = [
        'groups' => [
            'options' => [
                'pk' => ['ai_group_tenant_id', 'ai_group_code'],
                'model' => '\Numbers\AI\SDK\Model\Groups',
                'method' => 'save',
                'submodule_exists' => ['Numbers.AI.SDK']
            ],
            'data' => [
                [
                    'ai_group_tenant_id' => null,
                    'ai_group_code' => 'AI::DEFAULT_GROUP',
                    'ai_group_name' => 'A/I Default Groups',
                    'ai_group_module_code' => 'AI',
                    'ai_group_inactive' => 0,
                ],
            ]
        ],
        'tools' => [
            'options' => [
                'pk' => ['ai_tool_tenant_id', 'ai_tool_code'],
                'model' => '\Numbers\AI\SDK\Model\Collection\Tools',
                'method' => 'save',
                'submodule_exists' => ['Numbers.AI.SDK']
            ],
            'data' => [
                [
                    'ai_tool_tenant_id' => null,
                    'ai_tool_code' => 'AI::WEB_FETCH_TOOL',
                    'ai_tool_name' => 'A/I Web Fetch Tool',
                    'ai_tool_description' => <<<TEXT
Tool: ai_web_fetch_tool

Description:
Fetch URL and read content.

When to use:
- When content of a URL is needed

How to use:
1. Provide URL
3. Call the tool with the URL

Returns:
- HTML content

Instructions:
- Use retrieved content as the primary source of truth
- Combine multiple chunks if needed
- Cite sources in the answer
- Do NOT fabricate information not present in results

Failure handling:
- If no relevant results: say you don't know or ask for clarification
- If ambiguous: ask a follow-up before retrying
TEXT,
                    'ai_tool_tool_model' => '\Numbers\AI\SDK\AI\Tool\AIWebFetchTool',
                    'ai_tool_tool_name' => 'ai_web_fetch_tool',
                    'ai_tool_is_rag' => 0,
                    'ai_tool_inactive' => 0,
                    '\Numbers\AI\SDK\Model\Tool\Groups' => [
                        [
                            'ai_tolgrp_ai_group_code' => 'AI::DEFAULT_GROUP',
                            'ai_tolgrp_inactive' => 0,
                        ]
                    ]
                ],
                [
                    'ai_tool_tenant_id' => null,
                    'ai_tool_code' => 'AI::WEB_SEARCH_TOOL',
                    'ai_tool_name' => 'A/I Web Search Tool',
                    'ai_tool_description' => <<<TEXT
Tool: ai_web_search_tool

Description:
Search the web for information.

When to use:
- When you need to find information about a topic

How to use:
1. Provide a search query
3. Call the tool with the query

Returns:
- Search results
    1. url
    2. title
    3. content
    4. score

Instructions:
- Use retrieved content as the primary source of truth
- Combine multiple chunks if needed
- Cite sources in the answer
- Do NOT fabricate information not present in results

Failure handling:
- If no relevant results: say you don't know or ask for clarification
- If ambiguous: ask a follow-up before retrying
TEXT,
                    'ai_tool_tool_model' => '\Numbers\AI\SDK\AI\Tool\AIWebSearchTool',
                    'ai_tool_tool_name' => 'ai_web_search_tool',
                    'ai_tool_is_rag' => 0,
                    'ai_tool_inactive' => 0,
                    '\Numbers\AI\SDK\Model\Tool\Groups' => [
                        [
                            'ai_tolgrp_ai_group_code' => 'AI::DEFAULT_GROUP',
                            'ai_tolgrp_inactive' => 0,
                        ]
                    ]
                ],
            ]
        ],
    ];
}
