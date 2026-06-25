<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\Forms\Model\Transaction;

use Object\Data;

class EntryTypes extends Data
{
    public $module_code = 'T9';
    public $title = 'T/9 Entry Types';
    public $column_key = 't9_enttype_code';
    public $column_prefix = 't9_enttype_';
    public $orderby = ['t9_enttype_order' => SORT_ASC];
    public $columns = [
        't9_enttype_code' => ['name' => 'Entry Type', 'domain' => 'type_code'],
        't9_enttype_name' => ['name' => 'Name', 'type' => 'text'],
        't9_enttype_order' => ['name' => 'Order', 'domain' => 'order']
    ];
    public $data = [
        'FIL' => ['t9_enttype_name' => 'File', 't9_enttype_order' => 1000],
        'LAY' => ['t9_enttype_name' => 'Layout', 't9_enttype_order' => 2000],
        'LNK' => ['t9_enttype_name' => 'Link', 't9_enttype_order' => 3000],
        'GRP' => ['t9_enttype_name' => 'Group', 't9_enttype_order' => 4000],
        'TXT' => ['t9_enttype_name' => 'Text', 't9_enttype_order' => 5000],
        'PAG' => ['t9_enttype_name' => 'Page', 't9_enttype_order' => 6000],
        'SMS' => ['t9_enttype_name' => 'SMS Template', 't9_enttype_order' => 7000],
        'WAT' => ['t9_enttype_name' => 'WhatsApp Template', 't9_enttype_order' => 8000],
        'PRJ' => ['t9_enttype_name' => 'Project', 't9_enttype_order' => 9000],
    ];
}
