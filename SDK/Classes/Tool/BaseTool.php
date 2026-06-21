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

abstract class BaseTool implements ToolInterface
{
    protected string $name = '';
    abstract public function run(array $input): array;
    abstract public function description(): string;
    abstract public function schema(): array;
}
