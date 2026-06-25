<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\ViteReact;

use Helper\File;
use Object\Template\Constants;

class Base extends Constants
{
    /**
     * @var array
     */
    protected array $settings = [];

    /**
     * Constructor
     */
    public function __construct()
    {

    }

    /**
     * Render
     *
     * @param string $type
     * @param string $path
     * @param array $options
     * @return string
     */
    public function render(string $type, string $path, array $options = []): string
    {
        // check types
        if (empty(self::TEMPLATE_TYPES[$type])) {
            throw new \Exception('Template: unknown template type!');
        }
        // check path
        $this->settings['path_original'] = $path;
        $path = File::path($path);
        if ($path === false) {
            throw new \Exception('Template: cannot locate path!');
        }
        // save for later
        $this->settings['type'] = $type;
        $this->settings['path'] = $path;
        // template settings
        $layout = \Layout::getTemplateSettings();
        $json = File::readJSON($layout['template']['manifest']);
        // generate name
        $temp_name = self::pathToName($this->settings['path_original']);
        // find entry point
        $shared_index = PHP_INT_MAX - 3000;
        $entry_index = PHP_INT_MAX - 2000;
        foreach ($json as $k => $v) {
            /*
            if ($k[0] == '_') {
                \Layout::addJs($layout['template']['public_dir'] . $v['file'], $shared_index, ['type' => 'module']);
                $shared_index++;
                continue;
            }
            */
            if (strtolower($v['name'] ?? '') == strtolower($temp_name) && !empty($v['isEntry'])) {
                \Layout::addJs($layout['template']['public_dir'] . $v['file'], $entry_index, ['type' => 'module', 'is_entry' => true]);
                $entry_index++;
                if (!empty($v['imports'])) {
                    foreach ($v['imports'] as $v2) {
                        \Layout::addJs($layout['template']['public_dir'] . $json[$v2]['file'], $shared_index, ['type' => 'module']);
                        $shared_index++;
                        if (!empty($json[$v2]['css'])) {
                            foreach ($json[$v2]['css'] as $v3) {
                                \Layout::addCss($layout['template']['public_dir'] . $v3, $shared_index);
                                $shared_index++;
                            }
                        }
                    }
                }
                if (!empty($v['css'])) {
                    foreach ($v['css'] as $v2) {
                        \Layout::addCss($layout['template']['public_dir'] . $v2, $shared_index);
                        $shared_index++;
                    }
                }
                continue;
            }
        }
        // preset values
        $options['__root'] ??= 'numbers_controller_and_view';
        $options['__component'] ??= $temp_name;
        $loaded = $options['__loaded'] ?? [];
        unset($options['__loaded']);
        // layout
        $js = '';
        if (!empty($options['__subform'])) {
            $options['__root'] .= '_' . \Random2::getString(8, \Random2::LOWERCASE) . '_' . ($options['__ts'] ?? time());
            $js = <<<JSX
                const element = document.getElementById('{$options['__root']}');
                if (element && element.dataset.is_react_processed === '') {
                    window.nfMount{$options['__component']}('{$options['__root']}');
                    element.dataset.is_react_processed = '1';
                }
            JSX;
            \Layout::onLoad($js);
        }
        // render div
        return \HTML::div([
            'id' => $options['__root'],
            'class' => 'numbers_template_root_class',
            'value' => '',
            'data-options' => json_encode($options, JSON_HEX_QUOT | JSON_HEX_TAG),
            'data-loaded' => json_encode($loaded, JSON_HEX_QUOT | JSON_HEX_TAG),
            'data-is_react_processed' => '', // empty string
        ]);
    }
}
