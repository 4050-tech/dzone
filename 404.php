<?php
/**
 * 404 - Redirect to homepage (which shows login or dashboard)
 */
if (!is_user_logged_in()) {
    wp_redirect(home_url('/')); exit;
}
$u = wp_get_current_user();
if (in_array('dit_ceo', $u->roles) || in_array('administrator', $u->roles)) {
    wp_redirect(home_url('/dit-admin/')); exit;
}
wp_redirect(home_url('/dit-employee/')); exit;
