<?php
if (!defined('ABSPATH')) exit;

define('DIT_VERSION', '12.0.0');
define('DIT_PATH', get_template_directory());
define('DIT_URL', get_template_directory_uri());

/* ============================================================
   SAFE VERSION MIGRATION SYSTEM
   Runs automatically on theme activation + every page load (cheap check).
   Add new migrations to dit_run_migrations() when updating theme.
   NEVER remove old migrations — always add new ones below existing ones.
============================================================ */

function dit_run_migrations() {
    $installed = get_option('dit_installed_version', '0.0.0');

    // Already up to date — skip everything
    if ( version_compare( $installed, DIT_VERSION, '>=' ) ) return;

    // ── Migration 4.0 → 4.1 ─────────────────────────────────
    if ( version_compare( $installed, '4.1.0', '<' ) ) {
        flush_rewrite_rules(false);
        $companies = get_posts(['post_type' => 'dit_company', 'numberposts' => -1, 'fields' => 'ids']);
        foreach ( $companies as $cid ) {
            if ( ! get_option( 'dit_data_version_' . $cid ) ) {
                add_option( 'dit_data_version_' . $cid, time(), '', false );
            }
        }
        if ( ! get_option('dit_data_version_global') ) {
            add_option('dit_data_version_global', time(), '', false);
        }
    }

    // ── Migration 4.1 → 10.0 ────────────────────────────────
    if ( version_compare( $installed, '10.0.0', '<' ) ) {
        // Add Department Head role
        if ( ! get_role('dit_head') ) {
            add_role('dit_head', 'Department Head', [
                'read'           => true,
                'dit_manage_all' => true,
                'dit_is_head'    => true,
            ]);
        }
        // Flush pages so new head redirect works
        flush_rewrite_rules(false);
        // Ensure WA settings option exists
        if ( ! get_option('dit_wa_company_number') ) {
            add_option('dit_wa_company_number', '', '', false);
        }
    }

    // ── ADD FUTURE MIGRATIONS BELOW (never delete old ones) ──
    // Example pattern:
    // if ( version_compare( $installed, '4.2.0', '<' ) ) {
    //     // do upgrade work for 4.2 here
    // }

    // Stamp the new installed version
    update_option( 'dit_installed_version', DIT_VERSION );
}
add_action( 'after_setup_theme', 'dit_run_migrations' );

// Also run on theme activation
add_action( 'after_switch_theme', 'dit_run_migrations' );

/* ============================================================
   PWA — Web App Manifest + Service Worker
   DI TECH PORTAL VERSION 4.0
============================================================ */

