<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\Forms\Model\File;

use Object\Data;
use Numbers\Users\Documents\Base\Helper\Validate;

class FileTypes extends Data
{
    public $module_code = 'T9';
    public $title = 'T/9 File Types';
    public $column_key = 't9_filetype_code';
    public $column_prefix = 't9_filetype_';
    public $orderby = [
        't9_filetype_order' => SORT_ASC,
    ];
    public $columns = [
        't9_filetype_code' => ['name' => 'Type', 'domain' => 'group_code'],
        't9_filetype_name' => ['name' => 'Name', 'type' => 'text'],
        't9_filetype_order' => ['name' => 'Order', 'domain' => 'order'],
        't9_filetype_require_dimensions' => ['name' => 'Require Dimensions', 'type' => 'boolean'],
        't9_filetype_require_url' => ['name' => 'Require URL', 'type' => 'boolean'],
        't9_filetype_validator_params' => ['name' => 'Validator Params', 'type' => 'json'],
        't9_filetype_extensions' => ['name' => 'Extensions', 'type' => 'text'],
    ];
    public $data = [
        'LOGO_UPLOADED' => ['t9_filetype_name' => 'Logo (Uploaded)', 't9_filetype_require_dimensions' => 1, 't9_filetype_require_url' => 0, 't9_filetype_order' => 1000, 't9_filetype_validator_params' => '{"types": ["images"]}', 't9_filetype_extensions' => Validate::IMAGE_EXTENSIONS],
        'IMAGE_UPLOADED' => ['t9_filetype_name' => 'Image (Uploaded)', 't9_filetype_require_dimensions' => 1, 't9_filetype_require_url' => 0, 't9_filetype_order' => 2000, 't9_filetype_validator_params' => '{"types": ["images"]}', 't9_filetype_extensions' => Validate::IMAGE_EXTENSIONS],
        'IMAGE_URL' => ['t9_filetype_name' => 'Image (URL)', 't9_filetype_require_dimensions' => 1, 't9_filetype_require_url' => 1, 't9_filetype_order' => 3000],
        'DOCUMENT_UPLOADED' => ['t9_filetype_name' => 'Document (Uploaded)', 't9_filetype_require_dimensions' => 0, 't9_filetype_require_url' => 0, 't9_filetype_order' => 4000, 't9_filetype_validator_params' => '{"types": ["documents"]}', 't9_filetype_extensions' => Validate::DOCUMENT_EXTENSIONS],
        'DOCUMENT_URL' => ['t9_filetype_name' => 'Document (URL)', 't9_filetype_require_dimensions' => 0, 't9_filetype_require_url' => 1, 't9_filetype_order' => 5000],
        'CSS_UPLOADED' => ['t9_filetype_name' => 'CSS (Uploaded)', 't9_filetype_require_dimensions' => 0, 't9_filetype_require_url' => 0, 't9_filetype_order' => 6000, 't9_filetype_validator_params' => '{"types": ["css"]}', 't9_filetype_extensions' => 'css'],
    ];
}
