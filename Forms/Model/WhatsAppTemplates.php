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

class WhatsAppTemplates extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'T9';
    public $title = 'T/9 WhatsApp Templates';
    public $name = 't9_whatsapp_templates';
    public $pk = ['t9_wapptemplate_tenant_id', 't9_wapptemplate_id'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 't9_wapptemplate_';
    public $columns = [
        't9_wapptemplate_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        't9_wapptemplate_id' => ['name' => 'WhatsApp Template #', 'domain' => 'template_id_sequence'],
        't9_wapptemplate_code' => ['name' => 'Code', 'domain' => 'group_code'],
        't9_wapptemplate_name' => ['name' => 'Name', 'domain' => 'name'],
        't9_wapptemplate_module_code' => ['name' => 'Module Code', 'domain' => 'module_code'],
        't9_wapptemplate_sm_sharegrp_code' => ['name' => 'Shareable Group', 'domain' => 'code', 'null' => true],
        't9_wapptemplate_sm_sharegrp_collection_id' => ['name' => 'Shareable Collection #', 'domain' => 'big_id', 'null' => true],
        't9_wapptemplate_in_group_id' => ['name' => 'I/N Group #', 'domain' => 'group_id', 'null' => true],
        't9_wapptemplate_content_sid' => ['name' => 'Content SID', 'domain' => 'code', 'null' => true],
        't9_wapptemplate_content_wysiwyg' => ['name' => 'Content (wysiwyg)', 'domain' => 'content', 'null' => true],
        // other
        't9_wapptemplate_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        't9_whatsapp_templates_pk' => ['type' => 'pk', 'columns' => ['t9_wapptemplate_tenant_id', 't9_wapptemplate_id']],
        't9_wapptemplate_code_un' => ['type' => 'unique', 'columns' => ['t9_wapptemplate_tenant_id', 't9_wapptemplate_code']],
        't9_wapptemplate_sm_sharegrp_code_fk' => [
            'type' => 'fk',
            'columns' => ['t9_wapptemplate_sm_sharegrp_code'],
            'foreign_model' => '\Numbers\Backend\Db\Common\Model\Shareable\Groups',
            'foreign_columns' => ['sm_sharegrp_code']
        ],
        't9_wapptemplate_module_code_fk' => [
            'type' => 'fk',
            'columns' => ['t9_wapptemplate_module_code'],
            'foreign_model' => '\Numbers\Backend\System\Modules\Model\Modules',
            'foreign_columns' => ['sm_module_code']
        ]
    ];
    public $indexes = [
        't9_whatsapp_templates_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['t9_wapptemplate_name', 't9_wapptemplate_code']]
    ];
    public $history = false;
    public $audit = [];
    public $optimistic_lock = true;
    public $options_map = [
        't9_wapptemplate_name' => 'name',
        't9_wapptemplate_code' => 'name',
        't9_wapptemplate_inactive' => 'inactive',
    ];
    public $options_active = [
        't9_wapptemplate_inactive' => 0,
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