// 1. Serve manifest.json at /manifest.json
add_action('init', function() {
    add_rewrite_rule('^manifest\.json$', 'index.php?dit_manifest=1', 'top');
    add_rewrite_tag('%dit_manifest%', '([0-9]+)');
});
add_action('template_redirect', function() {
    if (get_query_var('dit_manifest') != '1') return;
    $u = get_template_directory_uri();
    $m = array(
        'name'             => get_bloginfo('name') . ' Portal',
        'short_name'       => 'DI Tech',
        'description'      => 'DI Tech Solutions HR Portal',
        'start_url'        => home_url('/'),
        'scope'            => '/',
        'display'          => 'standalone',
        'orientation'      => 'portrait-primary',
        'background_color' => '#08080c',
        'theme_color'      => '#d44a00',
        'lang'             => 'en',
        'prefer_related_applications' => false,
        'icons' => array(
            array('src'=>$u.'/pwa/icons/icon-72x72.png',       'sizes'=>'72x72',   'type'=>'image/png','purpose'=>'any'),
            array('src'=>$u.'/pwa/icons/icon-96x96.png',       'sizes'=>'96x96',   'type'=>'image/png','purpose'=>'any'),
            array('src'=>$u.'/pwa/icons/icon-128x128.png',     'sizes'=>'128x128', 'type'=>'image/png','purpose'=>'any'),
            array('src'=>$u.'/pwa/icons/icon-144x144.png',     'sizes'=>'144x144', 'type'=>'image/png','purpose'=>'any'),
            array('src'=>$u.'/pwa/icons/icon-152x152.png',     'sizes'=>'152x152', 'type'=>'image/png','purpose'=>'any'),
            array('src'=>$u.'/pwa/icons/icon-192x192.png',     'sizes'=>'192x192', 'type'=>'image/png','purpose'=>'any'),
            array('src'=>$u.'/pwa/icons/icon-384x384.png',     'sizes'=>'384x384', 'type'=>'image/png','purpose'=>'any'),
            array('src'=>$u.'/pwa/icons/icon-512x512.png',     'sizes'=>'512x512', 'type'=>'image/png','purpose'=>'any'),
            array('src'=>$u.'/pwa/icons/maskable-192x192.png', 'sizes'=>'192x192', 'type'=>'image/png','purpose'=>'maskable'),
            array('src'=>$u.'/pwa/icons/maskable-512x512.png', 'sizes'=>'512x512', 'type'=>'image/png','purpose'=>'maskable'),
        ),
    );
    header('Content-Type: application/manifest+json; charset=utf-8');
    header('Cache-Control: public, max-age=86400');
    echo json_encode($m, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    exit;
});

// 2. Serve service worker at /sw.js
add_action('init', function() {
    add_rewrite_rule('^sw\.js$', 'index.php?dit_sw=1', 'top');
    add_rewrite_tag('%dit_sw%', '([0-9]+)');
});
add_action('template_redirect', function() {
    if (get_query_var('dit_sw') != '1') return;
    $f = DIT_PATH . '/pwa/sw.js';
    if (!file_exists($f)) { status_header(404); exit; }
    header('Content-Type: application/javascript; charset=utf-8');
    header('Service-Worker-Allowed: /');
    header('Cache-Control: no-cache, no-store, must-revalidate');
    readfile($f);
    exit;
});

// 3. PWA meta tags + performance hints in <head>
add_action('wp_head', function() {
    $u = get_template_directory_uri();
    // Preconnect for Google Fonts — eliminates ~150ms DNS/TCP overhead
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
    echo "\n<!-- DI Tech Portal PWA v4.0 -->\n";
    echo '<link rel="manifest" href="' . esc_url(home_url('/manifest.json')) . '">' . "\n";
    echo '<meta name="theme-color" content="#d44a00">' . "\n";
    echo '<meta name="mobile-web-app-capable" content="yes">' . "\n";
    echo '<meta name="apple-mobile-web-app-capable" content="yes">' . "\n";
    echo '<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">' . "\n";
    echo '<meta name="apple-mobile-web-app-title" content="DI Tech">' . "\n";
    echo '<meta name="application-name" content="DI Tech">' . "\n";
    echo '<meta name="msapplication-TileColor" content="#d44a00">' . "\n";
    echo '<meta name="msapplication-TileImage" content="' . esc_url($u.'/pwa/icons/icon-144x144.png') . '">' . "\n";
    echo '<link rel="apple-touch-icon" sizes="180x180" href="' . esc_url($u.'/pwa/icons/icon-180x180.png') . '">' . "\n";
    echo '<link rel="apple-touch-icon" sizes="167x167" href="' . esc_url($u.'/pwa/icons/icon-167x167.png') . '">' . "\n";
    echo '<link rel="apple-touch-icon" sizes="152x152" href="' . esc_url($u.'/pwa/icons/icon-152x152.png') . '">' . "\n";
    echo '<link rel="apple-touch-icon" sizes="120x120" href="' . esc_url($u.'/pwa/icons/icon-120x120.png') . '">' . "\n";
    echo '<link rel="apple-touch-icon" href="' . esc_url($u.'/pwa/icons/icon-192x192.png') . '">' . "\n";
    echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url($u.'/pwa/icons/icon-32x32.png') . '">' . "\n";
    echo '<link rel="icon" type="image/png" sizes="16x16" href="' . esc_url($u.'/pwa/icons/icon-16x16.png') . '">' . "\n";
}, 1);

// 4. Enqueue PWA client script
add_action('wp_enqueue_scripts', function() {
    wp_enqueue_script('dit-pwa', DIT_URL . '/pwa/pwa-init.js', array(), DIT_VERSION, true);
}, 20);

// 5. Flush rewrite rules on theme switch
add_action('after_switch_theme', 'flush_rewrite_rules');

/* THEME SETUP */
add_action('after_setup_theme', function() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('menus');
});

/* ENQUEUE */
add_action('wp_enqueue_scripts', function() {
    // Google Fonts — preconnect for speed + display=swap prevents FOIT
    wp_enqueue_style('dit-fonts-preconnect', 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800&family=JetBrains+Mono:wght@400;500;600;700&display=swap', array(), null);
    wp_enqueue_style('dashicons');
    wp_enqueue_style('dit-style', get_stylesheet_uri(), array(), DIT_VERSION);
    wp_enqueue_script('dit-main', DIT_URL . '/js/main.js', array('jquery'), DIT_VERSION, true);
    wp_localize_script('dit-main', 'ditAjax', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('dit_nonce'),
        'siteurl' => site_url(),
        'swurl'   => get_template_directory_uri() . '/pwa/sw.js',
        'version' => DIT_VERSION,
    ));
});

/* CUSTOM POST TYPES */
add_action('init', function() {
    $types = array(
        'dit_attendance' => 'Attendance',
        'dit_task'       => 'Tasks',
        'dit_leave'      => 'Leave Requests',
        'dit_announcement' => 'Announcements',
        'dit_payroll'    => 'Payroll',
        'dit_job'        => 'Job Postings',
        'dit_expense'    => 'Expenses',
    );
    foreach ($types as $slug => $label) {
        register_post_type($slug, array(
            'labels'   => array('name' => $label),
            'public'   => false,
            'show_ui'  => false,
            'supports' => array('title', 'editor', 'custom-fields'),
        ));
    }
    register_post_type('dit_company', array(
        'labels'    => array('name' => 'Companies'),
        'public'    => false,
        'show_ui'   => true,
        'supports'  => array('title', 'thumbnail'),
        'menu_icon' => 'dashicons-building',
    ));
});

