<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\Forms\Model\SMSTemplate;

use Object\ActiveRecord;

class DetailsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Details::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['t9_smstemdet_tenant_id','t9_smstemdet_t9_smstemplate_id','t9_smstemdet_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $t9_smstemdet_tenant_id = null {
        get => $this->t9_smstemdet_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('t9_smstemdet_tenant_id', $value);
            $this->t9_smstemdet_tenant_id = $value;
        }
    }

    /**
     * SMS Template #
     *
     *
     *
     * {domain{template_id}}
     *
     * @var int|null Domain: template_id Type: integer
     */
    public int|null $t9_smstemdet_t9_smstemplate_id = null {
        get => $this->t9_smstemdet_t9_smstemplate_id;
        set {
            $this->setFullPkAndFilledColumn('t9_smstemdet_t9_smstemplate_id', $value);
            $this->t9_smstemdet_t9_smstemplate_id = $value;
        }
    }

    /**
     * Detail #
     *
     *
     *
     * {domain{detail_id}}
     *
     * @var int|null Domain: detail_id Type: integer
     */
    public int|null $t9_smstemdet_id = null {
        get => $this->t9_smstemdet_id;
        set {
            $this->setFullPkAndFilledColumn('t9_smstemdet_id', $value);
            $this->t9_smstemdet_id = $value;
        }
    }

    /**
     * Type
     *
     *
     * {options_model{\Numbers\Templates\Forms\Model\SMSTemplate\SMSDetailTypes}}
     * {domain{group_code}}
     *
     * @var string|null Domain: group_code Type: varchar
     */
    public string|null $t9_smstemdet_t9_smsdettype_code = null {
        get => $this->t9_smstemdet_t9_smsdettype_code;
        set {
            $this->setFullPkAndFilledColumn('t9_smstemdet_t9_smsdettype_code', $value);
            $this->t9_smstemdet_t9_smsdettype_code = $value;
        }
    }

    /**
     * Document #
     *
     *
     *
     * {domain{big_id}}
     *
     * @var int|null Domain: big_id Type: bigint
     */
    public int|null $t9_smstemdet_t9_detail_document_id = null {
        get => $this->t9_smstemdet_t9_detail_document_id;
        set {
            $this->setFullPkAndFilledColumn('t9_smstemdet_t9_detail_document_id', $value);
            $this->t9_smstemdet_t9_detail_document_id = $value;
        }
    }

    /**
     * Order
     *
     *
     *
     * {domain{order}}
     *
     * @var int|null Domain: order Type: integer
     */
    public int|null $t9_smstemdet_order = 0 {
        get => $this->t9_smstemdet_order;
        set {
            $this->setFullPkAndFilledColumn('t9_smstemdet_order', $value);
            $this->t9_smstemdet_order = $value;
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
    public string|null $t9_smstemdet_content_wysiwyg = null {
        get => $this->t9_smstemdet_content_wysiwyg;
        set {
            $this->setFullPkAndFilledColumn('t9_smstemdet_content_wysiwyg', $value);
            $this->t9_smstemdet_content_wysiwyg = $value;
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
    public int|null $t9_smstemdet_inactive = 0 {
        get => $this->t9_smstemdet_inactive;
        set {
            $this->setFullPkAndFilledColumn('t9_smstemdet_inactive', $value);
            $this->t9_smstemdet_inactive = $value;
        }
    }
}
