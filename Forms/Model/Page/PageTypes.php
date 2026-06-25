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

class PageTypes extends Data
{
    public $module_code = 'T9';
    public $title = 'T/9 Page Types';
    public $column_key = 't9_pagtype_code';
    public $column_prefix = 't9_pagtype_';
    public $orderby = [
        't9_pagtype_order' => SORT_ASC,
    ];
    public $columns = [
        't9_pagtype_code' => ['name' => 'Type', 'domain' => 'group_code'],
        't9_pagtype_name' => ['name' => 'Name', 'type' => 'text'],
        't9_pagtype_order' => ['name' => 'Order', 'domain' => 'order'],
    ];
    public $data = [
        'PAGE' => ['t9_pagtype_name' => 'Page (HTML)', 't9_pagtype_order' => 1000],
        'TEMPLATE' => ['t9_pagtype_name' => 'Template (HTML)', 't9_pagtype_order' => 2000],
        'FRAGMENT' => ['t9_pagtype_name' => 'Fragment (HTML)', 't9_pagtype_order' => 3000],
        'EMAIL' => ['t9_pagtype_name' => 'Email (MJML)', 't9_pagtype_order' => 4000],
    ];
}
