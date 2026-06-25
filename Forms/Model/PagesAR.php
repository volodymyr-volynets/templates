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

class PagesAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Pages::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['t9_page_tenant_id','t9_page_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $t9_page_tenant_id = null {
        get => $this->t9_page_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('t9_page_tenant_id', $value);
            $this->t9_page_tenant_id = $value;
        }
    }

    /**
     * Page #
     *
     *
     *
     * {domain{page_id_sequence}}
     *
     * @var int|null Domain: page_id_sequence Type: bigserial
     */
    public int|null $t9_page_id = null {
        get => $this->t9_page_id;
        set {
            $this->setFullPkAndFilledColumn('t9_page_id', $value);
            $this->t9_page_id = $value;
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
    public string|null $t9_page_code = null {
        get => $this->t9_page_code;
        set {
            $this->setFullPkAndFilledColumn('t9_page_code', $value);
            $this->t9_page_code = $value;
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
    public string|null $t9_page_name = null {
        get => $this->t9_page_name;
        set {
            $this->setFullPkAndFilledColumn('t9_page_name', $value);
            $this->t9_page_name = $value;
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
    public string|null $t9_page_module_code = null {
        get => $this->t9_page_module_code;
        set {
            $this->setFullPkAndFilledColumn('t9_page_module_code', $value);
            $this->t9_page_module_code = $value;
        }
    }

    /**
     * Type
     *
     *
     * {options_model{\Numbers\Templates\Forms\Model\Page\PageTypes}}
     * {domain{group_code}}
     *
     * @var string|null Domain: group_code Type: varchar
     */
    public string|null $t9_page_t9_pagtype_code = null {
        get => $this->t9_page_t9_pagtype_code;
        set {
            $this->setFullPkAndFilledColumn('t9_page_t9_pagtype_code', $value);
            $this->t9_page_t9_pagtype_code = $value;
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
    public string|null $t9_page_sm_sharegrp_code = null {
        get => $this->t9_page_sm_sharegrp_code;
        set {
            $this->setFullPkAndFilledColumn('t9_page_sm_sharegrp_code', $value);
            $this->t9_page_sm_sharegrp_code = $value;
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
    public int|null $t9_page_sm_sharegrp_collection_id = null {
        get => $this->t9_page_sm_sharegrp_collection_id;
        set {
            $this->setFullPkAndFilledColumn('t9_page_sm_sharegrp_collection_id', $value);
            $this->t9_page_sm_sharegrp_collection_id = $value;
        }
    }

    /**
     * Project Code
     *
     *
     *
     * {domain{project_code}}
     *
     * @var string|null Domain: project_code Type: varchar
     */
    public string|null $t9_page_project_code = null {
        get => $this->t9_page_project_code;
        set {
            $this->setFullPkAndFilledColumn('t9_page_project_code', $value);
            $this->t9_page_project_code = $value;
        }
    }

    /**
     * Project Name
     *
     *
     *
     * {domain{name}}
     *
     * @var string|null Domain: name Type: varchar
     */
    public string|null $t9_page_project_name = null {
        get => $this->t9_page_project_name;
        set {
            $this->setFullPkAndFilledColumn('t9_page_project_name', $value);
            $this->t9_page_project_name = $value;
        }
    }

    /**
     * Page Code
     *
     *
     *
     * {domain{page_code}}
     *
     * @var string|null Domain: page_code Type: varchar
     */
    public string|null $t9_page_page_code = null {
        get => $this->t9_page_page_code;
        set {
            $this->setFullPkAndFilledColumn('t9_page_page_code', $value);
            $this->t9_page_page_code = $value;
        }
    }

    /**
     * Page Name
     *
     *
     *
     * {domain{name}}
     *
     * @var string|null Domain: name Type: varchar
     */
    public string|null $t9_page_page_name = null {
        get => $this->t9_page_page_name;
        set {
            $this->setFullPkAndFilledColumn('t9_page_page_name', $value);
            $this->t9_page_page_name = $value;
        }
    }

    /**
     * HTML Content
     *
     *
     *
     * {domain{html_content}}
     *
     * @var string|null Domain: html_content Type: text
     */
    public string|null $t9_page_html_content_wysiwyg = null {
        get => $this->t9_page_html_content_wysiwyg;
        set {
            $this->setFullPkAndFilledColumn('t9_page_html_content_wysiwyg', $value);
            $this->t9_page_html_content_wysiwyg = $value;
        }
    }

    /**
     * Styles
     *
     *
     *
     * {domain{html_css_styles}}
     *
     * @var string|null Domain: html_css_styles Type: text
     */
    public string|null $t9_page_css_styles = null {
        get => $this->t9_page_css_styles;
        set {
            $this->setFullPkAndFilledColumn('t9_page_css_styles', $value);
            $this->t9_page_css_styles = $value;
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
    public int|null $t9_page_inactive = 0 {
        get => $this->t9_page_inactive;
        set {
            $this->setFullPkAndFilledColumn('t9_page_inactive', $value);
            $this->t9_page_inactive = $value;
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
    public string|null $t9_page_optimistic_lock = 'now()' {
        get => $this->t9_page_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('t9_page_optimistic_lock', $value);
            $this->t9_page_optimistic_lock = $value;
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
    public string|null $t9_page_inserted_timestamp = null {
        get => $this->t9_page_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('t9_page_inserted_timestamp', $value);
            $this->t9_page_inserted_timestamp = $value;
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
    public int|null $t9_page_inserted_user_id = null {
        get => $this->t9_page_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('t9_page_inserted_user_id', $value);
            $this->t9_page_inserted_user_id = $value;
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
    public string|null $t9_page_updated_timestamp = null {
        get => $this->t9_page_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('t9_page_updated_timestamp', $value);
            $this->t9_page_updated_timestamp = $value;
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
    public int|null $t9_page_updated_user_id = null {
        get => $this->t9_page_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('t9_page_updated_user_id', $value);
            $this->t9_page_updated_user_id = $value;
        }
    }
}
