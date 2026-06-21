<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Classes\Model;

use Numbers\AI\SDK\Model\Models;

class BaseModel
{
    /**
     * Model settings
     *
     * @var array
     */
    protected array $model_settings = [];

    /**
     * Construct
     *
     * @param string $provider_code
     * @param array $options
     */
    public function __construct(string $model_code, array $options = [])
    {
        $settings = self::loadFromDb($model_code);
        $this->model_settings = array_merge_hard($settings, $options);
    }

    /**
     * Get settings
     *
     * @return array
     */
    public function getSettings(): array
    {
        return $this->model_settings;
    }

    /**
     * From (Static)
     *
     * @param string $provider_code
     * @param array $options
     * @return object
     */
    public static function fromStatic(string $model_code, array $options = []): BaseModel
    {
        return new BaseModel($model_code, $options);
    }

    /**
     * Load from Db
     *
     * @param string $model_code
     * @throws \Exception
     * @return array
     */
    protected static function loadFromDb(string $model_code): array
    {
        $model = Models::getSingleStatic([
            'where' => [
                'ai_model_tenant_id' => \Tenant::id(),
                'ai_model_code' => $model_code,
            ]
        ]);
        return $model;
    }
}
