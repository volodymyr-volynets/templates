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

class LinksAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Links::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['t9_link_tenant_id','t9_link_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $t9_link_tenant_id = null {
        get => $this->t9_link_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('t9_link_tenant_id', $value);
            $this->t9_link_tenant_id = $value;
        }
    }

    /**
     * Link #
     *
     *
     *
     * {domain{link_id_sequence}}
     *
     * @var int|null Domain: link_id_sequence Type: bigserial
     */
    public int|null $t9_link_id = null {
        get => $this->t9_link_id;
        set {
            $this->setFullPkAndFilledColumn('t9_link_id', $value);
            $this->t9_link_id = $value;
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
    public string|null $t9_link_code = null {
        get => $this->t9_link_code;
        set {
            $this->setFullPkAndFilledColumn('t9_link_code', $value);
            $this->t9_link_code = $value;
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
    public string|null $t9_link_name = null {
        get => $this->t9_link_name;
        set {
            $this->setFullPkAndFilledColumn('t9_link_name', $value);
            $this->t9_link_name = $value;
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
    public string|null $t9_link_module_code = null {
        get => $this->t9_link_module_code;
        set {
            $this->setFullPkAndFilledColumn('t9_link_module_code', $value);
            $this->t9_link_module_code = $value;
        }
    }

    /**
     * Type
     *
     *
     * {options_model{\Numbers\Templates\Forms\Model\Link\LinkTypes}}
     * {domain{group_code}}
     *
     * @var string|null Domain: group_code Type: varchar
     */
    public string|null $t9_link_t9_linktype_code = null {
        get => $this->t9_link_t9_linktype_code;
        set {
            $this->setFullPkAndFilledColumn('t9_link_t9_linktype_code', $value);
            $this->t9_link_t9_linktype_code = $value;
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
    public string|null $t9_link_sm_sharegrp_code = null {
        get => $this->t9_link_sm_sharegrp_code;
        set {
            $this->setFullPkAndFilledColumn('t9_link_sm_sharegrp_code', $value);
            $this->t9_link_sm_sharegrp_code = $value;
        }
    }

    /**
     * URL
     *
     *
     *
     * {domain{url}}
     *
     * @var string|null Domain: url Type: text
     */
    public string|null $t9_link_url = null {
        get => $this->t9_link_url;
        set {
            $this->setFullPkAndFilledColumn('t9_link_url', $value);
            $this->t9_link_url = $value;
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
    public int|null $t9_link_inactive = 0 {
        get => $this->t9_link_inactive;
        set {
            $this->setFullPkAndFilledColumn('t9_link_inactive', $value);
            $this->t9_link_inactive = $value;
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
    public string|null $t9_link_optimistic_lock = 'now()' {
        get => $this->t9_link_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('t9_link_optimistic_lock', $value);
            $this->t9_link_optimistic_lock = $value;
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
    public string|null $t9_link_inserted_timestamp = null {
        get => $this->t9_link_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('t9_link_inserted_timestamp', $value);
            $this->t9_link_inserted_timestamp = $value;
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
    public int|null $t9_link_inserted_user_id = null {
        get => $this->t9_link_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('t9_link_inserted_user_id', $value);
            $this->t9_link_inserted_user_id = $value;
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
    public string|null $t9_link_updated_timestamp = null {
        get => $this->t9_link_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('t9_link_updated_timestamp', $value);
            $this->t9_link_updated_timestamp = $value;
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
    public int|null $t9_link_updated_user_id = null {
        get => $this->t9_link_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('t9_link_updated_user_id', $value);
            $this->t9_link_updated_user_id = $value;
        }
    }
}
