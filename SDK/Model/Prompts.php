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

class Prompts extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'AI';
    public $title = 'A/I Prompts';
    public $name = 'ai_prompts';
    public $pk = ['ai_prompt_tenant_id', 'ai_prompt_code'];
    public $tenant = true;
    public $orderby = [
        'ai_prompt_weight' => SORT_DESC,
    ];
    public $limit;
    public $column_prefix = 'ai_prompt_';
    public $columns = [
        'ai_prompt_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ai_prompt_code' => ['name' => 'Code', 'domain' => 'code255'],
        'ai_prompt_name' => ['name' => 'Name', 'domain' => 'name'],
        'ai_prompt_content' => ['name' => 'Content', 'domain' => 'content'],
        'ai_prompt_weight' => ['name' => 'Weight', 'domain' => 'weight'],
        'ai_prompt_module_code' => ['name' => 'Module Code', 'domain' => 'module_code', 'null' => true],
        'ai_prompt_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'ai_prompts_pk' => ['type' => 'pk', 'columns' => ['ai_prompt_tenant_id', 'ai_prompt_code']],
        'ai_prompt_module_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_prompt_module_code'],
            'foreign_model' => '\Numbers\Backend\System\Modules\Model\Modules',
            'foreign_columns' => ['sm_module_code']
        ]
    ];
    public $indexes = [
        'ai_prompts_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['ai_prompt_code', 'ai_prompt_name', 'ai_prompt_content']]
    ];
    public $history = false;
    public $audit = [];
    public $options_map = [
        'ai_prompt_name' => 'name',
        'ai_prompt_content' => 'text_extension',
        'ai_prompt_inactive' => 'inactive',
    ];
    public $options_active = [
        'ai_prompt_inactive' => 0
    ];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $who = [
        'inserted' => true,
        'updated' => true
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
