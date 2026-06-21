<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Classes\Schema;

use Object\Data;

class Types extends Data
{
    public $module_code = 'NO';
    public $title = 'N/O Data PHP Types';
    public $column_key = 'code';
    public $column_prefix = null; // you must not change it !!!
    public $columns = [
        'code' => ['name' => 'Type', 'type' => 'varchar', 'length' => 30],
        'name' => ['name' => 'Name', 'type' => 'text'],
        'schema_type' => ['name' => 'Schema Type', 'type' => 'varchar', 'length' => 30],
    ];
    public $data = [
        'integer' => ['name' => 'Integer', 'schema_type' => 'integer'],
        'float' => ['name' => 'Float', 'schema_type' => 'number'],
        'bcnumeric' => ['name' => 'BC Numeric', 'schema_type' => 'number'],
        'string' => ['name' => 'String', 'schema_type' => 'string'],
        'array' => ['name' => 'Array', 'schema_type' => 'array'],
        'mixed' => ['name' => 'Mixed', 'schema_type' => 'object'],
        'boolean' => ['name' => 'Boolean', 'schema_type' => 'boolean'],
        'null' => ['name' => 'Null', 'schema_type' => 'null'],
    ];
}
