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

class Agents extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'AI';
    public $title = 'A/I Agents';
    public $name = 'ai_agents';
    public $pk = ['ai_agent_tenant_id', 'ai_agent_code'];
    public $tenant = true;
    public $orderby = [
        'ai_agent_name' => SORT_ASC,
    ];
    public $limit;
    public $column_prefix = 'ai_agent_';
    public $columns = [
        'ai_agent_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ai_agent_code' => ['name' => 'Code', 'domain' => 'code255'],
        'ai_agent_name' => ['name' => 'Name', 'domain' => 'name'],
        'ai_agent_instructions' => ['name' => 'Prompt Instructions', 'domain' => 'agent_instructions', 'null' => true],
        'ai_agent_output_instruction' => ['name' => 'Output Instruction', 'domain' => 'agent_instructions', 'null' => true],
        // provider, model, user
        'ai_agent_ai_provider_code' => ['name' => 'Provider Code', 'domain' => 'code255', 'null' => true],
        'ai_agent_ai_model_code' => ['name' => 'Code', 'domain' => 'code255', 'null' => true],
        'ai_agent_assistant_um_user_code' => ['name' => 'U/M User Code (Assistant)', 'domain' => 'group_code', 'null' => true],
        'ai_agent_assistant_mention' => ['name' => 'Mention', 'domain' => 'mention', 'null' => true],
        // other
        'ai_agent_weight' => ['name' => 'Weight', 'domain' => 'weight', 'default' => 0],
        'ai_agent_default' => ['name' => 'Default', 'type' => 'boolean'],
        'ai_agent_text' => ['name' => 'Text', 'type' => 'boolean'],
        'ai_agent_embedding' => ['name' => 'Embeddings', 'type' => 'boolean'],
        'ai_agent_image' => ['name' => 'Image', 'type' => 'boolean'],
        'ai_agent_sound' => ['name' => 'Sound', 'type' => 'boolean'],
        'ai_agent_transcript' => ['name' => 'Transcript', 'type' => 'boolean'],
        'ai_agent_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'ai_agents_pk' => ['type' => 'pk', 'columns' => ['ai_agent_tenant_id', 'ai_agent_code']],
        'ai_agent_ai_provider_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_agent_tenant_id', 'ai_agent_ai_provider_code'],
            'foreign_model' => '\Numbers\AI\SDK\Model\Providers',
            'foreign_columns' => ['ai_provider_tenant_id', 'ai_provider_code']
        ],
        'ai_agent_ai_model_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_agent_tenant_id', 'ai_agent_ai_model_code'],
            'foreign_model' => '\Numbers\AI\SDK\Model\Models',
            'foreign_columns' => ['ai_model_tenant_id', 'ai_model_code']
        ],
    ];
    public $indexes = [
        'ai_agents_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['ai_agent_code', 'ai_agent_name']]
    ];
    public $history = false;
    public $audit = [];
    public $options_map = [
        'ai_agent_name' => 'name',
        'ai_agent_name*' => 'avatar_ai_small',
        'ai_agent_default' => 'primary',
        'ai_agent_inactive' => 'inactive',
    ];
    public $options_active = [
        'ai_agent_inactive' => 0
    ];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $cache = true;
    public $cache_tags = [];
    public $cache_memory = false;

    public $batches = [
        'map' => [
            'ai_agent_tenant_id' => 'tm_batchrecord_tenant_id',
            'ai_agent_code' => 'tm_batchrecord_field_value_code'
        ],
        'where' => [
            'tm_batchrecord_sm_model_code' => '\Numbers\AI\SDK\Model\Agents',
            'tm_batchrecord_field_code' => 'ai_agent_code',
        ],
        'edit' => [
            'batch_value' => 'tm_batchrecord_field_value_code',
            'batch_name' => 'A/I Agent Code',
            //'edit_endpoint' => '/Numbers/Users/Chats/Controller/ChatPageStandalone/_Chat',
            'edit_key' => 'ai_agent_code',
            //'list_endpoint' => '/Numbers/Users/Chats/Controller/ChatPageStandalone/_Chat',
            'list_key' => ['ai_agent_code'],
        ],
    ];

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];
}
