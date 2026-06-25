<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\HTML\UnitTests;

use PHPUnit\Framework\TestCase;
use Numbers\Templates\HTML\Base as TemplateBase;

class Base extends TestCase
{
    /**
     * Init
     */
    public function testInitialize()
    {
        // tenant
        $tenant_id = (int) \Application::get('phpunit.tenant_default_id');
        $this->assertEquals(true, !empty($tenant_id));
        \Tenant::setOverrideTenantId($tenant_id);
        // db
        \Db::backendInitializedStatic('default', true);
        // configuration
        \Configuration::initDefaultLinks();
    }

    private $data = [
        'test_01_if' => true,
        'test_02_if_elseif' => true,
        'test_03_if_else' => true,
        // variables
        'test_04_name' => 'Numbers Framework',
        'test_05_name' => '"Numbers Framework"',
        'test_06_json' => ['key' => 'Numbers', "values" => 'Framework'],
        // isset
        'test_07_isset' => true,
        'test_08_isset_else' => null,
        // !isset
        'test_09_not_isset' => null,
        'test_10_not_isset_else' => true,
        // empty
        'test_12_empty' => '0',
        'test_13_empty_else' => '1',
        // !empty
        'test_14_not_empty' => '1',
        'test_15_not_empty_else' => false,
        // unless
        'test_18_unless' => false,
        'test_19_unless_else' => true,
        // foreach
        'test_21_foreach' => ['one', 'two', 'three'],
        // compact
        'test_22_compact_welcome' => 'Welcome to our site!',
        'test_22_compact_by' => 'Numbers Framework team!',
    ];

    /**
     * Test \Numbers\Frontend\Template\Base class
     */
    public function testHtmlTemplateBase()
    {
        $template = new TemplateBase();
        $html = $template->render(\Template::HTML, '/Numbers/Templates/HTML/UnitTests/View/test.template.php', $this->data);
        $saved_result = __dir__ . '/View/test.template.result';
        $saved_old = __dir__ . '/View/Old/test.template.result';
        file_put_contents($saved_result, $html);
        if (!file_exists($saved_old)) {
            file_put_contents($saved_old, $html);
        }
        $this->assertEquals($html, file_get_contents($saved_old), 'Template content differs?');
    }

    /**
     * Test \Template class
     */
    public function testHtmlTemplateClass()
    {
        $object = new \Template(\Template::HTML);
        $object->assign('test_other', true);
        $html = $object->render('/Numbers/Templates/HTML/UnitTests/View/test.template.php', $this->data);
        $saved_old = __dir__ . '/View/Old/test.template.result';
        $this->assertEquals($html, file_get_contents($saved_old), 'Template content differs?');
    }
}
