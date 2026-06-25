<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\Forms\Model\Link;

use Object\Data;

class LinkTypes extends Data
{
    public $module_code = 'T9';
    public $title = 'T/9 Link Types';
    public $column_key = 't9_linktype_code';
    public $column_prefix = 't9_linktype_';
    public $orderby = [
        't9_linktype_order' => SORT_ASC,
    ];
    public $columns = [
        't9_linktype_code' => ['name' => 'Type', 'domain' => 'group_code'],
        't9_linktype_name' => ['name' => 'Name', 'type' => 'text'],
        't9_linktype_order' => ['name' => 'Order', 'domain' => 'order'],
    ];
    public $data = [
        'UNSUBSCRIBE' => ['t9_linktype_name' => 'Unsubscribe', 't9_linktype_order' => 1000],
        'PRIVACY' => ['t9_linktype_name' => 'Privacy / Terms', 't9_linktype_order' => 2000],
        'WEBSITE' => ['t9_linktype_name' => 'Website', 't9_linktype_order' => 3000],
    ];
}
