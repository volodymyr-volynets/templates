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
use Object\Controller\API;
use Object\Form\Base;

class SyncForms extends API
{
    public $group = ['T9', 'Operations', 'Form Management'];
    public $name = 'T/9 SyncForm (API V1)';
    public $version = 'V1';
    public $base_url = '/API/V1/T9/SyncForms';
    public $tenant = true;
    public $module = false;
    public $acl = [
        'public' => true,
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
            ->acl('Public,Authorized');
    }

    /**
     * Sync Form
     */
    public $postSyncForm_name = 'Sync Form';
    public $postSyncForm_description = 'Use this API to sync form.';
    public $postSyncForm_columns = [
        '__form_model_frontend' => ['required' => true, 'name' => 'Model', 'domain' => 'code'],
        'input' => ['...' => true, 'name' => 'Input', 'type' => 'json', 'null' => true],
    ];
    public $postSyncForm_result_danger = \Validator::RESULT_DANGER;
    public $postSyncForm_result_success = RESULT_SUCCESS;
    public function postSyncForm()
    {
        // process input
        $input = $_POST ?? [];
        $input['__form_model_frontend'] = $this->values['__form_model_frontend'];
        /** @var Base $form */
        $form = \Factory::model($this->values['__form_model_frontend'], false, [
            ['input' => $input],
        ]);
        // template
        \Application::set('application.template.name', 'iframe');
        \Application::set('application.template.__is_set_in_url', true);
        // render form
        $form_result = $form->render();
        // render layout
        $template_options = [
            '__skip_layout' => false,
            '__skip_menu' => true,
            '__skip_footer' => true,
            '__layout_controller_and_view' => isset($form_result['html']) ? $form_result['html'] : $form_result,
            '__template_settings' => \Application::get('application.layouts.iframe'),
        ];
        $layout_result = \Layout::renderLayoutTemplate($template_options);

        return $this->finish(HTTPConstants::isSuccess(true), [
            'success' => true,
            'error' => [],
            'html' => $layout_result,
        ]);
    }
}
