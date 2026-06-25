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

class Localizations
{
    public const DIRECTIVES = ['loc', 'i18n'];
    public const OPERATORS = [];

    /**
     * Loc (static)
     *
     * @param array|string $key
     * @param mixed $text
     * @param mixed $options
     * @return string
     */
    public static function loc(array|string $key, mixed $text, array $options = []): string
    {
        return loc($key, $text, $options);
    }

    /**
     * I18n (static)
     *
     * @param mixed $i18n
     * @param mixed $text
     * @param array $options
     * @return string
     */
    public static function i18n(?int $i18n, mixed $text, array $options = []): string
    {
        return i18n($i18n, $text, $options);
    }
}
