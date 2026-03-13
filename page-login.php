<?php
/**
 * Template Name: Portal Login
 */
// CRITICAL: No-cache headers on login page
header('Cache-Control: no-cache, no-store, must-revalidate, private');
header('Pragma: no-cache');
header('Expires: 0');
header('Vary: Cookie');

if (is_user_logged_in()) {
    $user = wp_get_current_user();
    if (in_array('dit_ceo', $user->roles) || in_array('administrator', $user->roles)) {
        wp_redirect(home_url('/dit-admin/')); exit;
    } else {
        wp_redirect(home_url('/dit-employee/')); exit;
    }
}
$company_name = get_option('dit_company_name', 'DI Tech Solutions');
$initials = strtoupper(substr($company_name, 0, 2));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — <?php echo esc_html($company_name); ?></title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>?v=2">
<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta http-equiv="Expires" content="0">
<style>
/* ====== TOP PROGRESS BAR ====== */
#loginProgressBar {
    position: fixed;
    top: 0; left: 0;
    width: 0%;
    height: 3px;
    z-index: 9999;
    background: linear-gradient(90deg, var(--accent, #d44a00), #f97316, #fbbf24, #f97316, var(--accent, #d44a00));
    background-size: 200% 100%;
    border-radius: 0 2px 2px 0;
    transition: width 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 0 10px rgba(212,74,0,0.6), 0 0 20px rgba(212,74,0,0.3);
}
#loginProgressBar.running {
    animation: progressShimmer 1.2s linear infinite;
}
@keyframes progressShimmer {
    0%   { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}

/* ====== REDIRECT OVERLAY ====== */
#loginRedirectOverlay {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9998;
    background: var(--bg-base);
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 20px;
    opacity: 0;
    transition: opacity 0.3s ease;
}
#loginRedirectOverlay.visible { display:flex; opacity:1; }
.redirect-logo {
    width: 64px; height: 64px;
    background: linear-gradient(135deg, var(--accent), #e85a10);
    border-radius: 18px;
    display: flex; align-items: center; justify-content: center;
    font-family: 'JetBrains Mono', monospace;
    font-size: 24px; font-weight: 700; color: #fff;
    box-shadow: 0 8px 32px rgba(212,74,0,0.4);
    animation: redirectPulse 1.4s ease-in-out infinite;
}
@keyframes redirectPulse {
    0%,100% { transform:scale(1); box-shadow:0 8px 32px rgba(212,74,0,0.4); }
    50%      { transform:scale(1.07); box-shadow:0 12px 40px rgba(212,74,0,0.6); }
}
.redirect-text { font-size:14px; font-weight:600; color:var(--text-2); letter-spacing:0.02em; }
.redirect-dots span {
    display:inline-block; width:6px; height:6px; border-radius:50%;
    background:var(--accent); margin:0 3px;
    animation:redirectDot 1.2s ease-in-out infinite; opacity:0.3;
}
.redirect-dots span:nth-child(2) { animation-delay:0.2s; }
.redirect-dots span:nth-child(3) { animation-delay:0.4s; }
@keyframes redirectDot {
    0%,100% { opacity:0.3; transform:translateY(0); }
    50%      { opacity:1;   transform:translateY(-4px); }
}

/* ====== ANIMATIONS ====== */
@keyframes btn-spin    { to { transform:rotate(360deg); } }
@keyframes loginFadeUp {
    from { opacity:0; transform:translateY(28px) scale(0.98); }
    to   { opacity:1; transform:translateY(0) scale(1); }
}
@keyframes orbFloat1 {
    0%,100% { transform:translate(0,0) scale(1); }
    50%      { transform:translate(30px,-20px) scale(1.08); }
}
@keyframes orbFloat2 {
    0%,100% { transform:translate(0,0) scale(1); }
    50%      { transform:translate(-20px,30px) scale(1.05); }
}
@keyframes orbFloat3 {
    0%,100% { transform:translate(-50%,0) scale(1); }
    50%      { transform:translate(-50%,-20px) scale(1.06); }
}
.l-orb1 { animation:orbFloat1 8s ease-in-out infinite; }
.l-orb2 { animation:orbFloat2 10s ease-in-out infinite; }
.l-orb3 {
    position:absolute; width:220px; height:220px;
    border-radius:50%; filter:blur(80px); pointer-events:none;
    background:rgba(251,191,36,0.04);
    bottom:18%; left:50%;
    transform:translateX(-50%);
    animation:orbFloat3 13s ease-in-out infinite;
}

/* Login box */
.login-box {
    animation: loginFadeUp 0.6s cubic-bezier(0.34,1.56,0.64,1) both;
    transition: box-shadow 0.4s ease;
}
.login-box:hover {
    box-shadow: 0 28px 90px rgba(0,0,0,.65), 0 0 0 1px rgba(212,74,0,0.1) !important;
}

/* Logo glow */
.ll-mark {
    position:relative;
}
.ll-mark::after {
    content:''; position:absolute; inset:-5px;
    border-radius:17px;
    background:linear-gradient(135deg,var(--accent),#e85a10);
    opacity:0.15; filter:blur(10px); z-index:-1;
}

/* Badge */
.login-badge {
    display:inline-flex; align-items:center; gap:7px;
    background:rgba(212,74,0,0.1);
    border:1px solid rgba(212,74,0,0.2);
    border-radius:20px; padding:4px 11px;
    font-size:11px; font-weight:600; color:var(--accent);
    margin-bottom:12px; letter-spacing:0.03em;
}
.login-badge .bdot {
    width:6px; height:6px; border-radius:50%;
    background:var(--accent); box-shadow:0 0 6px var(--accent);
    animation:badgePing 1.8s ease-in-out infinite;
}
@keyframes badgePing {
    0%,100% { opacity:1; transform:scale(1); }
    50%      { opacity:0.5; transform:scale(1.5); }
}

/* Input labels */
.inp-label {
    display:block; font-size:11.5px; font-weight:600;
    color:var(--text-2); margin-bottom:5px; letter-spacing:0.02em;
}

/* Focus glow on inputs */
.inp-wrap .form-control:focus {
    border-color: var(--accent) !important;
    box-shadow: 0 0 0 3px rgba(212,74,0,0.12) !important;
}

/* Button icon */
#loginBtnIcon { flex-shrink:0; }

/* Footer note */
.login-footer-note {
    text-align:center; font-size:11px; color:var(--text-3);
    margin-top:20px; opacity:0.65;
}
</style>
<script>
(function(){
  const t = localStorage.getItem('dit_theme') || 'dark';
  document.documentElement.setAttribute('data-theme', t);
})();
</script>
</head>
<body>

<!-- TOP PROGRESS BAR -->
<div id="loginProgressBar"></div>

<!-- REDIRECT OVERLAY -->
<div id="loginRedirectOverlay">
    <div class="redirect-logo"><?php echo esc_html($initials); ?></div>
    <div class="redirect-text">Redirecting to dashboard...</div>
    <div class="redirect-dots"><span></span><span></span><span></span></div>
</div>

<!-- Theme Toggle -->
<button id="themeToggle" onclick="ditToggleTheme()" title="Toggle Dark/Light Mode" style="position:fixed;top:16px;right:16px;z-index:999;background:var(--bg-card);border:1px solid var(--border);border-radius:50%;width:38px;height:38px;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all 0.2s;color:var(--text-2)">
    <svg id="themeIconSun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;display:none"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
    <svg id="themeIconMoon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
</button>

<div class="login-wrap">
    <div class="l-orb l-orb1"></div>
    <div class="l-orb l-orb2"></div>
    <div class="l-orb3"></div>

    <div class="login-box">

        <!-- Logo -->
        <div class="login-logo">
            <div class="ll-mark"><?php echo esc_html($initials); ?></div>
            <div class="ll-text">
                <h2><?php echo esc_html($company_name); ?></h2>
                <p>DI TECH PORTAL</p>
            </div>
        </div>

        <!-- Badge -->
        <div class="login-badge">
            <span class="bdot"></span>
            Secure Employee Portal
        </div>

        <h2 class="login-heading">Welcome back 👋</h2>
        <p class="login-sub">Sign in to access your portal dashboard</p>

        <!-- Error -->
        <div id="loginError" style="display:none;background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);color:#ef4444;padding:10px 14px;border-radius:8px;font-size:13px;margin-bottom:14px;align-items:center;gap:8px">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:15px;height:15px;flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <span id="loginErrorText">Incorrect email or password.</span>
        </div>

        <div id="loginForm">
            <!-- Email -->
            <div style="margin-bottom:14px">
                <label class="inp-label" for="loginUser">Email Address</label>
                <div class="inp-wrap" style="margin-bottom:0">
                    <svg class="inp-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    <input type="text" id="loginUser" class="form-control" placeholder="you@company.com" required autocomplete="username" onkeydown="if(event.key==='Enter')doLogin()">
                </div>
            </div>

            <!-- Password -->
            <div style="margin-bottom:14px">
                <label class="inp-label" for="loginPassword">Password</label>
                <div class="inp-wrap" style="margin-bottom:0">
                    <svg class="inp-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    <input type="password" id="loginPassword" class="form-control" placeholder="Enter your password" required autocomplete="current-password" style="padding-right:42px" onkeydown="if(event.key==='Enter')doLogin()">
                    <button type="button" id="eyeToggle" onclick="togglePassword()" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;padding:0;cursor:pointer;color:var(--text-3);display:flex;align-items:center;transition:color 0.2s">
                        <svg id="eyeIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>

            <!-- Remember + Forgot -->
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
                <label style="display:flex;align-items:center;gap:7px;font-size:12px;color:var(--text-2);cursor:pointer">
                    <input type="checkbox" id="loginRemember" style="accent-color:var(--accent)" checked> Remember me
                </label>
                <a href="<?php echo site_url('wp-login.php?action=lostpassword'); ?>" style="font-size:12px;color:var(--accent);text-decoration:none;font-weight:500">Forgot password?</a>
            </div>

            <!-- Sign In Button -->
            <button type="button" class="btn-login" id="loginBtn" onclick="doLogin()" style="display:flex;align-items:center;justify-content:center;gap:8px">
                <svg id="loginBtnIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:15px;height:15px;flex-shrink:0"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                <span id="loginBtnText">Sign In</span>
                <span id="loginSpinner" style="display:none;width:15px;height:15px;border:2px solid rgba(255,255,255,0.35);border-top-color:#fff;border-radius:50%;animation:btn-spin 0.6s linear infinite;flex-shrink:0"></span>
            </button>
        </div>

        <p class="login-footer-note">Secured by DI Tech Portal &nbsp;·&nbsp; <?php echo esc_html($company_name); ?></p>
    </div>
</div>

<script>
function togglePassword() {
    const inp = document.getElementById('loginPassword');
    const eye = document.getElementById('eyeIcon');
    const btn = document.getElementById('eyeToggle');
    if (inp.type === 'password') {
        inp.type = 'text'; btn.style.color = 'var(--accent)';
        eye.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
    } else {
        inp.type = 'password'; btn.style.color = 'var(--text-3)';
        eye.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
    }
}

function ditToggleTheme() {
    const html = document.documentElement;
    const next = (html.getAttribute('data-theme') || 'dark') === 'dark' ? 'light' : 'dark';
    html.setAttribute('data-theme', next);
    localStorage.setItem('dit_theme', next);
    updateThemeIcons(next);
}
function updateThemeIcons(theme) {
    const sun  = document.getElementById('themeIconSun');
    const moon = document.getElementById('themeIconMoon');
    if (!sun || !moon) return;
    if (theme === 'dark') { sun.style.display='none'; moon.style.display='block'; }
    else                  { sun.style.display='block'; moon.style.display='none'; }
}
updateThemeIcons(document.documentElement.getAttribute('data-theme') || 'dark');

/* ===== PROGRESS BAR ===== */
var _pTimer = null;
function progressStart() {
    var bar = document.getElementById('loginProgressBar');
    if (!bar) return;
    bar.style.transition = 'none';
    bar.style.width = '0%';
    bar.style.background = 'linear-gradient(90deg,var(--accent,#d44a00),#f97316,#fbbf24,#f97316,var(--accent,#d44a00))';
    bar.style.backgroundSize = '200% 100%';
    bar.style.boxShadow = '0 0 10px rgba(212,74,0,0.6),0 0 20px rgba(212,74,0,0.3)';
    bar.style.opacity = '1';
    bar.classList.add('running');
    requestAnimationFrame(function() {
        bar.style.transition = 'width 0.3s cubic-bezier(0.4,0,0.2,1)';
        bar.style.width = '15%';
        _pTimer = setTimeout(function() {
            bar.style.transition = 'width 2.8s cubic-bezier(0.05,0,0.2,1)';
            bar.style.width = '80%';
        }, 320);
    });
}
function progressDone(ok) {
    var bar = document.getElementById('loginProgressBar');
    if (!bar) return;
    if (_pTimer) clearTimeout(_pTimer);
    bar.classList.remove('running');
    if (!ok) {
        bar.style.background = 'linear-gradient(90deg,#ef4444,#f87171)';
        bar.style.boxShadow  = '0 0 10px rgba(239,68,68,0.6)';
    }
    bar.style.transition = 'width 0.22s ease';
    bar.style.width = '100%';
    setTimeout(function() {
        bar.style.transition = 'opacity 0.35s ease';
        bar.style.opacity = '0';
        setTimeout(function() {
            bar.style.width = '0%';
            bar.style.opacity = '1';
            bar.style.transition = '';
            bar.style.background = '';
        }, 380);
    }, ok ? 180 : 700);
}

/* ===== LOGIN ===== */
(function() {
    fetchFreshNonce(function(n) { if (n) window._loginNonce = n; });
})();

function doLogin() {
    var user    = document.getElementById('loginUser').value.trim();
    var pass    = document.getElementById('loginPassword').value;
    var rem     = document.getElementById('loginRemember').checked;
    var errBox  = document.getElementById('loginError');
    var errTxt  = document.getElementById('loginErrorText');
    var btn     = document.getElementById('loginBtn');
    var btnTxt  = document.getElementById('loginBtnText');
    var spinner = document.getElementById('loginSpinner');
    var btnIcon = document.getElementById('loginBtnIcon');

    if (!user || !pass) {
        errTxt.textContent = 'Please enter your email and password.';
        errBox.style.display = 'flex'; return;
    }
    errBox.style.display = 'none';
    btnTxt.textContent = 'Signing in...';
    spinner.style.display = 'inline-block';
    if (btnIcon) btnIcon.style.display = 'none';
    btn.disabled = true; btn.style.opacity = '0.85';
    progressStart();

    var data = new FormData();
    data.append('action',   'dit_ajax_login');
    data.append('username', user);
    data.append('password', pass);
    data.append('remember', rem ? '1' : '0');
    data.append('nonce', window._loginNonce || '<?php echo wp_create_nonce("dit_ajax_login"); ?>');
    doLoginReq(data, errBox, errTxt, btn, btnTxt, spinner, btnIcon, false);
}

function doLoginReq(data, errBox, errTxt, btn, btnTxt, spinner, btnIcon, isRetry) {
    fetch('<?php echo admin_url("admin-ajax.php"); ?>', {method:'POST',body:data,credentials:'include'})
    .then(function(r) { return r.json(); })
    .then(function(res) {
        if (res.success) {
            window._loginNonce = null;
            progressDone(true);
            setTimeout(function() {
                var ov = document.getElementById('loginRedirectOverlay');
                if (ov) { ov.style.display='flex'; requestAnimationFrame(function(){ ov.classList.add('visible'); }); }
                setTimeout(function() { window.location.href = res.data.redirect; }, 550);
            }, 120);
        } else if (!isRetry && res.data && res.data.msg && res.data.msg.toLowerCase().indexOf('security') !== -1) {
            fetchFreshNonce(function(n) {
                if (n) { window._loginNonce = n; data.set('nonce', n); doLoginReq(data, errBox, errTxt, btn, btnTxt, spinner, btnIcon, true); }
                else   { progressDone(false); showErr(errBox, errTxt, btn, btnTxt, spinner, btnIcon, 'Session error. Please refresh the page.'); }
            });
        } else {
            progressDone(false);
            showErr(errBox, errTxt, btn, btnTxt, spinner, btnIcon, res.data && res.data.msg ? res.data.msg : 'Login failed. Please try again.');
        }
    })
    .catch(function() { progressDone(false); showErr(errBox, errTxt, btn, btnTxt, spinner, btnIcon, 'Connection error. Please try again.'); });
}

function fetchFreshNonce(cb) {
    fetch('<?php echo admin_url("admin-ajax.php"); ?>?action=dit_get_login_nonce&t='+Date.now(), {
        method:'GET', credentials:'include',
        headers:{'Cache-Control':'no-cache','Pragma':'no-cache'}
    }).then(function(r){return r.json();}).then(function(r){cb(r&&r.success?r.data.nonce:null);}).catch(function(){cb(null);});
}

function showErr(errBox, errTxt, btn, btnTxt, spinner, btnIcon, msg) {
    errTxt.textContent = msg;
    errBox.style.display = 'flex';
    btnTxt.textContent = 'Sign In';
    spinner.style.display = 'none';
    if (btnIcon) btnIcon.style.display = 'inline-block';
    btn.disabled = false; btn.style.opacity = '1';
    // Shake the card
    var box = document.querySelector('.login-box');
    if (box) {
        var moves = [7,-6,5,-4,3,-2,1,0]; var i = 0;
        var t = setInterval(function() {
            box.style.transform = 'translateX('+(moves[i]||0)+'px)';
            i++; if (i >= moves.length) { clearInterval(t); box.style.transform = ''; }
        }, 55);
    }
}
</script>
</body>
</html>
