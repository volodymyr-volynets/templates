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

class SMSTemplates extends Base
{
    public $form_link = 't9_sms_templates';
    public $module_code = 'T9';
    public $title = 'T/9 SMS Templates Form';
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
            'details_key' => '\Numbers\Templates\Forms\Model\SMSTemplate\Parameters',
            'details_pk' => ['t9_smstemparam_name'],
            'details_cannot_delete' => false,
            'required' => false,
            'order' => 35000,
        ],
        'groups_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Templates\Forms\Model\SMSTemplate\Groups',
            'details_pk' => ['t9_smstemgrp_t9_group_id'],
            'order' => 35000,
        ],
        'details_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Templates\Forms\Model\SMSTemplate\Details',
            'details_pk' => ['t9_smstemdet_id'],
            'details_autoincrement' => ['t9_smstemdet_id'],
            'order' => 35000,
            'required' => true,
        ],
    ];
    public $rows = [
        'tabs' => [
            'general' => ['order' => 100, 'label_name' => 'General'],
            'parameters' => ['order' => 200, 'label_name' => 'Parameters'],
            'details' => ['order' => 250, 'label_name' => 'Details'],
            'groups' => ['order' => 300, 'label_name' => 'Groups'],
        ],
    ];
    public $elements = [
        'top' => [
            't9_smstemplate_id' => [
                't9_smstemplate_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Template #', 'domain' => 'template_id_sequence', 'percent' => 50, 'navigation' => true],
                't9_smstemplate_code' => ['order' => 2, 'label_name' => 'Code', 'domain' => 'group_code', 'null' => true, 'required' => 'c', 'percent' => 45, 'navigation' => true],
                't9_smstemplate_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            't9_smstemplate_name' => [
                't9_smstemplate_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 100, 'required' => true],
            ],
        ],
        'tabs' => [
            'general' => [
                'general' => ['container' => 'general_container', 'order' => 100]
            ],
            'parameters' => [
                'parameters' => ['container' => 'parameters_container', 'order' => 100]
            ],
            'details' => [
                'details' => ['container' => 'details_container', 'order' => 100]
            ],
            'groups' => [
                'groups' => ['container' => 'groups_container', 'order' => 100],
            ],
        ],
        'general_container' => [
            't9_smstemplate_module_code' => [
                't9_smstemplate_module_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Module', 'domain' => 'module_code', 'null' => true, 'required' => true, 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\Backend\System\Modules\Model\Modules'],
                't9_smstemplate_t9_smstemtype_code' => ['order' => 2, 'label_name' => 'Type', 'domain' => 'group_code', 'null' => true, 'required' => true, 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\Templates\Forms\Model\SMSTemplate\SMSTemplateTypes', 'options_options' => ['i18n' => 'skip_sorting'], 'onchange' => 'this.form.submit();'],
                't9_smstemplate_sm_sharegrp_code' => ['order' => 3, 'label_name' => 'Shareable Group', 'domain' => 'code', 'null' => true, 'required' => true, 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\Backend\Db\Common\Model\Shareable\Groups', 'options_params' => ['sm_sharegrp_disabled' => 0], 'onchange' => 'this.form.submit();'],
                't9_smstemplate_sm_sharegrp_collection_id' => ['order' => 4, 'label_name' => 'Shareable Collection #', 'domain' => 'big_id', 'null' => true, 'required' => false, 'percent' => 25],
            ],
            't9_smstemplate_in_group_id' => [
                't9_smstemplate_in_group_id' => ['order' => 1, 'row_order' => 200, 'label_name' => 'I/N Group #', 'domain' => 'group_id', 'null' => true, 'required' => true, 'percent' => 50, 'method' => 'select', 'options_model' => '\Numbers\Internalization\Internalization\Model\Groups', 'onchange' => 'this.form.submit();'],
            ]
        ],
        'parameters_container' => [
            'row1' => [
                't9_smstemparam_name' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Name', 'domain' => 'name', 'null' => true, 'required' => true, 'percent' => 50, 'onblur' => 'this.form.submit();'],
                't9_smstemparam_sm_sharefield_code' => ['order' => 2, 'label_name' => 'Field', 'domain' => 'code', 'null' => true, 'required' => true, 'percent' => 50, 'method' => 'select', 'tree' => true, 'searchable' => true, 'options_model' => '\Numbers\Backend\Db\Common\DataSource\Shareable\Fields::optionsGrouped', 'options_params' => ['include_global_fields' => 1], 'options_depends' => ['sm_sharefield_sm_sharegrp_code' => 'parent::t9_smstemplate_sm_sharegrp_code'], 'onchange' => 'this.form.submit();'],
            ]
        ],
        'groups_container' => [
            'row1' => [
                't9_smstemgrp_t9_group_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Group', 'domain' => 'group_id', 'required' => true, 'null' => true, 'percent' => 95, 'method' => 'select', 'options_model' => '\Numbers\Templates\Forms\Model\Groups::optionsActive', 'onchange' => 'this.form.submit();'],
                't9_smstemgrp_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5],
            ]
        ],
        'details_container' => [
            'row1' => [
                't9_smstemdet_t9_smsdettype_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Type', 'domain' => 'group_code', 'null' => true, 'required' => true, 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\Templates\Forms\Model\SMSTemplate\SMSDetailTypes', 'options_options' => ['i18n' => 'skip_sorting'], 'onchange' => 'this.form.submit();'],
                't9_smstemdet_t9_detail_document_id' => ['order' => 2, 'label_name' => 'Document #', 'domain' => 'big_id', 'null' => true, 'required' => 'c', 'percent' => 45, 'method' => 'select'],
                't9_smstemdet_order' => ['order' => 3, 'label_name' => 'Order', 'domain' => 'order', 'null' => true, 'required' => true, 'percent' => 25],
                't9_smstemdet_inactive' => ['order' => 4, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5],
            ],
            'row2' => [
                't9_smstemdet_content_wysiwyg' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Content', 'domain' => 'content', 'null' => true, 'required_if_set' => ['t9_smstemdet_t9_smsdettype_code' => 'T9_CONTENT'], 'percent' => 100, 'method' => 'textarea', 'rows' => 5],
            ],
            self::HIDDEN => [
                't9_smstemdet_id' => ['order' => 1, 'label_name' => 'Detail #', 'domain' => 'detail_id', 'null' => true, 'method' => 'hidden'],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'T9 SMS Templates',
        'model' => '\Numbers\Templates\Forms\Model\SMSTemplates',
        'details' => [
            '\Numbers\Templates\Forms\Model\SMSTemplate\Parameters' => [
                'name' => 'T9 SMS Template Parameters',
                'pk' => ['t9_smstemparam_tenant_id', 't9_smstemparam_t9_smstemplate_id', 't9_smstemparam_name'],
                'type' => '1M',
                'map' => ['t9_smstemplate_tenant_id' => 't9_smstemparam_tenant_id', 't9_smstemplate_id' => 't9_smstemparam_t9_smstemplate_id']
            ],
            '\Numbers\Templates\Forms\Model\SMSTemplate\Groups' => [
                'name' => 'T9 SMS Template Groups',
                'pk' => ['t9_smstemgrp_tenant_id', 't9_smstemgrp_t9_smstemplate_id', 't9_smstemgrp_t9_group_id'],
                'type' => '1M',
                'map' => ['t9_smstemplate_tenant_id' => 't9_smstemgrp_tenant_id', 't9_smstemplate_id' => 't9_smstemgrp_t9_smstemplate_id'],
            ],
            '\Numbers\Templates\Forms\Model\SMSTemplate\Details' => [
                'name' => 'T9 SMS Template Details',
                'pk' => ['t9_smstemdet_tenant_id', 't9_smstemdet_t9_smstemplate_id', 't9_smstemdet_id'],
                'type' => '1M',
                'map' => ['t9_smstemplate_tenant_id' => 't9_smstemdet_tenant_id', 't9_smstemplate_id' => 't9_smstemdet_t9_smstemplate_id'],
            ]
        ]
    ];
    public $subforms = [
        't9_sms_template_send_test_message' => [
            'form' => '\Numbers\Templates\Forms\Form\SMSTemplate\SMSTemplateSendTestMessage',
            'label_name' => 'Send Test Message',
            'icon' => 'fa-solid fa-sms',
            'actions' => [
                'new' => ['name' => 'Send Test Message', 'append' => true, 'icon' => 'fa-solid fa-sms'],
            ],
            'bypass_hidden_from_input_fields' => [
                't9_smstemplate_id',
            ],
            'button_to_submit' => '__submit_reset',
        ],
    ];
    public $loc = [
        'NF.Message.UsageExample' => '{name} - usage example.',
    ];

    public function refresh(\Object\Form\Base & $form)
    {
        if ($form->values['t9_smstemplate_id']) {
            $form->options['actions']['preview'] = [
                'href' => \Request::redirect('/Numbers/Templates/Forms/Controller/SMSTemplates/_Preview', null, [
                    't9_smstemplate_id' => $form->values['t9_smstemplate_id'],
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
        if ($form->values['t9_smstemplate_sm_sharegrp_collection_id']) {
            $form->validateQuickRequired('t9_smstemplate_sm_sharegrp_code');
            if (!$form->hasErrors()) {
                $collection_model = Groups::getSingleStatic([
                    'where' => [
                        'sm_sharegrp_code' => $form->values['t9_smstemplate_sm_sharegrp_code'],
                    ]
                ])['sm_sharegrp_collection_model_code'];
                if (!empty($collection_model)) {
                    $collection_data = \Factory::model($collection_model, true)->getByID($form->values['t9_smstemplate_sm_sharegrp_collection_id']);
                    if (!$collection_data['success'] || empty($collection_data['data'])) {
                        $form->error(DANGER, loc('NF.Error.InvalidValues', 'Invalid value(s)!'), 't9_smstemplate_sm_sharegrp_collection_id');
                    }
                } else {
                    $form->error(DANGER, loc('NF.Error.InvalidValues', 'Invalid value(s)!'), 't9_smstemplate_sm_sharegrp_code');
                }
            }
        }
        // details
        foreach ($form->values['\Numbers\Templates\Forms\Model\SMSTemplate\Details'] as $k => $v) {
            if (empty($v['t9_smstemdet_t9_smsdettype_code'])) {
                continue;
            }
            if ($v['t9_smstemdet_t9_smsdettype_code'] != 'T9_CONTENT') {
                $form->validateQuickRequired(['\Numbers\Templates\Forms\Model\SMSTemplate\Details', $k, 't9_smstemdet_t9_detail_document_id']);
            }
        }
        // generate new sequence
        if (empty($form->values['t9_smstemplate_code'])) {
            $form->values['t9_smstemplate_code'] = Sequence::nextval('DEFAULT', 'SMS', 'T9', \Tenant::id(), true);
        }
    }

    public function overrideDetailValue(& $form, & $options, & $value, & $neighbouring_values)
    {
        if ($options['options']['field_name'] == 't9_smstemdet_t9_detail_document_id') {
            if (!empty($neighbouring_values['t9_smstemdet_t9_smsdettype_code'])) {
                if ($neighbouring_values['t9_smstemdet_t9_smsdettype_code'] == 'T9_TEXTS') {
                    $options['options']['options_model'] = '\Numbers\Templates\Forms\Model\Texts::optionsActive';
                    $options['options']['options_params'] = ['t9_text_t9_txttype_code' => 'TEXT'];
                } elseif ($neighbouring_values['t9_smstemdet_t9_smsdettype_code'] == 'T9_FILES') {
                    $options['options']['options_model'] = '\Numbers\Templates\Forms\Model\Files::optionsActive';
                } else {
                    $options['options']['readonly'] = true;
                    $options['options']['options_model'] = null;
                }
            }
        }
        if ($options['options']['field_name'] == 't9_smstemdet_content_wysiwyg') {
            if (($neighbouring_values['t9_smstemdet_t9_smsdettype_code'] ?? '') == 'T9_CONTENT') {
                // nothing
            } else {
                $options['options']['row_hidden'] = true;
            }
        }
        if ($options['options']['field_name'] == 't9_smstemparam_name') {
            if (!empty($neighbouring_values['t9_smstemparam_name'])) {
                $options['options']['description'] = loc('NF.Message.UsageExample', '{name} - usage example.', [
                    'name' => '<% ' . $neighbouring_values['t9_smstemparam_name'] . ' %>',
                ]);
            }
        }
    }
}
