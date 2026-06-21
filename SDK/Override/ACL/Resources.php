<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Override\ACL;

class Resources
{
    public $data = [
        'ai_sdk_form_tools' => [
            'primary' => [
                'datasource' => '\Numbers\AI\SDK\DataSource\FormTools',
            ]
        ],
    ];
}
