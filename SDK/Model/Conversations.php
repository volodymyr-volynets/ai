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

class Conversations extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'AI';
    public $title = 'A/I Conversations';
    public $name = 'ai_conversations';
    public $pk = ['ai_conversation_tenant_id', 'ai_conversation_code'];
    public $tenant = true;
    public $orderby = [
        'ai_conversation_inserted_timestamp' => SORT_DESC,
    ];
    public $limit;
    public $column_prefix = 'ai_conversation_';
    public $columns = [
        'ai_conversation_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ai_conversation_code' => ['name' => 'Code', 'domain' => 'code'],
        'ai_conversation_name' => ['name' => 'Name', 'domain' => 'name'],
        'ai_conversation_instructions' => ['name' => 'Prompt Instructions', 'domain' => 'agent_instructions', 'null' => true],
        // provider, model, agent and role
        'ai_conversation_ai_provider_code' => ['name' => 'Provider Code', 'domain' => 'code255', 'null' => true],
        'ai_conversation_ai_model_code' => ['name' => 'Model Code', 'domain' => 'code255', 'null' => true],
        'ai_conversation_role_code' => ['name' => 'Role Code', 'domain' => 'lgroup_code', 'null' => true],
        'ai_conversation_ai_agent_code' => ['name' => 'Agent Code', 'domain' => 'code255', 'null' => true],
        // last provider response id
        'ai_conversation_provider_response_id' => ['name' => 'Provider Response #', 'domain' => 'code', 'null' => true],
        'ai_conversation_total_token_counter' => ['name' => 'Total Token Counter', 'domain' => 'bigcounter', 'default' => 0],
        // other
        'ai_conversation_um_user_id' => ['name' => 'U/M User #', 'domain' => 'user_id', 'null' => true],
        'ai_conversation_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'ai_conversations_pk' => ['type' => 'pk', 'columns' => ['ai_conversation_tenant_id', 'ai_conversation_code']],
        'ai_conversation_um_user_id_fk' => [
            'type' => 'fk',
            'columns' => ['ai_conversation_tenant_id', 'ai_conversation_um_user_id'],
            'foreign_model' => '\Numbers\Users\Users\Model\Users',
            'foreign_columns' => ['um_user_tenant_id', 'um_user_id']
        ],
        'ai_conversation_ai_provider_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_conversation_tenant_id', 'ai_conversation_ai_provider_code'],
            'foreign_model' => '\Numbers\AI\SDK\Model\Providers',
            'foreign_columns' => ['ai_provider_tenant_id', 'ai_provider_code']
        ],
        'ai_conversation_ai_model_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_conversation_tenant_id', 'ai_conversation_ai_model_code'],
            'foreign_model' => '\Numbers\AI\SDK\Model\Models',
            'foreign_columns' => ['ai_model_tenant_id', 'ai_model_code']
        ],
        'ai_conversation_ai_agent_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_conversation_tenant_id', 'ai_conversation_ai_agent_code'],
            'foreign_model' => '\Numbers\AI\SDK\Model\Agents',
            'foreign_columns' => ['ai_agent_tenant_id', 'ai_agent_code']
        ]
    ];
    public $indexes = [
        'ai_conversations_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['ai_conversation_code', 'ai_conversation_name']]
    ];
    public $history = false;
    public $audit = [];
    public $options_map = [
        'ai_conversation_name' => 'name',
        'ai_conversation_inactive' => 'inactive',
    ];
    public $options_active = [
        'ai_conversation_inactive' => 0
    ];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $who = [
        'inserted' => true,
        'updated' => true
    ];

    public $batches = [
        'map' => [
            'ai_conversation_tenant_id' => 'tm_batchrecord_tenant_id',
            'ai_conversation_code' => 'tm_batchrecord_field_value_code'
        ],
        'where' => [
            'tm_batchrecord_sm_model_code' => '\Numbers\AI\SDK\Model\Conversations',
            'tm_batchrecord_field_code' => 'ai_conversation_code',
        ],
        'edit' => [
            'batch_value' => 'tm_batchrecord_field_value_code',
            'batch_name' => 'A/I Conversation Code',
            //'edit_endpoint' => '/Numbers/Users/Chats/Controller/ChatPageStandalone/_Chat',
            'edit_key' => 'ai_conversation_code',
            //'list_endpoint' => '/Numbers/Users/Chats/Controller/ChatPageStandalone/_Chat',
            'list_key' => ['ai_conversation_code'],
        ],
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
