<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Model\Image;

use Object\Data;

class Quality extends Data
{
    public $module_code = 'AI';
    public $title = 'A/I Image Quality';
    public $column_key = 'ai_imgquality_code';
    public $column_prefix = 'ai_imgquality_';
    public $orderby = [
        'ai_imgquality_order' => SORT_ASC
    ];
    public $columns = [
        'ai_imgquality_code' => ['name' => 'Code', 'domain' => 'lgroup_code'],
        'ai_imgquality_name' => ['name' => 'Name', 'type' => 'text'],
        'ai_imgquality_order' => ['name' => 'Order', 'domain' => 'order'],
        'ai_imgquality_default' => ['name' => 'Default', 'type' => 'boolean'],
    ];
    public $options_map = [
        'ai_imgquality_name' => 'name',
        'ai_imgquality_default' => 'primary',
    ];
    public $data = [
        'high' => ['ai_imgquality_name' => 'High', 'ai_imgquality_order' => 1000, 'ai_imgquality_default' => 1],
        'standard' => ['ai_imgquality_name' => 'Standard', 'ai_imgquality_order' => 2000, 'ai_imgquality_default' => 0],
    ];
}
