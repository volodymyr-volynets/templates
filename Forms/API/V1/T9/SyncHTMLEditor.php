<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\Forms\API\V1\T9;

use Helper\Constant\HTTPConstants;
use Json2;
use Object\Controller\API;
use Numbers\Templates\Forms\Model\Collection\Pages;

class SyncHTMLEditor extends API
{
    public $group = ['T9', 'Operations', 'Form Management'];
    public $name = 'T/9 Sync HTML Editor (API V1)';
    public $version = 'V1';
    public $base_url = '/API/V1/T9/SyncHTMLEditor';
    public $tenant = true;
    public $module = false;
    public $acl = [
        'public' => false,
        'authorized' => true,
        'permission' => false,
    ];

    public $loc = [];

    /**
     * Routes
     */
    public function routes()
    {
        \Route::api($this->name, $this->base_url, self::class, $this->route_options)
            ->acl('Authorized');
    }

    /**
     * Sync Form
     */
    public $postSyncHTMLRecord_name = 'Sync Form';
    public $postSyncHTMLRecord_description = 'Use this API to sync form.';
    public $postSyncHTMLRecord_columns = [
        't9_page_id' => ['required' => true, 'name' => 'Page #', 'domain' => 'page_id'],
        't9_page_css_styles' => ['sometimes' => true, 'name' => 'Styles', 'domain' => 'html_css_styles', 'null' => true],
        't9_page_html_content_wysiwyg' => ['required' => true, 'name' => 'HTML Content', 'domain' => 'html_content', 'null' => true],
        'parameters' => ['...' => true, 'name' => 'Parameters', 'type' => 'json', 'null' => true],
    ];
    public $postSyncHTMLRecord_result_danger = \Validator::RESULT_DANGER;
    public $postSyncHTMLRecord_result_success = RESULT_SUCCESS;
    public function postSyncHTMLRecord()
    {
        // parameters
        $parameters = [];
        foreach ($this->values['parameters'] ?? [] as $v) {
            $parameters[] = [
                't9_pagparam_name' => $v['t9_pagparam_name'],
                't9_pagparam_sm_sharefield_code' => $v['t9_pagparam_sm_sharefield_code'],
            ];
        }
        // fetch
        $collection = new Pages();
        $page_data = $collection->get([
            't9_page_tenant_id' => \Tenant::id(),
            't9_page_id' => $this->values['t9_page_id'],
        ]);
        if (!$page_data['success'] || empty($page_data['data'])) {
            return $this->finish(HTTPConstants::isSuccess(false), [
                'success' => false,
                'error' => [loc('NF.Status.NotFound', 'Not Found')],
            ]);
        }
        $page_data2 = current($page_data['data']);
        $page_data2['t9_page_css_styles'] = \Format::formatCSS($this->values['t9_page_css_styles'] ?? '');
        $page_data2['t9_page_html_content_wysiwyg'] = \Format::formatHTML($this->values['t9_page_html_content_wysiwyg'] ?? '');
        $page_data2['\Numbers\Templates\Forms\Model\Page\Parameters'] = $parameters;
        $result = $collection->merge($page_data2);
        return $this->finish(HTTPConstants::isSuccess($result['success']), [
            'success' => $result['success'],
            'error' => $result['error'],
            'data' => $page_data2,
        ]);
    }
}
