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

class Groups extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'T9';
    public $title = 'T/9 Groups';
    public $name = 't9_groups';
    public $pk = ['t9_group_tenant_id', 't9_group_id'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 't9_group_';
    public $columns = [
        't9_group_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        't9_group_id' => ['name' => 'Group #', 'domain' => 'group_id_sequence'],
        't9_group_code' => ['name' => 'Code', 'domain' => 'group_code', 'null' => true],
        't9_group_name' => ['name' => 'Name', 'domain' => 'name'],
        't9_group_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        't9_groups_pk' => ['type' => 'pk', 'columns' => ['t9_group_tenant_id', 't9_group_id']],
        't9_group_code_un' => ['type' => 'unique', 'columns' => ['t9_group_tenant_id', 't9_group_code']],
    ];
    public $indexes = [
        't9_groups_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['t9_group_name', 't9_group_code']]
    ];
    public $history = false;
    public $audit = [];
    public $optimistic_lock = true;
    public $options_map = [
        't9_group_name' => 'name',
        't9_group_inactive' => 'inactive',
    ];
    public $options_active = [
        't9_group_inactive' => 0,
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
