<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\HTML;

use Helper\File;
use Object\Template\Constants;
use System\Config;

class Base extends Constants
{
    public const INITIATOR_CLASS = self::HTML;
    public const OPENING_CLOSING_TAGS = ['<%', '%>'];
    public const OPENING_CLOSING_TAG_REGEX = '/<%([^%>].*)%>/';
    public const OPENING_CLOSING_COMMENTS = ['<*', '*>'];
    public const OPENING_CLOSING_COMMENT_REGEX = '/<\*([^\*>].*)\*>/';
    public const VARIABLES = ['raw', 'asis', 'escape', 'conf', 'json', 'int', 'float', 'string', 'bool', 'null', 'indent'];
    public const COMPACT_TAB_TO_SPACE = 4;
    public const OPERATORS = [
        'if' => [
            'start' => 'if',
            'condition' => ['if', 'elseif'],
            'subs' => ['elseif', 'else'],
            'end' => 'end if',
        ],
        'isset' => [
            'start' => 'isset',
            'condition' => ['isset'],
            'subs' => ['else'],
            'end' => 'end isset',
        ],
        '!isset' => [
            'start' => '!isset',
            'condition' => ['!isset'],
            'subs' => ['else'],
            'end' => 'end !isset',
        ],
        'empty' => [
            'start' => 'empty',
            'condition' => ['empty'],
            'subs' => ['else'],
            'end' => 'end empty',
        ],
        '!empty' => [
            'start' => '!empty',
            'condition' => ['!empty'],
            'subs' => ['else'],
            'end' => 'end !empty',
        ],
        'unless' => [
            'start' => 'unless',
            'condition' => ['unless'],
            'subs' => ['else'],
            'end' => 'end unless',
        ],
        /*
        '@switch' => [
            'start' => '@switch',
            'order' => ['@switch', '@case' => '@break', '@default'],
            'end' => '@switch',
        ],
        */
        // loops
        /*
        '@for' => [
            'start' => '@for',
            'order' => ['@for', '@empty', '@endfor'],
            'end' => '@endfor',
            'control_variable' => '$loop',
        ],
        */
        'foreach' => [
            'start' => 'foreach',
            'subs' => ['norows'],
            'control_operators' => ['break', 'continue'],
            'end' => 'end foreach',
        ],
        /*
        '@while' => [
            'start' => '@while',
            'order' => ['@while', '@empty', '@endwhile'],
            'end' => '@endwhile',
            'control_variable' => '$loop',
        ],
        */
        // section
        'section' => [
            'start' => 'section',
            'order' => null,
            'end' => 'end section',
        ],
        'compact' => [
            'start' => 'compact',
            'order' => null,
            'end' => 'end compact',
        ],
        'yield' => [
            'start' => 'yield',
            'order' => null,
            'end' => 'end yield',
            'short_end' => true,
        ],
        'php' => [
            'start' => 'php',
            'order' => null,
            'end' => 'end php',
        ],
        'sandbox' => [
            'start' => 'sandbox',
            'order' => null,
            'end' => 'end sandbox',
        ],
        'namespace' => [
            'start' => 'namespace',
            'order' => null,
            'end' => null,
            'short_end' => true,
        ],
        'use' => [
            'start' => 'use',
            'order' => null,
            'end' => null,
            'short_end' => true,
        ],
        'exists' => [
            'start' => 'exists',
            'order' => null,
            'end' => 'end exists',
        ],
        '!exists' => [
            'start' => 'exists',
            'order' => null,
            'end' => 'end !exists',
        ],
        // include
        'include' => [
            'start' => 'include',
            'order' => null,
            'end' => 'end include',
            'short_end' => true,
        ],
        'includeif' => [
            'start' => 'includeif',
            'order' => null,
            'end' => 'end includeif',
            'short_end' => true,
        ],
        'layout' => [
            'start' => 'layout',
            'order' => null,
            'end' => 'end layout',
            'short_end' => true,
        ],
        /*
        'each' => [
            'start' => 'each',
            'order' => null,
            'end' => null,
        ],
        'once' => [
            'start' => 'once',
            'order' => null,
            'end' => '@endonce',
        ],
        'push' => [
            'start' => 'push',
            'order' => null,
            'end' => 'end push',
        ],
        */
        // HTML
        /*
        '@tag' => [
            'start' => '@tag',
            'order' => null,
            'end' => '@endtag',
        ],
        '@attribute' => [
            'start' => '@attribute',
            'order' => null,
            'end' => '@endattribute',
        ],
        '@class' => [
            'start' => '@class',
            'order' => null,
            'end' => '@endclass',
        ],
        '@id' => [
            'start' => '@id',
            'order' => null,
            'end' => '@endid',
        ],
        '@style' => [
            'start' => '@style',
            'order' => null,
            'end' => '@endstyle',
        ],
        '@checked' => [
            'start' => '@checked',
            'order' => null,
            'end' => null,
        ],
        '@selected' => [
            'start' => '@selected',
            'order' => null,
            'end' => null,
        ],
        '@disabled' => [
            'start' => '@disabled',
            'order' => null,
            'end' => null,
        ],
        '@readonly' => [
            'start' => '@readonly',
            'order' => null,
            'end' => null,
        ],
        '@required' => [
            'start' => '@required',
            'order' => null,
            'end' => null,
        ],
        */
        // ini
        /*
        '@ini' => [
            'start' => '@ini',
            'order' => null,
            'end' => '@endini',
        ],
        '@environment' => [
            'start' => '@environment',
            'order' => null,
            'end' => '@endenvironment',
        ],
        */
        // session
        /*
        '@session' => [
            'start' => '@session',
            'order' => null,
            'end' => '@endsession',
        ],
        */
    ];

    public const EXTRA_VARIABLES = [];

    public const EXTRA_OPERATORS = [];

