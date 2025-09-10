<?php
add_action('admin_menu', function() {
  add_menu_page('ClipNuke Features', 'ClipNuke Features', 'read', 'clipnuke-features', function() {
    echo '<div class="wrap"><h1>ClipNuke Features</h1>';
    echo '<p>Features are managed by your plan on clipnuke.org. Some options may be locked with CTAs.</p>';
    echo '</div>';
  });
});
