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

class WhatsAppTemplates extends Collection
{
    public $data = [
        'name' => 'T9 WhatsApp Templates',
        'model' => '\Numbers\Templates\Forms\Model\WhatsAppTemplates',
        'details' => [
            '\Numbers\Templates\Forms\Model\WhatsAppTemplate\Parameters' => [
                'name' => 'T9 WhatsApp Template Parameters',
                'pk' => ['t9_wapptemparam_tenant_id', 't9_wapptemparam_t9_wapptemplate_id', 't9_wapptemparam_name'],
                'type' => '1M',
                'map' => ['t9_wapptemplate_tenant_id' => 't9_wapptemparam_tenant_id', 't9_wapptemplate_id' => 't9_wapptemparam_t9_wapptemplate_id']
            ],
            '\Numbers\Templates\Forms\Model\WhatsAppTemplate\Groups' => [
                'name' => 'T9 WhatsApp Template Groups',
                'pk' => ['t9_wapptemgrp_tenant_id', 't9_wapptemgrp_t9_wapptemplate_id', 't9_wapptemgrp_t9_group_id'],
                'type' => '1M',
                'map' => ['t9_wapptemplate_tenant_id' => 't9_wapptemgrp_tenant_id', 't9_wapptemplate_id' => 't9_wapptemgrp_t9_wapptemplate_id'],
            ],
        ]
    ];
}
