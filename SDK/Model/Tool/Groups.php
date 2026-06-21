<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Model\Tool;

use Object\Table;

class Groups extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'AI';
    public $title = 'A/I Tool Groups';
    public $name = 'ai_tool_groups';
    public $pk = ['ai_tolgrp_tenant_id', 'ai_tolgrp_ai_tool_code', 'ai_tolgrp_ai_group_code'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'ai_tolgrp_';
    public $columns = [
        'ai_tolgrp_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ai_tolgrp_ai_tool_code' => ['name' => 'Tool Code', 'domain' => 'code255'],
        'ai_tolgrp_ai_group_code' => ['name' => 'Group Code', 'domain' => 'code255'],
        'ai_tolgrp_inactive' => ['name' => 'Inactive', 'type' => 'boolean'],
    ];
    public $constraints = [
        'ai_tool_groups_pk' => ['type' => 'pk', 'columns' => ['ai_tolgrp_tenant_id', 'ai_tolgrp_ai_tool_code', 'ai_tolgrp_ai_group_code']],
        'ai_tolgrp_ai_tool_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_tolgrp_tenant_id', 'ai_tolgrp_ai_tool_code'],
            'foreign_model' => '\Numbers\AI\SDK\Model\Tools',
            'foreign_columns' => ['ai_tool_tenant_id', 'ai_tool_code']
        ],
        'ai_tolgrp_ai_group_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_tolgrp_tenant_id', 'ai_tolgrp_ai_group_code'],
            'foreign_model' => '\Numbers\AI\SDK\Model\Groups',
            'foreign_columns' => ['ai_group_tenant_id', 'ai_group_code']
        ]
    ];
    public $history = false;
    public $audit = false;
    public $options_map = [];
    public $options_active = [];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $cache = false;
    public $cache_tags = [];
    public $cache_memory = false;

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];
}
