<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\Forms\Model\Collection;

use Object\Collection;

class Pages extends Collection
{
    public $data = [
        'name' => 'T9 Pages',
        'model' => '\Numbers\Templates\Forms\Model\Pages',
        'details' => [
            '\Numbers\Templates\Forms\Model\Page\Parameters' => [
                'name' => 'T9 Page Parameters',
                'pk' => ['t9_pagparam_tenant_id', 't9_pagparam_t9_page_id', 't9_pagparam_name'],
                'type' => '1M',
                'map' => ['t9_page_tenant_id' => 't9_pagparam_tenant_id', 't9_page_id' => 't9_pagparam_t9_page_id']
            ],
            '\Numbers\Templates\Forms\Model\Page\Groups' => [
                'name' => 'T9 Page Groups',
                'pk' => ['t9_paggrp_tenant_id', 't9_paggrp_t9_page_id', 't9_paggrp_t9_group_id'],
                'type' => '1M',
                'map' => ['t9_page_tenant_id' => 't9_paggrp_tenant_id', 't9_page_id' => 't9_paggrp_t9_page_id'],
            ],
        ]
    ];
}
