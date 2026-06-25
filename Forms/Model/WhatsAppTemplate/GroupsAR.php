<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\Forms\Model\WhatsAppTemplate;

use Object\ActiveRecord;

class GroupsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Groups::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['t9_wapptemgrp_tenant_id','t9_wapptemgrp_t9_wapptemplate_id','t9_wapptemgrp_t9_group_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $t9_wapptemgrp_tenant_id = null {
        get => $this->t9_wapptemgrp_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('t9_wapptemgrp_tenant_id', $value);
            $this->t9_wapptemgrp_tenant_id = $value;
        }
    }

    /**
     * WhatsApp Template #
     *
     *
     *
     * {domain{template_id}}
     *
     * @var int|null Domain: template_id Type: integer
     */
    public int|null $t9_wapptemgrp_t9_wapptemplate_id = null {
        get => $this->t9_wapptemgrp_t9_wapptemplate_id;
        set {
            $this->setFullPkAndFilledColumn('t9_wapptemgrp_t9_wapptemplate_id', $value);
            $this->t9_wapptemgrp_t9_wapptemplate_id = $value;
        }
    }

    /**
     * Group #
     *
     *
     *
     * {domain{group_id}}
     *
     * @var int|null Domain: group_id Type: integer
     */
    public int|null $t9_wapptemgrp_t9_group_id = null {
        get => $this->t9_wapptemgrp_t9_group_id;
        set {
            $this->setFullPkAndFilledColumn('t9_wapptemgrp_t9_group_id', $value);
            $this->t9_wapptemgrp_t9_group_id = $value;
        }
    }

    /**
     * Inactive
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $t9_wapptemgrp_inactive = 0 {
        get => $this->t9_wapptemgrp_inactive;
        set {
            $this->setFullPkAndFilledColumn('t9_wapptemgrp_inactive', $value);
            $this->t9_wapptemgrp_inactive = $value;
        }
    }
}
