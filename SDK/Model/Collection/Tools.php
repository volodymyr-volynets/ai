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

class Tools extends Collection
{
    public $data = [
        'name' => 'AI Tools',
        'model' => '\Numbers\AI\SDK\Model\Tools',
        'details' => [
            '\Numbers\AI\SDK\Model\Tool\Groups' => [
                'name' => 'AI Tool Groups',
                'pk' => ['ai_tolgrp_tenant_id', 'ai_tolgrp_ai_tool_code', 'ai_tolgrp_ai_group_code'],
                'type' => '1M',
                'map' => ['ai_tool_tenant_id' => 'ai_tolgrp_tenant_id', 'ai_tool_code' => 'ai_tolgrp_ai_tool_code'],
            ],
        ]
    ];
}
