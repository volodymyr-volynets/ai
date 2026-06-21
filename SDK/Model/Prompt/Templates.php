<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Model\Prompt;

use Object\Table;

class Templates extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'AI';
    public $title = 'A/I Prompt templates';
    public $name = 'ai_prompt_templates';
    public $pk = ['ai_promtempl_tenant_id', 'ai_promtempl_code'];
    public $tenant = true;
    public $orderby = [
        'ai_promtempl_weight' => SORT_DESC,
    ];
    public $limit;
    public $column_prefix = 'ai_promtempl_';
    public $columns = [
        'ai_promtempl_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ai_promtempl_code' => ['name' => 'Code', 'domain' => 'code255'],
        'ai_promtempl_name' => ['name' => 'Name', 'domain' => 'name'],
        'ai_promtempl_content' => ['name' => 'Content', 'domain' => 'content'],
        'ai_promtempl_weight' => ['name' => 'Weight', 'domain' => 'weight'],
        'ai_promtempl_module_code' => ['name' => 'Module Code', 'domain' => 'module_code', 'null' => true],
        'ai_promtempl_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'ai_prompt_templates_pk' => ['type' => 'pk', 'columns' => ['ai_promtempl_tenant_id', 'ai_promtempl_code']],
        'ai_promtempl_module_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_promtempl_module_code'],
            'foreign_model' => '\Numbers\Backend\System\Modules\Model\Modules',
            'foreign_columns' => ['sm_module_code']
        ]
    ];
    public $indexes = [
        'ai_prompt_templates_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['ai_promtempl_code', 'ai_promtempl_name']]
    ];
    public $history = false;
    public $audit = [];
    public $options_map = [
        'ai_promtempl_name' => 'name',
        'ai_promtempl_content' => 'text_extension',
        'ai_promtempl_inactive' => 'inactive',
    ];
    public $options_active = [
        'ai_promtempl_inactive' => 0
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
