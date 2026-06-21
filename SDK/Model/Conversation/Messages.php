<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Model\Conversation;

use Object\Table;

class Messages extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'AI';
    public $title = 'A/I Conversation Messages';
    public $name = 'ai_conversation_messages';
    public $pk = ['ai_convmessage_tenant_id', 'ai_convmessage_code'];
    public $tenant = true;
    public $orderby = [
        'ai_convmessage_inserted_timestamp' => SORT_ASC,
    ];
    public $limit;
    public $column_prefix = 'ai_convmessage_';
    public $columns = [
        'ai_convmessage_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ai_convmessage_code' => ['name' => 'Message Code', 'domain' => 'code'],
        'ai_convmessage_ai_conversation_code' => ['name' => 'Conversation Code', 'domain' => 'code'],
        // user
        'ai_convmessage_um_user_id' => ['name' => 'U/M User #', 'domain' => 'user_id', 'null' => true],
        'ai_convmessage_um_user_name' => ['name' => 'U/M User Name', 'domain' => 'name', 'null' => true],
        // provider, model, agent and role
        'ai_convmessage_ai_provider_code' => ['name' => 'Provider Code', 'domain' => 'code255', 'null' => true],
        'ai_convmessage_ai_model_code' => ['name' => 'Model Code', 'domain' => 'code255', 'null' => true],
        'ai_convmessage_role_code' => ['name' => 'Role Code', 'domain' => 'lgroup_code', 'null' => true],
        'ai_convmessage_ai_agent_code' => ['name' => 'Agent Code', 'domain' => 'code255', 'null' => true],
        // content
        'ai_convmessage_content' => ['name' => 'Content', 'domain' => 'content', 'null' => true],
        'ai_convmessage_usage_json' => ['name' => 'Usage (JSON)', 'domain' => 'usage_json', 'null' => true],
        'ai_convmessage_metadata_json' => ['name' => 'Meta (JSON)', 'domain' => 'metadata_json', 'null' => true],
        'ai_convmessage_is_file' => ['name' => 'Is File', 'type' => 'boolean'],
        'ai_convmessage_is_image' => ['name' => 'Is Image', 'type' => 'boolean'],
        // tool calls
        'ai_convmessage_ai_tool_tool_name' => ['name' => 'Name (Tool)', 'domain' => 'code', 'null' => true],
        'ai_convmessage_tool_calls_json' => ['name' => 'Tool Calls (JSON)', 'domain' => 'tool_calls_json', 'null' => true],
        'ai_convmessage_tool_results_json' => ['name' => 'Tool Results (JSON)', 'domain' => 'tool_calls_json', 'null' => true],
        // last provider response id
        'ai_convmessage_provider_response_id' => ['name' => 'Provider Response #', 'domain' => 'code', 'null' => true],
        // other
        'ai_convmessage_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'ai_conversation_messages_pk' => ['type' => 'pk', 'columns' => ['ai_convmessage_tenant_id', 'ai_convmessage_code']],
        'ai_convmessage_ai_conversation_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_convmessage_tenant_id', 'ai_convmessage_ai_conversation_code'],
            'foreign_model' => '\Numbers\AI\SDK\Model\Conversations',
            'foreign_columns' => ['ai_conversation_tenant_id', 'ai_conversation_code']
        ],
        'ai_convmessage_um_user_id_fk' => [
            'type' => 'fk',
            'columns' => ['ai_convmessage_tenant_id', 'ai_convmessage_um_user_id'],
            'foreign_model' => '\Numbers\Users\Users\Model\Users',
            'foreign_columns' => ['um_user_tenant_id', 'um_user_id']
        ],
        'ai_convmessage_ai_provider_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_convmessage_tenant_id', 'ai_convmessage_ai_provider_code'],
            'foreign_model' => '\Numbers\AI\SDK\Model\Providers',
            'foreign_columns' => ['ai_provider_tenant_id', 'ai_provider_code']
        ],
        'ai_convmessage_ai_model_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_convmessage_tenant_id', 'ai_convmessage_ai_model_code'],
            'foreign_model' => '\Numbers\AI\SDK\Model\Models',
            'foreign_columns' => ['ai_model_tenant_id', 'ai_model_code']
        ],
        'ai_convmessage_ai_agent_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_convmessage_tenant_id', 'ai_convmessage_ai_agent_code'],
            'foreign_model' => '\Numbers\AI\SDK\Model\Agents',
            'foreign_columns' => ['ai_agent_tenant_id', 'ai_agent_code']
        ]
    ];
    public $indexes = [
        //'ai_convmessage_messages_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['ai_convmessage_content', 'ai_convmessage_um_user_name']]
    ];
    public $history = false;
    public $audit = [];
    public $options_map = [
        'ai_convmessage_name' => 'name',
        'ai_convmessage_inactive' => 'inactive',
    ];
    public $options_active = [
        'ai_convmessage_inactive' => 0
    ];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $documents = [
        'map' => [
            'ai_convmessage_tenant_id' => 'wg_document_tenant_id',
            'ai_convmessage_code' => 'wg_document_ai_convmessage_code'
        ]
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
