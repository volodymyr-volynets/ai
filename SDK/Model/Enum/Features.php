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

enum Features: string
{
    use EnumTrait;

    #[Object_Enum_LocAttribute('NF.Form.Text', 'Text')]
    case Text = 'TEXT';

    #[Object_Enum_LocAttribute('NF.Form.Images', 'Images')]
    case Images = 'IMAGES';

    #[Object_Enum_LocAttribute('NF.Form.TTS', 'Text To Speech')]
    case TTS = 'TTS';

    #[Object_Enum_LocAttribute('NF.Form.STT', 'Speech To Text')]
    case STT = 'STT';
}
