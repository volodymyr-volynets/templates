<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\Forms\Form\WhatsAppTemplate;

use Object\Form\Wrapper\Base;
use Numbers\Templates\Forms\Helper\Renderer;
use Numbers\Templates\Forms\Helper\Sender;

class WhatsAppTemplateSendTestMessage extends Base
{
    public $form_link = 't9_whatsapp_template_send_test_message';
    public $module_code = 'T9';
    public $title = 'T/9 WhatsApp Template Send Test Message Form';
    public $options = [
        'actions' => [
            'refresh' => true,
        ]
    ];
    public $containers = [
        'top' => ['default_row_type' => 'grid', 'order' => 100],
        'buttons' => ['default_row_type' => 'grid', 'order' => 900]
    ];
    public $rows = [];
    public $elements = [
        'top' => [
            't9_wapptemplate_id' => [
                't9_wapptemplate_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Template #', 'domain' => 'template_id', 'null' => true, 'percent' => 100, 'readonly' => true],
            ],
            't9_wapptemplate_sm_sharegrp_code' => [
                't9_wapptemplate_sm_sharegrp_collection_id' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Shareable Collection #', 'domain' => 'big_id', 'null' => true, 'required' => true, 'percent' => 100, 'method' => 'select', 'searchable' => true],
            ],
            '__phone' => [
                '__phone' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Override Phone', 'domain' => 'phone', 'validator_method' => '\Object\Validator\WhatsApp::validate', 'null' => true, 'required' => true, 'percent' => 50],
                '__sender_phone' => ['order' => 2, 'label_name' => 'Sender Phone', 'domain' => 'phone', 'validator_method' => '\Object\Validator\WhatsApp::validate', 'null' => true, 'required' => true, 'percent' => 50],
            ],
            '__nf_message_plain' => [
                '__nf_message_plain' => ['order' => 1, 'row_order' => 400, 'label_name' => 'Message (Plain)', 'domain' => 'message', 'null' => true, 'percent' => 100, 'method' => 'textarea', 'rows' => 3],
            ],
            self::HIDDEN => [
                't9_wapptemplate_sm_sharegrp_code' => ['order' => 1, 'label_name' => 'Shareable Group', 'domain' => 'code', 'null' => true, 'method' => 'hidden'],
            ]
        ],
        'buttons' => [
            self::BUTTONS => [
                self::BUTTON_SUBMIT => self::BUTTON_SUBMIT_DATA,
            ]
        ]
    ];
    public $collection = [
        'name' => 'T9 WhatsApp Templates',
        'readonly' => true,
        'model' => '\Numbers\Templates\Forms\Model\WhatsAppTemplates'
    ];

    public function validate(& $form)
    {

    }

    public function submit(& $form)
    {
        $result = Sender::sendWhatsAppMessage(
            $form->values['t9_wapptemplate_id'],
            $form->values['t9_wapptemplate_sm_sharegrp_collection_id'],
            $form->values['__phone'],
            [
                '__nf_message_plain' => $form->values['__nf_message_plain'],
                '__whatsapp' => true,
                '__sender_phone' => $form->values['__sender_phone'],
            ],
        );
        if (!$result['success']) {
            $form->error(DANGER, $result['error']);
        } else {
            $form->error(SUCCESS, loc('NF.Form.Success', 'Success!'));
        }
    }

    public function overrideFieldValue(& $form, & $options, & $value, & $neighbouring_values)
    {
        if ($options['options']['field_name'] == 't9_wapptemplate_sm_sharegrp_collection_id') {
            if ($form->values['t9_wapptemplate_sm_sharegrp_code'] == 'AU::FIELDS') {
                $options['options']['options_model'] = '\Numbers\Audiences\Audiences\Model\Contacts::optionsActive';
            }
        }
    }
}
