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

class LayoutsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Layouts::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['t9_layout_tenant_id','t9_layout_code'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $t9_layout_tenant_id = null {
        get => $this->t9_layout_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('t9_layout_tenant_id', $value);
            $this->t9_layout_tenant_id = $value;
        }
    }

    /**
     * Code
     *
     *
     *
     * {domain{layout_code}}
     *
     * @var string|null Domain: layout_code Type: varchar
     */
    public string|null $t9_layout_code = null {
        get => $this->t9_layout_code;
        set {
            $this->setFullPkAndFilledColumn('t9_layout_code', $value);
            $this->t9_layout_code = $value;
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
    public string|null $t9_layout_name = null {
        get => $this->t9_layout_name;
        set {
            $this->setFullPkAndFilledColumn('t9_layout_name', $value);
            $this->t9_layout_name = $value;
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
    public string|null $t9_layout_module_code = null {
        get => $this->t9_layout_module_code;
        set {
            $this->setFullPkAndFilledColumn('t9_layout_module_code', $value);
            $this->t9_layout_module_code = $value;
        }
    }

    /**
     * Type
     *
     *
     * {options_model{\Numbers\Templates\Forms\Model\Layout\LayoutTypes}}
     * {domain{group_code}}
     *
     * @var string|null Domain: group_code Type: varchar
     */
    public string|null $t9_layout_t9_laytype_code = null {
        get => $this->t9_layout_t9_laytype_code;
        set {
            $this->setFullPkAndFilledColumn('t9_layout_t9_laytype_code', $value);
            $this->t9_layout_t9_laytype_code = $value;
        }
    }

    /**
     * Template Path
     *
     *
     *
     * {domain{file_path}}
     *
     * @var string|null Domain: file_path Type: varchar
     */
    public string|null $t9_layout_template_path = null {
        get => $this->t9_layout_template_path;
        set {
            $this->setFullPkAndFilledColumn('t9_layout_template_path', $value);
            $this->t9_layout_template_path = $value;
        }
    }

    /**
     * Template Model
     *
     *
     *
     * {domain{model}}
     *
     * @var string|null Domain: model Type: varchar
     */
    public string|null $t9_layout_template_model = null {
        get => $this->t9_layout_template_model;
        set {
            $this->setFullPkAndFilledColumn('t9_layout_template_model', $value);
            $this->t9_layout_template_model = $value;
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
    public int|null $t9_layout_inactive = 0 {
        get => $this->t9_layout_inactive;
        set {
            $this->setFullPkAndFilledColumn('t9_layout_inactive', $value);
            $this->t9_layout_inactive = $value;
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
    public string|null $t9_layout_optimistic_lock = 'now()' {
        get => $this->t9_layout_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('t9_layout_optimistic_lock', $value);
            $this->t9_layout_optimistic_lock = $value;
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
    public string|null $t9_layout_inserted_timestamp = null {
        get => $this->t9_layout_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('t9_layout_inserted_timestamp', $value);
            $this->t9_layout_inserted_timestamp = $value;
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
    public int|null $t9_layout_inserted_user_id = null {
        get => $this->t9_layout_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('t9_layout_inserted_user_id', $value);
            $this->t9_layout_inserted_user_id = $value;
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
    public string|null $t9_layout_updated_timestamp = null {
        get => $this->t9_layout_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('t9_layout_updated_timestamp', $value);
            $this->t9_layout_updated_timestamp = $value;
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
    public int|null $t9_layout_updated_user_id = null {
        get => $this->t9_layout_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('t9_layout_updated_user_id', $value);
            $this->t9_layout_updated_user_id = $value;
        }
    }
}
