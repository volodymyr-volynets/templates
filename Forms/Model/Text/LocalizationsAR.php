<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\Forms\Model\Text;

use Object\ActiveRecord;

class LocalizationsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Localizations::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['t9_txtloc_tenant_id','t9_txtloc_t9_text_id','t9_txtloc_in_group_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $t9_txtloc_tenant_id = null {
        get => $this->t9_txtloc_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('t9_txtloc_tenant_id', $value);
            $this->t9_txtloc_tenant_id = $value;
        }
    }

    /**
     * Text #
     *
     *
     *
     * {domain{text_id}}
     *
     * @var int|null Domain: text_id Type: bigint
     */
    public int|null $t9_txtloc_t9_text_id = null {
        get => $this->t9_txtloc_t9_text_id;
        set {
            $this->setFullPkAndFilledColumn('t9_txtloc_t9_text_id', $value);
            $this->t9_txtloc_t9_text_id = $value;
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
    public int|null $t9_txtloc_in_group_id = null {
        get => $this->t9_txtloc_in_group_id;
        set {
            $this->setFullPkAndFilledColumn('t9_txtloc_in_group_id', $value);
            $this->t9_txtloc_in_group_id = $value;
        }
    }

    /**
     * Language Code
     *
     *
     *
     * {domain{language_code}}
     *
     * @var string|null Domain: language_code Type: char
     */
    public string|null $t9_txtloc_in_language_code = null {
        get => $this->t9_txtloc_in_language_code;
        set {
            $this->setFullPkAndFilledColumn('t9_txtloc_in_language_code', $value);
            $this->t9_txtloc_in_language_code = $value;
        }
    }

    /**
     * Locale Code
     *
     *
     *
     * {domain{locale_code}}
     *
     * @var string|null Domain: locale_code Type: varchar
     */
    public string|null $t9_txtloc_in_locale_code = null {
        get => $this->t9_txtloc_in_locale_code;
        set {
            $this->setFullPkAndFilledColumn('t9_txtloc_in_locale_code', $value);
            $this->t9_txtloc_in_locale_code = $value;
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
    public string|null $t9_txtloc_content_wysiwyg = null {
        get => $this->t9_txtloc_content_wysiwyg;
        set {
            $this->setFullPkAndFilledColumn('t9_txtloc_content_wysiwyg', $value);
            $this->t9_txtloc_content_wysiwyg = $value;
        }
    }

    /**
     * Primary
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $t9_txtloc_primary = 0 {
        get => $this->t9_txtloc_primary;
        set {
            $this->setFullPkAndFilledColumn('t9_txtloc_primary', $value);
            $this->t9_txtloc_primary = $value;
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
    public int|null $t9_txtloc_inactive = 0 {
        get => $this->t9_txtloc_inactive;
        set {
            $this->setFullPkAndFilledColumn('t9_txtloc_inactive', $value);
            $this->t9_txtloc_inactive = $value;
        }
    }
}
