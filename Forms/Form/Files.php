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
use Numbers\Templates\Forms\Model\File\FileTypes;
use Numbers\Users\Documents\Base\Model\Catalogs;

class Files extends Base
{
    public $form_link = 't9_files';
    public $module_code = 'T9';
    public $title = 'T/9 Files Form';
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
        'groups_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Templates\Forms\Model\File\Groups',
            'details_pk' => ['t9_filgrp_t9_group_id'],
            'order' => 35000
        ],
    ];
    public $rows = [
        'tabs' => [
            'general' => ['order' => 100, 'label_name' => 'General'],
            'groups' => ['order' => 200, 'label_name' => 'Groups'],
        ],
    ];
    public $elements = [
        'top' => [
            't9_file_id' => [
                't9_file_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'File #', 'domain' => 'file_id_sequence', 'percent' => 50, 'navigation' => true],
                't9_file_code' => ['order' => 2, 'label_name' => 'Code', 'domain' => 'group_code', 'null' => true, 'required' => 'c', 'percent' => 45, 'navigation' => true],
                't9_file_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            't9_file_name' => [
                't9_file_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 100, 'required' => true],
            ],
        ],
        'tabs' => [
            'general' => [
                'general' => ['container' => 'general_container', 'order' => 100],
            ],
            'groups' => [
                'groups' => ['container' => 'groups_container', 'order' => 100],
            ],
        ],
        'general_container' => [
            't9_file_t9_filetype_code' => [
                't9_file_t9_filetype_code' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Type', 'domain' => 'group_code', 'null' => true, 'required' => true, 'method' => 'select', 'options_model' => '\Numbers\Templates\Forms\Model\File\FileTypes', 'options_options' => ['i18n' => 'skip_sorting'], 'onchange' => 'this.form.submit();'],
            ],
            '__logo_upload' => [
                't9_file_dt_catalog_code' => ['order' => 1, 'row_order' => 400, 'label_name' => 'D/T Catalog Code', 'domain' => 'group_code', 'null' => true, 'required' => 'c', 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\Users\Documents\Base\Model\Catalogs'],
                '__logo_upload' => ['order' => 2, 'label_name' => 'Upload File', 'type' => 'mixed', 'percent' => 25, 'method' => 'file', 'validator_method' => '\Numbers\Users\Documents\Base\Validator\Files::validate', 'validator_params' => ['types' => ['__all']]],
                '__logo_preview' => ['order' => 3, 'label_name' => 'Preview File', 'percent' => 50, 'custom_renderer' => '\Numbers\Users\Documents\Base\Helper\Preview::renderPreview', 'preview_file_id' => 't9_file_dt_file_id'],
            ],
            't9_file_url' => [
                't9_file_url' => ['order' => 1, 'row_order' => 500, 'label_name' => 'URL', 'domain' => 'url', 'null' => true, 'required' => 'c'],
            ],
            't9_file_dimensions' => [
                't9_file_dimensions' => ['order' => 1, 'row_order' => 600, 'label_name' => 'Dimensions', 'domain' => 'file_dimensions', 'null' => true, 'required' => 'c'],
                't9_file_alt' => ['order' => 2, 'label_name' => 'Alt', 'domain' => 'name', 'null' => true, 'required' => 'c'],
            ],
            self::HIDDEN => [
                't9_file_dt_file_id' => ['order' => 1, 'label_name' => 'D/T File #', 'domain' => 'file_id', 'null' => true],
            ]
        ],
        'groups_container' => [
            'row1' => [
                't9_filgrp_t9_group_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Group', 'domain' => 'group_id', 'required' => true, 'null' => true, 'percent' => 95, 'method' => 'select', 'options_model' => '\Numbers\Templates\Forms\Model\Groups::optionsActive', 'onchange' => 'this.form.submit();'],
                't9_filgrp_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'T9 Files',
        'model' => '\Numbers\Templates\Forms\Model\Files',
        'details' => [
            '\Numbers\Templates\Forms\Model\File\Groups' => [
                'name' => 'T9 File Groups',
                'pk' => ['t9_filgrp_tenant_id', 't9_filgrp_t9_file_id', 't9_filgrp_t9_group_id'],
                'type' => '1M',
                'map' => ['t9_file_tenant_id' => 't9_filgrp_tenant_id', 't9_file_id' => 't9_filgrp_t9_file_id'],
            ]
        ]
    ];

    protected $type = null;

    public function loadType($type)
    {
        if ($this->type === null) {
            $this->type = FileTypes::getStatic()[$type] ?? null;
        }
    }

    public function validate(\Object\Form\Base & $form)
    {
        // preload type
        $this->loadType($form->values['t9_file_t9_filetype_code']);
        if ($this->type) {
            if ($this->type['t9_filetype_require_url']) {
                $form->validateQuickRequired('t9_file_url');
                $form->validateQuickRequired('t9_file_dimensions');
                $form->validateQuickRequired('t9_file_alt');
            } else {
                if (empty($form->values['t9_file_dt_file_id'])) {
                    $form->validateQuickRequired('__logo_upload');
                    $form->validateQuickRequired('t9_file_dt_catalog_code');
                }
            }
        }
        // file upload
        if (!$form->hasErrors() && $form->values['__logo_upload']) {
            $model = new \Numbers\Users\Documents\Base\Base();
            // fetch catalog
            $catalog = Catalogs::getSingleStatic([
                'where' => [
                    'dt_catalog_tenant_id' => \Tenant::id(),
                    'dt_catalog_code' => $form->values['t9_file_dt_catalog_code'],
                ],
            ]);
            // add file
            $result = $model->upload($form->values['__logo_upload'], $catalog);
            if (!$result['success']) {
                $form->error(DANGER, $result['error']);
                return;
            }
            $form->values['t9_file_dt_file_id'] = $result['file_id'];
        }
        // generate new sequence
        if (empty($form->values['t9_file_code'])) {
            $form->values['t9_file_code'] = Sequence::nextval('DEFAULT', 'FIL', 'T9', \Tenant::id(), true);
        }
    }

    public function overrideFieldValue(& $form, & $options, & $value, & $neighbouring_values)
    {
        $this->loadType($form->values['t9_file_t9_filetype_code']);
        if ($options['options']['field_name'] == '__logo_upload' || $options['options']['field_name'] == '__logo_preview') {
            if (!empty($this->type['t9_filetype_require_url'])) {
                $options['options']['row_class'] = 'grid_row_hidden';
            }
        }
        if ($options['options']['field_name'] == 't9_file_url' || $options['options']['field_name'] == 't9_file_dimensions') {
            if (empty($this->type['t9_filetype_require_url'])) {
                $options['options']['row_class'] = 'grid_row_hidden';
            }
        }
        if ($options['options']['field_name'] == '__logo_upload') {
            if (empty($this->type['t9_filetype_require_url'])) {
                if (!empty($this->type['t9_filetype_extensions'])) {
                    $options['options']['description'] = loc('NF.Form.ExtensionsWhich', 'Extensions: {extensions}.', [
                        'extensions' => $this->type['t9_filetype_extensions'],
                    ]);
                }
                if (!empty($this->type['t9_filetype_validator_params'])) {
                    $options['options']['validator_params'] = json_decode($this->type['t9_filetype_validator_params'], true);
                }
            }
        }
    }
}
