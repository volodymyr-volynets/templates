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

use Object\Table;

class Localizations extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'T9';
    public $title = 'T/9 Text Localizations';
    public $name = 't9_text_localizations';
    public $pk = ['t9_txtloc_tenant_id', 't9_txtloc_t9_text_id', 't9_txtloc_in_group_id'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 't9_txtloc_';
    public $columns = [
        't9_txtloc_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        't9_txtloc_t9_text_id' => ['name' => 'Text #', 'domain' => 'text_id'],
        't9_txtloc_in_group_id' => ['name' => 'Group #', 'domain' => 'group_id'],
        't9_txtloc_in_language_code' => ['name' => 'Language Code', 'domain' => 'language_code'],
        't9_txtloc_in_locale_code' => ['name' => 'Locale Code', 'domain' => 'locale_code'],
        't9_txtloc_content_wysiwyg' => ['name' => 'Content (wysiwyg)', 'domain' => 'content'],
        't9_txtloc_primary' => ['name' => 'Primary', 'type' => 'boolean'],
        't9_txtloc_inactive' => ['name' => 'Inactive', 'type' => 'boolean'],
    ];
    public $constraints = [
        't9_text_localizations_pk' => ['type' => 'pk', 'columns' => ['t9_txtloc_tenant_id', 't9_txtloc_t9_text_id', 't9_txtloc_in_group_id']],
        't9_txtloc_t9_text_id_fk' => [
            'type' => 'fk',
            'columns' => ['t9_txtloc_tenant_id', 't9_txtloc_t9_text_id'],
            'foreign_model' => '\Numbers\Templates\Forms\Model\Texts',
            'foreign_columns' => ['t9_text_tenant_id', 't9_text_id']
        ],
        't9_txtloc_in_language_code_fk' => [
            'type' => 'fk',
            'columns' => ['t9_txtloc_tenant_id', 't9_txtloc_in_language_code'],
            'foreign_model' => '\Numbers\Internalization\Internalization\Model\Language\Codes',
            'foreign_columns' => ['in_language_tenant_id', 'in_language_code']
        ],
        't9_txtloc_in_locale_code_fk' => [
            'type' => 'fk',
            'columns' => ['t9_txtloc_tenant_id', 't9_txtloc_in_locale_code'],
            'foreign_model' => '\Numbers\Internalization\Internalization\Model\Locales',
            'foreign_columns' => ['in_locale_tenant_id', 'in_locale_code']
        ]
    ];
    public $history = false;
    public $audit = false;
    public $options_map = [];
    public $options_active = [];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $cache = false;
    public $cache_tags = [];
    public $cache_memory = false;

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];
}
