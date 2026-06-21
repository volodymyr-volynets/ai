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

class Tools extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'AI';
    public $title = 'A/I Tools';
    public $name = 'ai_tools';
    public $pk = ['ai_tool_tenant_id', 'ai_tool_code'];
    public $tenant = true;
    public $orderby = [
        'ai_tool_name' => SORT_ASC,
    ];
    public $limit;
    public $column_prefix = 'ai_tool_';
    public $columns = [
        'ai_tool_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ai_tool_code' => ['name' => 'Code', 'domain' => 'code255'],
        'ai_tool_name' => ['name' => 'Name', 'domain' => 'name'],
        'ai_tool_description' => ['name' => 'Description', 'domain' => 'description'],
        'ai_tool_tool_model' => ['name' => 'Model (Tool)', 'domain' => 'model'],
        'ai_tool_tool_name' => ['name' => 'Name (Tool)', 'domain' => 'code'],
        // RAG
        'ai_tool_is_rag' => ['name' => 'Is RAG', 'type' => 'boolean'],
        // form
        'ai_tool_is_form' => ['name' => 'Is Form', 'type' => 'boolean'],
        'ai_tool_form_settings_json' => ['name' => 'Form Settings (JSON)', 'type' => 'json', 'null' => true],
        // other
        'ai_tool_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'ai_tools_pk' => ['type' => 'pk', 'columns' => ['ai_tool_tenant_id', 'ai_tool_code']],
        'ai_tool_tool_name_un' => ['type' => 'unique', 'columns' => ['ai_tool_tenant_id', 'ai_tool_tool_name']],
    ];
    public $indexes = [
        'ai_tools_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['ai_tool_code', 'ai_tool_name', 'ai_tool_description']]
    ];
    public $history = false;
    public $audit = [];
    public $options_map = [
        'ai_tool_name' => 'name',
        'ai_tool_name*' => 'avatar_ai_small',
        'ai_tool_inactive' => 'inactive',
    ];
    public $options_active = [
        'ai_tool_inactive' => 0
    ];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $cache = true;
    public $cache_tags = [];
    public $cache_memory = false;

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];
}
