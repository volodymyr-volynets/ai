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

class Providers extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'AI';
    public $title = 'A/I Providers';
    public $name = 'ai_providers';
    public $pk = ['ai_provider_tenant_id', 'ai_provider_code'];
    public $tenant = true;
    public $orderby = [
        'ai_provider_weight' => SORT_DESC,
    ];
    public $limit;
    public $column_prefix = 'ai_provider_';
    public $columns = [
        'ai_provider_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ai_provider_code' => ['name' => 'Code', 'domain' => 'code255'],
        'ai_provider_name' => ['name' => 'Name', 'domain' => 'name'],
        'ai_provider_icon' => ['name' => 'Icon', 'domain' => 'icon', 'null' => true],
        'ai_provider_weight' => ['name' => 'Weight', 'domain' => 'weight'],
        'ai_provider_default' => ['name' => 'Default', 'type' => 'boolean'],
        'ai_provider_api_key' => ['name' => 'API Key', 'domain' => 'encrypted_password', 'null' => true],
        'ai_provider_api_url' => ['name' => 'API URL', 'domain' => 'url', 'null' => true],
        'ai_provider_api_model' => ['name' => 'Model (API)', 'domain' => 'model', 'null' => true],
        'ai_provider_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'ai_providers_pk' => ['type' => 'pk', 'columns' => ['ai_provider_tenant_id', 'ai_provider_code']],
    ];
    public $indexes = [
        'ai_providers_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['ai_provider_code', 'ai_provider_name']]
    ];
    public $history = false;
    public $audit = [];
    public $options_map = [
        'ai_provider_name' => 'name',
        'ai_provider_inactive' => 'inactive',
        'ai_provider_icon' => 'icon_class',
    ];
    public $options_active = [
        'ai_provider_inactive' => 0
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
