<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\DataSource;

use Object\DataSource;
use Numbers\AI\SDK\Model\Tool\Groups;
use Numbers\AI\SDK\Model\Tools;

class FormTools extends DataSource
{
    public $db_link;
    public $db_link_flag;
    public $pk = ['ai_tool_code'];
    public $columns;
    public $orderby;
    public $limit;
    public $single_row = false;
    public $single_value;
    public $options_map = [
        'ai_tool_name' => 'name',
        'ai_tool_inactive' => 'inactive',
    ];
    public $options_active = [
        'ai_tool_inactive' => 0,
    ];
    public $column_prefix;

    public $cache = true;
    public $cache_tags = [];
    public $cache_memory = true;

    public $primary_model = '\Numbers\AI\SDK\Model\Tools';
    public $parameters = [];

    public function query($parameters, $options = [])
    {
        // columns
        $this->query->columns([
            'ai_tool_code' => 'a.ai_tool_code',
            'ai_tool_name' => 'a.ai_tool_name',
            'ai_tool_tool_name' => 'a.ai_tool_tool_name',
            'ai_tool_tool_model' => 'a.ai_tool_tool_model',
            'ai_tool_is_rag' => 'a.ai_tool_is_rag',
            'ai_tool_is_form' => 'a.ai_tool_is_form',
            'ai_tool_form_settings_json' => 'a.ai_tool_form_settings_json',
            'ai_tool_inactive' => 'a.ai_tool_inactive',
        ]);
        $this->query->where('AND', ['a.ai_tool_is_form', '=', 1]);
        $this->query->where('AND', ['a.ai_tool_inactive', '=', 0]);
    }
}
