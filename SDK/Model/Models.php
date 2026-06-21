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

class Models extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'AI';
    public $title = 'A/I Models';
    public $name = 'ai_models';
    public $pk = ['ai_model_tenant_id', 'ai_model_code'];
    public $tenant = true;
    public $orderby = [
        'ai_model_weight' => SORT_DESC,
    ];
    public $limit;
    public $column_prefix = 'ai_model_';
    public $columns = [
        'ai_model_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ai_model_code' => ['name' => 'Code', 'domain' => 'code255'],
        'ai_model_ai_provider_code' => ['name' => 'Provider Code', 'domain' => 'code255'],
        'ai_model_name' => ['name' => 'Name', 'domain' => 'name'],
        'ai_model_provider_name' => ['name' => 'Provider Name', 'domain' => 'code'],
        'ai_model_provider_version' => ['name' => 'Provider Version', 'domain' => 'version_code'],
        'ai_model_weight' => ['name' => 'Weight', 'domain' => 'weight'],
        'ai_model_default' => ['name' => 'Default', 'type' => 'boolean'],
        'ai_model_text' => ['name' => 'Text', 'type' => 'boolean'],
        'ai_model_embedding' => ['name' => 'Embedding', 'type' => 'boolean'],
        'ai_model_image' => ['name' => 'Image', 'type' => 'boolean'],
        'ai_model_sound' => ['name' => 'Sound', 'type' => 'boolean'],
        'ai_model_transcript' => ['name' => 'Transcript', 'type' => 'boolean'],
        'ai_model_deprecated' => ['name' => 'Deprecated', 'domain' => 'name', 'null' => true],
        'ai_model_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'ai_models_pk' => ['type' => 'pk', 'columns' => ['ai_model_tenant_id', 'ai_model_code']],
        'ai_model_ai_provider_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_model_tenant_id', 'ai_model_ai_provider_code'],
            'foreign_model' => '\Numbers\AI\SDK\Model\Providers',
            'foreign_columns' => ['ai_provider_tenant_id', 'ai_provider_code']
        ],
        'ai_model_provider_name_un' => ['type' => 'unique', 'columns' => ['ai_model_tenant_id', 'ai_model_ai_provider_code', 'ai_model_provider_name', 'ai_model_provider_version']],
    ];
    public $indexes = [
        'ai_models_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['ai_model_code', 'ai_model_name']]
    ];
    public $history = false;
    public $audit = [];
    public $options_map = [
        'ai_model_name' => 'name',
        'ai_model_name*' => 'avatar_ai_small',
        'ai_model_inactive' => 'inactive',
    ];
    public $options_active = [
        'ai_model_inactive' => 0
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