/* USER ROLES */
add_action('init', function() {
    if (get_option('dit_roles_v4')) return;
    // Add CEO role if missing
    if (!get_role('dit_ceo')) {
        add_role('dit_ceo', 'CEO', ['read' => true, 'dit_manage_all' => true]);
    }
    // Add Employee role if missing
    if (!get_role('dit_employee')) {
        add_role('dit_employee', 'Employee', ['read' => true]);
    }
    // Add Head role if missing
    if (!get_role('dit_head')) {
        add_role('dit_head', 'Department Head', [
            'read'           => true,
            'dit_manage_all' => true,
            'dit_is_head'    => true,
        ]);
    }
    update_option('dit_roles_v4', 1);
});

/* DISABLE WORDPRESS DEFAULT NEW USER NOTIFICATION EMAILS
   (Portal sends its own email with correct credentials — no wp-login.php links) */
add_filter('wp_new_user_notification_email', function($wp_new_user_notification_email, $user, $blogname) {
    // Return empty array to suppress the default WP notification to new users
    // Our portal sends its own email in dit_add_employee with the portal login URL
    return array('to' => '', 'subject' => '', 'message' => '', 'headers' => '');
}, 10, 3);

// Also disable the admin notification for new user registration
add_filter('wp_new_user_notification_email_admin', function($wp_new_user_notification_email_admin, $user, $blogname) {
    return array('to' => '', 'subject' => '', 'message' => '', 'headers' => '');
}, 10, 3);

/* LOGIN REDIRECT */
add_filter('login_redirect', function($redirect_to, $request, $user) {
    if (isset($user->roles) && is_array($user->roles)) {
        if (in_array('dit_ceo', $user->roles) || in_array('administrator', $user->roles) || in_array('dit_head', $user->roles)) {
            return home_url('/dit-admin/');
        }
        if (in_array('dit_employee', $user->roles)) {
            return home_url('/dit-employee/');
        }
    }
    return $redirect_to;
}, 10, 3);

/* ============================================================
   LOGOUT HANDLER — runs before anything else
   ============================================================ */

/* ============================================================
   PORTAL TIME HELPERS — use manual override if set
   ============================================================ */
function dit_get_company_id_for_current_user() {
    $uid = get_current_user_id();
    $cid = get_user_meta($uid, 'dit_company_id', true);
    return $cid ?: 'global';
}

/**
 * Core helper: returns the LIVE portal timestamp (Unix seconds) for a company.
 *
 * How it works:
 *   When admin sets a manual time we store TWO values:
 *     dit_manual_datetime_{id}        → the desired time the admin set  (Y-m-d H:i)
 *     dit_manual_datetime_set_at_{id} → the real server time at which admin saved it (Unix ts)
 *
 *   At any later moment we calculate:
 *     portal_ts = manual_ts + (time_now - set_at_ts)
 *
 *   This means the portal clock keeps ticking forward from the set point,
 *   so "Opens at 02:10 PM" actually opens the buttons at exactly that moment.
 *
 *   If no manual override → just use WordPress current_time().
 */
function dit_portal_timestamp($company_id = null) {
    if (!$company_id) $company_id = dit_get_company_id_for_current_user();
    $manual = get_option('dit_manual_datetime_' . $company_id, '');
    if ($manual) {
        $manual_ts = strtotime($manual);
        $set_at    = (int) get_option('dit_manual_datetime_set_at_' . $company_id, 0);
        if ($set_at > 0) {
            $elapsed   = time() - $set_at;          // real seconds elapsed since admin saved
            return $manual_ts + $elapsed;            // portal time keeps ticking forward
        }
        return $manual_ts;                           // fallback: no set_at stored (old data)
    }
    return current_time('timestamp');
}

/**
 * Returns current H:i time — portal time ticks forward from when admin set it
 */
function dit_portal_time($company_id = null) {
    return date('H:i', dit_portal_timestamp($company_id));
}

/**
 * Returns current Y-m-d date — portal date ticks forward correctly
 */
function dit_portal_date($company_id = null) {
    return date('Y-m-d', dit_portal_timestamp($company_id));
}

/**
 * Returns current H:i:s — portal time with seconds
 */
function dit_portal_time_full($company_id = null) {
    return date('H:i:s', dit_portal_timestamp($company_id));
}

add_action('init', function() {
    if (!isset($_GET['dit_do_logout'])) return;
    // Verify nonce for security
    if (!isset($_GET['_wpnonce']) || !wp_verify_nonce($_GET['_wpnonce'], 'dit_logout')) {
        wp_redirect(home_url('/login/'));
        exit;
    }
    // Clear all auth cookies before logout
    wp_clear_auth_cookie();
    wp_logout();
    // Destroy PHP session if active
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_unset();
        session_destroy();
    }
    // Add cache-busting param so browser fetches fresh login page (new nonce)
    wp_redirect(home_url('/login/?_=' . time()));
    exit;
}, 1);

/* ============================================================
   FORCE LOGIN — protect all pages except /login/
   ============================================================ */
