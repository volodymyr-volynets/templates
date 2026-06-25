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

class SMSTemplates extends Collection
{
    public $data = [
        'name' => 'T9 SMS Templates',
        'model' => '\Numbers\Templates\Forms\Model\SMSTemplates',
        'details' => [
            '\Numbers\Templates\Forms\Model\SMSTemplate\Parameters' => [
                'name' => 'T9 SMS Template Parameters',
                'pk' => ['t9_smstemparam_tenant_id', 't9_smstemparam_t9_smstemplate_id', 't9_smstemparam_name'],
                'type' => '1M',
                'map' => ['t9_smstemplate_tenant_id' => 't9_smstemparam_tenant_id', 't9_smstemplate_id' => 't9_smstemparam_t9_smstemplate_id']
            ],
            '\Numbers\Templates\Forms\Model\SMSTemplate\Groups' => [
                'name' => 'T9 SMS Template Groups',
                'pk' => ['t9_smstemgrp_tenant_id', 't9_smstemgrp_t9_smstemplate_id', 't9_smstemgrp_t9_group_id'],
                'type' => '1M',
                'map' => ['t9_smstemplate_tenant_id' => 't9_smstemgrp_tenant_id', 't9_smstemplate_id' => 't9_smstemgrp_t9_smstemplate_id'],
            ],
            '\Numbers\Templates\Forms\Model\SMSTemplate\Details' => [
                'name' => 'T9 SMS Template Details',
                'pk' => ['t9_smstemdet_tenant_id', 't9_smstemdet_t9_smstemplate_id', 't9_smstemdet_id'],
                'type' => '1M',
                'map' => ['t9_smstemplate_tenant_id' => 't9_smstemdet_tenant_id', 't9_smstemplate_id' => 't9_smstemdet_t9_smstemplate_id'],
            ]
        ]
    ];
}
