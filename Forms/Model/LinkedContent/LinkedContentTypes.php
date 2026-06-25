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

use Object\Data;

class LinkedContentTypes extends Data
{
    public $module_code = 'T9';
    public $title = 'T/9 Linked Content Types';
    public $column_key = 't9_lncontype_code';
    public $column_prefix = 't9_lncontype_';
    public $orderby = [
        't9_lncontype_order' => SORT_ASC,
    ];
    public $columns = [
        't9_lncontype_code' => ['name' => 'Type', 'domain' => 'group_code'],
        't9_lncontype_name' => ['name' => 'Name', 'type' => 'text'],
        't9_lncontype_order' => ['name' => 'Order', 'domain' => 'order'],
        't9_lncontype_model' => ['name' => 'Model', 'domain' => 'model'],
        't9_lncontype_attribute' => ['name' => 'Attribute', 'domain' => 'html_tag_attribute_name', 'null' => true],
    ];
    public $data = [
        'LINKS_HREF' => ['t9_lncontype_name' => 'T/9 Links (HREF)', 't9_lncontype_order' => 1000, 't9_lncontype_model' => '\Numbers\Templates\Forms\Model\Links', 't9_lncontype_attribute' => 'href'],
        'LINKS_VALUE' => ['t9_lncontype_name' => 'T/9 Links (Value)', 't9_lncontype_order' => 1100, 't9_lncontype_model' => '\Numbers\Templates\Forms\Model\Links', 't9_lncontype_attribute' => 'content,value'],
        'TEXTS_VALUE' => ['t9_lncontype_name' => 'T/9 Texts (Value)', 't9_lncontype_order' => 2000, 't9_lncontype_model' => '\Numbers\Templates\Forms\Model\Texts', 't9_lncontype_attribute' => 'content,value'],
    ];
}
