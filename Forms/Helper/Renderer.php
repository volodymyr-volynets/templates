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

use Numbers\Frontend\HTML\Renderers\Common\Base as HTMLRenderersCommonBase;
use Numbers\Frontend\HTML\Renderers\Common\HTML5 as HTMLRenderersCommonHTML5;
use Helper\File;
use Numbers\Templates\Forms\DataSource\Files;
use Numbers\Templates\Forms\DataSource\Links;
use Numbers\Templates\Forms\DataSource\Texts;
use Numbers\Templates\Forms\Model\Collection\Pages;
use Numbers\Backend\Db\Common\Model\Shareable\Groups as ShareableGroups;
use Numbers\Templates\Forms\Model\Collection\SMSTemplates;
use Numbers\Templates\Forms\Model\Collection\WhatsAppTemplates;

class Renderer
{
    /**
     * @var array
     */
    private static array $cached_t9_links = [];

    /**
     * @var array
     */
    private static array $cached_t9_files = [];

    /**
     * @var array
     */
    private static array $cached_t9_texts = [];

    /**
     * Render HTML page
     *
     * @param int $t9_page_id
     * @param int $collection_id
     * @param array $options
     *      int in_group_id
     *      string __nf_message_plain
     * @return void
     */
    public static function renderHTMLPage(int $t9_page_id, int|null $collection_id = -1, array $options = []): string
    {
        // load page
        $page = Pages::getStatic([
            'where' => [
                't9_page_tenant_id' => \Tenant::id(),
                't9_page_id' => $t9_page_id,
            ],
        ]);
        if (empty($page['data'])) {
            throw new \Exception('Page not found!');
        } else {
            $page = current($page['data']);
        }
        // preload test data
        $test_data = [];
        $collection_model = ShareableGroups::getSingleStatic([
            'where' => [
                'sm_sharegrp_code' => $page['t9_page_sm_sharegrp_code'],
            ]
        ])['sm_sharegrp_collection_model_code'];
        if (!empty($collection_model)) {
            if ($collection_id === -1) {
                $collection_id = $page['t9_page_sm_sharegrp_collection_id'];
            }
            if ($collection_id) {
                $collection_data = \Factory::model($collection_model, true)->getByID($collection_id);
                if (!empty($collection_data['data'])) {
                    $test_data = current($collection_data['data']);
                }
            }
        }
        // plain message goes into test data!!!
        $test_data['__nf_message_plain'] = $options['__nf_message_plain'] ?? null;
        // parameters
        $parameters = [];
        foreach ($page['\Numbers\Templates\Forms\Model\Page\Parameters'] ?? [] as $k => $v) {
            $parameters[$v['t9_pagparam_name']] = $v['t9_pagparam_sm_sharefield_code'];
        }
        // render
        $html = '';
        $html = Parameters::processSpecifiedParameters(
            $page['t9_page_html_content_wysiwyg'],
            $parameters,
            $test_data,
        );
        $template = File::read(__DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'Template' . DIRECTORY_SEPARATOR . 'EmailTemplate.html');
        return str_replace(
            [
                '<% title %>',
                '<% style %>',
                '<% body %>',
            ],
            [
                'Email Template',
                $page['t9_page_css_styles'],
                $html,
            ],
            $template
        );
    }

