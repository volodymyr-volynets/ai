<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\AI\Tool;

use Numbers\AI\SDK\Classes\Tool\BaseTool;
use Helper\HTTPRequest;
use Numbers\AI\SDK\Classes\Provider\Tavily;

class AIWebSearchTool extends BaseTool
{
    public string $name = 'ai_web_search_tool';
    public function description(): string
    {
        return <<<TEXT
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
- Errors
    1. success
    2. error

Instructions:
- Use retrieved content as the primary source of truth
- Combine multiple chunks if needed
- Cite sources in the answer
- Do NOT fabricate information not present in results

Failure handling:
- If no relevant results: say you don't know or ask for clarification
- If ambiguous: ask a follow-up before retrying
TEXT;
    }
    public function run(array $input): array
    {
        $model = new Tavily('TAVILY');
        $result = $model->search($input);
        if ($result['success']) {
            return $result['content'];
        } else {
            return $result;
        }
    }
    public function schema(): array
    {
        return [
            'query' => ['required' => true, 'name' => 'Query', 'domain' => 'query'],
            'maximum_records' => ['required' => false, 'name' => 'Maximum Records', 'domain' => 'counter', 'default' => 5],
        ];
    }
}
