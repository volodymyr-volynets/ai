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

use Numbers\AI\SDK\Model\Providers;

abstract class BaseProvider implements ProviderInterface
{
    /**
     * Need markdown conversion
     *
     * @var bool
     */
    protected $need_markdown_conversion = false;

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
            $settings = self::loadFromDb($provider_code);
        } else {
            $settings = [];
        }
        $this->provider_settings = array_merge_hard($settings, $options);
    }

    /**
     * Get settings
     *
     * @return array
     */
    public function getSettings(): array
    {
        return $this->provider_settings;
    }

    /**
     * Prompt
     *
     * @param array $options
     * @param callable|null $publish
     * @return array
     */
    abstract public function prompt(array $options = [], ?callable $publish = null): array;

    /**
     * Prompt
     *
     * @param array $options
     * @return array
     */
    abstract public function embeddings(array $options = []): array;

    /**
     * File
     *
     * @param array $options
     * @param callable|null $publish
     * @return array
     */
    abstract public function file(array $options = [], ?callable $publish = null): array;

    /**
     * Is file base64
     *
     * @param string $mime
     * @return bool
     */
    abstract public function isFileBase64(string $mime): bool;

    /**
     * Image
     *
     * @param array $options
     * @param mixed $publish
     * @return array
     */
    abstract public function image(array $options = [], ?callable $publish = null): array;

    /**
     * Sound
     *
     * @param array $options
     * @param mixed $publish
     * @return array
     */
    abstract public function sound(array $options = [], ?callable $publish = null): array;

    /**
     * Transcript
     *
     * @param array $options
     * @param mixed $publish
     * @return array
     */
    abstract public function transcript(array $options = [], ?callable $publish = null): array;

    /**
     * From (Static)
     *
     * @param string $provider_code
     * @param array $options
     * @return object
     */
    public static function fromStatic(string $provider_code, array $options = []): ProviderInterface
    {
        $options = array_merge_hard(self::loadFromDb($provider_code), $options);
        $options['skip_provider_db_loading'] = true;
        return \Factory::model($options['ai_provider_api_model'], true, [$provider_code, $options]);
    }

    /**
     * Load from Db
     *
     * @param string $provider_code
     * @param array $options
     * @throws \Exception
     * @return array
     */
    public static function loadFromDb(string $provider_code, array $options = []): array
    {
        $provider = Providers::getSingleStatic([
            'where' => [
                'ai_provider_tenant_id' => \Tenant::id(),
                'ai_provider_code' => $provider_code,
            ],
        ]);
        if (empty($provider)) {
            throw new \Exception('A/I Provider not found!');
        }
        // decrypt key
        $crypt = new \Crypt();
        $provider['ai_provider_api_key'] = $crypt->decrypt($provider['ai_provider_api_key']);
        return $provider;
    }
}
