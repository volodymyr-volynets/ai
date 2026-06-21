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

class AgentTools extends DataSource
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

    public $primary_model = '\Numbers\AI\SDK\Model\Agent\Tools';
    public $parameters = [
        'ai_agent_code' => ['name' => 'Code', 'domain' => 'code255', 'required' => true],
    ];

    public function query($parameters, $options = [])
    {
        // columns
        $this->query->columns([
            'ai_tool_code' => 'a.ai_agnttool_ai_tool_code',
            'ai_tool_name' => 'a2.ai_tool_name',
            'ai_tool_tool_name' => 'a2.ai_tool_tool_name',
            'ai_tool_tool_model' => 'a2.ai_tool_tool_model',
            'ai_tool_is_rag' => 'a2.ai_tool_is_rag',
            'ai_tool_is_form' => 'a2.ai_tool_is_form',
            'ai_tool_form_settings_json' => 'a2.ai_tool_form_settings_json',
            'ai_tool_inactive' => 'a2.ai_tool_inactive',
        ]);
        // join
        $this->query->join('INNER', new Tools(), 'a2', 'ON', [
            ['AND', ['a.ai_agnttool_ai_tool_code', '=', 'a2.ai_tool_code', true], false],
        ]);
        // union
        $this->query->union('UNION ALL', function (& $query2) use ($parameters) {
            $query2 = Groups::queryBuilderStatic(['alias' => 'b'])->select();
            // columns
            $query2->columns([
                'ai_tool_code' => 'b.ai_tolgrp_ai_tool_code',
                'ai_tool_name' => 'b3.ai_tool_name',
                'ai_tool_tool_name' => 'b3.ai_tool_tool_name',
                'ai_tool_tool_model' => 'b3.ai_tool_tool_model',
                'ai_tool_is_rag' => 'b3.ai_tool_is_rag',
                'ai_tool_is_form' => 'b3.ai_tool_is_form',
                'ai_tool_form_settings_json' => 'b3.ai_tool_form_settings_json',
                'ai_tool_inactive' => 'b3.ai_tool_inactive',
            ]);
            // join
            $query2->join('INNER', new Tools(), 'b3', 'ON', [
                ['AND', ['b.ai_tolgrp_ai_tool_code', '=', 'b3.ai_tool_code', true], false],
            ]);
            // where
            $query2->where('AND', function (& $query) use ($parameters) {
                $query = \Numbers\AI\SDK\Model\Agent\Groups::queryBuilderStatic(['alias' => 'b2'])->select();
                $query->columns(1);
                $query->where('AND', ['b2.ai_agntgrp_ai_agent_code', '=', $parameters['ai_agent_code']]);
                $query->where('AND', ['b2.ai_agntgrp_ai_group_code', '=', 'b.ai_tolgrp_ai_group_code', true]);
                $query->where('AND', ['b2.ai_agntgrp_import_tools', '=', 1]);
                $query->where('AND', ['b2.ai_agntgrp_inactive', '=', 0]);
            }, 'EXISTS');
        });
        $this->query->where('AND', ['a.ai_agnttool_ai_agent_code', '=', $parameters['ai_agent_code']]);
        $this->query->where('AND', ['a.ai_agnttool_inactive', '=', 0]);
    }
}
