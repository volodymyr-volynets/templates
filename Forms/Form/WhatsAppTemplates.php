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
use Numbers\Backend\Db\Common\Model\Shareable\Groups;

class WhatsAppTemplates extends Base
{
    public $form_link = 't9_whatsapp_templates';
    public $module_code = 'T9';
    public $title = 'T/9 WhatsApp Templates Form';
    public $options = [
        'segment' => self::SEGMENT_FORM,
        'actions' => [
            'refresh' => true,
            'back' => true,
            'new' => true,
            'import' => true,
        ]
    ];
    public $containers = [
        'top' => ['default_row_type' => 'grid', 'order' => 100],
        'tabs' => ['default_row_type' => 'grid', 'order' => 500, 'type' => 'tabs'],
        'buttons' => ['default_row_type' => 'grid', 'order' => 900],
        'parameters_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Templates\Forms\Model\WhatsAppTemplate\Parameters',
            'details_pk' => ['t9_wapptemparam_name'],
            'details_cannot_delete' => false,
            'required' => false,
            'order' => 35000,
        ],
        'groups_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Templates\Forms\Model\WhatsAppTemplate\Groups',
            'details_pk' => ['t9_wapptemgrp_t9_group_id'],
            'order' => 35000,
        ],
    ];
    public $rows = [
        'tabs' => [
            'general' => ['order' => 100, 'label_name' => 'General'],
            'parameters' => ['order' => 200, 'label_name' => 'Parameters'],
            'content' => ['order' => 250, 'label_name' => 'Content'],
            'groups' => ['order' => 300, 'label_name' => 'Groups'],
        ],
    ];
    public $elements = [
        'top' => [
            't9_wapptemplate_id' => [
                't9_wapptemplate_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Template #', 'domain' => 'template_id_sequence', 'percent' => 50, 'navigation' => true],
                't9_wapptemplate_code' => ['order' => 2, 'label_name' => 'Code', 'domain' => 'group_code', 'null' => true, 'required' => 'c', 'percent' => 45, 'navigation' => true],
                't9_wapptemplate_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            't9_wapptemplate_name' => [
                't9_wapptemplate_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 100, 'required' => true],
            ],
        ],
        'tabs' => [
            'general' => [
                'general' => ['container' => 'general_container', 'order' => 100]
            ],
            'parameters' => [
                'parameters' => ['container' => 'parameters_container', 'order' => 100]
            ],
            'content' => [
                'content' => ['container' => 'content_container', 'order' => 100]
            ],
            'groups' => [
                'groups' => ['container' => 'groups_container', 'order' => 100],
            ],
        ],
        'general_container' => [
            't9_wapptemplate_module_code' => [
                't9_wapptemplate_module_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Module', 'domain' => 'module_code', 'null' => true, 'required' => true, 'percent' => 50, 'method' => 'select', 'options_model' => '\Numbers\Backend\System\Modules\Model\Modules'],
                't9_wapptemplate_sm_sharegrp_code' => ['order' => 3, 'label_name' => 'Shareable Group', 'domain' => 'code', 'null' => true, 'required' => true, 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\Backend\Db\Common\Model\Shareable\Groups', 'options_params' => ['sm_sharegrp_disabled' => 0], 'onchange' => 'this.form.submit();'],
                't9_wapptemplate_sm_sharegrp_collection_id' => ['order' => 4, 'label_name' => 'Shareable Collection #', 'domain' => 'big_id', 'null' => true, 'required' => false, 'percent' => 25],
            ],
            't9_wapptemplate_in_group_id' => [
                't9_wapptemplate_in_group_id' => ['order' => 1, 'row_order' => 200, 'label_name' => 'I/N Group #', 'domain' => 'group_id', 'null' => true, 'required' => true, 'percent' => 50, 'method' => 'select', 'options_model' => '\Numbers\Internalization\Internalization\Model\Groups', 'onchange' => 'this.form.submit();'],
            ]
        ],
        'parameters_container' => [
            'row1' => [
                't9_wapptemparam_name' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Name', 'domain' => 'name', 'null' => true, 'required' => true, 'percent' => 50, 'onblur' => 'this.form.submit();'],
                't9_wapptemparam_sm_sharefield_code' => ['order' => 2, 'label_name' => 'Field', 'domain' => 'code', 'null' => true, 'required' => true, 'percent' => 50, 'method' => 'select', 'tree' => true, 'searchable' => true, 'options_model' => '\Numbers\Backend\Db\Common\DataSource\Shareable\Fields::optionsGrouped', 'options_params' => ['include_global_fields' => 1], 'options_depends' => ['sm_sharefield_sm_sharegrp_code' => 'parent::t9_wapptemplate_sm_sharegrp_code'], 'onchange' => 'this.form.submit();'],
            ]
        ],
        'content_container' => [
            't9_wapptemplate_content_wysiwyg' => [
                't9_wapptemplate_content_wysiwyg' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Content', 'domain' => 'content', 'null' => true, 'required' => true, 'percent' => 100, 'method' => 'textarea', 'rows' => 5],
            ],
            't9_wapptemplate_content_sid' => [
                't9_wapptemplate_content_sid' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Content SID', 'domain' => 'code', 'null' => true, 'required' => true, 'percent' => 100],
            ]
        ],
        'groups_container' => [
            'row1' => [
                't9_wapptemgrp_t9_group_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Group', 'domain' => 'group_id', 'required' => true, 'null' => true, 'percent' => 95, 'method' => 'select', 'options_model' => '\Numbers\Templates\Forms\Model\Groups::optionsActive', 'onchange' => 'this.form.submit();'],
                't9_wapptemgrp_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'T9 WhatsApp Templates',
        'model' => '\Numbers\Templates\Forms\Model\WhatsAppTemplates',
        'details' => [
            '\Numbers\Templates\Forms\Model\WhatsAppTemplate\Parameters' => [
                'name' => 'T9 WhatsApp Template Parameters',
                'pk' => ['t9_wapptemparam_tenant_id', 't9_wapptemparam_t9_wapptemplate_id', 't9_wapptemparam_name'],
                'type' => '1M',
                'map' => ['t9_wapptemplate_tenant_id' => 't9_wapptemparam_tenant_id', 't9_wapptemplate_id' => 't9_wapptemparam_t9_wapptemplate_id']
            ],
            '\Numbers\Templates\Forms\Model\WhatsAppTemplate\Groups' => [
                'name' => 'T9 WhatsApp Template Groups',
                'pk' => ['t9_wapptemgrp_tenant_id', 't9_wapptemgrp_t9_wapptemplate_id', 't9_wapptemgrp_t9_group_id'],
                'type' => '1M',
                'map' => ['t9_wapptemplate_tenant_id' => 't9_wapptemgrp_tenant_id', 't9_wapptemplate_id' => 't9_wapptemgrp_t9_wapptemplate_id'],
            ],
        ]
    ];
    public $subforms = [
        't9_whatsapp_template_send_test_message' => [
            'form' => '\Numbers\Templates\Forms\Form\WhatsAppTemplate\WhatsAppTemplateSendTestMessage',
            'label_name' => 'Send Test Message',
            'icon' => 'fa-solid fa-sms',
            'actions' => [
                'new' => ['name' => 'Send Test Message', 'append' => true, 'icon' => 'fa-solid fa-sms'],
            ],
            'bypass_hidden_from_input_fields' => [
                't9_wapptemplate_id',
            ],
            'button_to_submit' => '__submit_reset',
        ],
    ];
    public $loc = [
        'NF.Message.UsageExample' => '{name} - usage example.',
    ];

    public function refresh(\Object\Form\Base & $form)
    {
        if ($form->values['t9_wapptemplate_id']) {
            $form->options['actions']['preview'] = [
                'href' => \Request::redirect('/Numbers/Templates/Forms/Controller/WhatsAppTemplates/_Preview', null, [
                    't9_wapptemplate_id' => $form->values['t9_wapptemplate_id'],
                ], [
                    'return_value' => true,
                ]),
                'value' => loc('NF.Form.Preview', 'Preview'),
                'icon' => 'fa-regular fa-file-image',
            ];
        }
    }

    public function validate(\Object\Form\Base & $form)
    {
        // shareable collection id
        if ($form->values['t9_wapptemplate_sm_sharegrp_collection_id']) {
            $form->validateQuickRequired('t9_wapptemplate_sm_sharegrp_code');
            if (!$form->hasErrors()) {
                $collection_model = Groups::getSingleStatic([
                    'where' => [
                        'sm_sharegrp_code' => $form->values['t9_wapptemplate_sm_sharegrp_code'],
                    ]
                ])['sm_sharegrp_collection_model_code'];
                if (!empty($collection_model)) {
                    $collection_data = \Factory::model($collection_model, true)->getByID($form->values['t9_wapptemplate_sm_sharegrp_collection_id']);
                    if (!$collection_data['success'] || empty($collection_data['data'])) {
                        $form->error(DANGER, loc('NF.Error.InvalidValues', 'Invalid value(s)!'), 't9_wapptemplate_sm_sharegrp_collection_id');
                    }
                } else {
                    $form->error(DANGER, loc('NF.Error.InvalidValues', 'Invalid value(s)!'), 't9_wapptemplate_sm_sharegrp_code');
                }
            }
        }
        // generate new sequence
        if (empty($form->values['t9_wapptemplate_code'])) {
            $form->values['t9_wapptemplate_code'] = Sequence::nextval('DEFAULT', 'WAT', 'T9', \Tenant::id(), true);
        }
    }

    public function overrideDetailValue(& $form, & $options, & $value, & $neighbouring_values)
    {
        if ($options['options']['field_name'] == 't9_wapptemparam_name') {
            if (!empty($neighbouring_values['t9_wapptemparam_name'])) {
                $options['options']['description'] = loc('NF.Message.UsageExample', '{name} - usage example.', [
                    'name' => '{{' . $neighbouring_values['t9_wapptemparam_name'] . '}}',
                ]);
            }
        }
    }
}
