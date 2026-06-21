<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Model\ResponseFormat;

use Object\Table;

class Groups extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'AI';
    public $title = 'A/I Response Format Groups';
    public $name = 'ai_response_format_groups';
    public $pk = ['ai_respfrmgrp_tenant_id', 'ai_respfrmgrp_ai_respform_code', 'ai_respfrmgrp_ai_group_code'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'ai_respfrmgrp_';
    public $columns = [
        'ai_respfrmgrp_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ai_respfrmgrp_ai_respform_code' => ['name' => 'Code', 'domain' => 'code255'],
        'ai_respfrmgrp_ai_group_code' => ['name' => 'Group Code', 'domain' => 'code255'],
        'ai_respfrmgrp_inactive' => ['name' => 'Inactive', 'type' => 'boolean'],
    ];
    public $constraints = [
        'ai_response_format_groups_pk' => ['type' => 'pk', 'columns' => ['ai_respfrmgrp_tenant_id', 'ai_respfrmgrp_ai_respform_code', 'ai_respfrmgrp_ai_group_code']],
        'ai_respfrmgrp_ai_respform_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_respfrmgrp_tenant_id', 'ai_respfrmgrp_ai_respform_code'],
            'foreign_model' => '\Numbers\AI\SDK\Model\ResponseFormats',
            'foreign_columns' => ['ai_respform_tenant_id', 'ai_respform_code']
        ],
        'ai_respfrmgrp_ai_group_code_fk' => [
            'type' => 'fk',
            'columns' => ['ai_respfrmgrp_tenant_id', 'ai_respfrmgrp_ai_group_code'],
            'foreign_model' => '\Numbers\AI\SDK\Model\Groups',
            'foreign_columns' => ['ai_group_tenant_id', 'ai_group_code']
        ]
    ];
    public $history = false;
    public $audit = false;
    public $options_map = [];
    public $options_active = [];
    public $engine = [
        'MySQLi' => 'InnoDB'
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
