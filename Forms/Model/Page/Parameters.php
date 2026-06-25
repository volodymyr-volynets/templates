<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\Forms\Model\Page;

use Object\Table;

class Parameters extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'T9';
    public $title = 'T/9 Page Parameters';
    public $name = 't9_page_parameters';
    public $pk = ['t9_pagparam_tenant_id', 't9_pagparam_t9_page_id', 't9_pagparam_name'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 't9_pagparam_';
    public $columns = [
        't9_pagparam_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        't9_pagparam_t9_page_id' => ['name' => 'Page #', 'domain' => 'page_id'],
        't9_pagparam_name' => ['name' => 'Parameter Name', 'domain' => 'name'],
        't9_pagparam_sm_sharefield_code' => ['name' => 'Field Code', 'domain' => 'code'],
    ];
    public $constraints = [
        't9_page_parameters_pk' => ['type' => 'pk', 'columns' => ['t9_pagparam_tenant_id', 't9_pagparam_t9_page_id', 't9_pagparam_name']],
        't9_pagparam_t9_page_id_fk' => [
            'type' => 'fk',
            'columns' => ['t9_pagparam_tenant_id', 't9_pagparam_t9_page_id'],
            'foreign_model' => '\Numbers\Templates\Forms\Model\Pages',
            'foreign_columns' => ['t9_page_tenant_id', 't9_page_id']
        ],
        't9_pagparam_sm_sharefield_code_fk' => [
            'type' => 'fk',
            'columns' => ['t9_pagparam_sm_sharefield_code'],
            'foreign_model' => '\Numbers\Backend\Db\Common\Model\Shareable\Fields',
            'foreign_columns' => ['sm_sharefield_code']
        ]
    ];
    public $history = false;
    public $audit = false;
    public $options_map = [];
    public $options_active = [];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $cache = false;
    public $cache_tags = [];
    public $cache_memory = false;

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];
}