    /**
     * Render HTML one tag
     *
     * @param array $item
     * @param array $options
     *      array test_data
     * @return string
     */
    protected static function renderHTMLOneTag(array $item, array $options = []): string
    {
        // attributes
        $attributes = json_decode($item['t9_pagdom_dom_tag_attributes'] ?? '', true);
        // generate children
        $children = '';
        $has_children = false;
        if (!empty($item['options'])) {
            foreach ($item['options'] as $k => $v) {
                $children .= self::renderHTMLOneTag($v, $options);
            }
            $has_children = true;
        }
        // process special values
        if (isset($attributes['data-t9_links_code'])) {
            // preload
            if (!isset(self::$cached_t9_links[$attributes['data-t9_links_code']])) {
                $links_options = Links::optionsStatic([
                    'where' => [
                        't9_link_code' => $attributes['data-t9_links_code']
                    ]
                ]);
                self::$cached_t9_links[$attributes['data-t9_links_code']] = current($links_options);
            }
            $links_item = self::$cached_t9_links[$attributes['data-t9_links_code']];
            $attributes['class'] ??= 'nf_a';
            $attributes['href'] = $links_item['url'];
            // process parameters
            $attributes['href'] = Parameters::processSpecifiedParameters(
                $links_item['url'],
                $links_item['content_parameters'],
                $options['test_data'] ?? []
            );
            // generate tag
            $children = \HTML::tag([
                'class' => '',
            ] + self::removeSystemDataAttributes($attributes) + [
                'tag' => 'span',
                'value' => $attributes['data-html'],
            ]);
            $has_children = true;
        } elseif (isset($attributes['data-t9_texts_code'])) {
            // preload
            if (!isset(self::$cached_t9_texts[$attributes['data-t9_texts_code']])) {
                $texts_options = Texts::optionsStatic([
                    'where' => [
                        't9_text_code' => $attributes['data-t9_texts_code']
                    ]
                ]);
                self::$cached_t9_texts[$attributes['data-t9_texts_code']] = current($texts_options);
            }
            $texts_item = self::$cached_t9_texts[$attributes['data-t9_texts_code']];
            // process parameters
            $content_wysiwyg = Parameters::processSpecifiedParameters(
                $texts_item['content_wysiwyg'],
                $texts_item['content_parameters'],
                $options['test_data'] ?? []
            );
            // by type
            if ($texts_item['type'] == 'TEXT') {
                $children = $content_wysiwyg;
            } elseif ($texts_item['type'] == 'HTML') {
                $children = \HTML::tag(['tag' => 'div', 'value' => $content_wysiwyg]);
            }
            $has_children = true;
        } elseif (isset($attributes['data-html'])) {
            $children = \HTML::tag(self::removeSystemDataAttributes($attributes) + ['tag' => 'div', 'value' => $attributes['data-html']]);
            $has_children = true;
        } elseif (isset($attributes['data-t9_file_code'])) {
            // preload
            if (!isset(self::$cached_t9_files[$attributes['data-t9_file_code']])) {
                $files_options = Files::optionsStatic([
                    'where' => [
                        't9_file_code' => $attributes['data-t9_file_code']
                    ]
                ]);
                self::$cached_t9_files[$attributes['data-t9_file_code']] = current($files_options);
            }
            // generate tag
            $children = \HTML::tag(self::removeSystemDataAttributes($attributes) + [
                'tag' => 'img',
                'class' => 'nf_img',
                'src' => self::$cached_t9_files[$attributes['data-t9_file_code']]['url'] ?? self::$cached_t9_files[$attributes['data-t9_file_code']]['aws_url'] ?? self::$cached_t9_files[$attributes['data-t9_file_code']]['file_url'],
                'alt' => self::$cached_t9_files[$attributes['data-t9_file_code']]['name'],
            ]);
            $has_children = true;
        } elseif (isset($attributes['data-variable'])) {
            $variable = Parameters::processSpecifiedParameters(
                $attributes['data-variable'],
                $options['page_parameters'],
                $options['test_data'] ?? [],
            );
            $variable = Parameters::processSpecifiedTemplate(
                $variable,
                $options['page_parameters'],
                $options['test_data'] ?? []
            );
            $children = $variable;
            $has_children = true;
        }
        // generate tag
        $tag_attributes = HTMLRenderersCommonBase::generateAttributes(self::removeSystemDataAttributes($attributes), $item['t9_pagdom_dom_tag_name']);
        $result = '<' . $item['t9_pagdom_dom_tag_name'] . ($tag_attributes ? (' ' . $tag_attributes) : '');
        if (in_array($item['t9_pagdom_dom_tag_name'], HTMLRenderersCommonHTML5::$self_closing_tags)) {
            $result .= ' />';
        } else {
            $result .= '>';
            // add children
            if ($has_children) {
                $result .= $children;
            }
            // debug
            //$result.= print_r2($attributes, '', true);
            // closing tag
            $result .= '</' . $item['t9_pagdom_dom_tag_name'] . '>';
        }
        return $result;
    }

    /**
     * Remove system data attributes
     *
     * @param array|string $attributes
     * @return array
     */
    protected static function removeSystemDataAttributes(array|string $attributes): array
    {
        if (is_string($attributes)) {
            $attributes = json_decode($attributes, true);
        }
        unset(
            $attributes['data-html'],
            $attributes['data-no_children'],
            $attributes['data-element_type'],
            $attributes['data-no_up_down'],
            $attributes['data-t9_texts_code'],
            $attributes['data-t9_links_code'],
            $attributes['data-t9_file_code'],
            $attributes['data-grandpa_dom_id'],
            $attributes['data-variable'],
        );
        return $attributes ?? [];
    }

