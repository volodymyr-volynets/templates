SELECT
	*
FROM public.um_users
WHERE um_user_tenant_id = <% int|null \Tenant::id() %>
	AND um_user_id = <% int $user_id default 1%>

UNION ALL

SELECT
	*
FROM public.um_users
WHERE um_user_tenant_id = <% int|null \Tenant::id() %>
	AND um_user_id != <% int $user_id default 1 %>