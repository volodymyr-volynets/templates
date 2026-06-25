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

class Layouts extends Permission
{
    public function actionIndex()
    {
        $form = new \Numbers\Templates\Forms\Form\List2\Layouts([
            'input' => \Request::input()
        ]);
        echo $form->render();
    }
    public function actionEdit()
    {
        $form = new \Numbers\Templates\Forms\Form\Layouts([
            'input' => \Request::input()
        ]);
        echo $form->render();
    }
    public function actionImport()
    {
        $form = new Import([
            'model' => '\Numbers\Templates\Forms\Form\Layouts',
            'input' => \Request::input()
        ]);
        echo $form->render();
    }
}