    /**
     * Render SMS template
     *
     * @param int $t9_smstemplate_id
     * @param int|null $collection_id
     * @param array $options
     *      int in_group_id
     * @return mixed
     */
    public static function renderSMSTemplate(int $t9_smstemplate_id, int|null $collection_id = -1, array $options = []): mixed
    {
        // load page
        $sms_template = SMSTemplates::getStatic([
            'where' => [
                't9_smstemplate_tenant_id' => \Tenant::id(),
                't9_smstemplate_id' => $t9_smstemplate_id,
            ],
        ]);
        if (empty($sms_template['data'])) {
            throw new \Exception('SMS template not found!');
        } else {
            $sms_template = current($sms_template['data']);
        }
        // get group from model
        if (empty($options['in_group_id'])) {
            $options['in_group_id'] = $sms_template['t9_smstemplate_in_group_id'];
        }
        $options['render_html_preview'] ??= false;
        // preload test data
        $test_data = [];
        $collection_model = ShareableGroups::getSingleStatic([
            'where' => [
                'sm_sharegrp_code' => $sms_template['t9_smstemplate_sm_sharegrp_code'],
            ]
        ])['sm_sharegrp_collection_model_code'];
        if (!empty($collection_model)) {
            if ($collection_id === -1) {
                $collection_id = $sms_template['t9_smstemplate_sm_sharegrp_collection_id'];
            }
            if ($collection_id) {
                $collection_data = \Factory::model($collection_model, true)->getByID($collection_id);
                if (!empty($collection_data['data'])) {
                    $test_data = current($collection_data['data']);
                }
            }
        }
        // plain message goes into test data!!!
        $test_data['__nf_message_plain'] = $options['__nf_message_plain'] ?? null;
        if (!empty($test_data['__nf_message_plain'])) {
            // strip html
            $test_data['__nf_message_plain'] = strip_tags2($test_data['__nf_message_plain']);
            // if message is present we wrap it into new line
            $test_data['__nf_message_plain'] = trim($test_data['__nf_message_plain']) . "\n\n";
        }
        // sort dom elements
        $details = $sms_template['\Numbers\Templates\Forms\Model\SMSTemplate\Details'];
        array_key_sort($details, ['t9_smstemdet_order' => SORT_ASC]);
        // parameters
        $parameters = [];
        foreach ($sms_template['\Numbers\Templates\Forms\Model\SMSTemplate\Parameters'] ?? [] as $k => $v) {
            $parameters[$v['t9_smstemparam_name']] = $v['t9_smstemparam_sm_sharefield_code'];
        }
        // render parts
        $html = '';
        $messages = [];
        $message_index = 0;
        foreach ($details as $k => $v) {
            $one_result = self::renderSMSOneDetail($v, [
                'test_data' => $test_data,
                'page_parameters' => $parameters,
                'in_group_id' => $options['in_group_id'] ?? null,
            ]);
            if ($options['render_html_preview']) {
                $html .= $one_result['text'];
            } else {
                $html .= $one_result['text'];
                if (!empty($one_result['media'])) {
                    $message_index++;
                    $messages[$message_index]['media'] = $one_result['media'];
                    $message_index++;
                    continue;
                }
                if (!isset($messages[$message_index]['text'])) {
                    $messages[$message_index]['text'] = '';
                }
                $messages[$message_index]['text'] .= $one_result['text'];
            }
        }
        // render template
        $style = <<<TTT
.nf_img {
    height: auto;
    max-width: 100%;
}
.nf_phone_container {
    width: 360px;
    margin: 0 auto;
}
TTT;
        $template = File::read(__DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'Template' . DIRECTORY_SEPARATOR . 'SMSPreviewTemplate.html');
        $full_html = str_replace(
            [
                '<% title %>',
                '<% style %>',
                '<% body %>',
            ],
            [
                'SMS Template',
                $style,
                '<div class="nf_phone_container">' . nl2br2($html) . '</div>',
            ],
            $template
        );
        // return values
        if (empty($options['render_html_preview'])) {
            return [
                'success' => true,
                'error' => [],
                'messages' => array_values($messages),
                'html' => $html,
                'full_html' =>  $full_html,
            ];
        }
        return $full_html;
    }

    /**
     * Render SMS one detail
     *
     * @param array $item
     * @param array $options
     *      array page_parameters
     *      array test_data
     * @return array
     */
    protected static function renderSMSOneDetail(array $item, array $options = []): array
    {
        $result = [
            'success' => false,
            'error' => [],
            'text' => '',
            'media' => '',
        ];
        if ($item['t9_smstemdet_t9_smsdettype_code'] == 'T9_FILES') {
            $files_options = Files::optionsStatic([
                'where' => [
                    't9_file_id' => $item['t9_smstemdet_t9_detail_document_id'],
                ]
            ]);
            $files_options = current(array: $files_options);
            $result['text'] = \HTML::img([
                'class' => 'nf_img',
                'src' => $files_options['url'] ?? $files_options['aws_url'] ?? $files_options['file_url'],
                'alt' => $files_options['name'],
                'width' => '100%',
            ]);
            $result['media'] =  $files_options['url'] ?? $files_options['aws_url'] ?? $files_options['file_url'];
            $result['success'] = true;
        } elseif ($item['t9_smstemdet_t9_smsdettype_code'] == 'T9_TEXTS') {
            $texts_options = Texts::optionsStatic([
                'where' => [
                    't9_text_id' => $item['t9_smstemdet_t9_detail_document_id'],
                    'in_group_id' => $options['in_group_id'] ?? null,
                ]
            ]);
            $texts_item = current($texts_options);
            // process parameters
            $result['text'] = Parameters::processSpecifiedParameters(
                $texts_item['content_wysiwyg'],
                $texts_item['content_parameters'],
                $options['test_data'] ?? []
            );
            $result['success'] = true;
        } elseif ($item['t9_smstemdet_t9_smsdettype_code'] == 'T9_CONTENT') {
            $result['text'] = Parameters::processSpecifiedParameters(
                $item['t9_smstemdet_content_wysiwyg'],
                $options['page_parameters'],
                $options['test_data'],
            );
            $result['success'] = true;
        } else {
            $result['text'] = print_r2($item, '', true);
        }
        return $result;
    }

