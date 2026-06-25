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

class Details extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'T9';
    public $title = 'T/9 SMS Template Details';
    public $name = 't9_sms_template_details';
    public $pk = ['t9_smstemdet_tenant_id', 't9_smstemdet_t9_smstemplate_id', 't9_smstemdet_id'];
    public $tenant = true;
    public $orderby = [
        't9_smstemdet_order' => SORT_ASC,
    ];
    public $limit;
    public $column_prefix = 't9_smstemdet_';
    public $columns = [
        't9_smstemdet_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        't9_smstemdet_t9_smstemplate_id' => ['name' => 'SMS Template #', 'domain' => 'template_id'],
        't9_smstemdet_id' => ['name' => 'Detail #', 'domain' => 'detail_id'],
        't9_smstemdet_t9_smsdettype_code' => ['name' => 'Type', 'domain' => 'group_code', 'options_model' => '\Numbers\Templates\Forms\Model\SMSTemplate\SMSDetailTypes'],
        't9_smstemdet_t9_detail_document_id' => ['name' => 'Document #', 'domain' => 'big_id', 'null' => true],
        't9_smstemdet_order' => ['name' => 'Order', 'domain' => 'order'],
        't9_smstemdet_content_wysiwyg' => ['name' => 'Content (wysiwyg)', 'domain' => 'content', 'null' => true],
        // other
        't9_smstemdet_inactive' => ['name' => 'Inactive', 'type' => 'boolean'],
    ];
    public $constraints = [
        't9_sms_template_details_pk' => ['type' => 'pk', 'columns' => ['t9_smstemdet_tenant_id', 't9_smstemdet_t9_smstemplate_id', 't9_smstemdet_id']],
        't9_smstemdet_t9_smstemplate_id_fk' => [
            'type' => 'fk',
            'columns' => ['t9_smstemdet_tenant_id', 't9_smstemdet_t9_smstemplate_id'],
            'foreign_model' => '\Numbers\Templates\Forms\Model\SMSTemplates',
            'foreign_columns' => ['t9_smstemplate_tenant_id', 't9_smstemplate_id']
        ],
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
