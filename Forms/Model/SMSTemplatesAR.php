<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\Forms\Model;

use Object\ActiveRecord;

class SMSTemplatesAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = SMSTemplates::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['t9_smstemplate_tenant_id','t9_smstemplate_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $t9_smstemplate_tenant_id = null {
        get => $this->t9_smstemplate_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('t9_smstemplate_tenant_id', $value);
            $this->t9_smstemplate_tenant_id = $value;
        }
    }

    /**
     * SMS Template #
     *
     *
     *
     * {domain{template_id_sequence}}
     *
     * @var int|null Domain: template_id_sequence Type: serial
     */
    public int|null $t9_smstemplate_id = null {
        get => $this->t9_smstemplate_id;
        set {
            $this->setFullPkAndFilledColumn('t9_smstemplate_id', $value);
            $this->t9_smstemplate_id = $value;
        }
    }

    /**
     * Code
     *
     *
     *
     * {domain{group_code}}
     *
     * @var string|null Domain: group_code Type: varchar
     */
    public string|null $t9_smstemplate_code = null {
        get => $this->t9_smstemplate_code;
        set {
            $this->setFullPkAndFilledColumn('t9_smstemplate_code', $value);
            $this->t9_smstemplate_code = $value;
        }
    }

    /**
     * Name
     *
     *
     *
     * {domain{name}}
     *
     * @var string|null Domain: name Type: varchar
     */
    public string|null $t9_smstemplate_name = null {
        get => $this->t9_smstemplate_name;
        set {
            $this->setFullPkAndFilledColumn('t9_smstemplate_name', $value);
            $this->t9_smstemplate_name = $value;
        }
    }

    /**
     * Module Code
     *
     *
     *
     * {domain{module_code}}
     *
     * @var string|null Domain: module_code Type: char
     */
    public string|null $t9_smstemplate_module_code = null {
        get => $this->t9_smstemplate_module_code;
        set {
            $this->setFullPkAndFilledColumn('t9_smstemplate_module_code', $value);
            $this->t9_smstemplate_module_code = $value;
        }
    }

    /**
     * Type
     *
     *
     * {options_model{\Numbers\Templates\Forms\Model\SMSTemplate\SMSTemplateTypes}}
     * {domain{group_code}}
     *
     * @var string|null Domain: group_code Type: varchar
     */
    public string|null $t9_smstemplate_t9_smstemtype_code = null {
        get => $this->t9_smstemplate_t9_smstemtype_code;
        set {
            $this->setFullPkAndFilledColumn('t9_smstemplate_t9_smstemtype_code', $value);
            $this->t9_smstemplate_t9_smstemtype_code = $value;
        }
    }

    /**
     * Shareable Group
     *
     *
     *
     * {domain{code}}
     *
     * @var string|null Domain: code Type: varchar
     */
    public string|null $t9_smstemplate_sm_sharegrp_code = null {
        get => $this->t9_smstemplate_sm_sharegrp_code;
        set {
            $this->setFullPkAndFilledColumn('t9_smstemplate_sm_sharegrp_code', $value);
            $this->t9_smstemplate_sm_sharegrp_code = $value;
        }
    }

    /**
     * Shareable Collection #
     *
     *
     *
     * {domain{big_id}}
     *
     * @var int|null Domain: big_id Type: bigint
     */
    public int|null $t9_smstemplate_sm_sharegrp_collection_id = null {
        get => $this->t9_smstemplate_sm_sharegrp_collection_id;
        set {
            $this->setFullPkAndFilledColumn('t9_smstemplate_sm_sharegrp_collection_id', $value);
            $this->t9_smstemplate_sm_sharegrp_collection_id = $value;
        }
    }

    /**
     * I/N Group #
     *
     *
     *
     * {domain{group_id}}
     *
     * @var int|null Domain: group_id Type: integer
     */
    public int|null $t9_smstemplate_in_group_id = null {
        get => $this->t9_smstemplate_in_group_id;
        set {
            $this->setFullPkAndFilledColumn('t9_smstemplate_in_group_id', $value);
            $this->t9_smstemplate_in_group_id = $value;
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
    public int|null $t9_smstemplate_inactive = 0 {
        get => $this->t9_smstemplate_inactive;
        set {
            $this->setFullPkAndFilledColumn('t9_smstemplate_inactive', $value);
            $this->t9_smstemplate_inactive = $value;
        }
    }

    /**
     * Optimistic Lock
     *
     *
     *
     * {domain{optimistic_lock}}
     *
     * @var string|null Domain: optimistic_lock Type: timestamp
     */
    public string|null $t9_smstemplate_optimistic_lock = 'now()' {
        get => $this->t9_smstemplate_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('t9_smstemplate_optimistic_lock', $value);
            $this->t9_smstemplate_optimistic_lock = $value;
        }
    }

    /**
     * Inserted Datetime
     *
     *
     *
     *
     *
     * @var string|null Type: timestamp
     */
    public string|null $t9_smstemplate_inserted_timestamp = null {
        get => $this->t9_smstemplate_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('t9_smstemplate_inserted_timestamp', $value);
            $this->t9_smstemplate_inserted_timestamp = $value;
        }
    }

    /**
     * Inserted User #
     *
     *
     *
     * {domain{user_id}}
     *
     * @var int|null Domain: user_id Type: bigint
     */
    public int|null $t9_smstemplate_inserted_user_id = null {
        get => $this->t9_smstemplate_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('t9_smstemplate_inserted_user_id', $value);
            $this->t9_smstemplate_inserted_user_id = $value;
        }
    }

    /**
     * Updated Datetime
     *
     *
     *
     *
     *
     * @var string|null Type: timestamp
     */
    public string|null $t9_smstemplate_updated_timestamp = null {
        get => $this->t9_smstemplate_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('t9_smstemplate_updated_timestamp', $value);
            $this->t9_smstemplate_updated_timestamp = $value;
        }
    }

    /**
     * Updated User #
     *
     *
     *
     * {domain{user_id}}
     *
     * @var int|null Domain: user_id Type: bigint
     */
    public int|null $t9_smstemplate_updated_user_id = null {
        get => $this->t9_smstemplate_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('t9_smstemplate_updated_user_id', $value);
            $this->t9_smstemplate_updated_user_id = $value;
        }
    }
}
