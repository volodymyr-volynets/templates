<% layout (['default', 'iframe', 'blank']) %>
	$skip_menu = true;
	$skip_footer = false;
	$skip_title = true;
<% end layout %>

<div class="numbers_templates_pages_error_xxx">
	<% if ($messages) %>
		<% php %>
			echo \HTML::message(['type' => 'danger', 'options' => $messages]);
		<% end php %>
	<% end if %>

	<% if ($errors && !$iframe) %>
		<% php %>
			foreach ($errors as $v) {
				$temp_errno = \Object\Error\Base::$error_codes[$v['errno']] ?? \Helper\Constant\HTTPConstants::STATUSES[$v['errno']]['name'] ?? '';
				echo '<h4>' . $temp_errno . ' (' . $v['errno'] . '): <ul><li>' . implode('</li><li>', $v['error']) . '</li></ul></h4>';
				echo '<br />';
				echo '<div>File: ' . $v['file'] . ', Line: ' . $v['line'] . '</div>';
				echo '<br />';
				if ($debug) {
					echo '<div><pre>' . $v['code'] . '</pre></div>';
					echo '<br />';
					echo '<div><pre>' . implode("\n", $v['backtrace']) . '</pre></div>';
				}
				echo '<hr />';
			}
		<% end php %>
	<% end if %>
</div>
