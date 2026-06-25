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

class TextsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Texts::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['t9_text_tenant_id','t9_text_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $t9_text_tenant_id = null {
        get => $this->t9_text_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('t9_text_tenant_id', $value);
            $this->t9_text_tenant_id = $value;
        }
    }

    /**
     * Text #
     *
     *
     *
     * {domain{text_id_sequence}}
     *
     * @var int|null Domain: text_id_sequence Type: bigserial
     */
    public int|null $t9_text_id = null {
        get => $this->t9_text_id;
        set {
            $this->setFullPkAndFilledColumn('t9_text_id', $value);
            $this->t9_text_id = $value;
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
    public string|null $t9_text_code = null {
        get => $this->t9_text_code;
        set {
            $this->setFullPkAndFilledColumn('t9_text_code', $value);
            $this->t9_text_code = $value;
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
    public string|null $t9_text_name = null {
        get => $this->t9_text_name;
        set {
            $this->setFullPkAndFilledColumn('t9_text_name', $value);
            $this->t9_text_name = $value;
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
    public string|null $t9_text_module_code = null {
        get => $this->t9_text_module_code;
        set {
            $this->setFullPkAndFilledColumn('t9_text_module_code', $value);
            $this->t9_text_module_code = $value;
        }
    }

    /**
     * Type
     *
     *
     * {options_model{\Numbers\Templates\Forms\Model\Text\TextTypes}}
     * {domain{group_code}}
     *
     * @var string|null Domain: group_code Type: varchar
     */
    public string|null $t9_text_t9_txttype_code = null {
        get => $this->t9_text_t9_txttype_code;
        set {
            $this->setFullPkAndFilledColumn('t9_text_t9_txttype_code', $value);
            $this->t9_text_t9_txttype_code = $value;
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
    public string|null $t9_text_sm_sharegrp_code = null {
        get => $this->t9_text_sm_sharegrp_code;
        set {
            $this->setFullPkAndFilledColumn('t9_text_sm_sharegrp_code', $value);
            $this->t9_text_sm_sharegrp_code = $value;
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
    public int|null $t9_text_inactive = 0 {
        get => $this->t9_text_inactive;
        set {
            $this->setFullPkAndFilledColumn('t9_text_inactive', $value);
            $this->t9_text_inactive = $value;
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
    public string|null $t9_text_optimistic_lock = 'now()' {
        get => $this->t9_text_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('t9_text_optimistic_lock', $value);
            $this->t9_text_optimistic_lock = $value;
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
    public string|null $t9_text_inserted_timestamp = null {
        get => $this->t9_text_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('t9_text_inserted_timestamp', $value);
            $this->t9_text_inserted_timestamp = $value;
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
    public int|null $t9_text_inserted_user_id = null {
        get => $this->t9_text_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('t9_text_inserted_user_id', $value);
            $this->t9_text_inserted_user_id = $value;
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
    public string|null $t9_text_updated_timestamp = null {
        get => $this->t9_text_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('t9_text_updated_timestamp', $value);
            $this->t9_text_updated_timestamp = $value;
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
    public int|null $t9_text_updated_user_id = null {
        get => $this->t9_text_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('t9_text_updated_user_id', $value);
            $this->t9_text_updated_user_id = $value;
        }
    }
}
