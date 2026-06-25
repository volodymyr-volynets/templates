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

class Links extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'T9';
    public $title = 'T/9 Links';
    public $name = 't9_links';
    public $pk = ['t9_link_tenant_id', 't9_link_id'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 't9_link_';
    public $columns = [
        't9_link_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        't9_link_id' => ['name' => 'Link #', 'domain' => 'link_id_sequence'],
        't9_link_code' => ['name' => 'Code', 'domain' => 'group_code'],
        't9_link_name' => ['name' => 'Name', 'domain' => 'name'],
        't9_link_module_code' => ['name' => 'Module Code', 'domain' => 'module_code'],
        't9_link_t9_linktype_code' => ['name' => 'Type', 'domain' => 'group_code', 'options_model' => '\Numbers\Templates\Forms\Model\Link\LinkTypes'],
        't9_link_sm_sharegrp_code' => ['name' => 'Shareable Group', 'domain' => 'code', 'null' => true],
        't9_link_url' => ['name' => 'URL', 'domain' => 'url'],
        't9_link_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        't9_links_pk' => ['type' => 'pk', 'columns' => ['t9_link_tenant_id', 't9_link_id']],
        't9_link_code_un' => ['type' => 'unique', 'columns' => ['t9_link_tenant_id', 't9_link_code']],
        't9_link_sm_sharegrp_code_fk' => [
            'type' => 'fk',
            'columns' => ['t9_link_sm_sharegrp_code'],
            'foreign_model' => '\Numbers\Backend\Db\Common\Model\Shareable\Groups',
            'foreign_columns' => ['sm_sharegrp_code']
        ],
        't9_link_module_code_fk' => [
            'type' => 'fk',
            'columns' => ['t9_link_module_code'],
            'foreign_model' => '\Numbers\Backend\System\Modules\Model\Modules',
            'foreign_columns' => ['sm_module_code']
        ]
    ];
    public $indexes = [
        't9_links_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['t9_link_name', 't9_link_code']]
    ];
    public $history = false;
    public $audit = [];
    public $optimistic_lock = true;
    public $options_map = [
        't9_link_name' => 'name',
        't9_link_code' => 'name',
        't9_link_url' => 'url',
        't9_link_inactive' => 'inactive',
    ];
    public $options_active = [
        't9_link_inactive' => 0,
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
