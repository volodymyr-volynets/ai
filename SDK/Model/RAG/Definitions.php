<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Model\RAG;

use Object\Table;

class Definitions extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'AI';
    public $title = 'A/I RAG Definitions';
    public $name = 'ai_rag_definitions';
    public $pk = ['ai_ragdefin_tenant_id', 'ai_ragdefin_code'];
    public $tenant = true;
    public $orderby = [
        'ai_ragdefin_order' => SORT_ASC,
    ];
    public $limit;
    public $column_prefix = 'ai_ragdefin_';
    public $columns = [
        'ai_ragdefin_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ai_ragdefin_code' => ['name' => 'Code', 'domain' => 'code255'],
        'ai_ragdefin_name' => ['name' => 'Name', 'domain' => 'name'],
        'ai_ragdefin_default' => ['name' => 'Default', 'domain' => 'name', 'null' => true],
        'ai_ragdefin_ai_ragtype_code' => ['name' => 'Code', 'domain' => 'code255'],
        'ai_ragdefin_description' => ['name' => 'Description', 'domain' => 'description'],
        'ai_ragdefin_order' => ['name' => 'Order', 'domain' => 'order'],
        'ai_ragdefin_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'ai_rag_definitions_pk' => ['type' => 'pk', 'columns' => ['ai_ragdefin_tenant_id', 'ai_ragdefin_code']],
        'ai_ragdefin_name_un' => ['type' => 'unique', 'columns' => ['ai_ragdefin_tenant_id', 'ai_ragdefin_ai_ragtype_code', 'ai_ragdefin_name']],
        'ai_ragdefin_ai_ragtype_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_ragdefin_tenant_id', 'ai_ragdefin_ai_ragtype_code'],
            'foreign_model' => '\Numbers\AI\SDK\Model\RAG\Types',
            'foreign_columns' => ['ai_ragtype_tenant_id', 'ai_ragtype_code']
        ]
    ];
    public $indexes = [
        'ai_rag_definitions_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['ai_ragdefin_code', 'ai_ragdefin_name', 'ai_ragdefin_default', 'ai_ragdefin_description']]
    ];
    public $history = false;
    public $audit = [];
    public $options_map = [
        'ai_ragdefin_name' => 'name',
        'ai_ragdefin_name*' => 'avatar_ai_small',
        'ai_ragdefin_inactive' => 'inactive',
    ];
    public $options_active = [
        'ai_ragdefin_inactive' => 0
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
