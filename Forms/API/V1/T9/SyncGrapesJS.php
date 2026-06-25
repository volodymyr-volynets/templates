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
use Numbers\Tenants\Tenants\Helper\Sequence;
use Numbers\Templates\Forms\Model\Files;
use Numbers\Users\Documents\Base\Base;

class SyncGrapesJS extends API
{
    public $group = ['T9', 'Operations', 'Form Management'];
    public $name = 'T/9 Sync Graph JS (API V1)';
    public $version = 'V1';
    public $base_url = '/API/V1/T9/SyncGrapesJS';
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
     * Get project
     */
    public $getGetProject_name = 'Get project';
    public $getGetProject_description = 'Use this API to get project.';
    public $getGetProject_columns = [
        't9_page_project_code' => ['required' => true, 'name' => 'Project Code', 'domain' => 'project_code'],
        'bearer_token' => ['required' => true, 'name' => 'Bearer Token', 'domain' => 'token', 'loc' => 'NF.Form.BearerToken', 'from_application' => 'flag.global.__bearer_token'],
    ];
    public $getGetProject_result_danger = \Validator::RESULT_DANGER;
    public $getGetProject_result_success = RESULT_SUCCESS;
    public function getGetProject()
    {
        $pages = \Numbers\Templates\Forms\Model\Pages::getStatic([
            'where' => [
                't9_page_tenant_id' => \Tenant::id(),
                't9_page_project_code' => $this->values['t9_page_project_code'],
            ],
            'columns' => [
                't9_page_project_code',
                't9_page_project_name',
                't9_page_page_code',
                't9_page_page_name',
                't9_page_html_content_wysiwyg',
                't9_page_css_styles',
                't9_page_t9_pagtype_code',
            ],
            'pk' => ['t9_page_page_code'],
            'orderby' => [
                't9_page_id' => SORT_ASC
            ]
        ]);
        $first_page_type = current($pages)['t9_page_t9_pagtype_code'] ?? null;
        if (empty($first_page_type)) {
            return $this->finish(HTTPConstants::isSuccess(false), [
                'success' => false,
                'error' => ['First page type not found!'],
            ]);
        }
        return $this->finish(HTTPConstants::isSuccess(true), [
            'success' => true,
            'error' => [],
            'project' => [
                'id' => $this->values['t9_page_project_code'],
                'custom' => ['id' => $this->values['t9_page_project_code'], 'projectType' => ($first_page_type == 'EMAIL' ? 'email' : 'web')],
                'pages' => array_values(array_map(function ($item) {
                    return [
                        'id' => $item['t9_page_page_code'],
                        'name' => $item['t9_page_page_name'],
                        'component' => $item['t9_page_html_content_wysiwyg'] . '<style>' . $item['t9_page_css_styles'] . '</style>'
                    ];
                }, $pages))
            ],
        ]);
    }

    /**
     * Get files
     */
    public $getGetFiles_name = 'Get files';
    public $getGetFiles_description = 'Use this API to get files.';
    public $getGetFiles_columns = [
        't9_page_project_code' => ['required' => true, 'name' => 'Project Code', 'domain' => 'project_code'],
        'bearer_token' => ['required' => true, 'name' => 'Bearer Token', 'domain' => 'token', 'loc' => 'NF.Form.BearerToken', 'from_application' => 'flag.global.__bearer_token'],
    ];
    public $getGetFiles_result_danger = \Validator::RESULT_DANGER;
    public $getGetFiles_result_success = RESULT_SUCCESS;
    public function getGetFiles()
    {
        $files = Files::getStatic([
            'columns' => [
                't9_file_code',
                't9_file_name',
                't9_file_url',
                't9_file_dt_file_id'
            ],
            'where' => [
                't9_file_inactive' => 0,
            ],
            'pk' => ['t9_file_code'],
        ]);
        $result = [];
        foreach ($files as $k => $v) {
            $result[] = [
                'id' => $v['t9_file_code'],
                'name' => $v['t9_file_name'],
                'url' => $v['t9_file_url'] ?? Base::generateURLCloud($v['t9_file_dt_file_id'], false, '')
            ];
        }
        return $this->finish(HTTPConstants::isSuccess(true), [
            'success' => true,
            'error' => [],
            'files' => array_values($result),
        ]);
    }

