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

class ResponseFormats extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'AI';
    public $title = 'A/I Response Formats';
    public $name = 'ai_response_formats';
    public $pk = ['ai_respform_tenant_id', 'ai_respform_code'];
    public $tenant = true;
    public $orderby = [
        'ai_respform_name' => SORT_ASC,
    ];
    public $limit;
    public $column_prefix = 'ai_respform_';
    public $columns = [
        'ai_respform_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ai_respform_code' => ['name' => 'Code', 'domain' => 'code255'],
        'ai_respform_name' => ['name' => 'Name', 'domain' => 'name'],
        'ai_respform_description' => ['name' => 'Description', 'domain' => 'description'],
        'ai_respform_format_model' => ['name' => 'Model (Format)', 'domain' => 'model'],
        'ai_respform_format_name' => ['name' => 'Name (Format)', 'domain' => 'code'],
        'ai_respform_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'ai_response_formats_pk' => ['type' => 'pk', 'columns' => ['ai_respform_tenant_id', 'ai_respform_code']],
        'ai_respform_format_name_um' => ['type' => 'unique', 'columns' => ['ai_respform_tenant_id', 'ai_respform_format_name']],
    ];
    public $indexes = [
        'ai_response_formats_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['ai_respform_code', 'ai_respform_name', 'ai_respform_description']]
    ];
    public $history = false;
    public $audit = [];
    public $options_map = [
        'ai_respform_name' => 'name',
        'ai_respform_name*' => 'avatar_ai_small',
        'ai_respform_inactive' => 'inactive',
    ];
    public $options_active = [
        'ai_respform_inactive' => 0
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
