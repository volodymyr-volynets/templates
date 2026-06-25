<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\Forms\Model\Text;

use Object\Data;

class TextTypes extends Data
{
    public $module_code = 'T9';
    public $title = 'T/9 Text Types';
    public $column_key = 't9_txttype_code';
    public $column_prefix = 't9_txttype_';
    public $orderby = [
        't9_txttype_order' => SORT_ASC,
    ];
    public $columns = [
        't9_txttype_code' => ['name' => 'Type', 'domain' => 'group_code'],
        't9_txttype_name' => ['name' => 'Name', 'type' => 'text'],
        't9_txttype_order' => ['name' => 'Order', 'domain' => 'order'],
    ];
    public $data = [
        'TEXT' => ['t9_txttype_name' => 'Text (Plain)', 't9_txttype_order' => 1000],
        'HTML' => ['t9_txttype_name' => 'HTML (Wysiwyg)', 't9_txttype_order' => 2000],
    ];
}
