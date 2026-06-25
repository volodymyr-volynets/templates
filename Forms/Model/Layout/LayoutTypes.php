<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\Forms\Model\Layout;

use Object\Data;

class LayoutTypes extends Data
{
    public $module_code = 'T9';
    public $title = 'T/9 Layout Types';
    public $column_key = 't9_laytype_code';
    public $column_prefix = 't9_laytype_';
    public $orderby = [
        't9_laytype_order' => SORT_ASC,
    ];
    public $columns = [
        't9_laytype_code' => ['name' => 'Type', 'domain' => 'group_code'],
        't9_laytype_name' => ['name' => 'Name', 'type' => 'text'],
        't9_laytype_order' => ['name' => 'Order', 'domain' => 'order'],
    ];
    public $data = [
        'SYSTEM_EMAILS' => ['t9_laytype_name' => 'System (Emails)', 't9_laytype_order' => 1000],
        'CUSTOM_EMAILS' => ['t9_laytype_name' => 'Custom (Emails)', 't9_laytype_order' => 2000],
    ];
}
