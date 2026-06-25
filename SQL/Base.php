<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\SQL;

use Numbers\Templates\HTML\Base as HTMLBase;

class Base extends HTMLBase
{
    public const INITIATOR_CLASS = self::SQL;
    public const EXTRA_VARIABLES = ['in'];
    public const EXTRA_OPERATORS = [];

    /**
     * Constructor
     */
    public function __construct()
    {
        parent::__construct();
        $this->__variables = array_merge($this->__variables, self::VARIABLES, self::EXTRA_VARIABLES);
        $this->__operators = array_merge_hard($this->__operators, self::OPERATORS, self::EXTRA_OPERATORS);
    }
}
