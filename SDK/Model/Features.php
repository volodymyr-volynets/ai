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

class Features extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'AI';
    public $title = 'A/I Features';
    public $name = 'ai_features';
    public $pk = ['ai_feature_tenant_id', 'ai_feature_code'];
    public $tenant = true;
    public $orderby = [];
    public $limit;
    public $column_prefix = 'ai_feature_';
    public $columns = [
        'ai_feature_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ai_feature_code' => ['name' => 'Code', 'domain' => 'code255'],
        'ai_feature_name' => ['name' => 'Name', 'domain' => 'name'],
        'ai_feature_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'ai_features_pk' => ['type' => 'pk', 'columns' => ['ai_feature_tenant_id', 'ai_feature_code']],
    ];
    public $indexes = [
        'ai_features_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['ai_feature_code', 'ai_feature_name']]
    ];
    public $history = false;
    public $audit = [];
    public $options_map = [
        'ai_feature_name' => 'name',
        'ai_feature_code' => 'name',
        //'ai_feature_name*' => 'avatar_ai_small',
        'ai_feature_inactive' => 'inactive',
    ];
    public $options_active = [
        'ai_feature_inactive' => 0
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
