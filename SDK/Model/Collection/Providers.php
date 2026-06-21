<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Model\Collection;

use Object\Collection;

class Providers extends Collection
{
    public $data = [
        'name' => 'AI Providers',
        'model' => '\Numbers\AI\SDK\Model\Providers',
        'details' => [
            '\Numbers\AI\SDK\Model\Provider\Features' => [
                'name' => 'AI Provider Features',
                'pk' => ['ai_provfeatu_tenant_id', 'ai_provfeatu_ai_provider_code', 'ai_provfeatu_ai_feature_code'],
                'type' => '1M',
                'map' => ['ai_provider_tenant_id' => 'ai_provfeatu_tenant_id', 'ai_provider_code' => 'ai_provfeatu_ai_provider_code'],
            ],
        ]
    ];
}
