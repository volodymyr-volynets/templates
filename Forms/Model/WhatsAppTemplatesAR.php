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

class WhatsAppTemplatesAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = WhatsAppTemplates::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['t9_wapptemplate_tenant_id','t9_wapptemplate_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $t9_wapptemplate_tenant_id = null {
        get => $this->t9_wapptemplate_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('t9_wapptemplate_tenant_id', $value);
            $this->t9_wapptemplate_tenant_id = $value;
        }
    }

    /**
     * WhatsApp Template #
     *
     *
     *
     * {domain{template_id_sequence}}
     *
     * @var int|null Domain: template_id_sequence Type: serial
     */
    public int|null $t9_wapptemplate_id = null {
        get => $this->t9_wapptemplate_id;
        set {
            $this->setFullPkAndFilledColumn('t9_wapptemplate_id', $value);
            $this->t9_wapptemplate_id = $value;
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
    public string|null $t9_wapptemplate_code = null {
        get => $this->t9_wapptemplate_code;
        set {
            $this->setFullPkAndFilledColumn('t9_wapptemplate_code', $value);
            $this->t9_wapptemplate_code = $value;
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
    public string|null $t9_wapptemplate_name = null {
        get => $this->t9_wapptemplate_name;
        set {
            $this->setFullPkAndFilledColumn('t9_wapptemplate_name', $value);
            $this->t9_wapptemplate_name = $value;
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
    public string|null $t9_wapptemplate_module_code = null {
        get => $this->t9_wapptemplate_module_code;
        set {
            $this->setFullPkAndFilledColumn('t9_wapptemplate_module_code', $value);
            $this->t9_wapptemplate_module_code = $value;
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
    public string|null $t9_wapptemplate_sm_sharegrp_code = null {
        get => $this->t9_wapptemplate_sm_sharegrp_code;
        set {
            $this->setFullPkAndFilledColumn('t9_wapptemplate_sm_sharegrp_code', $value);
            $this->t9_wapptemplate_sm_sharegrp_code = $value;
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
    public int|null $t9_wapptemplate_sm_sharegrp_collection_id = null {
        get => $this->t9_wapptemplate_sm_sharegrp_collection_id;
        set {
            $this->setFullPkAndFilledColumn('t9_wapptemplate_sm_sharegrp_collection_id', $value);
            $this->t9_wapptemplate_sm_sharegrp_collection_id = $value;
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
    public int|null $t9_wapptemplate_in_group_id = null {
        get => $this->t9_wapptemplate_in_group_id;
        set {
            $this->setFullPkAndFilledColumn('t9_wapptemplate_in_group_id', $value);
            $this->t9_wapptemplate_in_group_id = $value;
        }
    }

    /**
     * Content SID
     *
     *
     *
     * {domain{code}}
     *
     * @var string|null Domain: code Type: varchar
     */
    public string|null $t9_wapptemplate_content_sid = null {
        get => $this->t9_wapptemplate_content_sid;
        set {
            $this->setFullPkAndFilledColumn('t9_wapptemplate_content_sid', $value);
            $this->t9_wapptemplate_content_sid = $value;
        }
    }

    /**
     * Content (wysiwyg)
     *
     *
     *
     * {domain{content}}
     *
     * @var string|null Domain: content Type: text
     */
    public string|null $t9_wapptemplate_content_wysiwyg = null {
        get => $this->t9_wapptemplate_content_wysiwyg;
        set {
            $this->setFullPkAndFilledColumn('t9_wapptemplate_content_wysiwyg', $value);
            $this->t9_wapptemplate_content_wysiwyg = $value;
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
    public int|null $t9_wapptemplate_inactive = 0 {
        get => $this->t9_wapptemplate_inactive;
        set {
            $this->setFullPkAndFilledColumn('t9_wapptemplate_inactive', $value);
            $this->t9_wapptemplate_inactive = $value;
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
    public string|null $t9_wapptemplate_optimistic_lock = 'now()' {
        get => $this->t9_wapptemplate_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('t9_wapptemplate_optimistic_lock', $value);
            $this->t9_wapptemplate_optimistic_lock = $value;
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
    public string|null $t9_wapptemplate_inserted_timestamp = null {
        get => $this->t9_wapptemplate_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('t9_wapptemplate_inserted_timestamp', $value);
            $this->t9_wapptemplate_inserted_timestamp = $value;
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
    public int|null $t9_wapptemplate_inserted_user_id = null {
        get => $this->t9_wapptemplate_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('t9_wapptemplate_inserted_user_id', $value);
            $this->t9_wapptemplate_inserted_user_id = $value;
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
    public string|null $t9_wapptemplate_updated_timestamp = null {
        get => $this->t9_wapptemplate_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('t9_wapptemplate_updated_timestamp', $value);
            $this->t9_wapptemplate_updated_timestamp = $value;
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
    public int|null $t9_wapptemplate_updated_user_id = null {
        get => $this->t9_wapptemplate_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('t9_wapptemplate_updated_user_id', $value);
            $this->t9_wapptemplate_updated_user_id = $value;
        }
    }
}
