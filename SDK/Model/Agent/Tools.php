<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Model\Agent;

use Object\Table;

class Tools extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'AI';
    public $title = 'A/I Agent Tools';
    public $name = 'ai_agent_tools';
    public $pk = ['ai_agnttool_tenant_id', 'ai_agnttool_ai_agent_code', 'ai_agnttool_ai_tool_code'];
    public $tenant = true;
    public $orderby = [
        'ai_agnttool_inserted_timestamp' => SORT_DESC,
    ];
    public $limit;
    public $column_prefix = 'ai_agnttool_';
    public $columns = [
        'ai_agnttool_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ai_agnttool_ai_agent_code' => ['name' => 'Agent Code', 'domain' => 'code255'],
        'ai_agnttool_ai_tool_code' => ['name' => 'Tool Code', 'domain' => 'code255'],
        'ai_agnttool_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'ai_agent_tools_pk' => ['type' => 'pk', 'columns' => ['ai_agnttool_tenant_id', 'ai_agnttool_ai_agent_code', 'ai_agnttool_ai_tool_code']],
        'ai_agnttool_ai_agent_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_agnttool_tenant_id', 'ai_agnttool_ai_agent_code'],
            'foreign_model' => '\Numbers\AI\SDK\Model\Agents',
            'foreign_columns' => ['ai_agent_tenant_id', 'ai_agent_code']
        ],
        'ai_agnttool_ai_tool_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_agnttool_tenant_id', 'ai_agnttool_ai_tool_code'],
            'foreign_model' => '\Numbers\AI\SDK\Model\Tools',
            'foreign_columns' => ['ai_tool_tenant_id', 'ai_tool_code']
        ]
    ];
    public $indexes = [];
    public $history = false;
    public $audit = [];
    public $options_map = [];
    public $options_active = [];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $who = [
        'inserted' => true,
        'updated' => true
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
