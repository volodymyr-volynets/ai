<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Model\Collection;

use Object\Collection;

class Agents extends Collection
{
    public $data = [
        'name' => 'AI Agents',
        'model' => '\Numbers\AI\SDK\Model\Agents',
        'details' => [
            '\Numbers\AI\SDK\Model\Agent\Tools' => [
                'name' => 'AI Agent Tools',
                'pk' => ['ai_agnttool_tenant_id', 'ai_agnttool_ai_agent_code', 'ai_agnttool_ai_tool_code'],
                'type' => '1M',
                'map' => ['ai_agent_tenant_id' => 'ai_agnttool_tenant_id', 'ai_agent_code' => 'ai_agnttool_ai_agent_code'],
            ],
        ]
    ];
}
