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
use Numbers\Templates\Forms\Helper\Parameters;

class Links extends Base
{
    public $form_link = 't9_links';
    public $module_code = 'T9';
    public $title = 'T/9 Links Form';
    public $options = [
        'segment' => self::SEGMENT_FORM,
        'actions' => [
            'refresh' => true,
            'back' => true,
            'new' => true,
            'import' => true
        ],
    ];
    public $containers = [
        'top' => ['default_row_type' => 'grid', 'order' => 100],
        'tabs' => ['default_row_type' => 'grid', 'order' => 500, 'type' => 'tabs'],
        'buttons' => ['default_row_type' => 'grid', 'order' => 900],
        'parameters_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Templates\Forms\Model\Link\Parameters',
            'details_pk' => ['t9_lnkparam_name'],
            'details_cannot_delete' => false,
            'required' => false,
            'order' => 35000
        ],
        'groups_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Templates\Forms\Model\Link\Groups',
            'details_pk' => ['t9_lnkgrp_t9_group_id'],
            'order' => 35000
        ],
    ];
    public $rows = [
        'tabs' => [
            'general' => ['order' => 100, 'label_name' => 'General'],
            'parameters' => ['order' => 200, 'label_name' => 'Parameters'],
            'groups' => ['order' => 300, 'label_name' => 'Groups'],
        ],
    ];
    public $elements = [
        'top' => [
            't9_link_id' => [
                't9_link_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Link #', 'domain' => 'link_id_sequence', 'percent' => 50, 'navigation' => true],
                't9_link_code' => ['order' => 2, 'label_name' => 'Code', 'domain' => 'group_code', 'null' => true, 'required' => 'c', 'percent' => 45, 'navigation' => true],
                't9_link_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            't9_link_name' => [
                't9_link_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 100, 'required' => true],
            ],
        ],
        'tabs' => [
            'general' => [
                'general' => ['container' => 'general_container', 'order' => 100]
            ],
            'parameters' => [
                'parameters' => ['container' => 'parameters_container', 'order' => 100]
            ],
            'groups' => [
                'groups' => ['container' => 'groups_container', 'order' => 100],
            ],
        ],
        'general_container' => [
            't9_link_module_code' => [
                't9_link_module_code' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Module', 'domain' => 'module_code', 'null' => true, 'required' => true, 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\Backend\System\Modules\Model\Modules'],
                't9_link_t9_linktype_code' => ['order' => 2, 'label_name' => 'Type', 'domain' => 'group_code', 'null' => true, 'required' => true, 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\Templates\Forms\Model\Link\LinkTypes'],
                't9_link_sm_sharegrp_code' => ['order' => 3, 'label_name' => 'Shareable Group', 'domain' => 'code', 'null' => true, 'required' => true, 'percent' => 50, 'method' => 'select', 'options_model' => '\Numbers\Backend\Db\Common\Model\Shareable\Groups', 'options_params' => ['sm_sharegrp_disabled' => 0], 'onchange' => 'this.form.submit();'],
            ],
            't9_link_url' => [
                't9_link_url' => ['order' => 1, 'row_order' => 400, 'label_name' => 'URL', 'domain' => 'url', 'null' => true, 'required' => true, 'percent' => 100, 'skip_html_entities' => true],
            ]
        ],
        'parameters_container' => [
            'row1' => [
                't9_lnkparam_name' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Name', 'domain' => 'name', 'null' => true, 'required' => true, 'percent' => 50, 'onblur' => 'this.form.submit();'],
                't9_lnkparam_sm_sharefield_code' => ['order' => 2, 'label_name' => 'Field', 'domain' => 'code', 'null' => true, 'required' => true, 'percent' => 50, 'method' => 'select', 'tree' => true, 'searchable' => true, 'options_model' => '\Numbers\Backend\Db\Common\DataSource\Shareable\Fields::optionsGrouped', 'options_params' => ['include_global_fields' => 1], 'options_depends' => ['sm_sharefield_sm_sharegrp_code' => 'parent::t9_link_sm_sharegrp_code'], 'onchange' => 'this.form.submit();'],
            ]
        ],
        'groups_container' => [
            'row1' => [
                't9_lnkgrp_t9_group_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Group', 'domain' => 'group_id', 'required' => true, 'null' => true, 'percent' => 95, 'method' => 'select', 'options_model' => '\Numbers\Templates\Forms\Model\Groups::optionsActive', 'onchange' => 'this.form.submit();'],
                't9_lnkgrp_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'T9 Links',
        'model' => '\Numbers\Templates\Forms\Model\Links',
        'details' => [
            '\Numbers\Templates\Forms\Model\Link\Parameters' => [
                'name' => 'T9 Link Parameters',
                'pk' => ['t9_lnkparam_tenant_id', 't9_lnkparam_t9_link_id', 't9_lnkparam_name'],
                'type' => '1M',
                'map' => ['t9_link_tenant_id' => 't9_lnkparam_tenant_id', 't9_link_id' => 't9_lnkparam_t9_link_id']
            ],
            '\Numbers\Templates\Forms\Model\Link\Groups' => [
                'name' => 'T9 Link Groups',
                'pk' => ['t9_lnkgrp_tenant_id', 't9_lnkgrp_t9_link_id', 't9_lnkgrp_t9_group_id'],
                'type' => '1M',
                'map' => ['t9_link_tenant_id' => 't9_lnkgrp_tenant_id', 't9_link_id' => 't9_lnkgrp_t9_link_id'],
            ]
        ]
    ];

    public function validate(\Object\Form\Base & $form)
    {
        // if we have parameters
        if (strpos($form->values['t9_link_url'] ?? '', '{') !== false) {
            $parameters = array_extract_values_by_key($form->values['\Numbers\Templates\Forms\Model\Link\Parameters'] ?? [], 't9_lnkparam_name') ?? [];
            foreach (Parameters::getParameterList($form->values['t9_link_url']) as $v) {
                if (!in_array($v, $parameters)) {
                    $form->error(DANGER, loc('NF.Message.UnknownParameter', 'Unknown parameter: {parameter}!', [
                        'parameter' => $v,
                    ]), 't9_link_url');
                }
            }
        }
        // generate new sequence
        if (empty($form->values['t9_link_code'])) {
            $form->values['t9_link_code'] = Sequence::nextval('DEFAULT', 'LNK', 'T9', \Tenant::id(), true);
        }
    }

    public function overrideDetailValue(& $form, & $options, & $value, & $neighbouring_values)
    {
        if ($options['options']['field_name'] == 't9_lnkparam_name') {
            if (!empty($neighbouring_values['t9_lnkparam_name'])) {
                $options['options']['description'] = loc('NF.Message.UsageExample', '{name} - usage example.', [
                    'name' => '<% ' . $neighbouring_values['t9_lnkparam_name'] . ' %>',
                ]);
            }
        }
    }
}