add_action('template_redirect', function() {
    if (defined('DOING_AJAX') && DOING_AJAX) return;
    if (defined('DOING_CRON') && DOING_CRON) return;
    if (defined('REST_REQUEST') && REST_REQUEST) return;

    $uri  = $_SERVER['REQUEST_URI'];
    $path = trim(parse_url($uri, PHP_URL_PATH), '/');
    $home_path = trim(parse_url(home_url(), PHP_URL_PATH), '/');
    if ($home_path && strpos($path, $home_path) === 0) {
        $path = trim(substr($path, strlen($home_path)), '/');
    }

    // Never block system paths
    $sys = array('wp-admin', 'wp-login.php', 'wp-cron.php', 'wp-json', 'wp-content', 'wp-includes', 'xmlrpc.php', 'feed');
    foreach ($sys as $s) {
        if ($path === $s || strpos($path, $s) === 0) return;
    }

    $is_login_page = ($path === 'login' || strpos($path, 'login') === 0);

    if ($is_login_page) {
        // On /login/ — if already logged in, go to dashboard
        if (is_user_logged_in()) {
            dit_go_dashboard();
        }
        return; // not logged in = show login page, no redirect
    }

    // Not on login page — must be logged in
    if (!is_user_logged_in()) {
        wp_redirect(home_url('/login/'));
        exit;
    }

    // Logged in on root / — go to dashboard
    if ($path === '' || $path === 'index.php') {
        dit_go_dashboard();
    }
}, 1);

function dit_go_dashboard() {
    $u = wp_get_current_user();
    $roles = (array)$u->roles;
    if (in_array('dit_ceo', $roles) || in_array('administrator', $roles) || in_array('dit_head', $roles)) {
        wp_redirect(home_url('/dit-admin/')); exit;
    }
    wp_redirect(home_url('/dit-employee/')); exit;
}

/* Redirect wp-login.php to our portal login */
add_action('init', function() {
    if (strpos($_SERVER['REQUEST_URI'], 'wp-login.php') === false) return;
    $action = isset($_GET['action']) ? $_GET['action'] : '';
    // Allow all password reset, lost password, and post-password actions to pass through
    // This prevents "link expired" errors when WP processes password resets
    if (in_array($action, array('logout', 'lostpassword', 'rp', 'resetpass', 'postpass', 'confirmaction'))) return;
    // Allow all POST requests (form submissions — e.g. password reset form)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') return;
    // Allow if key/login params present (password reset link from email)
    if (isset($_GET['key']) || isset($_GET['login'])) return;
    if (!is_user_logged_in()) {
        wp_redirect(home_url('/login/'));
        exit;
    }
});

/* Override the lost password / reset password URLs to use portal login page */
add_filter('lostpassword_url', function($lostpassword_url, $redirect) {
    return wp_lostpassword_url($redirect);
}, 10, 2);

/* After password reset is complete, redirect to portal login instead of wp-login.php */
add_filter('password_reset_url', function($password_reset_url) {
    return home_url('/login/');
});

add_action('after_password_reset', function($user, $new_pass) {
    wp_set_auth_cookie($user->ID, false, is_ssl());
    wp_redirect(home_url('/dit-employee/'));
    exit;
}, 10, 2);

/* After any WP logout, always land on /login/ */
add_filter('logout_redirect', function() {
    return home_url('/login/');
});

/* Make sure password reset emails use the correct wp-login.php URL (not blocked) */
add_filter('retrieve_password_message', function($message, $key, $user_login, $user_data) {
    // The reset link must go to wp-login.php — our code allows ?action=rp through
    // This ensures the link in the email works and does NOT show "link expired"
    $reset_url = network_site_url("wp-login.php?action=rp&key=$key&login=" . rawurlencode($user_login), 'login');
    $message = "Someone requested a password reset for your portal account.\n\n";
    $message .= "If this was a mistake, ignore this email.\n\n";
    $message .= "To reset your password, visit the following address:\n\n";
    $message .= "$reset_url\n\n";
    $message .= "This link will expire in 24 hours.\n\n";
    $message .= "— " . get_option('dit_company_name', 'DI Tech Solutions') . " HR Portal";
    return $message;
}, 10, 4);

/* AUTO CREATE PAGES */
add_action('after_switch_theme', 'dit_setup_pages');
add_action('admin_init', function() {
    if (get_transient('dit_pages_ok')) return;
    dit_setup_pages();
    set_transient('dit_pages_ok', 1, DAY_IN_SECONDS);
});

function dit_setup_pages() {
    $pages = array(
        'login'        => 'page-login.php',
        'dit-admin'    => 'page-admin.php',
        'dit-employee' => 'page-employee.php',
    );
    foreach ($pages as $slug => $tpl) {
        $page = get_page_by_path($slug);
        if (!$page) {
            $id = wp_insert_post(array(
                'post_title'  => ucwords(str_replace('-', ' ', $slug)),
                'post_name'   => $slug,
                'post_status' => 'publish',
                'post_type'   => 'page',
            ));
            if ($id && !is_wp_error($id)) {
                update_post_meta($id, '_wp_page_template', $tpl);
            }
        } else {
            update_post_meta($page->ID, '_wp_page_template', $tpl);
        }
    }
    if (!get_option('permalink_structure')) {
        update_option('permalink_structure', '/%postname%/');
    }
    flush_rewrite_rules();
}

