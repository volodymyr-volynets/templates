<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\Forms\Model;

use Object\Table;

class Pages extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'T9';
    public $title = 'T/9 Pages';
    public $name = 't9_pages';
    public $pk = ['t9_page_tenant_id', 't9_page_id'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 't9_page_';
    public $columns = [
        't9_page_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        't9_page_id' => ['name' => 'Page #', 'domain' => 'page_id_sequence'],
        't9_page_code' => ['name' => 'Code', 'domain' => 'group_code'],
        't9_page_name' => ['name' => 'Name', 'domain' => 'name'],
        't9_page_module_code' => ['name' => 'Module Code', 'domain' => 'module_code'],
        't9_page_t9_pagtype_code' => ['name' => 'Type', 'domain' => 'group_code', 'options_model' => '\Numbers\Templates\Forms\Model\Page\PageTypes'],
        't9_page_sm_sharegrp_code' => ['name' => 'Shareable Group', 'domain' => 'code', 'null' => true],
        't9_page_sm_sharegrp_collection_id' => ['name' => 'Shareable Collection #', 'domain' => 'big_id', 'null' => true],
        // project
        't9_page_project_code' => ['name' => 'Project Code', 'domain' => 'project_code', 'null' => true],
        't9_page_project_name' => ['name' => 'Project Name', 'domain' => 'name', 'null' => true],
        't9_page_page_code' => ['name' => 'Page Code', 'domain' => 'page_code', 'null' => true],
        't9_page_page_name' => ['name' => 'Page Name', 'domain' => 'name', 'null' => true],
        // html & styles
        't9_page_html_content_wysiwyg' => ['name' => 'HTML Content', 'domain' => 'html_content', 'null' => true],
        't9_page_css_styles' => ['name' => 'Styles', 'domain' => 'html_css_styles', 'null' => true],
        // other
        't9_page_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        't9_pages_pk' => ['type' => 'pk', 'columns' => ['t9_page_tenant_id', 't9_page_id']],
        't9_page_code_un' => ['type' => 'unique', 'columns' => ['t9_page_tenant_id', 't9_page_code']],
        't9_page_sm_sharegrp_code_fk' => [
            'type' => 'fk',
            'columns' => ['t9_page_sm_sharegrp_code'],
            'foreign_model' => '\Numbers\Backend\Db\Common\Model\Shareable\Groups',
            'foreign_columns' => ['sm_sharegrp_code']
        ],
        't9_page_module_code_fk' => [
            'type' => 'fk',
            'columns' => ['t9_page_module_code'],
            'foreign_model' => '\Numbers\Backend\System\Modules\Model\Modules',
            'foreign_columns' => ['sm_module_code']
        ]
    ];
    public $indexes = [
        't9_pages_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['t9_page_name', 't9_page_code']]
    ];
    public $history = false;
    public $audit = [];
    public $optimistic_lock = true;
    public $options_map = [
        't9_page_project_name' => 'name',
        't9_page_name' => 'name',
        't9_page_code' => 'name',
        't9_page_inactive' => 'inactive',
    ];
    public $options_active = [
        't9_page_inactive' => 0,
    ];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $cache = false;
    public $cache_tags = [];
    public $cache_memory = false;

    public $who = [
        'inserted' => true,
        'updated' => true,
    ];

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];
}
