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
use Numbers\Internalization\Internalization\Model\Groups;
use Google\Cloud\Translate\V2\TranslateClient;
use Numbers\Internalization\Internalization\Manager\Localization;
use Numbers\Templates\Forms\Helper\Parameters;

class Texts extends Base
{
    public $form_link = 't9_texts';
    public $module_code = 'T9';
    public $title = 'T/9 Texts Form';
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
        'tabs' => ['default_row_type' => 'grid', 'order' => 500, 'type' => 'tabs'],
        'buttons' => ['default_row_type' => 'grid', 'order' => 900],
        'parameters_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Templates\Forms\Model\Text\Parameters',
            'details_pk' => ['t9_txtparam_name'],
            'details_cannot_delete' => false,
            'required' => false,
            'order' => 35000
        ],
        'groups_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Templates\Forms\Model\Text\Groups',
            'details_pk' => ['t9_txtgrp_t9_group_id'],
            'order' => 35000
        ],
        'localizations_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Templates\Forms\Model\Text\Localizations',
            'details_pk' => ['t9_txtloc_in_group_id'],
            'order' => 35000,
            'required' => true,
        ]
    ];
    public $rows = [
        'tabs' => [
            'general' => ['order' => 100, 'label_name' => 'General'],
            'parameters' => ['order' => 200, 'label_name' => 'Parameters'],
            'localizations' => ['order' => 250, 'label_name' => 'Localizations'],
            'groups' => ['order' => 300, 'label_name' => 'Groups'],
        ],
    ];
    public $elements = [
        'top' => [
            't9_text_id' => [
                't9_text_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Link #', 'domain' => 'link_id_sequence', 'percent' => 50, 'navigation' => true],
                't9_text_code' => ['order' => 2, 'label_name' => 'Code', 'domain' => 'group_code', 'null' => true, 'required' => 'c', 'percent' => 45, 'navigation' => true],
                't9_text_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            't9_text_name' => [
                't9_text_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 100, 'required' => true],
            ],
        ],
        'tabs' => [
            'general' => [
                'general' => ['container' => 'general_container', 'order' => 100]
            ],
            'parameters' => [
                'parameters' => ['container' => 'parameters_container', 'order' => 100]
            ],
            'localizations' => [
                'localizations' => ['container' => 'localizations_container', 'order' => 100]
            ],
            'groups' => [
                'groups' => ['container' => 'groups_container', 'order' => 100],
            ],
        ],
        'general_container' => [
            't9_text_module_code' => [
                't9_text_module_code' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Module', 'domain' => 'module_code', 'null' => true, 'required' => true, 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\Backend\System\Modules\Model\Modules'],
                't9_text_t9_txttype_code' => ['order' => 2, 'label_name' => 'Type', 'domain' => 'group_code', 'null' => true, 'required' => true, 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\Templates\Forms\Model\Text\TextTypes', 'onchange' => 'this.form.submit();'],
                't9_text_sm_sharegrp_code' => ['order' => 3, 'label_name' => 'Shareable Group', 'domain' => 'code', 'null' => true, 'required' => true, 'percent' => 50, 'method' => 'select', 'options_model' => '\Numbers\Backend\Db\Common\Model\Shareable\Groups', 'options_params' => ['sm_sharegrp_disabled' => 0], 'onchange' => 'this.form.submit();'],
            ],
        ],
        'parameters_container' => [
            'row1' => [
                't9_txtparam_name' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Name', 'domain' => 'name', 'null' => true, 'required' => true, 'percent' => 50, 'onblur' => 'this.form.submit();'],
                't9_txtparam_sm_sharefield_code' => ['order' => 2, 'label_name' => 'Field', 'domain' => 'code', 'null' => true, 'required' => true, 'percent' => 50, 'method' => 'select', 'tree' => true, 'searchable' => true, 'options_model' => '\Numbers\Backend\Db\Common\DataSource\Shareable\Fields::optionsGrouped', 'options_params' => ['include_global_fields' => 1], 'options_depends' => ['sm_sharefield_sm_sharegrp_code' => 'parent::t9_text_sm_sharegrp_code'], 'onchange' => 'this.form.submit();'],
            ]
        ],
        'groups_container' => [
            'row1' => [
                't9_txtgrp_t9_group_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Group', 'domain' => 'group_id', 'required' => true, 'null' => true, 'percent' => 95, 'method' => 'select', 'options_model' => '\Numbers\Templates\Forms\Model\Groups::optionsActive', 'onchange' => 'this.form.submit();'],
                't9_txtgrp_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5],
            ]
        ],
        'localizations_container' => [
            'row1' => [
                't9_txtloc_in_group_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Group #', 'domain' => 'group_id', 'null' => true, 'required' => true, 'percent' => 75, 'method' => 'select', 'details_unique_select' => true, 'options_model' => '\Numbers\Internalization\Internalization\Model\Groups', 'onchange' => 'this.form.submit();'],
                't9_txtloc_primary' => ['order' => 2, 'label_name' => 'Primary', 'type' => 'boolean', 'percent' => 20],
                't9_txtloc_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5],
            ],
            'row2' => [
                't9_txtloc_content_wysiwyg' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Content', 'domain' => 'content', 'null' => true, 'required' => true, 'percent' => 75, 'method' => 'wysiwyg'],
                '__button_translate' => ['order' => 2, 'label_name' => 'Buttons', 'type' => 'varchar', 'percent' => 25, 'custom_renderer' => 'self::renderTranslateButton'],
            ],
            self::HIDDEN => [
                't9_txtloc_in_language_code' => ['order' => 1, 'label_name' => 'Language Code', 'domain' => 'language_code', 'null' => true, 'method' => 'hidden'],
                't9_txtloc_in_locale_code' => ['order' => 2, 'label_name' => 'Locale Code', 'domain' => 'locale_code', 'null' => true, 'method' => 'hidden'],
                '__button_translate_flag' => ['order' => 3, 'label_name' => 'Translate Flag', 'type' => 'boolean', 'null' => true, 'method' => 'hidden'],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'T9 Texts',
        'model' => '\Numbers\Templates\Forms\Model\Texts',
        'details' => [
            '\Numbers\Templates\Forms\Model\Text\Parameters' => [
                'name' => 'T9 Text Parameters',
                'pk' => ['t9_txtparam_tenant_id', 't9_txtparam_t9_text_id', 't9_txtparam_name'],
                'type' => '1M',
                'map' => ['t9_text_tenant_id' => 't9_txtparam_tenant_id', 't9_text_id' => 't9_txtparam_t9_text_id']
            ],
            '\Numbers\Templates\Forms\Model\Text\Groups' => [
                'name' => 'T9 Text Groups',
                'pk' => ['t9_txtgrp_tenant_id', 't9_txtgrp_t9_text_id', 't9_txtgrp_t9_group_id'],
                'type' => '1M',
                'map' => ['t9_text_tenant_id' => 't9_txtgrp_tenant_id', 't9_text_id' => 't9_txtgrp_t9_text_id'],
            ],
            '\Numbers\Templates\Forms\Model\Text\Localizations' => [
                'name' => 'T9 Text Localizations',
                'pk' => ['t9_txtloc_tenant_id', 't9_txtloc_t9_text_id', 't9_txtloc_in_group_id'],
                'type' => '1M',
                'map' => ['t9_text_tenant_id' => 't9_txtloc_tenant_id', 't9_text_id' => 't9_txtloc_t9_text_id'],
            ]
        ]
    ];
    public $loc = [
        'NF.Message.UsageExample' => '{name} - usage example.',
    ];
    public $preloaded_groups = null;

    public function preload(\Object\Form\Base & $form)
    {
        if ($this->preloaded_groups == null) {
            $this->preloaded_groups = Groups::getStatic([
                'pk' => ['in_group_id']
            ]);
        }
        return true;
    }

    public function refresh(\Object\Form\Base & $form)
    {
        $translate_to = false;
        $translate_key = false;
        $translate_text = false;
        $translate_from = false;
        foreach ($form->values['\Numbers\Templates\Forms\Model\Text\Localizations'] as $k => & $v) {
            if (!empty($v['__button_translate_flag'])) {
                $translate_to = $v['t9_txtloc_in_group_id'];
                $translate_key = $k;
            }
            if (!$translate_text && !empty($v['t9_txtloc_primary'])) {
                $translate_text = $v['t9_txtloc_content_wysiwyg'];
                $translate_from = $v['t9_txtloc_in_group_id'];
            }
        }
        if ($translate_to && $translate_from && $translate_text) {
            // init translator
            $translate = new TranslateClient([
                'key' => \Application::get('google.api.api_key'),
            ]);
            $from_language = $this->preloaded_groups[$translate_from]['in_group_locale_code'];
            $to_language = $this->preloaded_groups[$translate_to]['in_group_locale_code'];
            $translated = Localization::translateOne(
                $translate,
                $translate_text,
                $from_language,
                $to_language,
            );
            $form->values['\Numbers\Templates\Forms\Model\Text\Localizations'][$translate_key]['t9_txtloc_content_wysiwyg'] = $translated;
        }
    }

    public function validate(\Object\Form\Base & $form)
    {
        foreach ($form->values['\Numbers\Templates\Forms\Model\Text\Localizations'] as $k => & $v) {
            if (!empty($v['t9_txtloc_in_group_id'])) {
                $v['t9_txtloc_in_language_code'] = $this->preloaded_groups[$v['t9_txtloc_in_group_id']]['in_group_language_code'];
                $v['t9_txtloc_in_locale_code'] = $this->preloaded_groups[$v['t9_txtloc_in_group_id']]['in_group_locale_code'];
            }
        }
        // primary localization
        $primary_localization_id = $form->validateDetailsPrimaryColumn(
            '\Numbers\Templates\Forms\Model\Text\Localizations',
            't9_txtloc_primary',
            't9_txtloc_inactive',
            't9_txtloc_in_group_id'
        );
        // if we have parameters
        $parameters = array_extract_values_by_key($form->values['\Numbers\Templates\Forms\Model\Text\Parameters'] ?? [], 't9_txtparam_name') ?? [];
        foreach ($form->values['\Numbers\Templates\Forms\Model\Text\Localizations'] as $k => & $v) {
            foreach (Parameters::getParameterList($v['t9_txtloc_content_wysiwyg']) as $v2) {
                if (!in_array($v2, $parameters)) {
                    $form->error(DANGER, loc('NF.Message.UnknownParameter', 'Unknown parameter: {parameter}!', [
                        'parameter' => $v2,
                    ]), '\Numbers\Templates\Forms\Model\Text\Localizations[' . $k . '][t9_txtloc_content_wysiwyg]');
                }
            }
        }
        // generate new sequence
        if (empty($form->values['t9_text_code'])) {
            $form->values['t9_text_code'] = Sequence::nextval('DEFAULT', 'TXT', 'T9', \Tenant::id(), true);
        }
    }

    public function overrideDetailValue(& $form, & $options, & $value, & $neighbouring_values)
    {
        if ($options['options']['field_name'] == 't9_txtloc_content_wysiwyg') {
            if ($form->values['t9_text_t9_txttype_code'] == 'TEXT') {
                $options['options']['method'] = 'textarea';
                $options['options']['rows'] = 6;
            } else {
                $options['options']['method'] = 'wysiwyg';
            }
        }
        if ($options['options']['field_name'] == 't9_txtparam_name') {
            if (!empty($neighbouring_values['t9_txtparam_name'])) {
                $options['options']['description'] = loc('NF.Message.UsageExample', '{name} - usage example.', [
                    'name' => '<% ' . $neighbouring_values['t9_txtparam_name'] . ' %>',
                ]);
            }
        }
    }

    public function renderTranslateButton(& $form, & $options, & $value, & $neighbouring_values)
    {
        if (empty($neighbouring_values['t9_txtloc_primary']) && !empty($neighbouring_values['t9_txtloc_in_group_id'])) {
            return \HTML::button(['type' => 'primary', 'onclick' => "$('#{$options['options']['id']}_flag').val(1);$('#form_t9_texts_element___submit_hidden_button').click();", 'value' => loc('NF.Form.Translate', 'Translate')]);
        } else {
            return '';
        }
    }
}