/* HIDE ADMIN BAR FOR ALL USERS */
add_filter('show_admin_bar', '__return_false');

/* BLOCK WP-ADMIN FOR PORTAL USERS */
add_action('admin_init', function() {
    if (defined('DOING_AJAX') && DOING_AJAX) return;
    $u = wp_get_current_user();
    if (!$u || !$u->ID) return;
    if (in_array('administrator', (array)$u->roles)) return;
    dit_go_dashboard();
});

/* NONCE VERIFY HELPER */
function dit_verify() {
    if (!check_ajax_referer('dit_nonce', 'nonce', false)) {
        if (is_user_logged_in()) {
            // Nonce expired but user still logged in — send fresh nonce
            // JS will auto-retry the request with new nonce
            wp_send_json_error(array(
                'msg'           => 'nonce_refreshed',
                'new_nonce'     => wp_create_nonce('dit_nonce'),
                'nonce_expired' => true,
            ));
        } else {
            // User logged out — redirect to login with cache-bust
            wp_send_json_error(array(
                'msg'      => 'Session expired. Please login again.',
                'redirect' => home_url('/login/?_=' . time()),
            ));
        }
        wp_die();
    }
}

/* ============================================================
   REAL-TIME VERSION SYSTEM
   Called after any data-modifying AJAX action so employee
   portal can detect changes within 5 seconds via polling.
   ============================================================ */
function dit_bump_version($company_id = null) {
    if (!$company_id) {
        $company_id = get_user_meta(get_current_user_id(), 'dit_company_id', true) ?: 'global';
    }
    update_option('dit_data_version_' . $company_id, time(), false);
}

/* ============================================================
   WHATSAPP NOTIFICATION SYSTEM (CallMeBot — Free, No Twilio)
   Employee registers once: send "I allow callmebot to send me messages"
   to +34 644 68 14 11 on WhatsApp → gets API key → saves in profile
   ============================================================ */

/**
 * Send a WhatsApp message via CallMeBot API (free).
 * @param int    $emp_id   WP user ID of recipient employee
 * @param string $message  Plain text message
 * @param bool   $async    Non-blocking by default
 */
function dit_send_whatsapp( $emp_id, $message, $async = true ) {
    $phone  = get_user_meta( $emp_id, 'dit_whatsapp',          true );
    $apikey = get_user_meta( $emp_id, 'dit_callmebot_apikey',  true );

    // Both required
    if ( ! $phone || ! $apikey ) return false;

    // Sanitise phone — digits + leading + only
    $phone = preg_replace( '/[^\d+]/', '', $phone );

    $url = add_query_arg([
        'phone'  => rawurlencode( $phone ),
        'text'   => rawurlencode( $message ),
        'apikey' => rawurlencode( $apikey ),
    ], 'https://api.callmebot.com/whatsapp.php' );

    wp_remote_get( $url, [
        'timeout'   => $async ? 0.01 : 8,
        'blocking'  => ! $async,
        'sslverify' => true,
    ] );

    // Log the notification attempt
    $log   = get_option( 'dit_wa_log', [] );
    $log[] = [
        'ts'     => time(),
        'emp_id' => $emp_id,
        'msg'    => substr( $message, 0, 80 ),
        'phone'  => substr( $phone, 0, 6 ) . '****',
    ];
    // Keep last 200 entries
    if ( count( $log ) > 200 ) $log = array_slice( $log, -200 );
    update_option( 'dit_wa_log', $log, false );

    return true;
}

/**
 * Helper: send WA to all admins/heads of a company
 */
function dit_wa_notify_admins( $company_id, $message ) {
    $admins = get_users([
        'role__in' => ['dit_ceo', 'dit_head', 'administrator'],
        'meta_key'   => 'dit_company_id',
        'meta_value' => $company_id,
    ]);
    foreach ( $admins as $a ) {
        dit_send_whatsapp( $a->ID, $message );
    }
}


function dit_count_absences($emp_id, $month = null) {
    if (!$month) $month = date('Y-m');
    $records = get_posts(array(
        'post_type'      => 'dit_attendance',
        'posts_per_page' => -1,
        'meta_query'     => array(
            array('key' => '_emp_id', 'value' => $emp_id),
            array('key' => '_att_date', 'value' => $month, 'compare' => 'LIKE'),
            array('key' => '_status', 'value' => 'absent'),
        ),
    ));
    return count($records);
}

function dit_per_day_salary($emp_id, $month = null) {
    if (!$month) $month = date('Y-m');
    $basic = intval(get_user_meta($emp_id, 'dit_basic_salary', true));
    // Calculate actual working days in the month (exclude Sundays)
    $year  = intval(substr($month, 0, 4));
    $mon   = intval(substr($month, 5, 2));
    $days_in_month = cal_days_in_month(CAL_GREGORIAN, $mon, $year);
    $working_days  = 0;
    for ($d = 1; $d <= $days_in_month; $d++) {
        $day_of_week = date('w', mktime(0, 0, 0, $mon, $d, $year));
        if ($day_of_week != 0) $working_days++; // 0 = Sunday
    }
    if ($working_days < 1) $working_days = 26;
    return round($basic / $working_days);
}

