<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\Forms\Model\SMSTemplate;

use Object\Table;

class Parameters extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'T9';
    public $title = 'T/9 SMS Template Parameters';
    public $name = 't9_sms_template_parameters';
    public $pk = ['t9_smstemparam_tenant_id', 't9_smstemparam_t9_smstemplate_id', 't9_smstemparam_name'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 't9_smstemparam_';
    public $columns = [
        't9_smstemparam_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        't9_smstemparam_t9_smstemplate_id' => ['name' => 'SMS Template #', 'domain' => 'template_id'],
        't9_smstemparam_name' => ['name' => 'Parameter Name', 'domain' => 'name'],
        't9_smstemparam_sm_sharefield_code' => ['name' => 'Field Code', 'domain' => 'code'],
    ];
    public $constraints = [
        't9_sms_template_parameters_pk' => ['type' => 'pk', 'columns' => ['t9_smstemparam_tenant_id', 't9_smstemparam_t9_smstemplate_id', 't9_smstemparam_name']],
        't9_smstemparam_t9_smstemplate_id_fk' => [
            'type' => 'fk',
            'columns' => ['t9_smstemparam_tenant_id', 't9_smstemparam_t9_smstemplate_id'],
            'foreign_model' => '\Numbers\Templates\Forms\Model\SMSTemplates',
            'foreign_columns' => ['t9_smstemplate_tenant_id', 't9_smstemplate_id']
        ],
        't9_smstemparam_sm_sharefield_code_fk' => [
            'type' => 'fk',
            'columns' => ['t9_smstemparam_sm_sharefield_code'],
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
