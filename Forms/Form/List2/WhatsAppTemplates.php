<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\Forms\Form\List2;

use Object\Form\Wrapper\List2;

class WhatsAppTemplates extends List2
{
    public $form_link = 't9_whatsapp_templates_list';
    public $module_code = 'T9';
    public $title = 'T/9 WhatsApp Templates List';
    public $options = [
        'segment' => self::SEGMENT_LIST,
        'actions' => [
            'refresh' => true,
            'new' => ['onclick' => null],
            'filter_sort' => ['value' => 'Filter/Sort', 'sort' => 32000, 'icon' => 'fa-solid fa-filter', 'onclick' => 'Numbers.Form.listFilterSortToggle(this);']
        ]
    ];
    public $containers = [
        'tabs' => ['default_row_type' => 'grid', 'order' => 1000, 'type' => 'tabs', 'class' => 'numbers_form_filter_sort_container'],
        'filter' => ['default_row_type' => 'grid', 'order' => 1500],
        'sort' => self::LIST_SORT_CONTAINER,
        self::LIST_CONTAINER => ['default_row_type' => 'grid', 'order' => PHP_INT_MAX],
    ];
    public $rows = [
        'tabs' => [
            'filter' => ['order' => 100, 'label_name' => 'Filter'],
            'sort' => ['order' => 200, 'label_name' => 'Sort'],
        ]
    ];
    public $elements = [
        'tabs' => [
            'filter' => [
                'filter' => ['container' => 'filter', 'order' => 100]
            ],
            'sort' => [
                'sort' => ['container' => 'sort', 'order' => 100]
            ]
        ],
        'filter' => [
            't9_wapptemplate_id' => [
                't9_wapptemplate_id1' => ['order' => 1, 'row_order' => 100, 'label_name' => 'WhatsApp Template #', 'domain' => 'template_id', 'percent' => 25, 'null' => true, 'query_builder' => 'a.t9_wapptemplate_id;>='],
                't9_wapptemplate_id2' => ['order' => 2, 'label_name' => 'WhatsApp Template #', 'domain' => 'template_id', 'percent' => 25, 'null' => true, 'query_builder' => 'a.t9_wapptemplate_id;<='],
                't9_wapptemplate_inactive1' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 50, 'method' => 'multiselect', 'multiple_column' => 1, 'options_model' => '\Object\Data\Model\Inactive', 'query_builder' => 'a.t9_wapptemplate_inactive;=']
            ],
            'full_text_search' => [
                'full_text_search' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Text Search', 'full_text_search_columns' => ['a.t9_wapptemplate_name', 'a.t9_wapptemplate_code'], 'placeholder' => true, 'domain' => 'name', 'percent' => 100, 'null' => true],
            ]
        ],
        'sort' => [
            '__sort' => [
                '__sort' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Sort', 'domain' => 'code', 'details_unique_select' => true, 'percent' => 50, 'null' => true, 'method' => 'select', 'options' => self::LIST_SORT_OPTIONS, 'onchange' => 'this.form.submit();'],
                '__order' => ['order' => 2, 'label_name' => 'Order', 'type' => 'smallint', 'default' => SORT_ASC, 'percent' => 50, 'null' => true, 'method' => 'select', 'no_choose' => true, 'options_model' => '\Object\Data\Model\Order', 'onchange' => 'this.form.submit();'],
            ]
        ],
        self::LIST_BUTTONS => self::LIST_BUTTONS_DATA,
        self::LIST_CONTAINER => [
            'row1' => [
                't9_wapptemplate_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Template #', 'domain' => 'template_id', 'percent' => 10, 'url_edit' => true],
                't9_wapptemplate_name' => ['order' => 2, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 55],
                't9_wapptemplate_code' => ['order' => 3, 'label_name' => 'Code', 'domain' => 'group_code', 'percent' => 30],
                't9_wapptemplate_inactive' => ['order' => 4, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ]
        ]
    ];
    public $query_primary_model = '\Numbers\Templates\Forms\Model\WhatsAppTemplates';
    public $list_options = [
        'pagination_top' => '\Numbers\Frontend\HTML\Form\Renderers\HTML\Pagination\Base',
        'pagination_bottom' => '\Numbers\Frontend\HTML\Form\Renderers\HTML\Pagination\Base',
        'default_limit' => 30,
        'default_sort' => [
            't9_wapptemplate_id' => SORT_ASC
        ]
    ];
    public const LIST_SORT_OPTIONS = [
        't9_wapptemplate_id' => ['name' => 'WhatsApp Template #'],
        't9_wapptemplate_code' => ['name' => 'Code'],
        't9_wapptemplate_name' => ['name' => 'Name']
    ];
}
