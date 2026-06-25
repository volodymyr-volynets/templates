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

class FilesAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Files::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['t9_file_tenant_id','t9_file_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $t9_file_tenant_id = null {
        get => $this->t9_file_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('t9_file_tenant_id', $value);
            $this->t9_file_tenant_id = $value;
        }
    }

    /**
     * File #
     *
     *
     *
     * {domain{file_id_sequence}}
     *
     * @var int|null Domain: file_id_sequence Type: bigserial
     */
    public int|null $t9_file_id = null {
        get => $this->t9_file_id;
        set {
            $this->setFullPkAndFilledColumn('t9_file_id', $value);
            $this->t9_file_id = $value;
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
    public string|null $t9_file_code = null {
        get => $this->t9_file_code;
        set {
            $this->setFullPkAndFilledColumn('t9_file_code', $value);
            $this->t9_file_code = $value;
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
    public string|null $t9_file_name = null {
        get => $this->t9_file_name;
        set {
            $this->setFullPkAndFilledColumn('t9_file_name', $value);
            $this->t9_file_name = $value;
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
    public string|null $t9_file_module_code = null {
        get => $this->t9_file_module_code;
        set {
            $this->setFullPkAndFilledColumn('t9_file_module_code', $value);
            $this->t9_file_module_code = $value;
        }
    }

    /**
     * Organization #
     *
     *
     *
     * {domain{organization_id}}
     *
     * @var int|null Domain: organization_id Type: integer
     */
    public int|null $t9_file_organization_id = null {
        get => $this->t9_file_organization_id;
        set {
            $this->setFullPkAndFilledColumn('t9_file_organization_id', $value);
            $this->t9_file_organization_id = $value;
        }
    }

    /**
     * Type
     *
     *
     * {options_model{\Numbers\Templates\Forms\Model\File\FileTypes}}
     * {domain{group_code}}
     *
     * @var string|null Domain: group_code Type: varchar
     */
    public string|null $t9_file_t9_filetype_code = null {
        get => $this->t9_file_t9_filetype_code;
        set {
            $this->setFullPkAndFilledColumn('t9_file_t9_filetype_code', $value);
            $this->t9_file_t9_filetype_code = $value;
        }
    }

    /**
     * Dimensions
     *
     *
     *
     * {domain{file_dimensions}}
     *
     * @var string|null Domain: file_dimensions Type: varchar
     */
    public string|null $t9_file_dimensions = null {
        get => $this->t9_file_dimensions;
        set {
            $this->setFullPkAndFilledColumn('t9_file_dimensions', $value);
            $this->t9_file_dimensions = $value;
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
    public string|null $t9_file_url = null {
        get => $this->t9_file_url;
        set {
            $this->setFullPkAndFilledColumn('t9_file_url', $value);
            $this->t9_file_url = $value;
        }
    }

    /**
     * Alt
     *
     *
     *
     * {domain{name}}
     *
     * @var string|null Domain: name Type: varchar
     */
    public string|null $t9_file_alt = null {
        get => $this->t9_file_alt;
        set {
            $this->setFullPkAndFilledColumn('t9_file_alt', $value);
            $this->t9_file_alt = $value;
        }
    }

    /**
     * D/T Catalog Code
     *
     *
     *
     * {domain{group_code}}
     *
     * @var string|null Domain: group_code Type: varchar
     */
    public string|null $t9_file_dt_catalog_code = null {
        get => $this->t9_file_dt_catalog_code;
        set {
            $this->setFullPkAndFilledColumn('t9_file_dt_catalog_code', $value);
            $this->t9_file_dt_catalog_code = $value;
        }
    }

    /**
     * D/T File #
     *
     *
     *
     * {domain{file_id}}
     *
     * @var int|null Domain: file_id Type: bigint
     */
    public int|null $t9_file_dt_file_id = null {
        get => $this->t9_file_dt_file_id;
        set {
            $this->setFullPkAndFilledColumn('t9_file_dt_file_id', $value);
            $this->t9_file_dt_file_id = $value;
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
    public int|null $t9_file_inactive = 0 {
        get => $this->t9_file_inactive;
        set {
            $this->setFullPkAndFilledColumn('t9_file_inactive', $value);
            $this->t9_file_inactive = $value;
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
    public string|null $t9_file_optimistic_lock = 'now()' {
        get => $this->t9_file_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('t9_file_optimistic_lock', $value);
            $this->t9_file_optimistic_lock = $value;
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
    public string|null $t9_file_inserted_timestamp = null {
        get => $this->t9_file_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('t9_file_inserted_timestamp', $value);
            $this->t9_file_inserted_timestamp = $value;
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
    public int|null $t9_file_inserted_user_id = null {
        get => $this->t9_file_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('t9_file_inserted_user_id', $value);
            $this->t9_file_inserted_user_id = $value;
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
    public string|null $t9_file_updated_timestamp = null {
        get => $this->t9_file_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('t9_file_updated_timestamp', $value);
            $this->t9_file_updated_timestamp = $value;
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
    public int|null $t9_file_updated_user_id = null {
        get => $this->t9_file_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('t9_file_updated_user_id', $value);
            $this->t9_file_updated_user_id = $value;
        }
    }
}
