<?php
add_action('admin_init', function() {
  if (!get_option('clipnuke_connected')) {
    $url = admin_url('admin.php?page=clipnuke-onboarding');
    if (!isset($_GET['page']) || $_GET['page'] !== 'clipnuke-onboarding') { wp_redirect($url); exit; }
  }
});
add_action('admin_menu', function() {
  add_menu_page('ClipNuke', 'ClipNuke', 'read', 'clipnuke-onboarding', function() {
    echo '<div class="wrap"><h1>Connect to ClipNuke.org</h1>';
    echo '<p>This plugin requires registration on clipnuke.org.</p>';
    echo '<p><a class="button button-primary" href="https://clipnuke.org/register" target="_blank">Register / Sign In</a></p>';
    echo '</div>';
  });
});
