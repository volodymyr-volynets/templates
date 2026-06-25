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

class Layouts extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'T9';
    public $title = 'T/9 Layouts';
    public $name = 't9_layouts';
    public $pk = ['t9_layout_tenant_id', 't9_layout_code'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 't9_layout_';
    public $columns = [
        't9_layout_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        't9_layout_code' => ['name' => 'Code', 'domain' => 'layout_code'],
        't9_layout_name' => ['name' => 'Name', 'domain' => 'name'],
        't9_layout_module_code' => ['name' => 'Module Code', 'domain' => 'module_code', 'null' => true],
        't9_layout_t9_laytype_code' => ['name' => 'Type', 'domain' => 'group_code', 'options_model' => '\Numbers\Templates\Forms\Model\Layout\LayoutTypes'],
        't9_layout_template_path' => ['name' => 'Template Path', 'domain' => 'file_path', 'null' => true],
        't9_layout_template_model' => ['name' => 'Template Model', 'domain' => 'model', 'null' => true],
        't9_layout_inactive' => ['name' => 'Inactive', 'type' => 'boolean'],
    ];
    public $constraints = [
        't9_layouts_pk' => ['type' => 'pk', 'columns' => ['t9_layout_tenant_id', 't9_layout_code']],
    ];
    public $indexes = [
        't9_layouts_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['t9_layout_name', 't9_layout_code']]
    ];
    public $history = false;
    public $audit = [];
    public $optimistic_lock = true;
    public $options_map = [
        't9_layout_name' => 'name',
        't9_layout_code' => 'name',
        't9_layout_inactive' => 'inactive',
    ];
    public $options_active = [
        't9_layout_inactive' => 0,
    ];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $cache = true;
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
