<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Model\Enum;

use Object\Traits\EnumTrait;
use Object_Enum_LocAttribute;

enum Providers: string
{
    use EnumTrait;

    #[Object_Enum_LocAttribute('NF.Form.OpenAI', 'OpenAI')]
    case OpenIA = 'OPEN_AI';
}