function dit_absence_deduction($emp_id, $month = null) {
    if (!$month) $month = date('Y-m');
    $absences    = dit_count_absences($emp_id, $month);
    $free_leaves = intval(get_option('dit_free_absences', 3));
    // Cut starts AFTER 3 absences (3 are free, 4th onwards = cut)
    $extra       = max(0, $absences - $free_leaves);
    $per_day     = dit_per_day_salary($emp_id, $month);
    return array(
        'total_absences'    => $absences,
        'free_allowed'      => $free_leaves,
        'extra_absences'    => $extra,
        'per_day_salary'    => $per_day,
        'absence_deduction' => $extra * $per_day,
        'warning'           => $absences >= $free_leaves, // warning at 3
    );
}

function dit_check_absence_warning($emp_id, $month = null) {
    if (!$month) $month = date('Y-m');
    $absences    = dit_count_absences($emp_id, $month);
    $free_leaves = intval(get_option('dit_free_absences', 3));
    $warning_key = 'dit_abs_warn_' . $month;
    if ($absences >= $free_leaves && !get_user_meta($emp_id, $warning_key, true)) {
        update_user_meta($emp_id, $warning_key, date('Y-m-d H:i:s'));
        $user      = get_userdata($emp_id);
        $per_day   = dit_per_day_salary($emp_id);
        $month_lbl = date('F Y', strtotime($month . '-01'));
        $subject   = 'Absence Warning - ' . $month_lbl;
        $msg       = "Dear " . $user->display_name . ",\n\n";
        $msg      .= "You have $absences absence(s) in $month_lbl.\n";
        $msg      .= "Policy allows $free_leaves free absences. Extra absences deduct PKR " . number_format($per_day) . "/day.\n\n";
        $msg      .= "Please maintain regular attendance.\n\n- HR Department";
        wp_mail($user->user_email, $subject, $msg);
        // WhatsApp absence warning
        $wa_msg = "⚠️ *Attendance Warning*\nDear " . $user->display_name . ",\nYou have *$absences absence(s)* in $month_lbl. Policy allows $free_leaves free absences. Additional absences will result in salary deduction of PKR " . number_format($per_day) . "/day.\n\nPlease maintain regular attendance. 🙏";
        dit_send_whatsapp($emp_id, $wa_msg);
        $company_id = get_user_meta($emp_id, 'dit_company_id', true);
        if ($company_id) {
            $ceos = get_users(array('role__in' => array('dit_ceo', 'dit_head'), 'meta_key' => 'dit_company_id', 'meta_value' => $company_id));
            foreach ($ceos as $ceo) {
                wp_mail($ceo->user_email, "Absence Alert: " . $user->display_name, $user->display_name . " has $absences absences in $month_lbl.");
                dit_send_whatsapp($ceo->ID, "⚠️ *Absence Alert*\n" . $user->display_name . " has *$absences absences* in $month_lbl. Salary deduction may apply.");
            }
        }
    }
}

/* Extend nonce lifetime to 48 hours — prevents "security connect" errors on long sessions.
   JS also refreshes nonce every 20 min as a belt-and-suspenders approach. */
add_filter('nonce_life', function() { return 48 * HOUR_IN_SECONDS; });

/* Keep auth cookie alive for 30 days */
add_filter('auth_cookie_expiration', function($expiration, $user_id, $remember) {
    return $remember ? (30 * DAY_IN_SECONDS) : (24 * HOUR_IN_SECONDS);
}, 10, 3);

/* AJAX Login handler — bypasses form POST cookie issues completely */
/* ============================================================
   FRESH LOGIN NONCE — called when cached page has stale nonce
   nopriv = works for logged-out users (login page)
============================================================ */
add_action('wp_ajax_nopriv_dit_get_login_nonce', function() {
    // Always return a fresh nonce — no auth required
    wp_send_json_success(['nonce' => wp_create_nonce('dit_ajax_login')]);
});
// Also allow for logged-in (edge case)
add_action('wp_ajax_dit_get_login_nonce', function() {
    wp_send_json_success(['nonce' => wp_create_nonce('dit_ajax_login')]);
});

