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

class Texts extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'T9';
    public $title = 'T/9 Texts';
    public $name = 't9_texts';
    public $pk = ['t9_text_tenant_id', 't9_text_id'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 't9_text_';
    public $columns = [
        't9_text_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        't9_text_id' => ['name' => 'Text #', 'domain' => 'text_id_sequence'],
        't9_text_code' => ['name' => 'Code', 'domain' => 'group_code'],
        't9_text_name' => ['name' => 'Name', 'domain' => 'name'],
        't9_text_module_code' => ['name' => 'Module Code', 'domain' => 'module_code'],
        't9_text_t9_txttype_code' => ['name' => 'Type', 'domain' => 'group_code', 'options_model' => '\Numbers\Templates\Forms\Model\Text\TextTypes'],
        't9_text_sm_sharegrp_code' => ['name' => 'Shareable Group', 'domain' => 'code', 'null' => true],
        't9_text_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        't9_texts_pk' => ['type' => 'pk', 'columns' => ['t9_text_tenant_id', 't9_text_id']],
        't9_text_code_un' => ['type' => 'unique', 'columns' => ['t9_text_tenant_id', 't9_text_code']],
        't9_text_sm_sharegrp_code_fk' => [
            'type' => 'fk',
            'columns' => ['t9_text_sm_sharegrp_code'],
            'foreign_model' => '\Numbers\Backend\Db\Common\Model\Shareable\Groups',
            'foreign_columns' => ['sm_sharegrp_code']
        ],
        't9_text_module_code_fk' => [
            'type' => 'fk',
            'columns' => ['t9_text_module_code'],
            'foreign_model' => '\Numbers\Backend\System\Modules\Model\Modules',
            'foreign_columns' => ['sm_module_code']
        ]
    ];
    public $indexes = [
        't9_texts_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['t9_text_name', 't9_text_code']]
    ];
    public $history = false;
    public $audit = [];
    public $optimistic_lock = true;
    public $options_map = [
        't9_text_name' => 'name',
        't9_text_code' => 'name',
        't9_text_inactive' => 'inactive',
    ];
    public $options_active = [
        't9_text_inactive' => 0,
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
