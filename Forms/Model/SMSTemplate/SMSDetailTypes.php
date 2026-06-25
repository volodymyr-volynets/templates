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

class SMSDetailTypes extends Data
{
    public $module_code = 'T9';
    public $title = 'T/9 Page Types';
    public $column_key = 't9_smsdettype_code';
    public $column_prefix = 't9_smsdettype_';
    public $orderby = [
        't9_smsdettype_order' => SORT_ASC,
    ];
    public $columns = [
        't9_smsdettype_code' => ['name' => 'Type', 'domain' => 'group_code'],
        't9_smsdettype_name' => ['name' => 'Name', 'type' => 'text'],
        't9_smsdettype_order' => ['name' => 'Order', 'domain' => 'order'],
    ];
    public $data = [
        'T9_TEXTS' => ['t9_smsdettype_name' => 'T/9 Texts', 't9_smsdettype_order' => 1000],
        'T9_FILES' => ['t9_smsdettype_name' => 'T/9 Files', 't9_smsdettype_order' => 2000],
        'T9_CONTENT' => ['t9_smsdettype_name' => 'Content', 't9_smsdettype_order' => 3000],
    ];
}
