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

class Settings extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'AI';
    public $title = 'A/I Settings';
    public $name = 'ai_settings';
    public $pk = ['ai_setting_tenant_id', 'ai_setting_module_id'];
    public $tenant = true;
    public $module = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'ai_setting_';
    public $columns = [
        'ai_setting_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ai_setting_module_id' => ['name' => 'Module #', 'domain' => 'module_id'],
        // default agents
        'ai_setting_default_ai_agent_code' => ['name' => 'Default Text Agent Code', 'domain' => 'code255', 'null' => true],
        'ai_setting_image_ai_agent_code' => ['name' => 'Default Image Agent Code', 'domain' => 'code255', 'null' => true],
        'ai_setting_sound_ai_agent_code' => ['name' => 'Default Sound Agent Code', 'domain' => 'code255', 'null' => true],
        'ai_setting_transcript_ai_agent_code' => ['name' => 'Default Transcript Agent Code', 'domain' => 'code255', 'null' => true],
        'ai_setting_embedding_ai_agent_code' => ['name' => 'Default Embedding Agent Code', 'domain' => 'code255', 'null' => true],
        // file catalog
        'ai_setting_default_dt_catalog_code' => ['name' => 'Catalog Code', 'domain' => 'group_code', 'null' => true],
        // other
        'ai_setting_sequence' => ['name' => 'Sequence', 'type' => 'bigserial', 'null' => true],
        'ai_setting_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'ai_settings_pk' => ['type' => 'pk', 'columns' => ['ai_setting_tenant_id', 'ai_setting_module_id']],
        'ai_setting_module_id_fk' => [
            'type' => 'fk',
            'columns' => ['ai_setting_tenant_id', 'ai_setting_module_id'],
            'foreign_model' => '\Numbers\Tenants\Tenants\Model\Modules',
            'foreign_columns' => ['tm_module_tenant_id', 'tm_module_id']
        ],
        'ai_setting_default_ai_agent_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_setting_tenant_id', 'ai_setting_default_ai_agent_code'],
            'foreign_model' => '\Numbers\AI\SDK\Model\Agents',
            'foreign_columns' => ['ai_agent_tenant_id', 'ai_agent_code']
        ],
        'ai_setting_image_ai_agent_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_setting_tenant_id', 'ai_setting_image_ai_agent_code'],
            'foreign_model' => '\Numbers\AI\SDK\Model\Agents',
            'foreign_columns' => ['ai_agent_tenant_id', 'ai_agent_code']
        ],
        'ai_setting_sound_ai_agent_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_setting_tenant_id', 'ai_setting_sound_ai_agent_code'],
            'foreign_model' => '\Numbers\AI\SDK\Model\Agents',
            'foreign_columns' => ['ai_agent_tenant_id', 'ai_agent_code']
        ],
        'ai_setting_transcript_ai_agent_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_setting_tenant_id', 'ai_setting_transcript_ai_agent_code'],
            'foreign_model' => '\Numbers\AI\SDK\Model\Agents',
            'foreign_columns' => ['ai_agent_tenant_id', 'ai_agent_code']
        ],
        'ai_setting_embedding_ai_agent_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_setting_tenant_id', 'ai_setting_embedding_ai_agent_code'],
            'foreign_model' => '\Numbers\AI\SDK\Model\Agents',
            'foreign_columns' => ['ai_agent_tenant_id', 'ai_agent_code']
        ],
        'ai_setting_default_dt_catalog_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_setting_tenant_id', 'ai_setting_default_dt_catalog_code'],
            'foreign_model' => '\Numbers\Users\Documents\Base\Model\Catalogs',
            'foreign_columns' => ['dt_catalog_tenant_id', 'dt_catalog_code']
        ]
    ];
    public $indexes = [];
    public $optimistic_lock = true;
    public $history = false;
    public $audit = [
        'map' => [
            'ai_setting_tenant_id' => 'wg_audit_tenant_id',
            'ai_setting_module_id' => 'wg_audit_module_id'
        ]
    ];
    public $options_map = [];
    public $options_active = [];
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