    /**
     * Render WhatsApp template
     *
     * @param int $t9_wapptemplate_id
     * @param int|null $collection_id
     * @param array $options
     *      int in_group_id
     * @return mixed
     */
    public static function renderWhatsAppTemplate(int $t9_wapptemplate_id, int|null $collection_id = -1, array $options = []): mixed
    {
        // load page
        $wa_template = WhatsAppTemplates::getStatic([
            'where' => [
                't9_wapptemplate_tenant_id' => \Tenant::id(),
                't9_wapptemplate_id' => $t9_wapptemplate_id,
            ],
        ]);
        if (empty($wa_template['data'])) {
            throw new \Exception('WhatsApp template not found!');
        } else {
            $wa_template = current($wa_template['data']);
        }
        // get group from model
        if (empty($options['in_group_id'])) {
            $options['in_group_id'] = $wa_template['t9_wapptemplate_in_group_id'];
        }
        $options['render_html_preview'] ??= false;
        // preload test data
        $test_data = [];
        $collection_model = ShareableGroups::getSingleStatic([
            'where' => [
                'sm_sharegrp_code' => $wa_template['t9_wapptemplate_sm_sharegrp_code'],
            ]
        ])['sm_sharegrp_collection_model_code'];
        if (!empty($collection_model)) {
            if ($collection_id === -1) {
                $collection_id = $wa_template['t9_wapptemplate_sm_sharegrp_collection_id'];
            }
            if ($collection_id) {
                $collection_data = \Factory::model($collection_model, true)->getByID($collection_id);
                if (!empty($collection_data['data'])) {
                    $test_data = current($collection_data['data']);
                }
            }
        }
        // plain message goes into test data!!!
        $test_data['__nf_message_plain'] = $options['__nf_message_plain'] ?? null;
        if (!empty($test_data['__nf_message_plain'])) {
            // strip html
            $test_data['__nf_message_plain'] = strip_tags2($test_data['__nf_message_plain']);
            // if message is present we wrap it into new line
            $test_data['__nf_message_plain'] = trim($test_data['__nf_message_plain']) . "\n\n";
        }
        // parameters
        $parameters = [];
        foreach ($wa_template['\Numbers\Templates\Forms\Model\WhatsAppTemplate\Parameters'] ?? [] as $k => $v) {
            $parameters[$v['t9_wapptemparam_name']] = $v['t9_wapptemparam_sm_sharefield_code'];
        }
        // render parts
        $html = '';
        $messages = [];
        $message_index = 0;
        $html = $messages[$message_index]['text'] = Parameters::processSpecifiedParameters(
            $wa_template['t9_wapptemplate_content_wysiwyg'],
            $parameters,
            $test_data,
        );
        // render template
        $style = <<<TTT
.nf_img {
    height: auto;
    max-width: 100%;
}
.nf_phone_container {
    width: 360px;
    margin: 0 auto;
}
TTT;
        $template = File::read(__DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'Template' . DIRECTORY_SEPARATOR . 'SMSPreviewTemplate.html');
        $full_html = str_replace(
            [
                '<% title %>',
                '<% style %>',
                '<% body %>',
            ],
            [
                'WhatsApp Template',
                $style,
                '<div class="nf_phone_container">' . nl2br2($html) . '</div>',
            ],
            $template
        );
        // return values
        if (empty($options['render_html_preview'])) {
            return [
                'success' => true,
                'error' => [],
                'messages' => array_values($messages),
                'html' => $html,
                'full_html' =>  $full_html,
                'content_sid' => $wa_template['t9_wapptemplate_content_sid'],
                'content_variables' => Parameters::processSpecifiedParameterValues($parameters, $test_data),
            ];
        }
        return $full_html;
    }
}
