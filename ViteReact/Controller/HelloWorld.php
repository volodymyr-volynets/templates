<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\ViteReact\Controller;

use Object\Controller;

class HelloWorld extends Controller
{
    public $title = 'Hello World';

    #[\View(array('type' => 'react', 'component' => 'HelloWorld', 'root' => 'numbers_controller_and_view', 'path' => '/Numbers/Templates/ViteReact/View/Template/HelloWorld.template.react.tsx'))]
    public function actionIndex()
    {
        $this->layout('default', ['site' => 'vite_react_ts_6_2_0']);
        echo \Template::renderStatic(\Template::REACT_TSX, '/Numbers/Templates/ViteReact/View/Template/HelloWorld.template.react.tsx', [
            '__root' => 'numbers_controller_and_view',
            '__component' => 'HelloWorld',
            'sentance' => 'It works!',
        ]);
    }

    #[\View(array('type' => 'react', 'component' => 'Menu', 'root' => 'numbers_top_menu', 'path' => '/Numbers/Templates/ViteReact/View/Template/Menu.template.react.tsx'))]
    public function actionMenu()
    {
        // nothing
    }

    #[\View(array('type' => 'react', 'component' => 'Footer', 'root' => 'numbers_footer', 'path' => '/Numbers/Templates/ViteReact/View/Template/Footer.template.react.tsx'))]
    public function actionFooter()
    {
        // nothing
    }

    #[\View(array('type' => 'react', 'component' => 'Title', 'root' => 'numbers_controller_title', 'path' => '/Numbers/Templates/ViteReact/View/Template/Title.template.react.tsx'))]
    public function actionTitle()
    {
        // nothing
    }

    #[\View(array('type' => 'react', 'component' => 'FormsExtra', 'root' => 'numbers_controller_extra', 'path' => '/Numbers/Templates/ViteReact/View/Template/FormsExtra.template.react.tsx'))]
    public function actionFormsExtra()
    {
        // nothing
    }
}
