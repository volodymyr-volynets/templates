<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\Forms\Helper;

use Numbers\Backend\Db\Common\Model\Shareable\Fields;
use Numbers\Templates\HTML\Base as TemplateBase;

class Parameters
{
    /**
     * @var array
     */
    protected static array $cached_parameters = [];

    /**
     * Regexp for parameters
     */
    public const REGEXP = '/<% (.*?) %>/';

    /**
     * Get parameter list
     *
     * @param string|null $content
     * @return array
     */
    public static function getParameterList(string|null $content): array
    {
        if (!$content) {
            return [];
        }
        $matches = [];
        if (preg_match_all(self::REGEXP, $content, $matches, PREG_PATTERN_ORDER)) {
            return $matches[1] ?? [];
        }
        return [];
    }

    /**
     * Process specified parameters
     *
     * @param string $content
     * @param array $parameters
     * @param array $test_data
     * @return string
     */
    public static function processSpecifiedParameters(string $content, array|string|null $parameters, array $test_data): string
    {
        if (empty($parameters) || empty($test_data)) {
            return $content;
        }
        // process parameters
        $parameters = self::preloadParameters($parameters);
        // replace
        foreach ($parameters as $k => $v) {
            $key = self::$cached_parameters[$v]['sm_sharefield_sql_name'];
            // this can be set to empty string
            if (!empty(self::$cached_parameters[$v]['sm_sharefield_global_get_model_code'])) {
                $value = \Factory::callMethod(self::$cached_parameters[$v]['sm_sharefield_global_get_model_code']);
            } else {
                $value = array_key_get($test_data, $key);
            }
            if (strpos($content, '<% ' . $k . ' %>') !== false) {
                $content = str_replace('<% ' . $k . ' %>', $value . '', $content);
            }
            if (strpos($content, '&lt;% ' . $k . ' %&gt;') !== false) {
                $content = str_replace('&lt;% ' . $k . ' %&gt;', $value . '', $content);
            }
            // below is for WhatsApp, HTML
            if (strpos($content, '{{' . $k . '}}') !== false) {
                $content = str_replace('{{' . $k . '}}', $value . '', $content);
            }
        }
        return $content;
    }

    /**
     * Process specified parameter values
     *
     * @param array|string|null $parameters
     * @param array $test_data
     * @return array
     */
    public static function processSpecifiedParameterValues(array|string|null $parameters, array $test_data): array
    {
        $result = [];
        if (empty($parameters) || empty($test_data)) {
            return $result;
        }
        // process parameters
        $parameters = self::preloadParameters($parameters);
        // replace
        foreach ($parameters as $k => $v) {
            $key = self::$cached_parameters[$v]['sm_sharefield_sql_name'];
            // this can be set to empty string
            if (!empty(self::$cached_parameters[$v]['sm_sharefield_global_get_model_code'])) {
                $value = \Factory::callMethod(self::$cached_parameters[$v]['sm_sharefield_global_get_model_code']);
            } else {
                $value = array_key_get($test_data, $key);
            }
            $result['{{' . $k . '}}'] = (string) $value;
        }
        return $result;
    }

    /**
     * Preload parameters
     *
     * @param array|string|null $parameters
     * @return array
     */
    protected static function preloadParameters(array|string|null $parameters): array
    {
        if (is_json($parameters)) {
            $parameters = json_decode($parameters, true);
        }
        // preload parameters
        $fields = Fields::getStatic([
            'where' => [
                'sm_sharefield_code' => array_values($parameters)
            ],
            'pk' => ['sm_sharefield_code']
        ]);
        // todo determine which bucket of parameters is it
        self::$cached_parameters = array_merge_hard(self::$cached_parameters, $fields);
        return $parameters;
    }

    /**
     * Process specified template
     *
     * @param string $content
     * @param array|string|null $parameters
     * @param array $test_data
     * @return string
     */
    public static function processSpecifiedTemplate(string $content, array|string|null $parameters, array $test_data): string
    {
        if (empty($parameters) || empty($test_data)) {
            return $content;
        }
        // process parameters
        $parameters = self::preloadParameters($parameters);
        // prepare data for template
        $template_data = [
            '__is_path_content' => true,
        ];
        foreach ($parameters as $k => $v) {
            $key = self::$cached_parameters[$v]['sm_sharefield_sql_name'];
            if (!empty(self::$cached_parameters[$v]['sm_sharefield_global_get_model_code'])) {
                $value = \Factory::callMethod(self::$cached_parameters[$v]['sm_sharefield_global_get_model_code']);
            } else {
                $value = array_key_get($test_data, $key);
            }
            $template_data[$k] = $value;
        }
        // render
        $template = new TemplateBase();
        return $template->render(\Template::HTML, $content, $template_data);
    }
}