    /**
     * Delete files
     */
    public $deleteDeleteFiles_name = 'Delete files';
    public $deleteDeleteFiles_description = 'Use this API to get files.';
    public $deleteDeleteFiles_columns = [
        't9_page_project_code' => ['required' => true, 'name' => 'Project Code', 'domain' => 'project_code'],
        't9_file_code' => ['required' => true, 'name' => 'Code', 'domain' => 'group_code'],
        'bearer_token' => ['required' => true, 'name' => 'Bearer Token', 'domain' => 'token', 'loc' => 'NF.Form.BearerToken', 'from_application' => 'flag.global.__bearer_token'],
    ];
    public $deleteDeleteFiles_result_danger = \Validator::RESULT_DANGER;
    public $deleteDeleteFiles_result_success = RESULT_SUCCESS;
    public function deleteDeleteFiles()
    {
        $id = Files::loadIDByCodeStatic($this->values['t9_file_code'], null, 't9_file_id');
        $result = Files::collectionStatic()->merge([
            't9_file_tenant_id' => \Tenant::id(),
            't9_file_id' => $id[0] ?? $id,
            't9_file_inactive' => 1,
        ], [
            'skip_optimistic_lock' => true,
        ]);
        return $this->finish(HTTPConstants::isSuccess($result['success']), $result);
    }

    /**
     * Save project
     */
    public $postSaveProject_name = 'Save project';
    public $postSaveProject_description = 'Use this API to save project.';
    public $postSaveProject_columns = [
        't9_page_project_code' => ['required' => true, 'name' => 'Project Code', 'domain' => 'project_code'],
        'pages' => ['...' => true, 'name' => 'Pages', 'type' => 'json', 'null' => true],
        'bearer_token' => ['required' => true, 'name' => 'Bearer Token', 'domain' => 'token', 'loc' => 'NF.Form.BearerToken', 'from_application' => 'flag.global.__bearer_token'],
    ];
    public $postSaveProject_result_danger = \Validator::RESULT_DANGER;
    public $postSaveProject_result_success = RESULT_SUCCESS;
    public function postSaveProject()
    {
        $pages = \Numbers\Templates\Forms\Model\Pages::getStatic([
            'where' => [
                't9_page_tenant_id' => \Tenant::id(),
                't9_page_project_code' => $this->values['t9_page_project_code'],
            ],
            'columns' => [
                't9_page_id',
                't9_page_project_code',
                't9_page_project_name',
                't9_page_page_code',
                't9_page_page_name',
                't9_page_html_content_wysiwyg',
                't9_page_css_styles',
                't9_page_t9_pagtype_code',
                't9_page_module_code',
                't9_page_sm_sharegrp_code',
                't9_page_sm_sharegrp_collection_id',
            ],
            'pk' => ['t9_page_page_code']
        ]);
        // first page
        $first_page = current($pages);
        // pages
        foreach ($this->values['pages'] ?? [] as $v) {
            // if its new page
            if (empty($pages[$v['t9_page_page_code']])) {
                $v['t9_page_code'] = $v['t9_page_page_code'];
                $v['t9_page_name'] = $v['t9_page_page_name'];
                $v['t9_page_module_code'] = $first_page['t9_page_module_code'];
                $v['t9_page_t9_pagtype_code'] = $first_page['t9_page_t9_pagtype_code'];
                $v['t9_page_sm_sharegrp_code'] = $first_page['t9_page_sm_sharegrp_code'];
                $v['t9_page_sm_sharegrp_collection_id'] = $first_page['t9_page_sm_sharegrp_collection_id'];
                $new_result = \Numbers\Templates\Forms\Model\Pages::collectionStatic()->merge($v, [
                    'skip_optimistic_lock' => true,
                ]);
                if (!$new_result['success']) {
                    return $this->finish(HTTPConstants::isSuccess(false), [
                        'success' => false,
                        'error' => $new_result['error'],
                    ]);
                }
            } else {
                $v['t9_page_id'] = $pages[$v['t9_page_page_code']]['t9_page_id'] ?? null;
                $v['t9_page_t9_pagtype_code'] = $first_page['t9_page_t9_pagtype_code'];
                $update_result = \Numbers\Templates\Forms\Model\Pages::collectionStatic()->merge($v, [
                    'skip_optimistic_lock' => true,
                ]);
                if (!$update_result['success']) {
                    return $this->finish(HTTPConstants::isSuccess(false), [
                        'success' => false,
                        'error' => $update_result['error'],
                    ]);
                }
                unset($pages[$v['t9_page_page_code']]);
            }
        }
        return $this->finish(HTTPConstants::isSuccess(true), [
            'success' => true,
            'error' => [],
        ]);
    }
}
