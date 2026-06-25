<!doctype html>
<html <?php echo I18n::rtl(false); ?> lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <% yield ('[numbers: document title]') end %>
    <% yield ('[numbers: css links]') end %>
  </head>
  <body>
    <% yield ('[numbers: controller and view]') end %>

    <script src="/template/lib/jquery/jquery.min.js"></script>
    <script src="/template/lib/jquery/jquery-migrate.min.js"></script>

    <% yield ('[numbers: javascript links]') end %>
    <% yield ('[numbers: javascript data]') end %>
    <% yield ('[numbers: layout onhtml]') end %>
    <% yield ('[numbers: layout onload]') end %>
  </body>
</html>
