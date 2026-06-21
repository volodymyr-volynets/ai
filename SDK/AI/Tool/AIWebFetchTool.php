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

class AIWebFetchTool extends BaseTool
{
    public string $name = 'ai_web_fetch_tool';
    public function description(): string
    {
        return <<<TEXT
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
TEXT;
    }
    public function run(array $input): array
    {
        $result = HTTPRequest::createStatic()
            ->url($input['url'])
            //->acceptable(\Helper\HTTPRequest::Status200OK)
            ->get()
            ->result();
        return [
            'url' => $input['url'],
            'content' => $result['data'],
            'status' => $result['status']
        ];
    }
    public function schema(): array
    {
        return [
            'url' => ['required' => true, 'name' => 'URL', 'domain' => 'url'],
        ];
    }
}
