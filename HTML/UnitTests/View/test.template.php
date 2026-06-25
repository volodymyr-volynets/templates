<h1>Test template</h1>

<table border="1">
    <tr>
        <th>#</th>
        <th>Name</th>
        <th>Operator</th>
        <th>Status</th>
        <th>Output</th>
    </tr>
    <tr>
        <td>1.</td>
        <td>Simple if</td>
        <td>if</td>
        <td>
            <% if ($test_01_if) %>
                OK
            <% end if %>
        </td>
        <td>&nbsp;</td>
    </tr>
    <tr>
        <td>2.</td>
        <td>Simple if-elseif</td>
        <td>if-elseif</td>
        <td>
            <% if (!$test_01_if) %>
                Fail
            <% elseif ($test_02_if_elseif) %>
                OK
            <% end if %>
        </td>
        <td>&nbsp;</td>
    </tr>
    <tr>
        <td>3.</td>
        <td>Simple if-else</td>
        <td>if-else</td>
        <td>
            <% if (!$test_03_if_else) %>
                Fail
            <% else %>
                OK
            <% end if %>
        </td>
        <td>&nbsp;</td>
    </tr>
    <tr>
        <td>4.</td>
        <td>Variables raw</td>
        <td>raw</td>
        <td>
            <% if ($test_04_name) %>
                OK
            <% end if %>
        </td>
        <td><% raw $test_04_name %></td>
    </tr>
    <tr>
        <td>5.</td>
        <td>Variables escape</td>
        <td>escape</td>
        <td>
            <% if ($test_05_name) %>
                OK
            <% end if %>
        </td>
        <td><% escape $test_05_name %></td>
    </tr>
    <tr>
        <td>6.</td>
        <td>Variables json</td>
        <td>json</td>
        <td>
            <% if ($test_06_json) %>
                OK
            <% end if %>
        </td>
        <td>var json = <% json $test_06_json %>;</td>
    </tr>
    <tr>
        <td>7.</td>
        <td>Isset</td>
        <td>isset</td>
        <td>
            <% isset ($test_07_isset) %>
                OK
            <% end isset %>
        </td>
        <td>&nbsp;</td>
    </tr>
    <tr>
        <td>8.</td>
        <td>Isset else</td>
        <td>isset-else</td>
        <td>
            <% isset ($test_08_isset_else) %>
                Fail
            <% else %>
                OK
            <% end isset %>
        </td>
        <td>&nbsp;</td>
    </tr>
    <tr>
        <td>9.</td>
        <td>Not isset</td>
        <td>!isset</td>
        <td>
            <% !isset ($test_09_not_isset) %>
                OK
            <% else %>
                Fail
            <% end !isset %>
        </td>
        <td>&nbsp;</td>
    </tr>
    <tr>
        <td>10.</td>
        <td>Not isset else</td>
        <td>!isset-else</td>
        <td>
            <% !isset ($test_10_not_isset_else) %>
                Fail
            <% else %>
                OK
            <% end !isset %>
        </td>
        <td>&nbsp;</td>
    </tr>
    <tr>
        <td>11.</td>
        <td>PHP code</td>
        <td>php</td>
        <td>
            <% php %>
                $php = "PHP code";
                $php_ok = 'OK';
            <% end php %>
            <% escape $php_ok %>
        </td>
        <td><% escape $php %></td>
    </tr>
    <tr>
        <td>12.</td>
        <td>Empty</td>
        <td>empty</td>
        <td>
            <% empty ($test_12_empty) %>
                OK
            <% end empty %>
        </td>
        <td>&nbsp;</td>
    </tr>
    <tr>
        <td>13.</td>
        <td>Empty else</td>
        <td>empty-else</td>
        <td>
            <% empty ($test_13_empty_else) %>
                Fail
            <% else %>
                OK
            <% end empty %>
        </td>
        <td>&nbsp;</td>
    </tr>
    <tr>
        <td>14.</td>
        <td>Not empty</td>
        <td>!empty</td>
        <td>
            <% !empty ($test_14_not_empty) %>
                OK
            <% else %>
                Fail
            <% end !empty %>
        </td>
        <td>&nbsp;</td>
    </tr>
    <tr>
        <td>15.</td>
        <td>Not empty else</td>
        <td>!empty-else</td>
        <td>
            <% !empty ($test_15_not_empty_else) %>
                Fail
            <% else %>
                OK
            <% end !empty %>
        </td>
        <td>&nbsp;</td>
    </tr>
    <tr>
        <td>16.</td>
        <td>Section yield full</td>
        <td>section-yield-full</td>
        <td>
            <% section ('layout-title-full') %>
                OK
                <% !empty ($skip_yield) %>
                    <br/>
                    Skip yield
                <% end !empty %>
            <% end section %>
            <% yield ('layout-title-full') %>
                $skip_yield = true;
            <% end yield %>
        </td>
        <td>
            &nbsp;
        </td>
    </tr>
    <tr>
        <td>17.</td>
        <td>Section yield short</td>
        <td>section-yield-short</td>
        <td>
            <% section ('layout-title-end') %>
                OK
            <% end section %>
            <% yield ('layout-title-end') end %>
        </td>
        <td>
            &nbsp;
        </td>
    </tr>
    <tr>
        <td>18.</td>
        <td>Unless</td>
        <td>unless</td>
        <td>
            <% unless ($test_18_unless) %>
                OK
            <% else %>
                Fail
            <% end unless %>
        </td>
        <td>&nbsp;</td>
    </tr>
    <tr>
        <td>19.</td>
        <td>Unless else</td>
        <td>unless-else</td>
        <td>
            <% unless ($test_19_unless_else) %>
                Fail
            <% else %>
                OK
            <% end unless %>
        </td>
        <td>&nbsp;</td>
    </tr>
    <tr>
        <td>20.</td>
        <td>Use</td>
        <td>use</td>
        <td>
            <% use ('Numbers\Templates\HTML\UnitTests\View\ViewTemplateUseExample', 'Example') end %>
            <% escape Example::OK %>
        </td>
        <td>&nbsp;</td>
    </tr>
    <tr>
        <td>21.</td>
        <td>Foreach</td>
        <td>foreach</td>
        <td>
            OK
        </td>
        <td>
            <% foreach ($test_21_foreach as $k => $v) %>
                <% if (!$__loop->first) %>
                    , 
                <% end if %>
                <% escape $v %>
            <% end foreach %>
        </td>
    </tr>
    <tr>
        <td>22.</td>
        <td>Compact</td>
        <td>compact</td>
        <td>
            <% compact ('layout-compact-short') %>
                OK
            <% end compact %>
            <% yield ('layout-compact-short') end %>
        </td>
        <td>
            <% compact ('layout-compact-short2') %>
                #content
                    .left <% escape $test_22_compact_welcome %>
                    .right <% escape $test_22_compact_by %>
                #test
                    %div.test1 Test 1
                    %div.test2 Test 2
            <% end compact %>
            <% yield ('layout-compact-short2') %>
                ...$options;
            <% end yield %>
        </td>
    </tr>
    <tr>
        <td>23.</td>
        <td>Namespace</td>
        <td>namespace</td>
        <td>
            <% namespace ('Template', 'Hello', '/Numbers/Templates/HTML/UnitTests/View/test.template.php') end %>
            <% !empty ($__static_generated_namespaces) %>
                OK
            <% end !empty %>
        </td>
        <td>
            <% json $__static_generated_namespaces %>
        </td>
    </tr>
    <tr>
        <td>24.</td>
        <td>Configuration</td>
        <td>include ini</td>
        <td>
            <% include ('ini', 'section_test_ini', '/Numbers/Templates/HTML/UnitTests/View/test.template.ini') end %>
            <% !empty (configs://configs.Numbers.Frontend.Template.test.text_color) %>
                OK
            <% else %>
                Fail
            <% end !empty %>
        </td>
        <td>
            Conf ini raw: <% conf|raw configs://configs.Numbers.Frontend.Template.test.text_color %>
            <br/>
            Conf ini escape: <% conf|escape configs://configs.Numbers.Frontend.Template.test.text_color %>
            <br/>
            Conf config: <% conf|raw application_ini://application.template.name %>
            <br/>
            Conf json: <% conf|json application_ini://application.template %>
        </td>
    </tr>
    <tr>
        <td>25.</td>
        <td>As Is Variable</td>
        <td>asis</td>
        <td>
            OK
        </td>
        <td>
            <% asis ini://configuration.Numbers.Frontend.Template.test.text_color %>
        </td>
    </tr>
    <tr>
        <td>26.</td>
        <td>SQL</td>
        <td>sql</td>
        <td>
            <% include ('sql', 'section_users_all', '/Numbers/Templates/HTML/UnitTests/View/test.template.sql') end %>
            <% exists ('section_users_all') %>
                OK
            <% end exists %>
        </td>
        <td>
            <pre>
                <% yield ('section_users_all') %>
                    ...$options;
                    $user_id = 1;
                <% end yield %>
            </pre>
        </td>
    </tr>
    <tr>
        <td>27.</td>
        <td>Exists</td>
        <td>exists</td>
        <td>
            <% exists ('layout-title-full') %>
                OK
            <% end exists %>
        </td>
        <td>
            &nbsp;
        </td>
    </tr>
    <tr>
        <td>28.</td>
        <td>Not exists</td>
        <td>!exists</td>
        <td>
            <% !exists ('layout-title-full-not-exists') %>
                OK
            <% end exists %>
        </td>
        <td>
            &nbsp;
        </td>
    </tr>
    <tr>
        <td>29.</td>
        <td>Render components</td>
        <td>query and then render</td>
        <td>
            <% include ('sql', 'sql_get_users_query', '/Numbers/Templates/HTML/UnitTests/View/test.template.sql') end %>
            <% include ('html', 'compoenent_render_users', '/Numbers/Templates/HTML/UnitTests/View/component.template.php') end %>
            <% php %>
                $test_29_users = \Db::queryStatic('default', template_yield('sql_get_users_query', ['user_id' => 2]), 'um_user_id')['rows'];
            <% end php %>
            <% if ($test_29_users) %>
                OK
            <% end if %>
        </td>
        <td>
            <% foreach ($test_29_users as $k => $v) %>
                <% yield ('compoenent_render_users') %>
                    ...$options;
                    extract($v);
                <% end yield %>
            <% end foreach %>
        </td>
    </tr>
    <tr>
        <td>29.</td>
        <td>Tripple loop</td>
        <td>foreach-3-times</td>
        <td>
            OK
        </td>
        <td>
            <% foreach (['a', 'b', 'c'] as $k => $v) %>
                <% foreach ([1, 2, 3] as $k2 => $v2) %>
                    <% foreach (['a', 'b', 'c'] as $k3 => $v3) %>
                        <% raw $v . '-' . $v2 . '-' . $v3 %>
                        <br/>
                    <% end foreach %>
                <% end foreach %>
            <% end foreach %>
        </td>
    </tr>
    <tr>
        <td>30.</td>
        <td>Tripple ifs</td>
        <td>if-3-times</td>
        <td>
            <% if (true) %>
                <% if (true) %>
                    <% if (true) %>
                        OK
                    <% end if %>
                <% end if %>
            <% end if %>
        </td>
        <td>
            &nbsp;
        </td>
    </tr>
    <tr>
        <td>31.</td>
        <td>Sandbox</td>
        <td>sandbox</td>
        <td>
            <% sandbox %>
                $sandbox = 'OK';
            <% end sandbox %>
            <% escape $sandbox %>
        </td>
        <td>
            &nbsp;
        </td>
    </tr>
    <tr>
        <td>32.</td>
        <td>Comments</td>
        <td>commeents</td>
        <td>
            <* this is OK *>
            OK
        </td>
        <td>
            <* OK *>
        </td>
    </tr>
    <tr>
        <td>33.</td>
        <td>Key variables</td>
        <td>key://</td>
        <td>
            <% php %>
                $temp_33 = ['key' => 'OK'];
            <% end php %>
            <% raw key://temp_33.key %>
        </td>
        <td>
            &nbsp;
        </td>
    </tr>
    <tr>
        <td>34.</td>
        <td>Loop no rows</td>
        <td>loop-no-rows</td>
        <td>
            <% foreach ([] as $k => $v) %>
                <% raw $v %>
            <% norows %>
                OK
            <% end foreach %>
        </td>
        <td>
            &nbsp;
        </td>
    </tr>
    <tr>
        <td>35.</td>
        <td>Loop with break</td>
        <td>loop-break</td>
        <td>
            <% foreach ([1, 2, 3] as $k => $v) %>
                <% raw 'OK' %>
                <% break %>
            <% end foreach %>
        </td>
        <td>
            &nbsp;
        </td>
    </tr>
    <tr>
        <td>36.</td>
        <td>Indent</td>
        <td>indent</td>
        <td>
            <% indent "\t\t\t" %>
            <% raw 'OK' %>
        </td>
        <td>
            <% indent|quote "\t\t\t" %>
            Indent with quote
        </td>
    </tr>
    <tr>
        <td>37.</td>
        <td>Directives</td>
        <td>i18n</td>
        <td>
            <% i18n|escape null, "OK", [] %>
        </td>
        <td>
            <% i18n|escape|quote null, "Quoted", [] %>
        </td>
    </tr>
    <tr>
        <td>38.</td>
        <td>Url encode</td>
        <td>urlencode</td>
        <td>
            <% urlencode|escape ("OK") %>
        </td>
        <td>
            <% urlencode|escape|quote ("https://www.numberssoft.com)" %>
        </td>
    </tr>
    <tr>
        <td>39.</td>
        <td>User is authorized</td>
        <td>user_is_authorized</td>
        <td>
            <% php %>
                $_SESSION['numbers']['flag_authorized'] = true;
            <% end php %>
            <% user_is_authorized () %>
                OK
            <% else %>
                Fail
            <% end user_is_authorized %>
        </td>
        <td>
            &nbsp;
        </td>
    </tr>
    <tr>
        <td>40.</td>
        <td>User is not authorized</td>
        <td>!user_is_authorized</td>
        <td>
            <% php %>
                unset($_SESSION['numbers']['flag_authorized']);
            <% end php %>
            <% !user_is_authorized () %>
                OK
            <% else %>
                Fail
            <% end !user_is_authorized %>
        </td>
        <td>
            &nbsp;
        </td>
    </tr>
    <tr>
        <td>41.</td>
        <td>User is visitor</td>
        <td>user_is_visitor</td>
        <td>
            <% php %>
                $_SESSION['numbers']['user']['roles'][0] = 'SYSTEM_ANONYMOUS';
            <% end php %>
            <% user_is_visitor () %>
                OK
            <% else %>
                Fail
            <% end !user_is_visitor %>
        </td>
        <td>
            &nbsp;
        </td>
    </tr>
    <tr>
        <td>42.</td>
        <td>User is not visitor</td>
        <td>!user_is_visitor</td>
        <td>
            <% php %>
                $_SESSION['numbers']['user']['roles'] = [];
            <% end php %>
            <% !user_is_visitor () %>
                Fail
            <% else %>
                OK
            <% end !user_is_visitor %>
        </td>
        <td>
            &nbsp;
        </td>
    </tr>
    <tr>
        <td>43.</td>
        <td>User id</td>
        <td>user_id</td>
        <td>
            <% php %>
                $_SESSION['numbers']['user']['id'] = 1;
            <% end php %>
            <% user_id (1) %>
                OK
            <% else %>
                Fail
            <% end user_id %>
        </td>
        <td>
            &nbsp;
        </td>
    </tr>
    <tr>
        <td>44.</td>
        <td>User not id</td>
        <td>!user_id</td>
        <td>
            <% php %>
                $_SESSION['numbers']['user']['id'] = 2;
            <% end php %>
            <% !user_id (1) %>
                OK
            <% else %>
                Fail
            <% end !user_id %>
        </td>
        <td>
            &nbsp;
        </td>
    </tr>
    <tr>
        <td>44.</td>
        <td>User name</td>
        <td>user_name</td>
        <td>
            <% php %>
                $_SESSION['numbers']['user']['name'] = 'Name 123';
            <% end php %>
            <% user_name ('Name 123', 'name') %>
                OK
            <% else %>
                Fail
            <% end user_name %>
        </td>
        <td>
            &nbsp;
        </td>
    </tr>
    <tr>
        <td>44.</td>
        <td>User not name</td>
        <td>!user_name</td>
        <td>
            <% php %>
                $_SESSION['numbers']['user']['name'] = 'Name 123';
            <% end php %>
            <% !user_name ('Name 321', 'name') %>
                OK
            <% else %>
                Fail
            <% end !user_name %>
        </td>
        <td>
            &nbsp;
        </td>
    </tr>
    <tr>
        <td>45.</td>
        <td>User role</td>
        <td>user_role</td>
        <td>
            <% php %>
                $_SESSION['numbers']['user']['roles'] = ['SA1', 'SA2', 'SA3'];
            <% end php %>
            <% user_role (['SA1'], \User::ROLES) %>
                OK
            <% else %>
                Fail
            <% end user_role %>
        </td>
        <td>
            &nbsp;
        </td>
    </tr>
    <tr>
        <td>46.</td>
        <td>User not role</td>
        <td>!user_role</td>
        <td>
            <% php %>
                $_SESSION['numbers']['user']['roles'] = ['SA1', 'SA2', 'SA3'];
            <% end php %>
            <% !user_role (['SA4'], \User::ROLES) %>
                OK
            <% else %>
                Fail
            <% end !user_role %>
        </td>
        <td>
            &nbsp;
        </td>
    </tr>
    <tr>
        <td>47.</td>
        <td>User team</td>
        <td>user_team</td>
        <td>
            <% php %>
                $_SESSION['numbers']['user']['team_codes'] = ['T1', 'T2', 'T3'];
            <% end php %>
            <% user_team (['T1'], \User::TEAMS) %>
                OK
            <% else %>
                Fail
            <% end user_team %>
        </td>
        <td>
            &nbsp;
        </td>
    </tr>
    <tr>
        <td>48.</td>
        <td>User not team</td>
        <td>!user_team</td>
        <td>
            <% php %>
                $_SESSION['numbers']['user']['team_codes'] = ['T1', 'T2', 'T3'];
            <% end php %>
            <% !user_team (['T4'], \User::TEAMS) %>
                OK
            <% else %>
                Fail
            <% end !user_team %>
        </td>
        <td>
            &nbsp;
        </td>
    </tr>
    <tr>
        <td>49.</td>
        <td>User group</td>
        <td>user_group</td>
        <td>
            <% php %>
                $_SESSION['numbers']['user']['group_codes'] = ['G1', 'G2', 'G3'];
            <% end php %>
            <% user_group (['G1'], \User::GROUPS) %>
                OK
            <% else %>
                Fail
            <% end user_group %>
        </td>
        <td>
            &nbsp;
        </td>
    </tr>
    <tr>
        <td>49.</td>
        <td>User not group</td>
        <td>!user_group</td>
        <td>
            <% php %>
                $_SESSION['numbers']['user']['group_codes'] = ['G1', 'G2', 'G3'];
            <% end php %>
            <% !user_group (['G4'], \User::GROUPS) %>
                OK
            <% else %>
                Fail
            <% end !user_group %>
        </td>
        <td>
            &nbsp;
        </td>
    </tr>
</table>
