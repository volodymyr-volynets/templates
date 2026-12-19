<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\Common\Class2;

use Object\Controller;
use Object\Form\Workflow\Base;
use Numbers\Templates\RightRail\Helper\RightRail;

class CommonTemplate
{
    /**
     * Process layout all
     *
     * @param array $options
     * @return array
     */
    public function processLayoutAll(array $options = []): array
    {
        $this->processLayoutDocumentTitle($options);
        $this->processLayoutPageTitle($options);
        $this->processLayoutPageMessages($options);
        $this->processLayoutPageActions($options);
        $this->processLayoutPageBreadcrumbs($options);
        $this->processLayoutPageWorkflows($options);
        $this->processLayoutControllerAndView($options);
        $this->processLayoutControllerExtra($options);
        // right rail
        if (\Session::get(['numbers', 'right_rail', 'opened'])) {
            RightRail::processLayoutRightRail($options);
        }
        // menu and footer
        $this->processLayoutMenu($options);
        $this->processLayoutFooter($options);
        // css and js last as we might include in files
        $this->processLayoutCssLinks($options);
        $this->processLayoutJavascriptLinks($options);
        return $options;
    }

    /**
     * Process layout CSS links
     *
     * @param array $options
     * @return void
     */
    public function processLayoutCssLinks(array & $options = []): void
    {
        $options['__layout_css_links'] = [];
        $css = \Application::get(['layout', 'css']);
        if (!empty($css)) {
            asort($css);
            foreach ($css as $k => $v) {
                $script = $k . (strpos($k, '?') !== false ? '&' : '?') . \Layout::getVersion();
                $options['__layout_css_links'][] = $script;
            }
        }
        $result = \Template::renderStatic('php', '/Numbers/Templates/Common/View/LayoutCSSLinks.template.php', $options);
        \Template::setLayoutYield('[numbers: css links]', $result, true);
    }

    /**
     * Process layout Document Title
     *
     * @param array $options
     * @return void
     */
    public function processLayoutDocumentTitle(array & $options = []): void
    {
        $options['__layout_document_title'] = \Layout::renderDocumentTitle();
        $result = \Template::renderStatic('php', '/Numbers/Templates/Common/View/LayoutDocumentTitle.template.php', $options);
        \Template::setLayoutYield('[numbers: document title]', $result, true);
        // other head fields if set
        $extra_head = \Layout::renderHead();
        if ($extra_head != '') {
            \Template::setLayoutYield('[numbers: document head]', $extra_head, true);
        }
    }

    /**
     * Process layout Page Title
     *
     * @param array $options
     * @return void
     */
    public function processLayoutPageTitle(array & $options = []): void
    {
        $options['__layout_title'] = \Layout::renderTitle();
        $result = \Template::renderStatic('php', '/Numbers/Templates/Common/View/LayoutPageTitle.template.php', $options);
        \Template::setLayoutYield('[numbers: title]', $result, true);
    }

    /**
     * Process layout Page Messages
     *
     * @param array $options
     * @return void
     */
    public function processLayoutPageMessages(array & $options = []): void
    {
        $options['__layout_messages'] = \Layout::renderMessages();
        $result = \Template::renderStatic('php', '/Numbers/Templates/Common/View/LayoutPageMessages.template.php', $options);
        \Template::setLayoutYield('[numbers: messages]', $result, true);
    }

    /**
     * Process layout Page Actions
     *
     * @param array $options
     * @return void
     */
    public function processLayoutPageActions(array & $options = []): void
    {
        \Library::add('FontAwesome');
        $options['__layout_actions'] = \Layout::renderActions();
        $result = \Template::renderStatic('php', '/Numbers/Templates/Common/View/LayoutPageActions.template.php', $options);
        \Template::setLayoutYield('[numbers: actions]', $result, true);
    }

