<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\Common\Layout;

use Numbers\Templates\Common\Class2\CommonTemplate;

class NoStylesLayoutTemplateClass extends CommonTemplate
{
    /**
     * Process
     *
     * @param array $options
     * @return array
     */
    public function process(array $options): array
    {
        return $this->processLayoutAll($options);
    }
}
