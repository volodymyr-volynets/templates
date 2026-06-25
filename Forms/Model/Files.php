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

class Files extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'T9';
    public $title = 'T/9 Files';
    public $name = 't9_files';
    public $pk = ['t9_file_tenant_id', 't9_file_id'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 't9_file_';
    public $columns = [
        't9_file_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        't9_file_id' => ['name' => 'File #', 'domain' => 'file_id_sequence'],
        't9_file_code' => ['name' => 'Code', 'domain' => 'group_code', 'null' => true],
        't9_file_name' => ['name' => 'Name', 'domain' => 'name'],
        't9_file_module_code' => ['name' => 'Module Code', 'domain' => 'module_code', 'null' => true],
        't9_file_organization_id' => ['name' => 'Organization #', 'domain' => 'organization_id', 'null' => true],
        't9_file_t9_filetype_code' => ['name' => 'Type', 'domain' => 'group_code', 'options_model' => '\Numbers\Templates\Forms\Model\File\FileTypes'],
        't9_file_dimensions' => ['name' => 'Dimensions', 'domain' => 'file_dimensions', 'null' => true],
        't9_file_url' => ['name' => 'URL', 'domain' => 'url', 'null' => true],
        't9_file_alt' => ['name' => 'Alt', 'domain' => 'name', 'null' => true],
        // DT Files
        't9_file_dt_catalog_code' => ['name' => 'D/T Catalog Code', 'domain' => 'group_code', 'null' => true],
        't9_file_dt_file_id' => ['name' => 'D/T File #', 'domain' => 'file_id', 'null' => true],
        // other
        't9_file_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        't9_files_pk' => ['type' => 'pk', 'columns' => ['t9_file_tenant_id', 't9_file_id']],
        't9_file_code_un' => ['type' => 'unique', 'columns' => ['t9_file_tenant_id', 't9_file_code']],
        't9_file_dt_catalog_code_fk' => [
            'type' => 'fk',
            'columns' => ['t9_file_tenant_id', 't9_file_dt_catalog_code'],
            'foreign_model' => '\Numbers\Users\Documents\Base\Model\Catalogs',
            'foreign_columns' => ['dt_catalog_tenant_id', 'dt_catalog_code'],
        ],
        't9_file_dt_file_id_fk' => [
            'type' => 'fk',
            'columns' => ['t9_file_tenant_id', 't9_file_dt_file_id'],
            'foreign_model' => '\Numbers\Users\Documents\Base\Model\Files',
            'foreign_columns' => ['dt_file_tenant_id', 'dt_file_id'],
        ],
        't9_file_organization_id_fk' => [
            'type' => 'fk',
            'columns' => ['t9_file_tenant_id', 't9_file_organization_id'],
            'foreign_model' => '\Numbers\Users\Organizations\Model\Organizations',
            'foreign_columns' => ['on_organization_tenant_id', 'on_organization_id'],
        ],
        't9_file_module_code_fk' => [
            'type' => 'fk',
            'columns' => ['t9_file_module_code'],
            'foreign_model' => '\Numbers\Backend\System\Modules\Model\Modules',
            'foreign_columns' => ['sm_module_code'],
        ]
    ];
    public $indexes = [
        't9_files_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['t9_file_name', 't9_file_code', 't9_file_alt']]
    ];
    public $history = false;
    public $audit = [];
    public $optimistic_lock = true;
    public $options_map = [
        't9_file_name' => 'name',
        't9_file_code' => 'name',
        't9_file_url' => 'url',
        't9_file_dimensions' => 'dimensions',
        't9_file_dt_file_id' => 'file_id',
        't9_file_inactive' => 'inactive',
    ];
    public $options_active = [
        't9_file_inactive' => 0,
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
