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
use Numbers\Templates\Forms\Helper\Renderer;

class WhatsAppTemplates extends Permission
{
    public function actionIndex()
    {
        $form = new \Numbers\Templates\Forms\Form\List2\WhatsAppTemplates([
            'input' => \Request::input()
        ]);
        echo $form->render();
    }
    public function actionEdit()
    {
        $form = new \Numbers\Templates\Forms\Form\WhatsAppTemplates([
            'input' => \Request::input()
        ]);
        echo $form->render();
    }
    public function actionImport()
    {
        $form = new Import([
            'model' => '\Numbers\Templates\Forms\Form\WhatsAppTemplates',
            'input' => \Request::input()
        ]);
        echo $form->render();
    }
    public function actionPreview()
    {
        // render sms template
        $result = Renderer::renderWhatsAppTemplate((int) \Request::input('t9_wapptemplate_id'), -1, [
            'in_group_id' => \Request::input('in_group_id'),
            'render_html_preview' => true,
        ]);
        \Layout::renderAs($result, 'text/html', ['extension' => 'plain']);
    }
}
