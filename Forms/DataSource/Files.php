<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\Forms\DataSource;

use Object\DataSource;
use Numbers\Users\Documents\Base\Base;

class Files extends DataSource
{
    public $db_link;
    public $db_link_flag;
    public $pk = ['t9_file_code'];
    public $columns;
    public $orderby;
    public $limit;
    public $single_row;
    public $single_value;
    public $options_map = [
        't9_file_id' => 'id',
        't9_file_name' => 'name',
        't9_file_code' => 'name',
        't9_file_url' => 'url',
        't9_file_alt' => 'alt',
        't9_file_dimensions' => 'dimensions',
        't9_file_dt_file_id' => 'file_id',
        't9_file_dt_file_url' => 'file_url',
        't9_file_dt_aws_url' => 'aws_url',
        't9_file_inactive' => 'inactive',
    ];
    public $options_active = [
        't9_file_inactive' => 0,
    ];
    public $column_prefix = 't9_file_';

    public $cache = true;
    public $cache_tags = [];
    public $cache_memory = true;

    public $primary_model = '\Numbers\Templates\Forms\Model\Files';
    public $parameters = [
        't9_file_t9_filetype_code' => ['name' => 'Type', 'domain' => 'group_code[]'],
        't9_file_code' => ['name' => 'Code', 'domain' => 'group_code', 'null' => true],
        't9_file_id' => ['name' => 'File #', 'domain' => 'file_id', 'null' => true],
    ];

    public function query($parameters, $options = [])
    {
        // columns
        $this->query->columns([
            't9_file_id' => 'a.t9_file_id',
            't9_file_code' => 'a.t9_file_code',
            't9_file_name' => 'a.t9_file_name',
            't9_file_module_code' => 'a.t9_file_module_code',
            't9_file_organization_id' => 'a.t9_file_organization_id',
            't9_file_t9_filetype_code' => 'a.t9_file_t9_filetype_code',
            't9_file_dimensions' => 'a.t9_file_dimensions',
            't9_file_url' => 'a.t9_file_url',
            't9_file_alt' => 'a.t9_file_alt',
            't9_file_dt_catalog_code' => 'a.t9_file_dt_catalog_code',
            't9_file_dt_file_id' => 'a.t9_file_dt_file_id',
            't9_file_inactive' => 'a.t9_file_inactive',
        ]);
        if (!empty($parameters['t9_file_t9_filetype_code'])) {
            $this->query->where('AND', ['a.t9_file_t9_filetype_code', '=', $parameters['t9_file_t9_filetype_code']]);
        }
        if (!empty($parameters['t9_file_code'])) {
            $this->query->where('AND', ['a.t9_file_code', '=', $parameters['t9_file_code']]);
        }
        if (!empty($parameters['t9_file_id'])) {
            $this->query->where('AND', ['a.t9_file_id', '=', $parameters['t9_file_id']]);
        }
        $this->query->orderby(['t9_file_name' => SORT_ASC]);
    }

    public function process($data, $options = [])
    {
        foreach ($data as $k => $v) {
            if (!empty($v['t9_file_dt_file_id'])) {
                $data[$k]['t9_file_dt_file_url'] = Base::generateURLView($v['t9_file_dt_file_id'], false);
                $data[$k]['t9_file_dt_aws_url'] = Base::generateURLCloud($v['t9_file_dt_file_id'], false);
            } else {
                $data[$k]['t9_file_dt_file_url'] = null;
                $data[$k]['t9_file_dt_aws_url'] = null;
            }
        }
        return $data;
    }
}
