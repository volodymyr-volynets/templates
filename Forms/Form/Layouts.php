<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\Forms\Form;

use Object\Form\Wrapper\Base;
use Numbers\Tenants\Tenants\Helper\Sequence;

class Layouts extends Base
{
    public $form_link = 'au_layouts';
    public $module_code = 'T9';
    public $title = 'T/9 Layouts Form';
    public $options = [
        'segment' => self::SEGMENT_FORM,
        'actions' => [
            'refresh' => true,
            'back' => true,
            'new' => true,
            'import' => true
        ]
    ];
    public $containers = [
        'top' => ['default_row_type' => 'grid', 'order' => 100],
        'buttons' => ['default_row_type' => 'grid', 'order' => 900]
    ];
    public $rows = [];
    public $elements = [
        'top' => [
            't9_layout_code' => [
                't9_layout_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Code', 'domain' => 'layout_code', 'null' => true, 'required' => 'c', 'percent' => 95, 'navigation' => true],
                't9_layout_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            't9_layout_name' => [
                't9_layout_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 100, 'required' => true],
            ],
            't9_layout_module_code' => [
                't9_layout_module_code' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Module Code', 'domain' => 'module_code', 'null' => true, 'required' => true, 'method' => 'select', 'options_model' => '\Numbers\Backend\System\Modules\Model\Modules'],
                't9_layout_t9_laytype_code' => ['order' => 2, 'label_name' => 'Type', 'domain' => 'group_code', 'null' => true, 'required' => true, 'method' => 'select', 'options_model' => '\Numbers\Templates\Forms\Model\Layout\LayoutTypes'],
            ],
            't9_layout_template_path' => [
                't9_layout_template_path' => ['order' => 1, 'row_order' => 400, 'label_name' => 'Template Path', 'domain' => 'file_path', 'null' => true, 'percent' => 50, 'readonly' => true],
                't9_layout_template_model' => ['order' => 2, 'label_name' => 'Template Model', 'domain' => 'model', 'null' => true, 'percent' => 50, 'readonly' => true],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'T9 Layouts',
        'model' => '\Numbers\Templates\Forms\Model\Layouts'
    ];

    public function validate(& $form)
    {
        // generate new sequence
        if (empty($form->values['t9_layout_code'])) {
            $form->values['t9_layout_code'] = Sequence::nextval('DEFAULT', 'LAY', 'T9', \Tenant::id(), true);
        }
    }
}
