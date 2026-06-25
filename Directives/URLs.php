<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\Directives;

class URLs
{
    public const DIRECTIVES = ['urlencode', 'urldecode'];
    public const OPERATORS = [];

    /**
     * Url encode
     *
     * @param mixed $url
     * @return string
     */
    public static function urlencode(mixed $url): string
    {
        return urlencode($url);
    }

    /**
     * Url decode
     *
     * @param mixed $url
     * @return string
     */
    public static function urldecode(mixed $url): string
    {
        return urldecode($url);
    }
}
