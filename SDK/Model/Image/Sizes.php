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

class Sizes extends Data
{
    public $module_code = 'AI';
    public $title = 'A/I Image Sizes';
    public $column_key = 'ai_imgsize_code';
    public $column_prefix = 'ai_imgsize_';
    public $orderby = [
        'ai_imgsize_order' => SORT_ASC
    ];
    public $columns = [
        'ai_imgsize_code' => ['name' => 'Code', 'domain' => 'lgroup_code'],
        'ai_imgsize_name' => ['name' => 'Name', 'type' => 'text'],
        'ai_imgsize_order' => ['name' => 'Order', 'domain' => 'order'],
        'ai_imgsize_default' => ['name' => 'Default', 'type' => 'boolean'],
    ];
    public $options_map = [
        'ai_imgsize_name' => 'name',
        'ai_imgsize_default' => 'primary',
    ];
    public $data = [
        '1024x1536' => ['ai_imgsize_name' => 'Portrait', 'ai_imgsize_order' => 1000, 'ai_imgsize_default' => 1],
        '1536x1024' => ['ai_imgsize_name' => 'Landscape', 'ai_imgsize_order' => 2000, 'ai_imgsize_default' => 0],
        '1024x1024' => ['ai_imgsize_name' => 'Square', 'ai_imgsize_order' => 3000, 'ai_imgsize_default' => 0],
        'auto' => ['ai_imgsize_name' => 'Auto', 'ai_imgsize_order' => 4000, 'ai_imgsize_default' => 0],
    ];
}
