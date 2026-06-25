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

class Pages extends Base
{
    public $form_link = 't9_pages';
    public $module_code = 'T9';
    public $title = 'T/9 Pages Form';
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
            'details_key' => '\Numbers\Templates\Forms\Model\Page\Parameters',
            'details_pk' => ['t9_pagparam_name'],
            'details_cannot_delete' => false,
            'required' => false,
            'order' => 35000,
        ],
        'groups_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Templates\Forms\Model\Page\Groups',
            'details_pk' => ['t9_paggrp_t9_group_id'],
            'order' => 35000,
        ],
    ];
    public $rows = [
        'tabs' => [
            'general' => ['order' => 100, 'label_name' => 'General'],
            'parameters' => ['order' => 200, 'label_name' => 'Parameters'],
            'html' => ['order' => 265, 'label_name' => 'HTML'],
            'styles' => ['order' => 275, 'label_name' => 'Styles'],
            'groups' => ['order' => 300, 'label_name' => 'Groups'],
        ],
    ];
    public $elements = [
        'top' => [
            't9_page_id' => [
                't9_page_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Page #', 'domain' => 'page_id_sequence', 'percent' => 50, 'navigation' => true],
                't9_page_code' => ['order' => 2, 'label_name' => 'Code', 'domain' => 'group_code', 'null' => true, 'required' => 'c', 'percent' => 45, 'navigation' => true],
                't9_page_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            't9_page_name' => [
                't9_page_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 100, 'required' => true],
            ],
        ],
        'tabs' => [
            'general' => [
                'general' => ['container' => 'general_container', 'order' => 100]
            ],
            'parameters' => [
                'parameters' => ['container' => 'parameters_container', 'order' => 100]
            ],
            'html' => [
                'html' => ['container' => 'html_container', 'order' => 100]
            ],
            'styles' => [
                'styles' => ['container' => 'styles_container', 'order' => 100]
            ],
            'groups' => [
                'groups' => ['container' => 'groups_container', 'order' => 100],
            ],
        ],
        'general_container' => [
            't9_page_module_code' => [
                't9_page_module_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Module', 'domain' => 'module_code', 'null' => true, 'required' => true, 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\Backend\System\Modules\Model\Modules'],
                't9_page_t9_pagtype_code' => ['order' => 2, 'label_name' => 'Type', 'domain' => 'group_code', 'null' => true, 'required' => true, 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\Templates\Forms\Model\Page\PageTypes', 'onchange' => 'this.form.submit();'],
                't9_page_sm_sharegrp_code' => ['order' => 3, 'label_name' => 'Shareable Group', 'domain' => 'code', 'null' => true, 'required' => true, 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\Backend\Db\Common\Model\Shareable\Groups', 'options_params' => ['sm_sharegrp_disabled' => 0], 'onchange' => 'this.form.submit();'],
                't9_page_sm_sharegrp_collection_id' => ['order' => 4, 'label_name' => 'Shareable Collection #', 'domain' => 'big_id', 'null' => true, 'required' => false, 'percent' => 25],
            ],
            'project_separator_1' => [
                self::SEPARATOR_HORIZONTAL => ['order' => 1, 'row_order' => 200, 'label_name' => 'Project & Page', 'icon' => 'fa-solid fa-diagram-project', 'percent' => 100],
            ],
            't9_page_project_name' => [
                't9_page_project_name' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Project Name', 'domain' => 'name', 'null' => true, 'required' => true, 'percent' => 50, 'description' => 'Group pages by project name.'],
                't9_page_project_code' => ['order' => 2, 'label_name' => 'Project Code', 'domain' => 'project_code', 'null' => true, 'percent' => 50],
            ],
            't9_page_page_name' => [
                't9_page_page_name' => ['order' => 1, 'row_order' => 400, 'label_name' => 'Page Name', 'domain' => 'name', 'null' => true],
                't9_page_page_code' => ['order' => 2, 'label_name' => 'Page Code', 'domain' => 'page_code', 'null' => true],
            ]
        ],
        'parameters_container' => [
            'row1' => [
                't9_pagparam_name' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Name', 'domain' => 'name', 'null' => true, 'required' => true, 'percent' => 50, 'onblur' => 'this.form.submit();'],
                't9_pagparam_sm_sharefield_code' => ['order' => 2, 'label_name' => 'Field', 'domain' => 'code', 'null' => true, 'required' => true, 'percent' => 50, 'method' => 'select', 'tree' => true, 'searchable' => true, 'options_model' => '\Numbers\Backend\Db\Common\DataSource\Shareable\Fields::optionsGrouped', 'options_params' => ['include_global_fields' => 1], 'options_depends' => ['sm_sharefield_sm_sharegrp_code' => 'parent::t9_page_sm_sharegrp_code'], 'onchange' => 'this.form.submit();'],
            ]
        ],
        'groups_container' => [
            'row1' => [
                't9_paggrp_t9_group_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Group', 'domain' => 'group_id', 'required' => true, 'null' => true, 'percent' => 95, 'method' => 'select', 'options_model' => '\Numbers\Templates\Forms\Model\Groups::optionsActive', 'onchange' => 'this.form.submit();'],
                't9_paggrp_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5],
            ]
        ],
        'html_container' => [
            't9_page_html_content_wysiwyg' => [
                't9_page_html_content_wysiwyg' => ['order' => 1, 'row_order' => 100, 'label_name' => 'HTML Content', 'domain' => 'html_content', 'null' => true, 'method' => 'textarea', 'rows' => 20, 'set_tab_not_empty' => true],
            ]
        ],
        'styles_container' => [
            't9_page_css_styles' => [
                't9_page_css_styles' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Styles', 'domain' => 'html_css_styles', 'null' => true, 'method' => 'textarea', 'rows' => 20, 'set_tab_not_empty' => true],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'T9 Pages',
        'model' => '\Numbers\Templates\Forms\Model\Pages',
        'details' => [
            '\Numbers\Templates\Forms\Model\Page\Parameters' => [
                'name' => 'T9 Page Parameters',
                'pk' => ['t9_pagparam_tenant_id', 't9_pagparam_t9_page_id', 't9_pagparam_name'],
                'type' => '1M',
                'map' => ['t9_page_tenant_id' => 't9_pagparam_tenant_id', 't9_page_id' => 't9_pagparam_t9_page_id']
            ],
            '\Numbers\Templates\Forms\Model\Page\Groups' => [
                'name' => 'T9 Page Groups',
                'pk' => ['t9_paggrp_tenant_id', 't9_paggrp_t9_page_id', 't9_paggrp_t9_group_id'],
                'type' => '1M',
                'map' => ['t9_page_tenant_id' => 't9_paggrp_tenant_id', 't9_page_id' => 't9_paggrp_t9_page_id'],
            ],
        ]
    ];
    public $loc = [
        'NF.Message.UsageExample' => '{name} - usage example.',
    ];

    public function refresh(\Object\Form\Base & $form)
    {
        if ($form->values['t9_page_id']) {
            $form->options['actions']['HTMLEditor'] = [
                'href' => \Request::redirect('/Numbers/Templates/Forms/Controller/Pages/_HTMLEditor', null, [
                    't9_page_id' => $form->values['t9_page_id'],
                ], [
                    'return_value' => true,
                ]),
                'value' => loc('NF.Form.HTMLEditor', 'HTML Editor'),
                'icon' => 'fa-regular fa-edit',
                //'style' => 'color: red;'
            ];
            $form->options['actions']['preview'] = [
                'href' => \Request::redirect('/Numbers/Templates/Forms/Controller/Pages/_Preview', null, [
                    't9_page_id' => $form->values['t9_page_id'],
                ], [
                    'return_value' => true,
                ]),
                'value' => loc('NF.Form.Preview', 'Preview'),
                'icon' => 'fa-regular fa-file-image',
                //'style' => 'color: red;'
            ];
        }
        if (empty($form->values['t9_page_html_content_wysiwyg'])) {
            $html = '<div class="t9_container"><div class="t9_container_div"></div></div>';
            $form->values['t9_page_html_content_wysiwyg'] = \Format::formatHTML($html);
            $form->values['t9_page_css_styles'] = <<<CSSX
.t9_container_div {
    width: 1140px;
    margin: 0 auto;
}
CSSX;
        }
    }

    public function validate(\Object\Form\Base & $form)
    {
        // shareable collection id
        if ($form->values['t9_page_sm_sharegrp_collection_id']) {
            $form->validateQuickRequired('t9_page_sm_sharegrp_code');
            if (!$form->hasErrors()) {
                $collection_model = Groups::getSingleStatic([
                    'where' => [
                        'sm_sharegrp_code' => $form->values['t9_page_sm_sharegrp_code'],
                    ]
                ])['sm_sharegrp_collection_model_code'];
                if (!empty($collection_model)) {
                    $collection_data = \Factory::model($collection_model, true)->getByID($form->values['t9_page_sm_sharegrp_collection_id']);
                    if (!$collection_data['success'] || empty($collection_data['data'])) {
                        $form->error(DANGER, loc('NF.Error.InvalidValues', 'Invalid value(s)!'), 't9_page_sm_sharegrp_collection_id');
                    }
                } else {
                    $form->error(DANGER, loc('NF.Error.InvalidValues', 'Invalid value(s)!'), 't9_page_sm_sharegrp_code');
                }
            }
        }
        // validate html string
        if (!empty($form->values['t9_page_html_content_wysiwyg'])) {
            if (!is_valid_html($form->values['t9_page_html_content_wysiwyg'])) {
                $form->error(DANGER, loc('NF.Error.InvalidValues', 'Invalid value(s)!'), 't9_page_html_content_wysiwyg');
            } else {
                $form->values['t9_page_html_content_wysiwyg'] = sanitize_string_tags($form->values['t9_page_html_content_wysiwyg'], 'script_only');
                $form->values['t9_page_html_content_wysiwyg'] = \Format::formatHTML($form->values['t9_page_html_content_wysiwyg']);
            }
        }
        // format css
        if (!empty($form->values['t9_page_css_styles'])) {
            $form->values['t9_page_css_styles'] = \Format::formatCSS($form->values['t9_page_css_styles']);
        }
        // generate new sequence
        if (empty($form->values['t9_page_code'])) {
            $form->values['t9_page_code'] = Sequence::nextval('DEFAULT', 'PAG', 'T9', \Tenant::id(), true);
        }
        // project code
        if (empty($form->values['t9_page_project_code'])) {
            $form->values['t9_page_project_code'] = Sequence::nextval('DEFAULT', 'PRJ', 'T9', \Tenant::id(), true);
        }
        // page name
        if (empty($form->values['t9_page_page_name'])) {
            $form->values['t9_page_page_name'] = $form->values['t9_page_name'];
        }
        if (empty($form->values['t9_page_page_code'])) {
            $form->values['t9_page_page_code'] = $form->values['t9_page_code'];
        }
    }

    public function overrideDetailValue(& $form, & $options, & $value, & $neighbouring_values)
    {
        if ($options['options']['field_name'] == 't9_pagparam_name') {
            if (!empty($neighbouring_values['t9_pagparam_name'])) {
                $options['options']['description'] = loc('NF.Message.UsageExample', '{name} - usage example.', [
                    'name' => '{{' . $neighbouring_values['t9_pagparam_name'] . '}}',
                ]);
            }
        }
    }
}
