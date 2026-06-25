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

use Object\ActiveRecord;

class ParametersAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Parameters::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['t9_lnkparam_tenant_id','t9_lnkparam_t9_link_id','t9_lnkparam_name'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $t9_lnkparam_tenant_id = null {
        get => $this->t9_lnkparam_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('t9_lnkparam_tenant_id', $value);
            $this->t9_lnkparam_tenant_id = $value;
        }
    }

    /**
     * File #
     *
     *
     *
     * {domain{link_id}}
     *
     * @var int|null Domain: link_id Type: bigint
     */
    public int|null $t9_lnkparam_t9_link_id = null {
        get => $this->t9_lnkparam_t9_link_id;
        set {
            $this->setFullPkAndFilledColumn('t9_lnkparam_t9_link_id', $value);
            $this->t9_lnkparam_t9_link_id = $value;
        }
    }

    /**
     * Parameter Name
     *
     *
     *
     * {domain{name}}
     *
     * @var string|null Domain: name Type: varchar
     */
    public string|null $t9_lnkparam_name = null {
        get => $this->t9_lnkparam_name;
        set {
            $this->setFullPkAndFilledColumn('t9_lnkparam_name', $value);
            $this->t9_lnkparam_name = $value;
        }
    }

    /**
     * Field Code
     *
     *
     *
     * {domain{code}}
     *
     * @var string|null Domain: code Type: varchar
     */
    public string|null $t9_lnkparam_sm_sharefield_code = null {
        get => $this->t9_lnkparam_sm_sharefield_code;
        set {
            $this->setFullPkAndFilledColumn('t9_lnkparam_sm_sharefield_code', $value);
            $this->t9_lnkparam_sm_sharefield_code = $value;
        }
    }
}
