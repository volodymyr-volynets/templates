<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\RightRail\Helper;

use Numbers\Users\Chats\DataSource\Chats;
use Numbers\Users\Chats\Controller\ChatPageStandalone;

class RightRail
{
    /**
     * Process layout controller extra
     *
     * @param array $options
     * @return void
     */
    public static function processLayoutRightRail(array & $options = []): void
    {
        $controller = new ChatPageStandalone();
        $options['__layout_right_rail_container'] =  $controller->actionRightRail();
        \Template::setLayoutYield('[numbers: right rail container]', $options['__layout_right_rail_container'], true);
    }
}
