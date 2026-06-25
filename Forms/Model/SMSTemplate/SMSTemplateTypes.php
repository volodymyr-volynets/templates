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

use Object\Data;

class SMSTemplateTypes extends Data
{
    public $module_code = 'T9';
    public $title = 'T/9 Page Types';
    public $column_key = 't9_smstemtype_code';
    public $column_prefix = 't9_smstemtype_';
    public $orderby = [
        't9_smstemtype_order' => SORT_ASC,
    ];
    public $columns = [
        't9_smstemtype_code' => ['name' => 'Type', 'domain' => 'group_code'],
        't9_smstemtype_name' => ['name' => 'Name', 'type' => 'text'],
        't9_smstemtype_order' => ['name' => 'Order', 'domain' => 'order'],
    ];
    public $data = [
        'SMS' => ['t9_smstemtype_name' => 'SMS', 't9_smstemtype_order' => 1000],
        'TEMPLATE' => ['t9_smstemtype_name' => 'Template', 't9_smstemtype_order' => 2000],
        'FRAGMENT' => ['t9_smstemtype_name' => 'Fragment', 't9_smstemtype_order' => 3000],
    ];
}
