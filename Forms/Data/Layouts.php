<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\Forms\Data;

use Object\Import;

class Layouts extends Import
{
    public $data = [
        'layouts' => [
            'options' => [
                'pk' => ['t9_layout_tenant_id', 't9_layout_code'],
                'model' => '\Numbers\Templates\Forms\Model\Layouts',
                'method' => 'save'
            ],
            'data' => [
                [
                    't9_layout_tenant_id' => null,
                    't9_layout_code' => 'T9::SYSTEM_EMAILS',
                    't9_layout_name' => 'T/9 System Emails',
                    't9_layout_module_code' => 'T9',
                    't9_layout_t9_laytype_code' => 'SYSTEM_EMAILS',
                    't9_layout_template_path' => './Layout/RevealEmail.template.php',
                    't9_layout_template_model' => '\Numbers\Templates\Forms\Email\SystemEmailTemplate',
                    't9_layout_inactive' => 0,
                ],
            ]
        ],
    ];
}
