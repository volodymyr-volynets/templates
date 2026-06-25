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
use Numbers\Templates\Forms\Model\Link\Parameters;

class Links extends DataSource
{
    public $db_link;
    public $db_link_flag;
    public $pk = ['t9_link_code'];
    public $columns;
    public $orderby;
    public $limit;
    public $single_row;
    public $single_value;
    public $options_map = [
        't9_link_id' => 'id',
        't9_link_name' => 'name',
        't9_link_code' => 'name',
        't9_link_url' => 'url',
        't9_lnkparam_values' => 'content_parameters',
        't9_link_inactive' => 'inactive',
    ];
    public $options_active = [
        't9_link_inactive' => 0,
    ];
    public $column_prefix = 't9_link_';

    public $cache = true;
    public $cache_tags = [];
    public $cache_memory = true;

    public $primary_model = '\Numbers\Templates\Forms\Model\Links';
    public $parameters = [
        't9_link_t9_linktype_code' => ['name' => 'Type', 'domain' => 'group_code[]'],
        't9_link_sm_sharegrp_code' => ['name' => 'Shareable Group', 'domain' => 'code', 'null' => true],
        't9_link_code' => ['name' => 'Code', 'domain' => 'group_code', 'null' => true],
    ];

    public function query($parameters, $options = [])
    {
        // columns
        $this->query->columns([
            't9_link_id' => 'a.t9_link_id',
            't9_link_code' => 'a.t9_link_code',
            't9_link_name' => 'a.t9_link_name',
            't9_link_module_code' => 'a.t9_link_module_code',
            't9_link_t9_linktype_code' => 'a.t9_link_t9_linktype_code',
            't9_link_sm_sharegrp_code' => 'a.t9_link_sm_sharegrp_code',
            't9_link_url' => 'a.t9_link_url',
            't9_link_inactive' => 'a.t9_link_inactive',
            't9_lnkparam_values' => 'p.parameters',
        ]);
        $this->query->join('LEFT', function (& $query) {
            $query = Parameters::queryBuilderStatic(['alias' => 'inner_p'])->select();
            $query->columns([
                'inner_p.t9_lnkparam_t9_link_id',
                'parameters' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', inner_p.t9_lnkparam_name, inner_p.t9_lnkparam_sm_sharefield_code)", 'delimiter' => ';;']),
            ]);
            $query->groupby(['inner_p.t9_lnkparam_t9_link_id']);
        }, 'p', 'ON', [
            ['AND', ['a.t9_link_id', '=', 'p.t9_lnkparam_t9_link_id', true], false]
        ]);
        if (!empty($parameters['t9_link_t9_linktype_code'])) {
            $this->query->where('AND', ['a.t9_link_t9_linktype_code', '=', $parameters['t9_link_t9_linktype_code']]);
        }
        if (!empty($parameters['t9_link_sm_sharegrp_code'])) {
            $this->query->where('AND', ['a.t9_link_sm_sharegrp_code', '=', $parameters['t9_link_sm_sharegrp_code']]);
        }
        if (!empty($parameters['t9_link_code'])) {
            $this->query->where('AND', ['a.t9_link_code', '=', $parameters['t9_link_code']]);
        }
        $this->query->orderby(['t9_link_name' => SORT_ASC]);
    }

    public function process($data, $options = [])
    {
        foreach ($data as $k => $v) {
            $params = [];
            if (!empty($v['t9_lnkparam_values'])) {
                foreach (explode(';;', $v['t9_lnkparam_values']) as $v2) {
                    $temp = explode('::', $v2);
                    $params[$temp[0]] = $temp[1];
                }
            }
            $data[$k]['t9_lnkparam_values'] = json_encode($params);
        }
        return $data;
    }
}
