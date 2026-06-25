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
use Numbers\Templates\Forms\Model\Text\Localizations;
use Numbers\Templates\Forms\Model\Text\Parameters;

class Texts extends DataSource
{
    public $db_link;
    public $db_link_flag;
    public $pk = ['t9_text_code'];
    public $columns;
    public $orderby;
    public $limit;
    public $single_row;
    public $single_value;
    public $options_map = [
        't9_text_id' => 'id',
        't9_text_name' => 'name',
        't9_text_code' => 'name',
        't9_txtloc_content_wysiwyg' => 'content_wysiwyg',
        't9_txtparam_values' => 'content_parameters',
        't9_text_t9_txttype_code' => 'type',
        't9_text_inactive' => 'inactive',
    ];
    public $options_active = [
        't9_text_inactive' => 0,
    ];
    public $column_prefix = 't9_text_';

    public $cache = true;
    public $cache_tags = [];
    public $cache_memory = true;

    public $primary_model = '\Numbers\Templates\Forms\Model\Texts';
    public $parameters = [
        't9_text_sm_sharegrp_code' => ['name' => 'Shareable Group', 'domain' => 'code', 'null' => true],
        't9_text_code' => ['name' => 'Code', 'domain' => 'group_code', 'null' => true],
        't9_text_id' => ['name' => 'Text #', 'domain' => 'text_id', 'null' => true],
        'in_group_id' => ['name' => 'I/N Group #', 'domain' => 'group_id', 'null' => true],
    ];

    public function query($parameters, $options = [])
    {
        if (empty($parameters['user_id'])) {
            $parameters['user_id'] = \User::id();
        }
        // columns
        $this->query->columns([
            't9_text_id' => 'a.t9_text_id',
            't9_text_name' => 'a.t9_text_name',
            't9_text_code' => 'a.t9_text_code',
            't9_text_t9_txttype_code' => 'a.t9_text_t9_txttype_code',
            't9_text_inactive' => 'a.t9_text_inactive',
            't9_txtloc_content_wysiwyg' => 'b.t9_txtloc_content_wysiwyg',
            't9_txtparam_values' => 'p.parameters',
        ]);
        // joins
        $this->query->join('INNER', new Localizations(), 'b', 'ON', [
            ['AND', ['a.t9_text_id', '=', 'b.t9_txtloc_t9_text_id', true], false],
            ['AND', ['b.t9_txtloc_primary', '=', 1, false], false]
        ]);
        if (!empty($parameters['in_group_id'])) {
            $this->query->join('LEFT', new Localizations(), 'c', 'ON', [
                ['AND', ['a.t9_text_id', '=', 'c.t9_txtloc_t9_text_id', true], false],
                ['AND', ['c.t9_txtloc_in_group_id', '=', $parameters['in_group_id'], false], false]
            ]);
            $this->query->columns([
                't9_txtloc_content_wysiwyg2' => 'c.t9_txtloc_content_wysiwyg',
            ]);
        }
        $this->query->join('LEFT', function (& $query) {
            $query = Parameters::queryBuilderStatic(['alias' => 'inner_p'])->select();
            $query->columns([
                'inner_p.t9_txtparam_t9_text_id',
                'parameters' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', inner_p.t9_txtparam_name, inner_p.t9_txtparam_sm_sharefield_code)", 'delimiter' => ';;']),
            ]);
            $query->groupby(['inner_p.t9_txtparam_t9_text_id']);
        }, 'p', 'ON', [
            ['AND', ['a.t9_text_id', '=', 'p.t9_txtparam_t9_text_id', true], false]
        ]);
        if (!empty($parameters['t9_text_sm_sharegrp_code'])) {
            $this->query->where('AND', ['a.t9_text_sm_sharegrp_code', '=', $parameters['t9_text_sm_sharegrp_code']]);
        }
        if (!empty($parameters['t9_text_code'])) {
            $this->query->where('AND', ['a.t9_text_code', '=', $parameters['t9_text_code']]);
        }
        if (!empty($parameters['t9_text_id'])) {
            $this->query->where('AND', ['a.t9_text_id', '=', $parameters['t9_text_id']]);
        }
        $this->query->orderby(['t9_text_name' => SORT_ASC]);
    }

    public function process($data, $options = [])
    {
        foreach ($data as $k => $v) {
            // parameters
            $params = [];
            if (!empty($v['t9_txtparam_values'])) {
                foreach (explode(';;', $v['t9_txtparam_values']) as $v2) {
                    $temp = explode('::', $v2);
                    $params[$temp[0]] = $temp[1];
                }
            }
            $data[$k]['t9_txtparam_values'] = json_encode($params);
            // localized value
            if (isset($v['t9_txtloc_content_wysiwyg2'])) {
                $data[$k]['t9_txtloc_content_wysiwyg'] = $v['t9_txtloc_content_wysiwyg2'];
            }
        }
        return $data;
    }
}
