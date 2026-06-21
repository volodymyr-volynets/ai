<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Classes\Tool;

use Numbers\AI\SDK\DataSource\AgentTools;
use Object\Data\Common;
use Numbers\AI\SDK\Classes\Schema\Types;
use Numbers\AI\SDK\Model\Tool\Groups;
use Numbers\AI\SDK\Model\Tools;

class ToolGetter
{
    /**
     * Get  definitions
     *
     * @param string $ai_agent_code
     * @param bool $process_models
     * @return array
     */
    public static function getDefinitions(string $ai_agent_code, bool $process_models = true): array
    {
        $result = AgentTools::getStatic([
            'where' => [
                'ai_agent_code' => $ai_agent_code,
            ]
        ]);
        if ($process_models) {
            // process models
            foreach ($result as $k => $v) {
                $model = \Factory::model($v['ai_tool_tool_model'], true);
                // empty placeholder
                $result[$k]['tool_function'] = [
                    'type' => 'function',
                    'name' => $model->name,
                    'description' => $model->description(),
                    'is_rag' => !empty($v['ai_tool_is_rag']),
                    'is_form' => !empty($v['ai_tool_is_form']),
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [],
                        'required' => [],
                    ],
                ];
                // types
                $types = Types::getStatic();
                // schema
                $schema = Common::processDomainsAndTypes($model->schema());
                if (empty($schema)) {
                    unset($result[$k]['tool_function']['parameters']);
                    continue;
                }
                $required = [];
                foreach ($schema as $k2 => $v2) {
                    $property = [
                        'title' => $v2['name'],
                        'type' => $types[$v2['php_type']]['schema_type'],
                    ];
                    if (isset($v2['description'])) {
                        $property['description'] = $v2['description'];
                    }
                    if (isset($v2['enum'])) {
                        $property['enum'] = $v2['enum'];
                    }
                    $result[$k]['tool_function']['parameters']['properties'][$k2] = $property;
                    // required
                    if (!empty($v2['required'])) {
                        $required[] = $k2;
                    }
                }
                $result[$k]['tool_function']['parameters']['required'] = $required;
            }
            return array_column($result, 'tool_function');
        } else {
            return $result;
        }
    }

    /**
     * Get tool description by name
     *
     * @param string $ai_agent_code
     * @return array
     */
    public static function getToolDescriptionByName(string $ai_agent_code): array
    {
        $result = AgentTools::getStatic([
            'where' => [
                'ai_agent_code' => $ai_agent_code,
            ]
        ]);
        pk(['ai_tool_tool_name'], $result);
        return $result;
    }
}
