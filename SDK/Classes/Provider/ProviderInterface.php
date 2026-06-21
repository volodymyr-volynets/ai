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

interface ProviderInterface
{
    public function prompt(array $options = [], ?callable $publish = null): array;
    public function embeddings(array $options = []): array;
    public function file(array $options = [], ?callable $publish = null): array;
    public function isFileBase64(string $mime): bool;
    public function image(array $options = [], ?callable $publish = null): array;
    public function sound(array $options = [], ?callable $publish = null): array;
    public function transcript(array $options = [], ?callable $publish = null): array;
}
