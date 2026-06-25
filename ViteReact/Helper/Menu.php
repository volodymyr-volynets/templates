<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\ViteReact\Helper;

use Object\ACL\Resources;
use Object\Error\Base;

class Menu
{
    protected static $cached_items = null;

    /**
     * Preload menu data
     *
     * @return array
     */
    public static function preloadMenuData(): array
    {
        $result = [
            'all_items' => [],
            'all_visited' => [],
            'all_favorites' => [],
            'quick_actions' => [],
            'footer_items' => [],
            'brand_logo' => null,
            'menu_searches' => [],
        ];
        if (isset(self::$cached_items)) {
            return self::$cached_items;
        } elseif (!Base::$flag_database_tenant_not_found) {
            // fetch from cache
            $cache_id = 'NF_Numbers_Templates_ViteReact_Helper_Menu_User_' . (\User::id() ?? 'None') . '_I18n_' . (\Application::get('flag.global.__in_group_id') ?? '1');
            $cache = new \Cache('default');
            $cached = $cache->get($cache_id);
            if ($cached['success']) {
                // fetch visited
                $cached['data']['all_visited'] = Resources::getStatic('menu', 'visited_stats');
                // cache in memory for future use
                self::$cached_items = $cached['data'];
                return $cached['data'];
            }
            // fetch from db
            $result = Resources::getStatic('menu', 'primary');
            $result['all_visited'] = [];
            $result['all_favorites'] = Resources::getStatic('menu', 'favorites_stats');
            $result['menu_searches'] = Resources::getStatic('menu', 'searches');
            $brand_logo = Resources::getStatic('layout', 'logo', 'method');
            if (!empty($brand_logo)) {
                $method = \Factory::method($brand_logo, null, true);
                $result['brand_logo'] = call_user_func_array($method, []);
            } else {
                $result['brand_logo'] = null;
            }
            // set in cache
            $cache->set($cache_id, $result, null, []);
            // fetch visited
            $result['all_visited'] = Resources::getStatic('menu', 'visited_stats');
            // cache in memory for future use
            self::$cached_items = $result;
        }
        return $result;
    }
}
