<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Classes\Provider;

use Helper\HTTPRequest;
use Numbers\AI\SDK\Helper\Markdown;

class Tavily
{
    /**
     * Need markdown conversion
     *
     * @var bool
     */
    public $need_markdown_conversion = true;

    /**
     * Provider settings
     *
     * @var array
     */
    protected array $provider_settings = [];

    /**
     * Construct
     *
     * @param string $provider_code
     * @param array $options
     */
    public function __construct(string $provider_code, array $options = [])
    {
        if (empty($options['skip_provider_db_loading'])) {
            $settings = BaseProvider::loadFromDb($provider_code);
        } else {
            $settings = [];
        }
        $this->provider_settings = array_merge_hard($settings, $options);
    }

    /**
     * Search
     *
     * @param array $options
     * @param callable|null $publish
     * @return array
     */
    public function search(array $options = [], ?callable $publish = null): array
    {
        $result = [
            'success' => false,
            'error' => [],
            'content' => [],
        ];
        // api
        $api = HTTPRequest::createStatic()
            ->url($this->provider_settings['ai_provider_api_url'] . '/search')
            ->header('Authorization', 'Bearer ' . $this->provider_settings['ai_provider_api_key'])
            ->header('Content-Type', 'application/json')
            ->accept('application/json')
            ->acceptable(HTTPRequest::Status200OK)
            ->body([
                'query' => $options['query'],
                'max_results' => $options['maximum_records'] ?? 5,
            ], 'JSON')
            ->post()
            ->jsonDecode(true)
            ->result();
        if ($api['success']) {
            $result['success'] = true;
            $result['content'] = $api['data']['results'] ?? [];
            foreach ($result['content'] as $k => $v) {
                unset($result['content'][$k]['raw_content']);
            }
        } else {
            print_r2($api);
            if (isset($api['data']['detail']['error'])) {
                $result['error'][] = $api['data']['detail']['error'];
            } else {
                $result['error'] = $api['error'] ?? ['Unknown error'];
            }
        }
        return $result;
    }
}
