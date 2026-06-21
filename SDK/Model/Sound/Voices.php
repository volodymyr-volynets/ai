<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Model\Sound;

use Object\Data;

class Voices extends Data
{
    public $module_code = 'AI';
    public $title = 'A/I Sound Voices';
    public $column_key = 'ai_soundvoice_code';
    public $column_prefix = 'ai_soundvoice_';
    public $orderby = [
        'ai_soundvoice_order' => SORT_ASC
    ];
    public $columns = [
        'ai_soundvoice_code' => ['name' => 'Code', 'domain' => 'lgroup_code'],
        'ai_soundvoice_name' => ['name' => 'Name', 'type' => 'text'],
        'ai_soundvoice_order' => ['name' => 'Order', 'domain' => 'order'],
        'ai_soundvoice_default' => ['name' => 'Default', 'type' => 'boolean'],
    ];
    public $options_map = [
        'ai_soundvoice_name' => 'name',
        'ai_soundvoice_default' => 'primary',
    ];
    public $data = [
        'alloy' => ['ai_soundvoice_name' => 'Neutral (default)', 'ai_soundvoice_order' => 1000, 'ai_soundvoice_default' => 1],
        'verse' => ['ai_soundvoice_name' => 'Female', 'ai_soundvoice_order' => 2000, 'ai_soundvoice_default' => 0],
        'aria' => ['ai_soundvoice_name' => 'Soft, female-like', 'ai_soundvoice_order' => 3000, 'ai_soundvoice_default' => 0],
        'baritone' => ['ai_soundvoice_name' => 'Deep, male-like', 'ai_soundvoice_order' => 4000, 'ai_soundvoice_default' => 0],
        'tenor' => ['ai_soundvoice_name' => 'Lighter male-like', 'ai_soundvoice_order' => 4000, 'ai_soundvoice_default' => 0],
    ];
}
