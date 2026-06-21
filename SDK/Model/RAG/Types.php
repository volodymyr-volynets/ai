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

class Types extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'AI';
    public $title = 'A/I RAG Types';
    public $name = 'ai_rag_types';
    public $pk = ['ai_ragtype_tenant_id', 'ai_ragtype_code'];
    public $tenant = true;
    public $orderby = [
        'ai_ragtype_name' => SORT_ASC,
    ];
    public $limit;
    public $column_prefix = 'ai_ragtype_';
    public $columns = [
        'ai_ragtype_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ai_ragtype_code' => ['name' => 'Code', 'domain' => 'code255'],
        'ai_ragtype_name' => ['name' => 'Name', 'domain' => 'name'],
        'ai_ragtype_description' => ['name' => 'Description', 'domain' => 'description'],
        'ai_ragtype_model' => ['name' => 'Model', 'domain' => 'model'],
        'ai_ragtype_id_field_code' => ['name' => 'ID Field Code', 'domain' => 'field_code', 'null' => true],
        'ai_ragtype_key_field_code' => ['name' => 'Key Field Code', 'domain' => 'field_code'],
        'ai_ragtype_content_field_code' => ['name' => 'Content Field Code', 'domain' => 'field_code'],
        'ai_ragtype_embeddings_field_code' => ['name' => 'Embeddings Field Code', 'domain' => 'field_code'],
        'ai_ragtype_is_rag' => ['name' => 'Is RAG', 'type' => 'boolean'],
        'ai_ragtype_fetch_counter' => ['name' => 'Fetch Counter', 'domain' => 'counter', 'default' => 5],
        'ai_ragtype_fetch_definition'  => ['name' => 'Fetch Definition', 'type' => 'boolean'],
        'ai_ragtype_inactive' => ['name' => 'Inactive', 'type' => 'boolean'],
    ];
    public $constraints = [
        'ai_rag_types_pk' => ['type' => 'pk', 'columns' => ['ai_ragtype_tenant_id', 'ai_ragtype_code']],
    ];
    public $indexes = [
        'ai_rag_types_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['ai_ragtype_code', 'ai_ragtype_name', 'ai_ragtype_description']]
    ];
    public $history = false;
    public $audit = [];
    public $options_map = [
        'ai_ragtype_name' => 'name',
        'ai_ragtype_name*' => 'avatar_ai_small',
        'ai_ragtype_inactive' => 'inactive',
    ];
    public $options_active = [
        'ai_ragtype_inactive' => 0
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