    /**
     * @var array
     */
    public array $__last_operators = [];

    /**
     * @var array
     */
    protected array $__variables = [];

    /**
     * @var array
     */
    protected array $__operators = [];

    /**
     * @var array|null
     */
    protected static array|null $__directives = null;

    /**
     * @var array
     */
    protected array $settings = [];

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->__variables = array_merge(self::VARIABLES, self::EXTRA_VARIABLES);
        $this->__operators = array_merge(self::OPERATORS, self::EXTRA_OPERATORS);
        // load directives only once per request
        if (!isset(self::$__directives)) {
            self::$__directives = [];
            $directive_files = File::iterate(__DIR__ . '/../Directives');
            foreach ($directive_files as $v) {
                if (strpos($v, '/Numbers/Templates/') !== false) {
                    $class_name = explode('/Numbers/Templates/HTML/../Directives', $v)[1];
                } else {
                    $class_name = explode('/numbers/templates/HTML/../Directives', $v)[1];
                }
                $class_name = str_replace('/', '\\', $class_name);
                $class_name = '\Numbers\Templates\Directives' . str_replace('.php', '', $class_name);
                $directives = constant("$class_name::DIRECTIVES") ?? [];
                foreach ($directives as $v2) {
                    self::$__directives[$v2] = [
                        'class' => $class_name,
                        'name' => $v2,
                    ];
                }
                $operators = constant("$class_name::OPERATORS") ?? [];
                foreach ($operators as $k2 => $v2) {
                    $this->__operators[$k2] = $v2;
                }
            }
        }
    }

    /**
     * Render
     *
     * @param string $type
     * @param string $path
     * @param array $options
     *      bool __is_path_content
     * @return string
     */
    public function render(string $type, string $path, array $options = []): string
    {
        // check types
        if (empty(self::TEMPLATE_TYPES[$type])) {
            throw new \Exception('Template: unknown template type!');
        }
        if (empty($options['__is_path_content'])) {
            // check path
            $path = File::path($path);
            if ($path === false) {
                throw new \Exception('Template: cannot locate path!');
            }
            // include template to process PHP tags
            ob_start();
            include($path);
            $template = ob_get_clean() ?? '';
            $this->settings['type'] = $type;
            $this->settings['path'] = $path;
            $this->settings['pathinfo'] = pathinfo($path);
        } else {
            $template = $path;
            $this->settings['type'] = $type;
            $this->settings['path'] = null;
            $this->settings['pathinfo'] = [
                'basename' => null,
            ];
            unset($options['__is_path_content']);
        }
        // go line by line
        $template = str_replace("\r", '', $template);
        $lines = explode("\n", $template);
        $operators = [];
        $current = [];
        $current_last_sub = [];
        // first run to determine sections
        foreach ($lines as $k => $v) {
            // strip comments first
            if ($this->hasComments($v)) {
                preg_match_all(self::OPENING_CLOSING_COMMENT_REGEX, $v, $matches, PREG_PATTERN_ORDER);
                if (!empty($matches[0])) {
                    foreach ($matches[0] as $v2) {
                        $v = str_replace($v2, '', $v);
                    }
                }
            }
            // if we have tags
            if ($this->hasVariables($v)) {
                $statements = $this->processStatements($v, $options);
                $operator = array_key_first($statements['types']);
                $opkey = $operator . '::' . $k;
                if ($statements['has_variable'] > 0 || $statements['has_directive'] > 0) {
                    $current2 = $current;
                    $current2[] = $opkey;
                    array_key_set($operators, $current2, $v);
                    continue;
                } elseif ($statements['has_operator'] > 0) {
                    $current_last_sub = [];
                    if (count($current) > 0) {
                        $current2 = $current;
                        $current2[] = '__statement';
                        $old_value = array_key_get($operators, $current2);
                        array_key_set($operators, $current2, $old_value + ['has_sub_operator' => true]);
                    }
                    $current[] = $opkey;
                    $opvalue = [
                        '__statement' => current($statements['statements']),
                    ];
                    array_key_set($operators, $current, $opvalue);
                    if ($statements['has_short_end']) {
                        goto label_has_end_operator;
                    }
                } elseif ($statements['has_sub_operator'] > 0) {
                    $current2 = $current;
                    $current2[] = $opkey;
                    $opvalue = [
                        '__statement' => current($statements['statements']),
                        '__content' => '',
                    ];
                    // if we have inner subs
                    if ($current_last_sub) {
                        $current_last_sub2 = $current_last_sub;
                        $current_last_sub2[] = '__content';
                        array_key_set(
                            $operators,
                            $current_last_sub2,
                            str_get_lines_array($lines, (int) explode('::', end($current_last_sub))[1] + 1, (int) explode('::', $opkey)[1] - 1, 'array')
                        );
                    }
                    $current_last_sub = $current2;
                    array_key_set($operators, $current2, $opvalue);
                } elseif ($statements['has_end_operator'] > 0) {
                    label_has_end_operator:
                    $current2 = $current;
                    $current2[] = $opkey;
                    $end_key = array_pop($current);
                    if (!$statements['has_short_end']) {
                        $opvalue = [
                            '__content' => str_get_lines_array($lines, (int) explode('::', $end_key)[1] + 1, (int) explode('::', $opkey)[1] - 1, 'array'),
                        ];
                    } else {
                        $opvalue = [
                            '__content' => '',
                        ];
                    }
                    array_key_set($operators, $current2, $opvalue);
                    // if we have inner subs
                    if ($current_last_sub) {
                        $current_last_sub2 = $current_last_sub;
                        $current_last_sub2[] = '__content';
                        array_key_set(
                            $operators,
                            $current_last_sub2,
                            str_get_lines_array($lines, (int) explode('::', end($current_last_sub))[1] + 1, (int) explode('::', $opkey)[1] - 1, 'array')
                        );
                    }
                    $current_last_sub = $current2;
                    array_key_set($operators, $current2, $opvalue);
                    $current_last_sub = [];
                }
            } elseif (!empty($current)) {
                $current2 = $current_last_sub ? $current_last_sub : $current;
                $current2[] = 'plain_html' . '::' . $k;
                array_key_set($operators, $current2, $v);
            } elseif (empty($current)) {
                $operators['plain_html' . '::' . $k] = $v;
            }
        }
        // save for debugging
        $this->__last_operators = $operators;
        // second run with actual logic
        $assembled = [];
        foreach ($operators as $k => $v) {
            $this->processSingleStatement($k, $v, $options, $assembled);
        }
        $template = implode(PHP_EOL, $assembled);
        // we first parse elements
        //<h1>Elements:</h1>
        //<nf-element :nf-method="\HTML::select" :name="{{ raw $name }}" style="color: red;" :json="{{ json $json }}">test content</nf-element>
        if (strpos($template, '<nf-element') !== false) {
            preg_match_all('/<nf-element([^>].*)>(.*)<\/nf-element>/', $template, $matches, PREG_PATTERN_ORDER);
            if (!empty($matches[0])) {
                foreach ($matches[0] as $k => $v) {
                    $replacement = str_replace('nf-element', 'span', $v);
                    $attributes = str_parse_attributes($replacement);
                    $params = [];
                    foreach ($attributes as $k2 => $v2) {
                        if ($k2[0] == ':') {
                            $k2 = ltrim($k2, ':');
                            if ($this->hasVariables($v2)) {
                                $this->processVariables($v2, $options);
                            }
                        }
                        $params[$k2] = $v2;
                    }
                    // execute method
                    if (isset($params['nf-method'])) {
                        $temp = call_user_func_array(explode('::', $params['nf-method']), [$params]);
                        $template = str_replace_first($v, $temp, $template);
                    }
                }
            }
        }
        return $template;
    }

    /**
     * Eval (string)
     *
     * @param string $statement
     * @param array $options
     * @return string|array
     */
    public function evalString(string $statement, array $options = []): string|array
    {
        extract($options, EXTR_OVERWRITE);
        // for ini:// || config:// || key://
        $statement = $this->processConfigurationPrefixes($statement);
        // use
        $use = '';
        if (isset($options['__static_generated_use_keywords'])) {
            $use = implode(PHP_EOL, $options['__static_generated_use_keywords']);
        }
        $result = '';
        $cast = $options['__cast'] ?? '';
        $php_code = <<<CODE
            $use
            \$result = $cast $statement;
CODE;
        $__generated_error_reporting = error_reporting();
        error_reporting(0);
        eval($php_code);
        error_reporting($__generated_error_reporting);
        // if we need to escape
        if (!empty($options['__escape'])) {
            $result = htmlspecialchars($result ?? '', ENT_QUOTES);
        }
        return $result ?? '';
    }

    /**
     * Eval loop object
     *
     * @param mixed $__generated_loop_counter
     * @param mixed $__generated_loop_variable
     * @param mixed $__generated_options
     * @return \stdClass
     */
    public function evalLoopObject($__generated_loop_counter, $__generated_loop_variable, $__generated_options): \stdClass
    {
        $result = new \stdClass();
        $result->first = empty($__generated_loop_counter);
        $result->last = (count($__generated_loop_variable) - 1) == $__generated_loop_counter;
        $result->counter = $__generated_loop_counter;
        if ($__generated_loop_counter % 2 == 0) {
            $result->odd = false;
            $result->even = true;
            $result->class_odd_even = 'grid_row_even';
        } else {
            $result->odd = true;
            $result->even = false;
            $result->class_odd_even = 'grid_row_odd';
        }
        return $result;
    }

    /**
     * Summary of evalLoop
     * @param string $__generated_foreach
     * @param mixed $__generated_statement
     * @param array $__generated_options
     * @param array $__generated_result
     * @return bool|string
     */
    public function evalLoop(string $__generated_foreach, mixed $__generated_statement, array & $__generated_options = [], array & $__generated_result = []): string
    {
        extract($__generated_options, EXTR_OVERWRITE);
        $__generated_foreach = trim($__generated_foreach, '()');
        $__generated_variable = explode(' as ', $__generated_foreach)[0];
        $__generated_php_code = <<<CODE
            \$__generated_variable = $__generated_variable;
            \$__generated_loop_hash = sha1(\$__generated_foreach);
            \$__generated_loop_counter[\$__generated_loop_hash] = 0;
            if (count(\$__generated_variable) > 0) {
                foreach ($__generated_foreach) {
                    \$__generated_options['__loop'] = \$__loop = \$this->evalLoopObject(\$__generated_loop_counter[\$__generated_loop_hash], \$__generated_variable, \$__generated_options);
                    \$__generated_options = array_strip_generated_variables(array_merge_hard(\$__generated_options, get_defined_vars()));
                    foreach (\$__generated_statement as \$__generated_k0 => \$__generated_v0) {
                        if (str_starts_with(\$__generated_k0, 'norows')) {
                            break;
                        }
                        \$this->processSingleStatement(\$__generated_k0, \$__generated_v0, \$__generated_options, \$__generated_result);
                    }
                    \$__generated_loop_counter[\$__generated_loop_hash]++;
                }
            } else {
                \$__generated_temp_01 = array_find_by_key_prefix(\$__generated_statement, 'norows::');
                unset(\$__generated_temp_01['__statement'], \$__generated_temp_01['__content']);
                foreach (\$__generated_temp_01 as \$__generated_k0 => \$__generated_v0) {
                    \$this->processSingleStatement(\$__generated_k0, \$__generated_v0, \$__generated_options, \$__generated_result);
                }
            }
CODE;
        ob_start();
        eval($__generated_php_code);
        // we need to put variables back into options
        $__generated_options = array_strip_generated_variables(array_merge_hard($__generated_options, get_defined_vars()));
        // and clean is returned back
        return ob_get_clean();
    }

    /**
     * Process configuraation prefixes
     *
     * @param string $statement
     * @return string
     */
    public function processConfigurationPrefixes(string $statement): string
    {
        if (strpos2($statement, ['configs://', 'application_ini://', 'key://']) !== false) {
            $statement = trim($statement, '()');
            $temp = explode(' ', $statement);
            foreach ($temp as $k => $v) {
                if (str_starts_with($v, 'key://')) {
                    $v = str_replace('key://', '', $v);
                    $temp[$k] = "array_key_get(get_defined_vars(), '$v')";
                }
                if (str_starts_with($v, 'configs://')) {
                    $v = str_replace('configs://', '', $v);
                    $temp[$k] = "array_key_get(\$__static_configuration, '$v')";
                }
                if (str_starts_with($v, 'application_ini://')) {
                    $v = str_replace('application_ini://', '', $v);
                    $temp[$k] = "\Application::get('$v')";
                }
            }
            $statement = implode(' ', $temp);
        }
        return $statement;
    }

    /**
     * Eval (condition)
     *
     * @param string $statement
     * @param array $options
     * @return string
     */
    public function evalCondition(string $statement, array $options = []): string
    {
        extract($options, EXTR_OVERWRITE);
        // for ini:// || config:// || key://
        $statement = $this->processConfigurationPrefixes($statement);
        // process as per operand
        try {
            $result = false;
            $__generated_error_reporting = error_reporting();
            error_reporting(0);
            switch ($options['__template_eval_condition_type'] ?? 'if') {
                case 'isset':
                    eval("\$__generated_temp_0 = $statement; \$result = isset(\$__generated_temp_0) ? true : false;");
                    break;
                case '!isset':
                    eval("\$__generated_temp_0 = $statement; \$result = isset(\$__generated_temp_0) ? false : true;");
                    break;
                case 'empty':
                case 'unless':
                    eval("\$__generated_temp_0 = $statement; \$result = empty(\$__generated_temp_0) ? true : false;");
                    break;
                case '!empty':
                    eval("\$__generated_temp_0 = $statement; \$result = empty(\$__generated_temp_0) ? false : true;");
                    break;
                case 'if':
                default:
                    // if we have method from directives
                    if (isset($options['__template_eval_condition_method'])) {
                        $statement = trim_begin_and_end($statement, '()');
                        $statement = $options['__template_eval_condition_method'] . '(' . $statement . ')';
                    }
                    eval("\$result = $statement ? true : false;");
            }
        } catch (\Throwable $t) {
            $result = false;
        } finally {
            error_reporting($__generated_error_reporting);
        }
        return $result;
    }

    /**
     * Eval (PHP code)
     *
     * @param string $__generated_statement
     * @param array $__generated_options
     * @return array
     */
    public function evalPHP(string $__generated_statement, array $__generated_options = []): array
    {
        extract($__generated_options, EXTR_OVERWRITE);
        try {
            $__generated_error_reporting = error_reporting();
            error_reporting(0);
            eval($__generated_statement);
        } catch (\Throwable $t) {
            throw new \Exception('Template: ' . $t->getMessage() . ' -> ' . json_encode($__generated_statement));
        } finally {
            error_reporting($__generated_error_reporting);
        }
        return array_strip_generated_variables(get_defined_vars());
    }

    /**
     * Eval (Function)
     *
     * @param string $statement
     * @param array $options
     * @return array
     */
    public function evalFunction(string $statement, array $options = []): array
    {
        $result = [];
        $statement = trim($statement, '()');
        eval("\$result = eval_args_return_array($statement);");
        return $result;
    }

    /**
     * Eval (json)
     *
     * @param string $statement
     * @param array $options
     * @return string
     */
    public function evalJson(string $statement, array $options = []): string
    {
        extract($options, EXTR_OVERWRITE);
        $result = '';
        // for ini:// || config://
        $statement = $this->processConfigurationPrefixes($statement);
        eval("\$result = json_encode($statement);");
        return $result;
    }

    /**
     * Has variables
     *
     * @return bool
     */
    public function hasVariables(string & $template): bool
    {
        return strpos($template, self::OPENING_CLOSING_TAGS[0]) !== false;
    }

    /**
     * Has comments
     *
     * @return bool
     */
    public function hasComments(string & $template): bool
    {
        return strpos($template, self::OPENING_CLOSING_COMMENTS[0]) !== false;
    }

    /**
     * Process single statement
     *
     * @param string $opkey
     * @param array|string $statement
     * @param array $options
     * @param array $result
     * @throws \Exception
     * @return array
     */
    public function processSingleStatement(string $opkey, array|string $statement, array & $options, array & $result): array
    {
        $type = trim(explode('::', $opkey)[0]);
        // process statement
        $__statement = [];
        if (is_array($statement) && isset($statement['__statement'])) {
            $__statement = $statement['__statement'];
            unset($statement['__statement']);
        }
        // directives
        $directive = null;
        $method = null;
        if (isset(self::$__directives[$type])) {
            $directive = $type;
            $type = 'directive';
        }
        if (isset($this->__operators[$type]) && isset($this->__operators[$type]['directive'])) {
            $directive = $type;
            $method = $this->__operators[$type]['method'];
            $type = $this->__operators[$type]['directive'];
        }
        // main switch
        switch ($type) {
            // for directives
            case 'directive':
                // 1st process directives
                $this->processDirectives($statement, $options);
                // 2nd process variables
                $this->processVariables($statement, $options);
                $result[] = $statement;
                break;
                // if elseif else
            case 'if':
            case 'elseif':
            case 'else':
            case 'isset':
            case '!isset':
            case 'empty':
            case '!empty':
            case 'unless':
                // if we have conditions and need to evaluate them
                if (!empty($__statement['condition'])) {
                    $options2 = $options;
                    $options2['__template_eval_condition_type'] = $type;
                    if ($method) {
                        $options2['__template_eval_condition_method'] = $method;
                    }
                    if (!$this->evalCondition($__statement['params'], $options2)) {
                        // if we have elseif and/or else
                        $elseifs = [];
                        $elses = [];
                        $current_statement_group = null;
                        foreach ($statement as $k => $v) {
                            $elseifs_type = explode('::', $k)[0];
                            if ($elseifs_type == 'elseif') {
                                $elseifs[$k] = $v;
                                $current_statement_group = $k;
                            } elseif ($elseifs_type == 'else') {
                                $elses[$k] = $v;
                                $current_statement_group = $k;
                            } elseif (!str_starts_with($elseifs_type, 'end')) {
                                if ($current_statement_group !== null) {
                                    if (isset($elseifs[$current_statement_group])) {
                                        $elseifs[$current_statement_group][$k] = $v;
                                    }
                                    if (isset($elses[$current_statement_group])) {
                                        $elses[$current_statement_group][$k] = $v;
                                    }
                                }
                            }
                        }
                        if (count($elses) > 1) {
                            throw new \Exception('Template: only one else allowed!');
                        }
                        // if we have elseif
                        $elseif_ok = false;
                        foreach ($elseifs as $k => $v) {
                            if ($this->evalCondition($v['__statement']['params'], $options)) {
                                $temp_else_data = $v;
                                unset($temp_else_data['__statement'], $temp_else_data['__content']);
                                foreach ($temp_else_data as $k2 => $v2) {
                                    $this->processSingleStatement($k2, $v2, $options, $result);
                                }
                                $elseif_ok = true;
                                break;
                            }
                        }
                        // if we have else last
                        if (!$elseif_ok) {
                            foreach ($elses as $k => $v) {
                                $temp_else_data = $v;
                                unset($temp_else_data['__statement'], $temp_else_data['__content']);
                                foreach ($temp_else_data as $k2 => $v2) {
                                    $this->processSingleStatement($k2, $v2, $options, $result);
                                }
                            }
                        }
                    } else {
                        // if condition is true
                        foreach ($statement as $k => $v) {
                            // we need to stop on else and elseif
                            $if_type = explode('::', $k)[0];
                            if (in_array($if_type, ['elseif', 'else']) || str_starts_with($if_type, 'end')) {
                                break;
                            }
                            // process all statements
                            $this->processSingleStatement($k, $v, $options, $result);
                        }
                    }
                }
                break;
                // loops
            case 'foreach':
                $result[] = $this->evalLoop($__statement['params'], $statement, $options, $result);
                break;
            case 'norows':
                // nothing
                break;
                // variables
            case 'raw':
            case 'escape':
            case 'json':
            case 'asis':
            case 'conf':
            case 'in':
                // data types
            case 'int':
            case 'float':
            case 'string':
            case 'bool':
            case 'null':
                // other control statements
            case 'indent':
                $this->processVariables($statement, $options);
                $result[] = $statement;
                break;
                // plain
            case 'plain_html':
                $result[] = $statement;
                break;
                // layout
            case 'layout':
                // param 0 is a section name
                $params = $this->evalFunction($__statement['params']);
                if (empty($params[0])) {
                    throw new \Exception('Template: template must have strategies!');
                }
                // if we have template settings
                $php_code = '';
                foreach ($statement as $k => $v) {
                    if (str_starts_with($k, 'end layout')) {
                        break;
                    }
                    $php_code .= $v;
                }
                // process parameters
                $template_options = [];
                if (!empty($php_code)) {
                    $template_options = $this->evalPHP($php_code, []);
                }
                // set in layout
                $template_name = \Application::get('application.template.name');
                if (in_array($template_name, $params[0])) {
                    $template_name = [$template_name] + $params[0];
                }
                $template_options['__origin_filename'] = $this->settings['pathinfo']['basename'];
                \Layout::setTemplateSettings($template_name, $template_options);
                break;
                // include
            case 'include':
            case 'includeif':
                // param 0 is a section name
                $params = $this->evalFunction($__statement['params']);
                if (empty($params[0]) || empty($params[1]) || empty($params[2])) {
                    throw new \Exception('Template: include must have type, section and path!');
                }
                // if we have PHP params in full include
                $include_options = [];
                if (empty($__statement['has_short_end'])) {
                    $php_code = '';
                    foreach ($statement as $k => $v) {
                        if (str_starts_with($k, 'end include')) {
                            break;
                        }
                        $php_code .= $v;
                    }
                    $include_options = $this->evalPHP($php_code, []);
                }
                // include file
                $path = File::path($params[2]);
                if ($path === false && $type == 'include') {
                    throw new \Exception('Template: cannot locate path for include!');
                } if ($path === false && $type == 'includeif') {
                    break;
                }
                // load as per type
                switch ($params[0]) {
                    case self::INI:
                    case self::JSON:
                        // we directly include configuration and not render through the engine
                        //$rendered = \Template::renderStatic($params[0], $params[2], $include_options);
                        $configuration_object = new \Configuration($params[0]);
                        $configuration_options = $configuration_object->readFile($params[2], \Application::get('environment'), \Application::get('system_folders') ?? []);
                        // put into static variable
                        $options['__static_configuration'] = array_merge_hard($options['__static_configuration'] ?? [], $configuration_options);
                        break;
                    case self::SQL:
                    case self::HTML:
                        //$rendered = \Template::renderStatic($params[0], $params[2], $include_options);
                        $options['__static_generated_section_content'][$params[1]] = [
                            'name' => $params[1],
                            'params' => $params,
                            '__type' => $type,
                            '__section' => null,
                            '__options' => $include_options,
                            // include
                            '__include_type' => self::SQL,
                            '__include_params' => [$params[0], $params[2], $include_options],
                        ];
                        break;
                    default:
                        throw new \Exception('Template: cannot process include type?');
                }
                break;
                // exists
            case 'exists':
            case '!exists':
                // param 0 is a section name
                $params = $this->evalFunction($__statement['params']);
                $call = false;
                if (isset($options['__static_generated_section_content'][$params[0]]) && $type == 'exists') {
                    $call = true;
                }
                if (!isset($options['__static_generated_section_content'][$params[0]]) && $type == '!exists') {
                    $call = true;
                }
                // if condition is true
                if ($call) {
                    foreach ($statement as $k => $v) {
                        $this->processSingleStatement($k, $v, $options, $result);
                    }
                }
                break;
                // section
            case 'section':
            case 'compact':
                // param 0 is a section name
                $params = $this->evalFunction($__statement['params']);
                if (empty($params[0])) {
                    throw new \Exception('Template: section must have 1st parameter as name');
                }
                $options['__static_generated_section_content'][$params[0]] = [
                    'name' => $params[0],
                    'params' => $params,
                    '__type' => $type,
                    '__section' => $statement,
                    '__options' => [],
                    // include
                    '__include_type' => null,
                    '__include_params' => [],
                ];
                break;
            case 'yield':
                // param 0 is a section name
                $params = $this->evalFunction($__statement['params']);
                if (empty($params[0])) {
                    throw new \Exception('Template: section must have 1st parameter as name');
                }
                // if its numbers yield that is prerendered
                if (strpos($params[0], '[numbers:') === 0 && str_ends_with($params[0], ']')) {
                    $result[] = \Template::getLayoutYield($params[0]) ?? '';
                    break;
                }
                // if we have PHP params in full yield
                $yield_options = [];
                if (empty($__statement['has_short_end'])) {
                    $php_code = array_find_by_key_prefix($statement, 'end yield::')['__content'] ?? [];
                    $php_code = implode(PHP_EOL, $php_code);
                    $options2 = [];
                    // if we have parameter inheritance
                    if (strpos($php_code, '...$options;') !== false) {
                        $php_code = trim(str_replace('...$options;', '', $php_code));
                        $options2 = $options;
                    }
                    if (!empty($php_code)) {
                        $yield_options = $this->evalPHP($php_code, $options2);
                    } else {
                        $yield_options = $options2;
                    }
                    // need to merge with include options
                    $options['__static_generated_section_content'][$params[0]]['__options'] = array_merge_hard($options['__static_generated_section_content'][$params[0]]['__options'], $yield_options);
                }
                // call section
                $temp_result = [];
                if (!empty($options['__static_generated_section_content'][$params[0]]['__section'])) {
                    foreach ($options['__static_generated_section_content'][$params[0]]['__section'] as $k2 => $v2) {
                        $this->processSingleStatement($k2, $v2, $yield_options, $temp_result);
                    }
                } elseif (!empty($options['__static_generated_section_content'][$params[0]]['__include_type'])) {
                    $include_type_params = $options['__static_generated_section_content'][$params[0]]['__include_params'];
                    $temp_result[] = \Template::renderStatic($include_type_params[0], $include_type_params[1], array_merge_hard($include_type_params[2], $yield_options));
                }
                // for compact sections we have extra processing
                if (isset($options['__static_generated_section_content'][$params[0]]['__type']) && $options['__static_generated_section_content'][$params[0]]['__type'] == 'compact') {
                    $temp_result2 = [];
                    $last_space_index = null;
                    $node_id = 1;
                    $current = [];
                    foreach ($temp_result as $k => $v) {
                        $attributes = ['__tag' => 'div', '__node_id' => $node_id];
                        $v = preg_replace('/^[\t+]/', '    ', $v);
                        $temp_index = str_count_characters($v, ' ');
                        $exploded = explode(' ', trim($v));
                        foreach ($exploded as $k2 => $v2) {
                            // tag name
                            if ($v2[0] == '%') {
                                $attributes['__tag'] = ltrim($v2, '%');
                                unset($exploded[$k2]);
                                continue;
                            }
                            // id
                            if ($v2[0] == '#') {
                                $attributes['id'] = ltrim($v2, '#');
                                unset($exploded[$k2]);
                                continue;
                            }
                            // class
                            if ($v2[0] == '.') {
                                if (!isset($attributes['class'])) {
                                    $attributes['class'] = ltrim($v2, '.');
                                } else {
                                    $attributes['class'] .= ' ' . ltrim($v2, '.');
                                }
                                unset($exploded[$k2]);
                                continue;
                            }
                            // if we got here means that we have other content
                            break;
                        }
                        // generate special key
                        $temp = [$attributes['__tag']];
                        unset($attributes['__tag']);
                        if (!empty($attributes)) {
                            $temp[] = json_encode($attributes);
                        }
                        // add it to current
                        if (isset($last_space_index)) {
                            if ($temp_index > $last_space_index) {
                                $current[] = implode(' ', $temp);
                            } elseif ($temp_index == $last_space_index) {
                                array_pop($current);
                                $current[] = implode(' ', $temp);
                            } else {
                                // new div
                                array_pop($current);
                                array_pop($current);
                                $current[] = implode(' ', $temp);
                            }
                        } else {
                            $current[] = implode(' ', $temp);
                        }
                        $current2 = [];
                        if (count($current) > 1) {
                            $current2 = $current;
                            array_pop($current2);
                            $existing = array_key_get($temp_result2, $current2);
                            if (!is_array($existing)) {
                                if (is_string($existing) && $existing !== '') {
                                    $existing = ['__text_node' => $existing];
                                } else {
                                    $existing = [];
                                }
                                array_key_set($temp_result2, $current2, $existing);
                            }
                        }
                        array_key_set($temp_result2, $current, implode(' ', $exploded));
                        $last_space_index = $temp_index;
                        $node_id++;
                    }
                    $temp_result = [array2xml($temp_result2, false, ['root_name' => 'div', 'skip_xml_header' => true])];
                }
                // merge results
                foreach ($temp_result as $v) {
                    $result[] = $v;
                }
                break;
                // php
            case 'php':
            case 'sandbox':
                $php_code = '';
                foreach ($statement as $k => $v) {
                    if (str_starts_with($k, 'end php') || str_starts_with($k, 'end sandbox')) {
                        break;
                    }
                    $php_code .= $v;
                }
                // inner yield in php code
                if (strpos($php_code, 'template_yield(') !== false) {
                    $php_code = str_replace('template_yield(', "\$this->yield(\$this, \$__generated_options, ", $php_code);
                }
                ob_start();
                $options = $this->evalPHP($php_code, $options);
                $temp_content = ob_get_clean();
                if (!empty($temp_content)) {
                    $result[] = $temp_content;
                }
                break;
            case 'use':
                // param 0 is a use class name
                $params = $this->evalFunction($__statement['params']);
                if (empty($params[0]) || empty($params[1])) {
                    throw new \Exception('Template: use must have 2 parameters as class and alias');
                }
                $options['__static_generated_use_keywords'][$params[0] . ' as ' . $params[1]] = 'use ' . $params[0] . ' as ' . $params[1] . ';';
                break;
            case 'namespace':
                // param 0 is a namespace name
                $params = $this->evalFunction($__statement['params']);
                if (empty($params[0]) || empty($params[1]) || empty($params[2])) {
                    throw new \Exception('Template: namespace must have 3 parameters as namespace, class and filename');
                }
                $options['__static_generated_namespaces'][$params[0] . '::' . $params[1] . '::' . $params[2]] = [
                    'namespace' => trim($params[0]),
                    'alias' => trim($params[1]),
                    'filename' => trim($params[2]),
                ];
                break;
                // ends
            case 'end if':
            case 'end isset':
            case 'end !isset':
            case 'end empty':
            case 'end !empty':
            case 'end unless':
            case 'end foreach':
            case 'end section':
            case 'end compact':
            case 'end yield':
            case 'end include':
            case 'end includeif':
            case 'end exists':
            case 'end !exists':
            case 'end php':
            case 'end sandbox':
            case 'end layout':
                // we do nothing
                break;
            default:
                // for directives we do not specify endings
                if (str_starts_with($type, 'end')) {
                    break;
                }
                throw new \Exception('Template: type? ' . $type);
        }
        return [];
    }

    /**
     * Process statements
     *
     * @param mixed $template
     * @param array $options
     * @return array
     */
    public function processStatements(string & $template, array $options = []): array
    {
        $result = [
            'types' => [],
            'has_operator' => 0,
            'has_sub_operator' => 0,
            'has_end_operator' => 0,
            'has_short_end' => false,
            'has_variable' => 0,
            'has_directive' => 0,
            'statements' => [],
        ];
        $directive_as_keys = array_keys(self::$__directives);
        preg_match_all(self::OPENING_CLOSING_TAG_REGEX, $template, $matches, PREG_PATTERN_ORDER);
        if (!empty($matches[0])) {
            $counter = 0;
            foreach ($matches[0] as $k => $v) {
                $temp = str_replace(' end ', ' end_', $matches[1][$k]);
                $temp = explode(' ', trim($temp), 2);
                // command must be lowercase
                $operator = str_replace('end_', 'end ', strtolower($temp[0]));
                $operators = explode('|', $operator);
                if (count($operators) > 1) {
                    $operator = $operators[0];
                }
                $short_end = str_ends_with($matches[1][$k], ' end ');
                if ($short_end) {
                    $temp[1] = preg_replace('/\send_$/', '', $temp[1]);
                }
                $data = [
                    'type' => $operator,
                    'params' => $temp[1] ?? null,
                    'raw' => $v,
                    'operators' => $operators,
                ];
                // types
                if (!isset($result['types'][$operator])) {
                    $result['types'][$operator] = 1;
                } else {
                    $result['types'][$operator]++;
                }
                // if we have variables
                if (in_array($operator, $this->__variables)) {
                    $result['has_variable']++;
                    $counter++;
                }
                // if we have directives
                if (in_array($operator, $directive_as_keys)) {
                    $result['has_directive']++;
                    $counter++;
                }
                // if we have operators
                $data['condition'] = false;
                $data['has_short_end'] = false;
                foreach ($this->__operators as $k2 => $v2) {
                    // condition
                    if (isset($v2['condition']) && in_array($operator, $v2['condition'])) {
                        $data['condition'] = true;
                    }
                    // operator
                    if ($operator == $k2) {
                        $result['has_operator']++;
                        // short ends
                        if (!empty($v2['short_end']) && $short_end) {
                            $result['has_short_end'] = true;
                            $data['has_short_end'] = true;
                        }
                        $counter++;
                        break;
                    }
                    // sub operators
                    if (isset($v2['subs']) && in_array($operator, $v2['subs'])) {
                        $result['has_sub_operator']++;
                        $counter++;
                    }
                    // end operator
                    if (isset($v2['end']) && $operator == $v2['end']) {
                        $result['has_end_operator']++;
                        $counter++;
                    }
                }
                // append
                $result['statements'][] = $data;
            }
        }
        if ($counter > 1) {
            if ($result['has_operator'] > 1 && ($result['has_variable'] > 0 || $result['has_directive'] || $result['has_sub_operator'] > 0 || $result['has_end_operator'] > 0)) {
                throw new \Exception('Template: you cannot mix operators and variables on the same line.');
            }
        }
        return $result;
    }

    /**
     * Process variables
     *
     * @param mixed $template
     * @param array $options
     * @return void
     */
    public function processVariables(string & $template, array $options = []): void
    {
        preg_match_all(self::OPENING_CLOSING_TAG_REGEX, $template, $matches, PREG_PATTERN_ORDER);
        if (!empty($matches[0])) {
            foreach ($matches[0] as $k => $v) {
                $temp = explode(' ', trim($matches[1][$k]), 2);
                $operators = explode('|', $temp[0]);
                // indent
                if (in_array('indent', $operators)) {
                    unset($operators[array_search('indent', $operators)]);
                    $operators = array_values($operators);
                    array_unshift($operators, 'raw');
                }
                // configuration
                if (in_array('conf', $operators)) {
                    unset($operators[array_search('conf', $operators)]);
                    $operators = array_values($operators);
                }
                // quote
                $quote = false;
                if (in_array('quote', $operators)) {
                    unset($operators[array_search('quote', $operators)]);
                    $quote = true;
                }
                // in has priority
                $escape = false;
                if (in_array('in', $operators)) {
                    unset($operators[array_search('in', $operators)]);
                    array_unshift($operators, 'in');
                    $escape = in_array('escape', $operators);
                }
                // cast
                $cast = '';
                foreach (['int', 'float', 'string', 'bool', 'null'] as $v3) {
                    if (in_array($v3, $operators)) {
                        unset($operators[array_search($v3, $operators)]);
                        $operators = array_values($operators);
                        array_unshift($operators, 'raw');
                        $cast = '(' . $v3 . ') ';
                        break;
                    }
                }
                // default
                if (strpos($temp[1], ' default ') !== false) {
                    $temp2 = explode(' default ', $temp[1]);
                    $temp[1] = '((' . $temp2[0] . ') ?? ' . $temp2[1] . ')';
                }
                switch ($operators[0]) {
                    case 'raw':
                        $options['__cast'] = $cast;
                        $value = $this->evalString($temp[1], $options);
                        // if we escaping
                        if (self::INITIATOR_CLASS == self::SQL) {
                            $value = \Db::escapeStatic($options['db_link'], $value);
                        }
                        // quote
                        if ($quote) {
                            $value = "'" . $value . "'";
                        }
                        $template = str_replace_first($v, $value, $template);
                        break;
                    case 'asis':
                        $template = str_replace_first($v, self::OPENING_CLOSING_TAGS[0] . ' ' . $matches[1][$k] . ' ' . self::OPENING_CLOSING_TAGS[1], $template);
                        break;
                    case 'json':
                        $template = str_replace_first($v, $this->evalJson($temp[1], $options), $template);
                        break;
                    case 'escape':
                        $value = $this->evalString($temp[1], ['__escape' => true] + $options);
                        // if we escaping
                        if (self::INITIATOR_CLASS == self::SQL) {
                            $value = \Db::escapeStatic($options['db_link'], $value);
                        }
                        // quote
                        if ($quote) {
                            $value = "'" . $value . "'";
                        }
                        $template = str_replace_first($v, $value, $template);
                        break;
                    case 'in':
                        $value = [];
                        foreach ($this->evalString($temp[1], $options) as $v2) {
                            if ($escape) {
                                $v2 = \Db::escapeStatic($options['db_link'], $value);
                            }
                            if ($quote) {
                                $v2 = "'" . $v2 . "'";
                            }
                            $value[] = $v2;
                        }
                        $template = str_replace_first($v, implode(', ', $value), $template);
                        break;
                    default:
                        throw new \Exception('Template: unknown template variable!' . $operators[0]);
                }
            }
        }
    }

    /**
     * Process directives
     *
     * @param mixed $template
     * @param array $options
     * @return void
     */
    public function processDirectives(string & $template, array $options = []): void
    {
        preg_match_all(self::OPENING_CLOSING_TAG_REGEX, $template, $matches, PREG_PATTERN_ORDER);
        if (!empty($matches[0])) {
            foreach ($matches[0] as $k => $v) {
                $temp = explode(' ', trim($matches[1][$k]), 2);
                $operators = explode('|', $temp[0]);
                $temp[1] = trim_begin_and_end($temp[1], '()');
                $params = $this->evalFunction($temp[1], $options);
                $result = call_user_func_array([self::$__directives[$operators[0]]['class'], self::$__directives[$operators[0]]['name']], $params);
                if (in_array('escape', $operators)) {
                    $result = htmlspecialchars($result ?? '', ENT_QUOTES);
                }
                if (in_array('quote', $operators)) {
                    $result = "'" . $result . "'";
                }
                $template = str_replace_first($v, $result, $template);
            }
        }
    }

    /**
     * Template yield
     *
     * @param Base $this_0
     * @param array $options
     * @param string $section
     * @param array $yield_options
     * @return string
     */
    public function yield(Base $this_0, array $options, string $section, array $yield_options): string
    {
        $options = array_merge_hard($options, $yield_options);
        $result = [];
        if (!empty($options['__static_generated_section_content'][$section]['__section'])) {
            foreach ($options['__static_generated_section_content'][$section]['__section'] as $k2 => $v2) {
                $this_0->processSingleStatement($k2, $v2, $options, $result);
            }
        } elseif (!empty($options['__static_generated_section_content'][$section]['__include_type'])) {
            $include_type_params = $options['__static_generated_section_content'][$section]['__include_params'];
            $result[] = \Template::renderStatic($include_type_params[0], $include_type_params[1], array_merge_hard($include_type_params[2], $options));
        }
        return implode(PHP_EOL, $result);
    }
}
