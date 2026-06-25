<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\Directives;

class Users
{
    public const DIRECTIVES = [];

    public const OPERATORS = [
        'user_is_authorized' => [
            'start' => 'user_is_authorized',
            'condition' => ['user_is_authorized'],
            'subs' => ['else'],
            'end' => 'end user_is_authorized',
            'method' => '\Numbers\Templates\Directives\Users::userIsAuthorized',
            'directive' => 'if',
        ],
        '!user_is_authorized' => [
            'start' => '!user_is_authorized',
            'condition' => ['!user_is_authorized'],
            'subs' => ['else'],
            'end' => 'end !user_is_authorized',
            'method' => '\Numbers\Templates\Directives\Users::userIsNotAuthorized',
            'directive' => 'if',
        ],
        'user_is_visitor' => [
            'start' => 'user_is_visitor',
            'condition' => ['user_is_visitor'],
            'subs' => ['else'],
            'end' => 'end user_is_visitor',
            'method' => '\Numbers\Templates\Directives\Users::userIsVisitor',
            'directive' => 'if',
        ],
        '!user_is_visitor' => [
            'start' => '!user_is_visitor',
            'condition' => ['!user_is_visitor'],
            'subs' => ['else'],
            'end' => 'end !user_is_visitor',
            'method' => '\Numbers\Templates\Directives\Users::userIsNotVisitor',
            'directive' => 'if',
        ],
        'user_id' => [
            'start' => 'user_id',
            'condition' => ['user_id'],
            'subs' => ['else'],
            'end' => 'end user_id',
            'method' => '\Numbers\Templates\Directives\Users::userId',
            'directive' => 'if',
        ],
        '!user_id' => [
            'start' => '!user_id',
            'condition' => ['!user_id'],
            'subs' => ['else'],
            'end' => 'end !user_id',
            'method' => '\Numbers\Templates\Directives\Users::userNotId',
            'directive' => 'if',
        ],
        'user_name' => [
            'start' => 'user_name',
            'condition' => ['user_name'],
            'subs' => ['else'],
            'end' => 'end user_name',
            'method' => '\Numbers\Templates\Directives\Users::userName',
            'directive' => 'if',
        ],
        '!user_name' => [
            'start' => '!user_name',
            'condition' => ['!user_name'],
            'subs' => ['else'],
            'end' => 'end !user_name',
            'method' => '\Numbers\Templates\Directives\Users::userNotName',
            'directive' => 'if',
        ],
        'user_role' => [
            'start' => 'user_role',
            'condition' => ['user_role'],
            'subs' => ['else'],
            'end' => 'end user_role',
            'method' => '\Numbers\Templates\Directives\Users::userRole',
            'directive' => 'if',
        ],
        '!user_role' => [
            'start' => '!user_role',
            'condition' => ['!user_role'],
            'subs' => ['else'],
            'end' => 'end !user_role',
            'method' => '\Numbers\Templates\Directives\Users::userNotRole',
            'directive' => 'if',
        ],
        'user_team' => [
            'start' => 'user_team',
            'condition' => ['user_team'],
            'subs' => ['else'],
            'end' => 'end user_team',
            'method' => '\Numbers\Templates\Directives\Users::userTeam',
            'directive' => 'if',
        ],
        '!user_team' => [
            'start' => '!user_team',
            'condition' => ['!user_team'],
            'subs' => ['else'],
            'end' => 'end !user_team',
            'method' => '\Numbers\Templates\Directives\Users::userNotTeam',
            'directive' => 'if',
        ],
        'user_group' => [
            'start' => 'user_group',
            'condition' => ['user_group'],
            'subs' => ['else'],
            'end' => 'end user_group',
            'method' => '\Numbers\Templates\Directives\Users::userGroup',
            'directive' => 'if',
        ],
        '!user_group' => [
            'start' => '!user_group',
            'condition' => ['!user_group'],
            'subs' => ['else'],
            'end' => 'end !user_group',
            'method' => '\Numbers\Templates\Directives\Users::userNotGroup',
            'directive' => 'if',
        ],
    ];

    /**
     * User is authorized (static)
     *
     * @return bool
     */
    public static function userIsAuthorized(): bool
    {
        return \User::authorized();
    }

    /**
     * User is not authorized (static)
     *
     * @return bool
     */
    public static function userIsNotAuthorized(): bool
    {
        return !\User::authorized();
    }

    /**
     * User is visitor (static)
     *
     * @return bool
     */
    public static function userIsVisitor(): bool
    {
        return \User::roleExists('SYSTEM_ANONYMOUS');
    }

    /**
     * User is not visitor (static)
     *
     * @return bool
     */
    public static function userIsNotVisitor(): bool
    {
        return \User::roleExists('SYSTEM_AUTHORIZED');
    }

    /**
     * User id (static)
     *
     * @param int|array $user_id
     * @return bool
     */
    public static function userId(int|array $user_id): bool
    {
        if (!is_array($user_id)) {
            $user_id = [$user_id];
        }
        return in_array(\User::id(), $user_id);
    }

    /**
     * User not id (static)
     *
     * @param int|array $user_id
     * @return bool
     */
    public static function userNotId(int|array $user_id): bool
    {
        return !self::userId($user_id);
    }

    /**
     * User name (static)
     *
     * @param string|array $user_name
     * @param string $field
     * @return bool
     */
    public static function userName(string|array $user_name, string $field = 'name'): bool
    {
        if (!is_array($user_name)) {
            $user_name = [$user_name];
        }
        return in_array(\User::get($field), $user_name);
    }

    /**
     * User not name (static)
     *
     * @param string|array $user_name
     * @param string $field
     * @return bool
     */
    public static function userNotName(string|array $user_name, string $field = 'name'): bool
    {
        return !self::userName($user_name, $field);
    }

    /**
     * User roles (static)
     *
     * @param string|int|array $role
     * @param string $type
     * @return bool
     */
    public static function userRole(string|int|array $role, string $type = \User::ROLES): bool
    {
        return \User::roleExists($role, $type);
    }

    /**
     * User not roles (static)
     *
     * @param string|int|array $role
     * @param string $type
     * @return bool
     */
    public static function userNotRole(string|int|array $role, string $type = \User::ROLES): bool
    {
        return !self::userRole($role, $type);
    }

    /**
     * User teams (static)
     *
     * @param string|int|array $team
     * @param string $type
     * @return bool
     */
    public static function userTeam(string|int|array $team, string $type = \User::TEAMS): bool
    {
        return \User::teamExists($team, $type);
    }

    /**
     * User not teams (static)
     *
     * @param string|int|array $team
     * @param string $type
     * @return bool
     */
    public static function userNotTeam(string|int|array $team, string $type = \User::TEAMS): bool
    {
        return !self::userTeam($team, $type);
    }

    /**
     * User groups (static)
     *
     * @param string|int|array $group
     * @param string $type
     * @return bool
     */
    public static function userGroup(string|int|array $group, string $type = \User::GROUPS): bool
    {
        return \User::groupExists($group, $type);
    }

    /**
     * User not groups (static)
     *
     * @param string|int|array $group
     * @param string $type
     * @return bool
     */
    public static function userNotGroup(string|int|array $group, string $type = \User::GROUPS): bool
    {
        return !self::userGroup($group, $type);
    }
}