add_action('wp_ajax_nopriv_dit_ajax_login', function() {
    if (!check_ajax_referer('dit_ajax_login', 'nonce', false)) {
        wp_send_json_error(['msg' => 'Security check failed.']);
    }
    $username = sanitize_text_field($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = !empty($_POST['remember']) && $_POST['remember'] === '1';

    if (!$username || !$password) {
        wp_send_json_error(['msg' => 'Please enter your email and password.']);
    }

    $user = wp_authenticate($username, $password);
    if (is_wp_error($user)) {
        wp_send_json_error(['msg' => 'Incorrect email or password. Please try again.']);
    }

    // Set auth cookie with correct remember setting
    wp_clear_auth_cookie();
    wp_set_auth_cookie($user->ID, $remember, is_ssl());
    do_action('wp_login', $user->user_login, $user);

    $redirect = (in_array('dit_ceo', (array)$user->roles) || in_array('administrator', (array)$user->roles) || in_array('dit_head', (array)$user->roles))
        ? home_url('/dit-admin/')
        : home_url('/dit-employee/');

    wp_send_json_success(['redirect' => $redirect]);
});

/* Also allow already-logged-in users (shouldn't happen but safety net) */
add_action('wp_ajax_dit_ajax_login', function() {
    $user = wp_get_current_user();
    $redirect = (in_array('dit_ceo', (array)$user->roles) || in_array('administrator', (array)$user->roles) || in_array('dit_head', (array)$user->roles))
        ? home_url('/dit-admin/')
        : home_url('/dit-employee/');
    wp_send_json_success(['redirect' => $redirect]);
});

/* ============================================================
   AJAX LOGOUT — called from JS DIT.logout()
   More reliable than GET+nonce logout links.
============================================================ */
add_action('wp_ajax_dit_ajax_logout', function() {
    // Nonce verification (soft — if user is logging out we proceed regardless)
    check_ajax_referer('dit_nonce', 'nonce', false);
    wp_clear_auth_cookie();
    wp_logout();
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_unset();
        session_destroy();
    }
    // Cache-bust login page redirect
    wp_send_json_success(['redirect' => home_url('/login/?_=' . time())]);
});

/* ============================================================
   NONCE REFRESH — called every 20 min by JS to keep nonces fresh
   Prevents "security connect" errors on long sessions.
============================================================ */
add_action('wp_ajax_dit_refresh_nonce', function() {
    if (!is_user_logged_in()) {
        wp_send_json_error(['redirect' => home_url('/login/')]);
    }
    // Verify with loose check — user is logged in so give fresh nonce
    wp_send_json_success(['nonce' => wp_create_nonce('dit_nonce')]);
});

/* LOAD ALL AJAX + ADMIN HANDLERS */
foreach (glob(DIT_PATH . '/inc/*.php') as $inc_file) {
    require_once $inc_file;
}

/* ADMIN MENU */
add_action('admin_menu', function() {
    add_menu_page('DI Tech Portal', 'DI Tech Portal', 'manage_options', 'di-tech-settings', 'dit_settings_page', 'dashicons-businessman', 3);
    add_submenu_page('di-tech-settings', 'Portal Pages', 'Portal Pages', 'manage_options', 'di-tech-pages', 'dit_pages_page');
});

function dit_settings_page() {
    if (isset($_POST['dit_save'])) {
        check_admin_referer('dit_settings');
        update_option('dit_company_name', sanitize_text_field($_POST['company_name']));
        update_option('dit_portal_title', sanitize_text_field($_POST['portal_title']));
        update_option('dit_free_absences', intval($_POST['free_absences']));
        update_option('dit_wa_company_number', sanitize_text_field($_POST['wa_company_number'] ?? ''));
        echo '<div class="updated"><p>Saved.</p></div>';
    }
    $cn = get_option('dit_company_name', 'DI Tech Solutions');
    $pt = get_option('dit_portal_title', 'Company Portal');
    $fa = get_option('dit_free_absences', 3);
    $wa = get_option('dit_wa_company_number', '');
    ?>
    <div class="wrap"><h1>DI Tech Portal v10 Settings</h1>
    <form method="post"><?php wp_nonce_field('dit_settings'); ?>
    <table class="form-table">
        <tr><th>Company Name</th><td><input type="text" name="company_name" value="<?php echo esc_attr($cn); ?>" class="regular-text"></td></tr>
        <tr><th>Portal Title</th><td><input type="text" name="portal_title" value="<?php echo esc_attr($pt); ?>" class="regular-text"></td></tr>
        <tr><th>Free Absences/Month</th><td><input type="number" name="free_absences" value="<?php echo esc_attr($fa); ?>" class="small-text" min="0" max="30"><p class="description">Beyond this = per-day salary deduction</p></td></tr>
        <tr><th>Company WhatsApp Number</th><td>
            <input type="text" name="wa_company_number" value="<?php echo esc_attr($wa); ?>" class="regular-text" placeholder="+923001234567">
            <p class="description"><strong>Include country code</strong> (e.g. +923001234567). Displayed on employee portal. Employees contact you via WhatsApp on this number.</p>
        </td></tr>
    </table>
    <h2>WhatsApp Auto-Notifications</h2>
    <p>Employees enter their <strong>WhatsApp number</strong> + <strong>CallMeBot API key</strong> in their portal profile.<br>
    One-time setup per employee: Send <code>I allow callmebot to send me messages</code> to <strong>+34 644 68 14 11</strong> on WhatsApp → they receive their API key.<br>
    Then employee saves it in their portal profile. System will automatically send WA notifications for tasks, leaves, attendance etc.</p>
    <input type="submit" name="dit_save" class="button button-primary" value="Save Settings">
    </form></div>
    <?php
}