    /**
     * Process layout Page Breadcrumbs
     *
     * @param array $options
     * @return void
     */
    public function processLayoutPageBreadcrumbs(array & $options = []): void
    {
        $options['__layout_breadcrumbs'] = \Layout::renderBreadcrumbs();
        $result = \Template::renderStatic('php', '/Numbers/Templates/Common/View/LayoutPageBreadcrumbs.template.php', $options);
        \Template::setLayoutYield('[numbers: breadcrumbs]', $result, true);
    }

    /**
     * Process layout Page Workflows
     *
     * @param array $options
     * @return void
     */
    public function processLayoutPageWorkflows(array & $options = []): void
    {
        $options['__layout_workflows'] = Base::render();
        \Template::setLayoutYield('[numbers: workflows]', $options['__layout_workflows'] ?? [], true);
    }

    /**
     * Process layout Controller and View
     *
     * @param array $options
     * @return void
     */
    public function processLayoutControllerAndView(array & $options = []): void
    {
        \Template::setLayoutYield('[numbers: controller and view]', $options['__layout_controller_and_view'] ?? '', true);
    }

    /**
     * Process layout controller extra
     *
     * @param array $options
     * @return void
     */
    public function processLayoutControllerExtra(array & $options = []): void
    {
        if (\Application::get('flag.global.__skip_extra_forms')) {
            return;
        }
        if (!\User::authorized()) {
            return;
        }
        $options['__layout_controller_extra'] = \Template::renderStatic(\Template::REACT_TSX, '/Numbers/Templates/ViteReact/View/Template/FormsExtra.template.react.tsx', [
            '__root' => 'numbers_controller_extra',
            '__component' => 'FormsExtra',
            'user_id' => \User::id(),
            'user_data' => \User::get(null),
            'authorized' => \User::authorized(),
        ]);
        \Template::setLayoutYield('[numbers: controller extra]', $options['__layout_controller_extra'] ?? '', true);
    }

    /**
     * Process layout Javascript links
     *
     * @param array $options
     * @return void
     */
    public function processLayoutJavascriptLinks(array & $options = []): void
    {
        $options['__layout_javascript_links'] = \Layout::renderJs();
        $options['__layout_javascript_data'] = \Layout::renderJsData();
        $options['__layout_javascript_onload'] = \Layout::renderOnload();
        $options['__layout_javascript_onhtml'] = \Layout::$onhtml;
        $options['__layout_javascript_head'] = \Layout::renderJsHead();
        \Template::setLayoutYield('[numbers: javascript head]', $options['__layout_javascript_head'], true);
        \Template::setLayoutYield('[numbers: javascript links]', $options['__layout_javascript_links'], true);
        \Template::setLayoutYield('[numbers: javascript data]', $options['__layout_javascript_data'], true);
        \Template::setLayoutYield('[numbers: layout onload]', $options['__layout_javascript_onload'], true);
        \Template::setLayoutYield('[numbers: layout onhtml]', $options['__layout_javascript_onhtml'], true);
    }

    /**
     * Process layout footer
     *
     * @param array $options
     * @return void
     */
    public function processLayoutFooter(array & $options = []): void
    {
        if (\Layout::getTemplateSettings()['template']['footer'] == 'no_footer') {
            return;
        }
        $options['__layout_footer'] = Controller::renderFooter();
        \Template::setLayoutYield('[numbers: layout footer]', $options['__layout_footer'], true);
    }

    /**
     * Process layout footer
     *
     * @param array $options
     * @return void
     */
    public function processLayoutMenu(array & $options = []): void
    {
        $options['__layout_menu_main'] = '<header id="header">';
        $options['__layout_menu_main'] .= Controller::renderMenu([
            'class' => 'nav-bg',
            'brand_logo' => null,
        ]);
        $options['__layout_menu_main'] .= '<div style="display: none;">';
        $options['__layout_menu_main'] .= '<i class="mobile-nav-toggle d-xl-none bi bi-list"></i>';
        $options['__layout_menu_main'] .= '</div>';
        $options['__layout_menu_main'] .= '</header>';
        \Template::setLayoutYield('[numbers: layout menu main]', $options['__layout_menu_main'], true);
    }
}
