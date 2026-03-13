<?php
/**
 * Front Page Template
 * domain.com = this file
 * Logged in → dashboard redirect
 * Not logged in → login form (self-contained, no include)
 */

// If logged in, go to dashboard
if (is_user_logged_in()) {
    $u = wp_get_current_user();
    if (in_array('dit_ceo', (array)$u->roles) || in_array('administrator', (array)$u->roles)) {
        wp_redirect(home_url('/dit-admin/')); exit;
    }
    wp_redirect(home_url('/dit-employee/')); exit;
}

// Handle login form submission
$login_error = '';
if (isset($_POST['dit_login_submit'])) {
    $creds = array(
        'user_login'    => sanitize_text_field($_POST['dit_user']),
        'user_password' => $_POST['dit_pass'],
        'remember'      => true,
    );
    $user = wp_signon($creds, is_ssl());
    if (is_wp_error($user)) {
        $login_error = 'Invalid username or password.';
    } else {
        wp_set_current_user($user->ID);
        if (in_array('dit_ceo', (array)$user->roles) || in_array('administrator', (array)$user->roles)) {
            wp_redirect(home_url('/dit-admin/')); exit;
        }
        wp_redirect(home_url('/dit-employee/')); exit;
    }
}

$company = get_option('dit_company_name', 'DI Tech Solutions');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — <?php echo esc_html($company); ?></title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{background:#08080c;color:#e8e8ed;font-family:'Plus Jakarta Sans',sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;padding:20px}
.login-box{background:#0d0d14;padding:40px;border-radius:20px;width:100%;max-width:420px;border:1px solid rgba(255,255,255,.05);box-shadow:0 20px 60px rgba(0,0,0,.5)}
.logo-wrap{display:flex;flex-direction:column;align-items:center;margin-bottom:32px}
.logo{width:56px;height:56px;background:linear-gradient(135deg,#d44a00,#e85a10);border-radius:14px;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:20px;color:#fff;margin-bottom:16px;box-shadow:0 4px 20px rgba(212,74,0,.3)}
h1{font-size:22px;font-weight:700;margin-bottom:4px}
.sub{font-size:13px;color:#6b6b80}
label{display:block;font-size:12px;font-weight:600;color:#9999aa;margin-bottom:6px;text-transform:uppercase;letter-spacing:.05em}
input[type=text],input[type=password]{width:100%;padding:13px 16px;background:#14141e;border:1px solid rgba(255,255,255,.06);border-radius:10px;color:#e8e8ed;font-size:14px;font-family:inherit;margin-bottom:18px;outline:none;transition:border-color .2s}
input:focus{border-color:#d44a00}
.btn{width:100%;padding:14px;background:linear-gradient(135deg,#d44a00,#c04000);color:#fff;border:none;border-radius:10px;font-size:15px;font-weight:700;cursor:pointer;font-family:inherit;transition:all .2s;margin-top:4px}
.btn:hover{background:linear-gradient(135deg,#e85a10,#d44a00);transform:translateY(-1px);box-shadow:0 4px 16px rgba(212,74,0,.3)}
.error{background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.2);border-radius:10px;padding:12px 16px;margin-bottom:18px;color:#ef4444;font-size:13px;text-align:center}
</style>
</head>
<body>
<div class="login-box">
    <div class="logo-wrap">
        <div class="logo">DI</div>
        <h1><?php echo esc_html($company); ?></h1>
        <p class="sub">Employee Portal</p>
    </div>
    <?php if ($login_error): ?>
    <div class="error"><?php echo esc_html($login_error); ?></div>
    <?php endif; ?>
    <form method="post">
        <label>Username or Email</label>
        <input type="text" name="dit_user" required autofocus placeholder="Enter your email or username">
        <label>Password</label>
        <input type="password" name="dit_pass" required placeholder="Enter your password">
        <button type="submit" name="dit_login_submit" value="1" class="btn">Sign In</button>
        <div style="text-align:center;margin-top:16px">
            <a href="<?php echo wp_lostpassword_url(home_url('/')); ?>" style="color:#d44a00;font-size:13px;text-decoration:none;font-weight:500">Forgot your password?</a>
        </div>
    </form>
</div>
</body>
</html>
<?php exit; ?>
