<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Model\Provider;

use Object\Table;

class Features extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'AI';
    public $title = 'A/I Provider Features';
    public $name = 'ai_provider_features';
    public $pk = ['ai_provfeatu_tenant_id', 'ai_provfeatu_ai_provider_code', 'ai_provfeatu_ai_feature_code'];
    public $tenant = true;
    public $orderby = [
        'ai_provfeatu_inserted_timestamp' => SORT_DESC,
    ];
    public $limit;
    public $column_prefix = 'ai_provfeatu_';
    public $columns = [
        'ai_provfeatu_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ai_provfeatu_ai_provider_code' => ['name' => 'Provider Code', 'domain' => 'code255'],
        'ai_provfeatu_ai_feature_code' => ['name' => 'Feature Code', 'domain' => 'code255'],
        'ai_provfeatu_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'ai_provider_features_pk' => ['type' => 'pk', 'columns' => ['ai_provfeatu_tenant_id', 'ai_provfeatu_ai_provider_code', 'ai_provfeatu_ai_feature_code']],
        'ai_provfeatu_ai_provider_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_provfeatu_tenant_id', 'ai_provfeatu_ai_provider_code'],
            'foreign_model' => '\Numbers\AI\SDK\Model\Providers',
            'foreign_columns' => ['ai_provider_tenant_id', 'ai_provider_code']
        ],
        'ai_provfeatu_ai_feature_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_provfeatu_tenant_id', 'ai_provfeatu_ai_feature_code'],
            'foreign_model' => '\Numbers\AI\SDK\Model\Features',
            'foreign_columns' => ['ai_feature_tenant_id', 'ai_feature_code']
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
