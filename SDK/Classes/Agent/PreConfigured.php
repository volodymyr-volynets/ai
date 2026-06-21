<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Classes\Agent;

use Numbers\AI\SDK\Model\Collection\Agents;
use Numbers\AI\SDK\Classes\Tool\ToolGetter;

class PreConfigured extends BaseAgent
{
    /**
     * Agent Code
     *
     * @var string
     */
    protected string $agent_code;

    /**
     * Constructor
     *
     * @param string $agent_code
     * @param array $options
     */
    public function __construct(string $agent_code, array $options = [])
    {
        // load configuration from database
        $db_settings = $this->loadFromDb($agent_code);
        // merge and overrides
        $options = array_merge_hard($db_settings, $options);
        // construct the agent
        parent::__construct($options);
    }

    /**
     * Load from db
     *
     * @param string $agent_code
     * @return never
     */
    protected function loadFromDb(string $agent_code): array
    {
        $agent = Agents::getStatic([
            'where' => [
                'ai_agent_tenant_id' => \Tenant::id(),
                'ai_agent_code' => $agent_code,
            ]
        ]);
        if (empty($agent['data'])) {
            throw new \Exception('A/I Agent not found!');
        }
        $agent = current($agent['data']);
        return [
            'agent_code' => $agent_code,
            'provider_code' => $agent['ai_agent_ai_provider_code'],
            'model_code' => $agent['ai_agent_ai_model_code'],
            'instructions' => trim($agent['ai_agent_instructions'] . "\n" . $agent['ai_agent_output_instruction']),
            'tools' => ToolGetter::getDefinitions($agent_code, true),
            'tool_descriptions' => ToolGetter::getToolDescriptionByName($agent_code),
        ];
    }

    /**
     * From (Static)
     *
     * @param string $agent_code
     * @param array $options
     * @return PreConfigured
     */
    public static function fromStatic(string $agent_code, array $options = []): PreConfigured
    {
        return new PreConfigured($agent_code, $options);
    }
}
