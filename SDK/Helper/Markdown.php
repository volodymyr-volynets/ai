<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Helper;

use League\CommonMark\CommonMarkConverter;

class Markdown
{
    public static function convertMarkdownToHTML(string $markdown): string
    {
        // if html we return right a way
        if (is_html($markdown)) {
            return $markdown;
        }
        // strip double white spaces
        $markdown = str_replace(["\r\n", "\r"], "\n", $markdown);
        $markdown = preg_replace("/\n{2,}/", "\n", $markdown);
        // markdown converter
        $converter = new CommonMarkConverter([
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
            'renderer' => [
                'soft_break' => "\n",
            ],
        ]);
        return (string) $converter->convert($markdown);
    }
}