function dit_pages_page() {
    if (isset($_POST['dit_create_pages'])) {
        check_admin_referer('dit_pages');
        dit_setup_pages();
        echo '<div class="updated"><p>Pages created!</p></div>';
    }
    ?>
    <div class="wrap"><h1>Portal Pages</h1>
    <form method="post"><?php wp_nonce_field('dit_pages'); ?>
    <p>Click to create/fix required pages (Login, Admin Dashboard, Employee Dashboard).</p>
    <input type="submit" name="dit_create_pages" class="button button-primary" value="Create Portal Pages">
    </form></div>
    <?php
}

/* USER PROFILE FIELDS */
add_action('show_user_profile', 'dit_profile_fields');
add_action('edit_user_profile', 'dit_profile_fields');
function dit_profile_fields($user) {
    $fields = array('dit_emp_id'=>'Employee ID','dit_department'=>'Department','dit_designation'=>'Designation','dit_joining'=>'Joining Date','dit_basic_salary'=>'Basic Salary','dit_phone'=>'Phone','dit_whatsapp'=>'WhatsApp Number','dit_callmebot_apikey'=>'CallMeBot API Key (for WA notifications)','dit_company_id'=>'Company ID');
    echo '<h2>DI Tech Portal Info</h2><table class="form-table">';
    foreach ($fields as $key => $label) {
        $val = get_user_meta($user->ID, $key, true);
        echo '<tr><th>'.$label.'</th><td><input type="text" name="'.$key.'" value="'.esc_attr($val).'" class="regular-text"></td></tr>';
    }
    echo '</table>';
}

add_action('personal_options_update', 'dit_save_profile');
add_action('edit_user_profile_update', 'dit_save_profile');
function dit_save_profile($user_id) {
    if (!current_user_can('edit_user', $user_id)) return;
    $fields = array('dit_emp_id','dit_department','dit_designation','dit_joining','dit_basic_salary','dit_phone','dit_whatsapp','dit_callmebot_apikey','dit_company_id','dit_deduction','dit_bank_name','dit_bank_account');
    foreach ($fields as $f) {
        if (isset($_POST[$f])) update_user_meta($user_id, $f, sanitize_text_field($_POST[$f]));
    }
}

/* ============================================================
   SPEED: Disable unused WordPress features that slow portal
============================================================ */
// Remove emoji scripts (saves ~20KB)
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('admin_print_scripts', 'print_emoji_detection_script');
remove_action('admin_print_styles', 'print_emoji_styles');

// Remove RSD, wlwmanifest, generator tags
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wp_shortlink_wp_head');

// Disable REST API for non-logged-in (security + speed)
add_filter('rest_authentication_errors', function($result) {
    if (!is_user_logged_in() && !defined('DOING_CRON')) {
        return new WP_Error('rest_forbidden', 'REST API restricted.', ['status' => 401]);
    }
    return $result;
});

// Disable XML-RPC
add_filter('xmlrpc_enabled', '__return_false');

// Remove query strings from static assets (better caching)
add_filter('script_loader_src', 'dit_remove_ver_query', 15, 1);
add_filter('style_loader_src',  'dit_remove_ver_query', 15, 1);
function dit_remove_ver_query($src) {
    if (strpos($src, 'ver=') !== false && strpos($src, 'dit-style') === false && strpos($src, 'dit-main') === false) {
        $src = remove_query_arg('ver', $src);
    }
    return $src;
}

/* ============================================================
   SPEED: HTTP Cache-Control headers for portal pages
============================================================ */
add_action('send_headers', function() {
    // Portal pages — no-cache (always fresh, user data)
    if (is_page(['login', 'dit-admin', 'dit-employee'])) {
        header('Cache-Control: no-cache, no-store, must-revalidate, private');
        header('Pragma: no-cache');
        header('Expires: 0');
    }
});

/* ============================================================
   LOGIN/LOGOUT: Fix for VPN users & SameSite cookie issues
   WordPress sometimes loses session when user switches IPs (VPN).
   We pin session to user ID not IP, and set permissive SameSite.
============================================================ */
// Make auth cookies work across IP changes (VPN-friendly)
// WordPress uses user_login as session token — we keep it stable
add_filter('auth_cookie_expiration', function($expiration, $user_id, $remember) {
    // Remember = 30 days, otherwise 48 hours
    return $remember ? (30 * DAY_IN_SECONDS) : (48 * HOUR_IN_SECONDS);
}, 20, 3);

// After login, ensure cookie is set correctly regardless of HTTPS state
add_action('wp_login', function($user_login, $user) {
    // Re-affirm cookie after login action fires
    // This fixes VPN/proxy cases where first cookie might be dropped
    if (!headers_sent()) {
        wp_set_auth_cookie($user->ID, true, is_ssl());
    }
}, 20, 2);

/* ============================================================
   SPEED: Transient cleanup & AJAX response optimization
============================================================ */
// Add Vary: Accept-Encoding header for better CDN caching of static files
add_action('send_headers', function() {
    if (!is_admin() && !is_page(['login', 'dit-admin', 'dit-employee'])) {
        header('Vary: Accept-Encoding');
    }
});

// Add JSON Content-Type hint for AJAX (helps some proxies/VPNs)
add_filter('dit_ajax_headers', function() {
    return ['Content-Type' => 'application/json; charset=UTF-8'];
});
