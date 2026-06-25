<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\Forms\Controller;

use Object\Controller\Permission;
use Object\Form\Wrapper\Import;
use Numbers\Frontend\HTML\Renderers\Common\HTML5;
//use Numbers\Frontend\Components\Select\Numbers\Base as SelectBase;
use Numbers\Templates\Forms\DataSource\Texts;
use Numbers\Backend\Db\Common\Model\Shareable\Groups as ShareableGroups;
use Numbers\Templates\Forms\DataSource\Files;
use Numbers\Templates\Forms\DataSource\Links;
use Numbers\Templates\Forms\Helper\Renderer;
use Numbers\Backend\Db\Common\Model\Shareable\Fields;

class Pages extends Permission
{
    public function actionIndex()
    {
        $form = new \Numbers\Templates\Forms\Form\List2\Pages([
            'input' => \Request::input()
        ]);
        echo $form->render();
    }
    public function actionEdit()
    {
        $form = new \Numbers\Templates\Forms\Form\Pages([
            'input' => \Request::input()
        ]);
        echo $form->render();
    }
    public function actionImport()
    {
        $form = new Import([
            'model' => '\Numbers\Templates\Forms\Form\Pages',
            'input' => \Request::input()
        ]);
        echo $form->render();
    }
    public function actionPreview()
    {
        // render page
        $result = Renderer::renderHTMLPage((int) \Request::input('t9_page_id'), -1, [
            '__nf_message_plain' => 'Test message!!!',
            'in_group_id' => \Request::input('in_group_id'),
        ]);
        \Layout::renderAs($result, 'text/html', ['extension' => 'plain']);
    }

    #[\View(array('type' => 'react', 'component' => 'PageHTMLEditor', 'root' => 'numbers_controller_and_view', 'path' => '/Numbers/Templates/Forms/View/PageHTMLEditor.template.react.tsx'))]
    public function actionHTMLEditor()
    {
        // no styles layout
        \Layout::setTemplateSettings('no_styles');
        // input and loads
        $input = \Request::input();
        if ($input['t9_page_id'] ?? false) {
            $page_data = \Numbers\Templates\Forms\Model\Collection\Pages::getStatic([
                'where' => [
                    't9_page_tenant_id' => \Tenant::id(),
                    't9_page_id' => $input['t9_page_id'],
                ],
            ]) ?? [];
        }
        if (empty($page_data)) {
            throw new \Exception('Page not found!');
        } else {
            $page_data = current($page_data['data']);
        }
        // load assets
        //SelectBase::initialize();
        // preload options
        $texts_options = Texts::optionsStatic([
            'where' => [
                't9_text_sm_sharegrp_code' => $page_data['t9_page_sm_sharegrp_code'],
            ]
        ]);
        $files_options = Files::optionsStatic([
            'where' => [
                't9_file_t9_filetype_code' => ['LOGO_UPLOADED', 'IMAGE_UPLOADED', 'IMAGE_URL']
            ]
        ]);
        $links_options = Links::optionsStatic([
            'where' => [
                't9_link_sm_sharegrp_code' => $page_data['t9_page_sm_sharegrp_code'],
            ]
        ]);
        $shareable_options = Fields::optionsStatic([
            'where' => [
                'sm_sharefield_sm_sharegrp_code' => [$page_data['t9_page_sm_sharegrp_code'], 'NF::GLOBALS'],
                'sm_sharefield_disabled' => 0,
            ]
        ]);
        $shareable_values = [];
        foreach ($shareable_options as $k => $v) {
            $shareable_values[] = [ // '{{' . $k . '}}'
                'id' => '{{' . $k . '}}',
                'name' => $v['name']
            ];
        }
        // preload test data
        $test_data = [];
        $collection_model = ShareableGroups::getSingleStatic([
            'where' => [
                'sm_sharegrp_code' => $page_data['t9_page_sm_sharegrp_code'],
            ]
        ])['sm_sharegrp_collection_model_code'];
        if (!empty($collection_model)) {
            $collection_data = \Factory::model($collection_model, true)->getByID($page_data['t9_page_sm_sharegrp_collection_id']);
            if (!empty($collection_data['data'])) {
                $test_data = current($collection_data['data']);
            }
        }
        // render
        echo \Template::renderStatic(\Template::REACT_TSX, '/Numbers/Templates/Forms/View/PageHTMLEditor.template.react.tsx', [
            '__root' => 'numbers_controller_and_view',
            '__component' => 'PageHTMLEditor',
            '__load' => ['Internalization', 'Users'],
            '__localStorage' => ['Internalization.Settings' => 'i18n', 'Users.BearerToken' => ''],
            // parameters
            'sm_frontend_tag_with_attributes' => HTML5::$tag_specific,
            'sm_frontend_tag_global_attributes' => HTML5::$global,
            // options
            'page_type' => ($page_data['t9_page_t9_pagtype_code'] == 'EMAIL' ? 'email' : 'web'),
            'page_data' => $page_data,
            'test_data' => $test_data,
            // presets
            'texts_options' => $texts_options,
            'files_options' => $files_options,
            'links_options' => $links_options,
            'shareable_options' => $shareable_options,
            'shareable_values' => $shareable_values,
        ]);
    }
}
