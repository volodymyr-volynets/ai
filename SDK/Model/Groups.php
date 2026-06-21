<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Model;

use Object\Table;

class Groups extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'AI';
    public $title = 'A/I Groups';
    public $name = 'ai_groups';
    public $pk = ['ai_group_tenant_id', 'ai_group_code'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'ai_group_';
    public $columns = [
        'ai_group_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ai_group_code' => ['name' => 'Code', 'domain' => 'code255'],
        'ai_group_name' => ['name' => 'Name', 'domain' => 'name'],
        'ai_group_module_code' => ['name' => 'Module Code', 'domain' => 'module_code', 'null' => true],
        'ai_group_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'ai_groups_pk' => ['type' => 'pk', 'columns' => ['ai_group_tenant_id', 'ai_group_code']],
        'ai_group_module_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_group_module_code'],
            'foreign_model' => '\Numbers\Backend\System\Modules\Model\Modules',
            'foreign_columns' => ['sm_module_code']
        ]
    ];
    public $indexes = [
        'ai_groups_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['ai_group_name', 'ai_group_code']]
    ];
    public $history = false;
    public $audit = [];
    public $optimistic_lock = true;
    public $options_map = [
        'ai_group_name' => 'name',
        'ai_group_name*' => 'avatar_circle_small',
        'ai_group_inactive' => 'inactive',
    ];
    public $options_active = [
        'ai_group_inactive' => 0,
    ];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $cache = true;
    public $cache_tags = [];
    public $cache_memory = false;

    public $who = [
        'inserted' => true,
        'updated' => true,
    ];

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];
}
