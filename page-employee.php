<?php
/**
 * Template Name: Employee Portal
 */
// No-cache: always serve fresh HTML so nonce + data are never stale
header('Cache-Control: no-cache, no-store, must-revalidate, private');
header('Pragma: no-cache');
header('Expires: 0');
header('Vary: Cookie');

if (!is_user_logged_in()) { wp_redirect(home_url('/login/')); exit; }
$user = wp_get_current_user();
if (in_array('dit_ceo', $user->roles) || in_array('administrator', $user->roles)) {
    wp_redirect(home_url('/dit-admin/')); exit;
}
// Head also goes to admin panel — but if they land here somehow, allow
$is_head         = in_array('dit_head', (array)$user->roles);
$is_owner        = ($user->user_email === 'gzone6335@gmail.com');
// Heads and Owner do NOT show check-in/out buttons
$show_punch      = !$is_head && !$is_owner;

$initials = strtoupper(substr($user->display_name, 0, 1) . (strpos($user->display_name, ' ') !== false ? substr($user->display_name, strpos($user->display_name, ' ') + 1, 1) : ''));
$dept     = get_user_meta($user->ID, 'dit_department', true);
$desig    = get_user_meta($user->ID, 'dit_designation', true);
$emp_id   = get_user_meta($user->ID, 'dit_emp_id', true);
$company_name = get_option('dit_company_name', 'DI Tech Solutions');
$wa_company   = get_option('dit_wa_company_number', '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Portal — <?php echo esc_html($company_name); ?> | DI TECH PORTAL v10</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>?v=10.1">
<?php wp_head(); ?>
<script>(function(){const t=localStorage.getItem('dit_theme')||'dark';document.documentElement.setAttribute('data-theme',t);})();</script>
<style>
#wpadminbar{display:none!important}
html{margin-top:0!important}
* + html{margin-top:0!important}
body{margin-top:0!important;padding-top:0!important}

/* Extra inline-style grid mobile overrides */
@media(max-width:768px){
  #emp-page-timezone > div { grid-template-columns: 1fr !important; }
  /* Absence warning 3-col grid */
  #absenceWarningBanner [style*="grid-template-columns:1fr 1fr 1fr"]{
    grid-template-columns:1fr !important;
    gap:6px !important;
  }
  /* Salary page net amount font */
  [style*="font-size:36px"]{font-size:24px !important}
  /* Dashboard emp-dash-grid inline override */
  div[style*="grid-template-columns:1fr 1fr"]{
    grid-template-columns:1fr !important;
  }
  /* Make sure no element exceeds viewport */
  .dit-content *{max-width:100% !important;box-sizing:border-box !important}
  .table-wrap *{max-width:none !important}
}
@media(max-width:480px){
  [style*="font-size:36px"]{font-size:20px !important}
  [style*="font-size:18px"]:not(.stat-info *){font-size:15px !important}
}
</style>
</head>
<body>
<div class="dit-layout">

<!-- SIDEBAR -->
<aside class="dit-sidebar">
    <div class="sb-brand">
        <div class="sb-logo"><?php echo esc_html(strtoupper(substr($company_name,0,2))); ?></div>
        <div class="sb-brand-text">
            <h3><?php echo esc_html($company_name); ?></h3>
            <span>Employee Portal v10</span>
        </div>
    </div>
    <nav class="sb-nav">
        <div class="sb-section">
            <div class="sb-section-label">My Portal</div>
            <button class="nav-item active" data-page="dashboard">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                Dashboard
            </button>

            <button class="nav-item" data-page="tasks">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                My Tasks
            </button>
            <button class="nav-item" data-page="leave">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg>
                Leave
            </button>
            <button class="nav-item" data-page="salary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                My Salary
            </button>
            <button class="nav-item" data-page="attendance">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/><polyline points="9 16 11 18 15 14"/></svg>
                My Attendance
            </button>
            <button class="nav-item" data-page="timezone">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                Timezone
            </button>
            <button class="nav-item" data-page="profile">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                Profile
            </button>
        </div>
    </nav>
    <div class="sb-user">
        <div class="u-avatar"><?php echo esc_html($initials ?: 'E'); ?></div>
        <div class="u-info">
            <strong><?php echo esc_html($user->display_name); ?></strong>
            <span><?php echo esc_html($desig ?: 'Employee'); ?></span>
        </div>
        <a href="#" onclick="if(typeof DIT!=='undefined'&&DIT.logout){DIT.logout();}else{window.location.href='<?php echo esc_url(wp_nonce_url(home_url('/?dit_do_logout=1'), 'dit_logout')); ?>';}return false;" class="logout-btn" title="Sign Out">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        </a>
    </div>
</aside>

<!-- MAIN -->
<div class="dit-main">
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
    <header class="dit-topbar">
        <div style="display:flex;align-items:center;gap:12px">
            <button class="menu-toggle" onclick="toggleSidebar()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:24px;height:24px"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
            <h2 class="topbar-title" id="empPageTitle">Dashboard</h2>
        </div>
        <div class="topbar-right">
            <div id="empPortalClockWrap" style="display:none;align-items:center;gap:5px;font-size:11px;font-family:'JetBrains Mono',monospace;background:rgba(212,74,0,0.12);border:1px solid rgba(212,74,0,0.25);border-radius:6px;padding:4px 10px;color:var(--accent)" title="Portal is using a custom time set by admin">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:11px;height:11px"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <span id="empPortalClockText">--:--</span>
            </div>
            <button class="dit-theme-btn" id="empThemeToggle" onclick="ditToggleTheme()" title="Toggle Dark/Light Mode" style="position:relative;width:52px;height:28px;border-radius:99px;border:1.5px solid var(--border-l);background:var(--bg-input);cursor:pointer;padding:0;transition:all .2s;flex-shrink:0">
                <span id="themeTrack" style="position:absolute;inset:0;border-radius:99px;transition:background .3s"></span>
                <span id="themeThumb" style="position:absolute;top:3px;left:3px;width:20px;height:20px;border-radius:50%;background:#fff;box-shadow:0 1px 4px rgba(0,0,0,0.3);transition:transform .3s,background .3s;display:flex;align-items:center;justify-content:center;font-size:11px">🌙</span>
            </button>
            <div class="notif-wrap">
                <button class="notif-btn" id="empNotifBtn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    <span class="notif-dot" id="empNotifDot"></span>
                </button>
                <div class="notif-dropdown" id="empNotifDropdown">
                    <div class="notif-head">Notifications</div>
                    <div id="empNotifList"><div class="notif-item" style="color:var(--text-3)">No notifications.</div></div>
                </div>
            </div>
        </div>
    </header>

    <main class="dit-content">

        <!-- DASHBOARD -->
        <div class="dit-page active" id="emp-page-dashboard">

            <!-- Stats Row -->
            <div class="stats-row" style="margin-bottom:16px">
                <div class="stat-card">
                    <div class="stat-icon red"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg></div>
                    <div class="stat-info"><h3 id="e-absences">—</h3><p>Absences</p></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green" style="background:rgba(34,197,94,0.12)"><svg viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></div>
                    <div class="stat-info"><h3 id="e-present" style="color:#22c55e">—</h3><p>Present Days</p></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></div>
                    <div class="stat-info"><h3 id="e-tasks">—</h3><p>Active Tasks</p></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
                    <div class="stat-info"><h3 id="e-salary-stat">—</h3><p>Net Salary</p></div>
                </div>
            </div>

            <!-- ===== MONTHLY ATTENDANCE CHART ===== -->
            <div class="card" id="attBarCard" style="margin-bottom:16px;overflow:hidden">
                <div class="card-header">
                    <span class="card-title">
                        <svg viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2" style="width:15px;height:15px"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        Attendance Overview
                    </span>
                    <span id="attBarMonthLabel" style="font-size:11px;color:var(--text-3);font-family:'JetBrains Mono',monospace"></span>
                </div>
                <div class="card-body" style="padding:16px 18px 18px">

                    <!-- Vertical Bar Chart -->
                    <div id="attChartWrap" style="display:flex;align-items:flex-end;justify-content:space-between;gap:8px;height:160px;margin-bottom:8px;padding:0 4px">
                        <!-- bars rendered by JS -->
                    </div>

                    <!-- X-axis month labels -->
                    <div id="attChartLabels" style="display:flex;justify-content:space-between;padding:0 4px;margin-bottom:14px">
                        <!-- labels rendered by JS -->
                    </div>

                    <!-- Divider -->
                    <div style="height:1px;background:var(--border);margin-bottom:14px"></div>

                    <!-- Current month stats row -->
                    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px">
                        <div style="display:flex;gap:16px">
                            <div style="text-align:center">
                                <div id="attBarPresentNum" style="font-family:'JetBrains Mono',monospace;font-size:20px;font-weight:800;color:#22c55e">—</div>
                                <div style="font-size:10px;color:var(--text-3);text-transform:uppercase;letter-spacing:.06em;margin-top:1px">Present</div>
                            </div>
                            <div style="width:1px;background:var(--border);align-self:stretch"></div>
                            <div style="text-align:center">
                                <div id="attBarAbsentNum" style="font-family:'JetBrains Mono',monospace;font-size:20px;font-weight:800;color:var(--red)">—</div>
                                <div style="font-size:10px;color:var(--text-3);text-transform:uppercase;letter-spacing:.06em;margin-top:1px">Absent</div>
                            </div>
                            <div style="width:1px;background:var(--border);align-self:stretch"></div>
                            <div style="text-align:center">
                                <div id="attBarTotalNum" style="font-family:'JetBrains Mono',monospace;font-size:20px;font-weight:800;color:var(--text-2)">—</div>
                                <div style="font-size:10px;color:var(--text-3);text-transform:uppercase;letter-spacing:.06em;margin-top:1px">Working Days</div>
                            </div>
                        </div>
                        <div id="attBarStatusBadge" style="padding:5px 14px;border-radius:20px;font-size:12px;font-weight:700;background:var(--bg-input);color:var(--text-3)">—</div>
                    </div>
                </div>
            </div>
            <!-- ===== END ATTENDANCE CHART ===== -->
            <!-- ===== CHECK-IN / CHECK-OUT CARD ===== -->
            <div class="card" style="margin-bottom:16px;overflow:hidden">

                <!-- Row 1: Status dot + title + live clock -->
                <div style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid var(--border);gap:12px;flex-wrap:wrap">
                    <div style="display:flex;align-items:center;gap:12px">
                        <div id="empAttDot" style="width:13px;height:13px;border-radius:50%;background:#6b7280;flex-shrink:0;transition:background .4s;box-shadow:0 0 0 4px rgba(107,114,128,0.15)"></div>
                        <div>
                            <div id="empAttStatusText" style="font-size:14px;font-weight:800;color:var(--text-1)">Loading...</div>
                            <div id="empAttTimeLine" style="font-size:11px;color:var(--text-3);font-family:'JetBrains Mono',monospace;margin-top:2px"></div>
                        </div>
                    </div>
                    <div style="text-align:right">
                        <div id="empDashLiveTime" style="font-family:'JetBrains Mono',monospace;font-size:30px;font-weight:800;color:var(--text-1);letter-spacing:.03em;line-height:1">--:--</div>
                        <div id="empDashLiveDay" style="font-size:10px;color:var(--text-3);margin-top:3px;text-transform:uppercase;letter-spacing:.1em"></div>
                    </div>
                </div>

                <!-- Row 2: Check-in / Check-out times -->
                <div style="display:grid;grid-template-columns:1fr 1fr;border-bottom:1px solid var(--border)">
                    <div style="padding:14px 20px;border-right:1px solid var(--border)">
                        <div style="font-size:10px;text-transform:uppercase;letter-spacing:.1em;color:var(--text-3);margin-bottom:6px">Check In</div>
                        <div id="empCiTime" style="font-family:'JetBrains Mono',monospace;font-size:24px;font-weight:800;color:#22c55e;line-height:1">—</div>
                    </div>
                    <div style="padding:14px 20px">
                        <div style="font-size:10px;text-transform:uppercase;letter-spacing:.1em;color:var(--text-3);margin-bottom:6px">Check Out</div>
                        <div id="empCoTime" style="font-family:'JetBrains Mono',monospace;font-size:24px;font-weight:800;color:var(--accent);line-height:1">—</div>
                    </div>
                </div>

                <!-- Row 3: Buttons -->
                <div style="padding:16px 20px">
                    <?php if ($show_punch): ?>
                    <div id="empAttWindowClosed" style="display:none;padding:9px 14px;background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.25);border-radius:8px;font-size:12px;color:#f59e0b;margin-bottom:14px;text-align:center;font-weight:600"></div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                        <button id="empBtnCheckIn" onclick="empDoCheckIn()" disabled
                            style="display:flex;align-items:center;justify-content:center;gap:8px;padding:14px 20px;border-radius:10px;border:2px solid rgba(34,197,94,0.35);background:rgba(34,197,94,0.08);color:#22c55e;font-size:15px;font-weight:800;cursor:pointer;font-family:inherit;transition:all .2s">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:18px;height:18px;flex-shrink:0"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                            Check In
                        </button>
                        <button id="empBtnCheckOut" onclick="empDoCheckOut()" disabled
                            style="display:flex;align-items:center;justify-content:center;gap:8px;padding:14px 20px;border-radius:10px;border:2px solid rgba(212,74,0,0.3);background:rgba(212,74,0,0.07);color:var(--accent);font-size:15px;font-weight:800;cursor:pointer;font-family:inherit;transition:all .2s">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:18px;height:18px;flex-shrink:0"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            Check Out
                        </button>
                    </div>
                    <div id="empAttMsg" style="display:none;margin-top:12px;padding:9px 14px;border-radius:8px;font-size:12px;font-weight:600;text-align:center"></div>
                    <?php elseif ($is_head): ?>
                    <div style="padding:12px 16px;background:var(--accent-dim);border:1px solid rgba(212,74,0,0.2);border-radius:10px;font-size:13px;color:var(--accent);display:flex;align-items:center;gap:10px">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        Attendance managed by admin for Department Heads
                    </div>
                    <?php else: ?>
                    <div style="padding:12px 16px;background:rgba(96,165,250,0.08);border:1px solid rgba(96,165,250,0.2);border-radius:10px;font-size:13px;color:var(--blue);display:flex;align-items:center;gap:10px">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;flex-shrink:0"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        Owner account — attendance system exempt
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <!-- ===== END CHECK-IN / CHECK-OUT CARD ===== -->

            <!-- Absence Warning Banner -->
            <div id="absenceWarningBanner" style="display:none;margin-bottom:16px">
                <div class="abs-warning-pulse" style="background:var(--abs-warn-bg,#1a0808);border:2px solid rgba(239,68,68,0.4);border-radius:var(--rl);padding:18px">
                    <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
                        <div style="width:40px;height:40px;border-radius:50%;background:var(--red);display:flex;align-items:center;justify-content:center;color:#fff;flex-shrink:0">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:18px;height:18px"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        </div>
                        <div>
                            <div style="font-weight:800;font-size:14px;color:var(--red)">ABSENCE WARNING</div>
                            <div style="font-size:12px;color:var(--text-2)" id="absenceWarningText"></div>
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;margin-bottom:10px">
                        <div style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.2);border-radius:8px;padding:10px;text-align:center">
                            <div style="font-family:'JetBrains Mono',monospace;font-size:20px;font-weight:800;color:var(--red)" id="abs-total">0</div>
                            <div style="font-size:10px;color:var(--text-3);text-transform:uppercase;letter-spacing:0.05em;margin-top:2px">Absences</div>
                        </div>
                        <div style="background:rgba(245,158,11,0.1);border:1px solid rgba(245,158,11,0.2);border-radius:8px;padding:10px;text-align:center">
                            <div style="font-family:'JetBrains Mono',monospace;font-size:20px;font-weight:800;color:var(--yellow)" id="abs-extra">0</div>
                            <div style="font-size:10px;color:var(--text-3);text-transform:uppercase;letter-spacing:0.05em;margin-top:2px">Extra Days</div>
                        </div>
                        <div style="background:rgba(239,68,68,0.15);border:1px solid rgba(239,68,68,0.3);border-radius:8px;padding:10px;text-align:center">
                            <div style="font-family:'JetBrains Mono',monospace;font-size:20px;font-weight:800;color:var(--red)" id="abs-deduct">₨ 0</div>
                            <div style="font-size:10px;color:var(--text-3);text-transform:uppercase;letter-spacing:0.05em;margin-top:2px">Salary Cut</div>
                        </div>
                    </div>
                    <div id="abs-dates-list" style="display:flex;flex-wrap:wrap;gap:6px"></div>
                </div>
            </div>

            <!-- Info Row -->
            <div class="emp-dash-grid" style="display:grid;grid-template-columns:1fr;gap:16px;margin-bottom:16px">
                <!-- My Info Card -->
                <div class="card" style="margin-bottom:0">
                    <div class="card-header"><span class="card-title">My Info</span></div>
                    <div class="card-body">
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px;padding-bottom:14px;border-bottom:1px solid var(--border)">
                            <div style="width:46px;height:46px;border-radius:50%;background:var(--accent);display:flex;align-items:center;justify-content:center;font-size:16px;font-weight:800;color:#fff;flex-shrink:0"><?php echo esc_html($initials ?: 'E'); ?></div>
                            <div>
                                <div style="font-size:15px;font-weight:700"><?php echo esc_html($user->display_name); ?></div>
                                <div style="font-size:12px;color:var(--text-3)"><?php echo esc_html($desig ?: 'Employee'); ?> · <?php echo esc_html($dept ?: 'N/A'); ?></div>
                            </div>
                        </div>
                        <div style="display:grid;gap:9px">
                            <div style="display:flex;justify-content:space-between;font-size:13px"><span style="color:var(--text-3)">Employee ID</span><span class="eid"><?php echo esc_html($emp_id ?: 'Not set'); ?></span></div>
                            <div style="display:flex;justify-content:space-between;font-size:13px"><span style="color:var(--text-3)">Department</span><span><?php echo esc_html($dept ?: '—'); ?></span></div>
                            <div style="display:flex;justify-content:space-between;font-size:13px;word-break:break-all"><span style="color:var(--text-3)">Email</span><span><?php echo esc_html($user->user_email); ?></span></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Announcements -->
            <div class="card">
                <div class="card-header">
                    <span class="card-title">Company Announcements</span>
                </div>
                <div class="card-body" id="empAnnList">
                    <div class="empty"><p>Loading announcements...</p></div>
                </div>
            </div>
        </div>

        <!-- TASKS -->
        <div class="dit-page" id="emp-page-tasks">
            <div class="card">
                <div class="card-header">
                    <span class="card-title">My Tasks</span>
                    <div style="display:flex;gap:6px">
                        <button class="btn btn-outline btn-sm" onclick="filterTasks('all')">All</button>
                        <button class="btn btn-outline btn-sm" onclick="filterTasks('todo')">To Do</button>
                        <button class="btn btn-outline btn-sm" onclick="filterTasks('progress')">In Progress</button>
                        <button class="btn btn-outline btn-sm" onclick="filterTasks('done')">Done</button>
                    </div>
                </div>
                <div class="card-body" id="myTasksList">
                    <div class="empty"><p>Loading tasks...</p></div>
                </div>
            </div>
        </div>

        <!-- LEAVE -->
        <div class="dit-page" id="emp-page-leave">
            <div class="grid-2">
                <div class="card">
                    <div class="card-header"><span class="card-title">Apply for Leave</span></div>
                    <div class="card-body">
                        <div id="leaveApplyAlert"></div>
                        <div class="form-group"><label>Leave Type</label>
                            <select id="leaveType" class="form-control">
                                <option value="casual">Casual Leave</option>
                                <option value="sick">Sick Leave</option>
                                <option value="annual">Annual Leave</option>
                                <option value="emergency">Emergency Leave</option>
                            </select>
                        </div>
                        <div class="grid-2">
                            <div class="form-group"><label>From Date</label><input type="date" id="leaveFrom" class="form-control"></div>
                            <div class="form-group"><label>To Date</label><input type="date" id="leaveTo" class="form-control"></div>
                        </div>
                        <div class="form-group"><label>Reason</label><textarea id="leaveReason" class="form-control" placeholder="Reason for leave..."></textarea></div>
                        <button class="btn btn-primary" onclick="applyLeave()">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        <span class="btn-label">Submit Request</span>
                        </button>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header"><span class="card-title">My Leave History</span></div>
                    <div class="card-body" style="padding:0">
                        <div class="table-wrap">
                            <table>
                                <thead><tr><th>Type</th><th>From</th><th>To</th><th>Days</th><th>Status</th></tr></thead>
                                <tbody id="myLeaveBody"><tr><td colspan="5" style="text-align:center;padding:30px;color:var(--text-3)">Loading...</td></tr></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SALARY -->
        <div class="dit-page" id="emp-page-salary">
            <div class="card">
                <div class="card-header"><span class="card-title">My Salary</span></div>
                <div class="card-body" id="mySalaryBody">
                    <div class="empty"><p>Loading salary information...</p></div>
                </div>
            </div>
        </div>

        <!-- PROFILE -->
        <div class="dit-page" id="emp-page-profile">
            <div class="card">
                <div class="card-header">
                    <span class="card-title">My Profile</span>
                    <button class="btn btn-outline btn-sm" id="profileEditToggle" onclick="toggleProfileEdit()">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        Edit Profile
                    </button>
                </div>
                <div class="card-body">

                    <!-- VIEW MODE -->
                    <div id="profileViewMode">
                        <div class="profile-avatar-wrap">
                            <div class="profile-avatar-img" id="profileAvatarView">
                                <?php
                                $avatar_url = get_user_meta($user->ID, 'dit_profile_image', true);
                                if ($avatar_url): ?>
                                    <img src="<?php echo esc_url($avatar_url); ?>" alt="Profile">
                                <?php else: ?>
                                    <?php echo esc_html($initials ?: 'E'); ?>
                                <?php endif; ?>
                            </div>
                            <div style="min-width:0;flex:1">
                                <h3 style="font-size:17px;font-weight:700;margin-bottom:3px;word-break:break-word"><?php echo esc_html($user->display_name); ?></h3>
                                <p style="font-size:12px;color:var(--text-3)"><?php echo esc_html($desig ?: 'Employee'); ?> · <?php echo esc_html($dept ?: 'N/A'); ?></p>
                            </div>
                        </div>
                        <div style="border-top:1px solid var(--border);margin-bottom:16px"></div>
                        <div class="profile-info-grid">
                            <div class="prof-field"><div class="prof-label">Employee ID</div><span class="eid"><?php echo esc_html($emp_id ?: 'Not assigned'); ?></span></div>
                            <div class="prof-field"><div class="prof-label">Email</div><span class="prof-val" id="profileEmailView"><?php echo esc_html($user->user_email); ?></span></div>
                            <div class="prof-field"><div class="prof-label">Department</div><span class="prof-val"><?php echo esc_html($dept ?: '—'); ?></span></div>
                            <div class="prof-field"><div class="prof-label">Designation</div><span class="prof-val"><?php echo esc_html($desig ?: '—'); ?></span></div>
                            <div class="prof-field"><div class="prof-label">Joining Date</div><span class="prof-val"><?php echo esc_html(get_user_meta($user->ID, 'dit_joining', true) ?: '—'); ?></span></div>
                            <div class="prof-field"><div class="prof-label">Phone</div><span class="prof-val"><?php echo esc_html(get_user_meta($user->ID, 'dit_phone', true) ?: '—'); ?></span></div>
                        </div>
                    </div>

                    <!-- EDIT MODE -->
                    <div id="profileEditMode" style="display:none">
                        <div class="profile-avatar-wrap">
                            <div class="profile-avatar-img" id="profileAvatarEdit" style="cursor:pointer" onclick="document.getElementById('profileImageInput').click()">
                                <?php if ($avatar_url): ?>
                                    <img src="<?php echo esc_url($avatar_url); ?>" alt="Profile" id="profileImgPreview">
                                <?php else: ?>
                                    <span id="profileInitialsEdit"><?php echo esc_html($initials ?: 'E'); ?></span>
                                <?php endif; ?>
                            </div>
                            <div>
                                <label class="avatar-upload-btn" for="profileImageInput">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                    Change Photo
                                </label>
                                <input type="file" id="profileImageInput" accept="image/*" onchange="previewProfileImage(this)">
                                <p style="font-size:11px;color:var(--text-3);margin-top:6px">JPG/PNG max 2MB</p>
                            </div>
                        </div>
                        <div class="grid-2" style="margin-bottom:12px">
                            <div class="form-group">
                                <label>Display Name</label>
                                <input type="text" id="profileEditName" class="form-control" value="<?php echo esc_attr($user->display_name); ?>" placeholder="Your name">
                            </div>
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" id="profileEditEmail" class="form-control" value="<?php echo esc_attr($user->user_email); ?>" placeholder="your@email.com">
                            </div>
                        </div>

                        <!-- Password Reset Section -->
                        <div style="border-top:1px solid var(--border);margin:14px 0;padding-top:14px">
                            <div style="font-size:12px;font-weight:700;color:var(--text-2);text-transform:uppercase;letter-spacing:.06em;margin-bottom:10px">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:12px;height:12px;vertical-align:middle;margin-right:4px"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                Change Password
                            </div>
                            <div class="grid-2" style="margin-bottom:10px">
                                <div class="form-group" style="margin-bottom:0">
                                    <label>New Password</label>
                                    <div style="position:relative">
                                        <input type="password" id="newPasswordField" class="form-control" placeholder="Leave blank to keep current" style="padding-right:38px">
                                        <button type="button" onclick="toggleFieldPw('newPasswordField',this)" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-3);padding:0;display:flex">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:15px;height:15px"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                        </button>
                                    </div>
                                </div>
                                <div class="form-group" style="margin-bottom:0">
                                    <label>Confirm Password</label>
                                    <div style="position:relative">
                                        <input type="password" id="confirmPasswordField" class="form-control" placeholder="Repeat new password" style="padding-right:38px">
                                        <button type="button" onclick="toggleFieldPw('confirmPasswordField',this)" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-3);padding:0;display:flex">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:15px;height:15px"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div style="display:flex;gap:10px;flex-wrap:wrap">
                            <button class="btn btn-primary" id="btnSaveProfile" onclick="saveProfileEdit()">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                                <span class="btn-label">Save Changes</span>
                            </button>
                            <button class="btn btn-outline" onclick="toggleProfileEdit()">Cancel</button>
                        </div>
                    </div>

                </div>
            </div>

        <!-- MY ATTENDANCE PAGE -->
        <div class="dit-page" id="emp-page-attendance">
            <div class="card" style="margin-bottom:16px">
                <div class="card-body" style="padding:12px 18px">
                    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px">
                        <div style="display:flex;align-items:center;gap:10px">
                            <input type="month" id="myAttMonth" class="form-control" style="width:160px;font-size:13px;padding:6px 10px" onchange="loadMyAttendance()">
                            <button class="btn btn-outline btn-sm" onclick="loadMyAttendance()">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:13px;height:13px"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.51"/></svg>
                                Refresh
                            </button>
                        </div>
                        <div style="display:flex;gap:8px;flex-wrap:wrap">
                            <span id="myAttPresent" style="font-size:12px;font-weight:700;color:#22c55e;background:rgba(34,197,94,0.1);border:1px solid rgba(34,197,94,0.2);padding:4px 12px;border-radius:20px">Present: —</span>
                            <span id="myAttAbsent"  style="font-size:12px;font-weight:700;color:#ef4444;background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.2);padding:4px 12px;border-radius:20px">Absent: —</span>
                            <span id="myAttDays"    style="font-size:12px;font-weight:600;color:var(--text-2);background:var(--bg-surface);border:1px solid var(--border);padding:4px 12px;border-radius:20px">Total: —</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header"><span class="card-title">My Attendance Record</span></div>
                <div class="card-body" style="padding:0">
                    <div class="table-wrap">
                        <table>
                            <thead><tr><th>Date</th><th>Day</th><th>Status</th><th>Check-In</th><th>Check-Out</th><th>Hours</th></tr></thead>
                            <tbody id="myAttBody"><tr><td colspan="6" style="text-align:center;padding:30px;color:var(--text-3)">Select a month to view records.</td></tr></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- TIMEZONE PAGE -->
        <div class="dit-page" id="emp-page-timezone">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;align-items:start">

                <!-- Left: Live Clock Card -->
                <div class="card">
                    <div class="card-header"><span class="card-title">Your Current Time</span></div>
                    <div class="card-body" style="text-align:center;padding:28px 20px">
                        <div style="font-size:11px;text-transform:uppercase;letter-spacing:.1em;color:var(--text-3);margin-bottom:10px">Local Time</div>
                        <div id="tzLiveTime" style="font-family:'JetBrains Mono',monospace;font-size:42px;font-weight:800;color:var(--text-1);letter-spacing:.04em;line-height:1">--:--:--</div>
                        <div id="tzLiveAmpm" style="font-family:'JetBrains Mono',monospace;font-size:18px;font-weight:600;color:var(--accent);margin-top:4px">--</div>
                        <div style="height:1px;background:var(--border);margin:16px 0"></div>
                        <div id="tzLiveDay" style="font-size:18px;font-weight:700;color:var(--text-1);margin-bottom:4px"></div>
                        <div id="tzLiveDate" style="font-size:13px;color:var(--text-3)"></div>
                        <div style="margin-top:14px;padding:8px 16px;background:var(--bg-surface);border:1px solid var(--border);border-radius:8px;display:inline-block">
                            <div id="tzLiveName" style="font-size:12px;color:var(--accent);font-weight:700;font-family:'JetBrains Mono',monospace"></div>
                        </div>
                    </div>
                </div>

                <!-- Right: Settings Card -->
                <div class="card">
                    <div class="card-header"><span class="card-title">Set Timezone</span></div>
                    <div class="card-body">
                        <p style="font-size:13px;color:var(--text-3);margin:0 0 16px">Select your timezone so the attendance window shows the correct time on your device.</p>

                        <div class="form-group" style="margin-bottom:16px">
                            <label>Your Timezone</label>
                            <select id="tzSelect" class="form-control" style="font-size:13px" onchange="tzPreview()">
                                <option value="">— Auto-detect (use device time) —</option>
                            </select>
                        </div>

                        <div id="tzPreviewBox" style="display:none;padding:12px 16px;background:rgba(99,102,241,0.08);border:1px solid rgba(99,102,241,0.25);border-radius:8px;margin-bottom:16px">
                            <div style="font-size:11px;color:var(--text-3);text-transform:uppercase;letter-spacing:.06em;margin-bottom:6px">Preview in selected timezone</div>
                            <div id="tzPreviewTime" style="font-family:'JetBrains Mono',monospace;font-size:22px;font-weight:800;color:#6366f1"></div>
                        </div>

                        <button class="btn btn-primary" style="width:100%" onclick="tzSave()">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                            Save Timezone
                        </button>
                        <div id="tzSaveMsg" style="display:none;margin-top:10px;padding:8px 14px;border-radius:6px;font-size:13px;font-weight:600;text-align:center"></div>
                    </div>
                </div>
            </div>
        </div>

    </main>
</div>
</div>

<?php wp_footer(); ?>
<script>
const ajaxurl = ditAjax.ajaxurl;
let nonce     = ditAjax.nonce;

// Global: handle session expiry on any AJAX call
jQuery(document).ajaxComplete(function(event, xhr, settings) {
    try {
        var res = JSON.parse(xhr.responseText);
        if (res && !res.success && res.data) {
            if (res.data.redirect) {
                // Not logged in — go to login
                window.location.href = res.data.redirect;
            } else if (res.data.nonce_expired && res.data.new_nonce) {
                // Nonce expired but still logged in — silently refresh nonce
                nonce = res.data.new_nonce;
            }
        }
    } catch(e) {}
});

// ===== BUTTON LOADING HELPER =====
function btnLoad(btn) {
    if (typeof btn === 'string') btn = document.getElementById(btn);
    if (!btn) return;
    btn.classList.add('loading');
    btn.disabled = true;
}
function btnDone(btn) {
    if (typeof btn === 'string') btn = document.getElementById(btn);
    if (!btn) return;
    btn.classList.remove('loading');
    btn.disabled = false;
}

// Mobile sidebar toggle
function toggleSidebar() {
    document.querySelector('.dit-sidebar').classList.toggle('open');
    document.getElementById('sidebarOverlay').classList.toggle('open');
}
document.querySelectorAll('.nav-item').forEach(btn => {
    btn.addEventListener('click', () => {
        if (window.innerWidth <= 768) {
            document.querySelector('.dit-sidebar').classList.remove('open');
            document.getElementById('sidebarOverlay').classList.remove('open');
        }
    });
});
let allMyTasks = [];

// ===== PAGE SWITCHER =====
document.querySelectorAll('.nav-item[data-page]').forEach(el => {
    el.addEventListener('click', function(e) {
        e.preventDefault();
        switchEmpPage(this.dataset.page);
    });
});

function switchEmpPage(id) {
    // Fade out current
    const currentActive = document.querySelector('.dit-page.active');
    if (currentActive) {
        currentActive.style.opacity = '0';
        currentActive.style.transform = 'translateY(6px)';
    }
    // Clear timezone interval when leaving timezone page
    if (id !== 'timezone' && typeof _tzInterval !== 'undefined' && _tzInterval) {
        clearInterval(_tzInterval); _tzInterval = null;
    }
    setTimeout(function() {
        document.querySelectorAll('.dit-page').forEach(p => { p.classList.remove('active'); p.style.opacity=''; p.style.transform=''; });
        document.querySelectorAll('.nav-item[data-page]').forEach(n => n.classList.remove('active'));
        const page = document.getElementById('emp-page-' + id);
        const nav  = document.querySelector('[data-page="' + id + '"]');
        if (page) page.classList.add('active');
        if (nav)  nav.classList.add('active');
        const titles = {dashboard:'Dashboard',tasks:'My Tasks',leave:'Leave Management',salary:'My Salary',profile:'My Profile',attendance:'My Attendance',timezone:'Timezone'};
        document.getElementById('empPageTitle').textContent = titles[id] || 'Portal';
        if (id === 'tasks')      loadMyTasks();
        if (id === 'leave')      loadMyLeaves();
        if (id === 'salary')     loadSalary();
        // Slight extra delay for attendance/timezone so DOM is fully visible before init
        if (id === 'attendance') setTimeout(initMyAttendance, 50);
        if (id === 'timezone')   setTimeout(initTimezone, 50);
    }, 120);
}


// ===== LOAD DASHBOARD =====
function loadEmpDashboard() {
    jQuery.post(ajaxurl, {action:'dit_emp_dashboard', nonce}, function(res) {
        if (!res.success) return;
        const d = res.data;
        document.getElementById('e-absences').textContent = d.absences || 0;
        document.getElementById('e-tasks').textContent   = d.tasks.filter(t => t.status !== 'done').length;
        const presEl = document.getElementById('e-present'); if(presEl) presEl.textContent = d.present_month || 0;
        // Update salary stat on dashboard
        if (d.basic_salary) {
            const basic = parseInt(d.basic_salary) || 0;
            const absDeduct = d.abs_deduction || 0;
            const net = basic - absDeduct;
            const salEl = document.getElementById('e-salary-stat');
            if (salEl) salEl.textContent = net >= 1000 ? (net/1000).toFixed(0)+'K' : net;
        }
        allMyTasks = d.tasks;

        // ===== ATTENDANCE VERTICAL BAR CHART =====
        (function() {
            var chart      = d.monthly_chart || [];
            var present    = parseInt(d.present_month)    || 0;
            var worked     = parseInt(d.working_days_month) || 0;
            var absences   = parseInt(d.absences)         || 0;
            var pct        = worked > 0 ? Math.round((present / worked) * 100) : 0;

            // Current month label
            var now = new Date();
            var lbl = document.getElementById('attBarMonthLabel');
            if (lbl) lbl.textContent = now.toLocaleDateString('en-US',{month:'long',year:'numeric'});

            // Color helper
            function barColor(p) {
                return p >= 90 ? '#22c55e' : p >= 75 ? '#f59e0b' : '#f43f5e';
            }

            // Render vertical bars
            var wrap   = document.getElementById('attChartWrap');
            var labels = document.getElementById('attChartLabels');
            if (wrap && chart.length) {
                var maxPct = 100;
                var chartH = 160; // px — matches container height
                var barsHtml   = '';
                var labelsHtml = '';
                var isCurrentMonth = now.toISOString().slice(0,7);

                chart.forEach(function(m, idx) {
                    var isCurrent = (m.ym === isCurrentMonth);
                    var fillH     = Math.max(Math.round((m.pct / maxPct) * chartH), m.pct > 0 ? 6 : 0);
                    var color     = barColor(m.pct);
                    var opacity   = isCurrent ? '1' : '0.72';

                    // Bar column
                    barsHtml += '<div style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:flex-end;gap:5px;height:100%">';
                    // Percentage label above bar
                    barsHtml += '<div style="font-family:\'JetBrains Mono\',monospace;font-size:11px;font-weight:800;color:' + color + ';opacity:' + opacity + ';line-height:1">' + (m.working_days > 0 ? m.pct + '%' : '—') + '</div>';
                    // The bar itself
                    barsHtml += '<div class="att-chart-bar" data-h="' + fillH + '" style="width:100%;height:0px;border-radius:6px 6px 3px 3px;background:' + color + ';opacity:' + opacity + ';transition:height 0.7s cubic-bezier(0.4,0,0.2,1) ' + (idx * 80) + 'ms;position:relative;' + (isCurrent ? 'box-shadow:0 0 0 2px ' + color + ',0 4px 16px ' + color.replace(')',',0.35)').replace('rgb','rgba') + ';' : '') + '">';
                    // Present/total inside bar (only if tall enough)
                    barsHtml += '<div style="position:absolute;bottom:6px;left:0;right:0;text-align:center;font-family:\'JetBrains Mono\',monospace;font-size:9px;font-weight:700;color:rgba(255,255,255,0.9);line-height:1.3;display:' + (fillH >= 36 ? 'block' : 'none') + '">' + m.present + '<br><span style="opacity:.7">/'+m.working_days+'</span></div>';
                    barsHtml += '</div>';
                    barsHtml += '</div>';

                    // Label
                    labelsHtml += '<div style="flex:1;text-align:center;font-size:11px;font-weight:' + (isCurrent ? '800' : '600') + ';color:' + (isCurrent ? 'var(--accent)' : 'var(--text-3)') + '">' + m.label + '</div>';
                });

                wrap.innerHTML   = barsHtml;
                labels.innerHTML = labelsHtml;

                // Animate bars up after paint
                setTimeout(function() {
                    var bars = wrap.querySelectorAll('.att-chart-bar');
                    bars.forEach(function(b) {
                        b.style.height = b.getAttribute('data-h') + 'px';
                    });
                }, 60);
            }

            // Bottom stats — current month
            var color = barColor(pct);
            var presNum = document.getElementById('attBarPresentNum');
            var absNum  = document.getElementById('attBarAbsentNum');
            var totNum  = document.getElementById('attBarTotalNum');
            var badge   = document.getElementById('attBarStatusBadge');

            if (presNum) presNum.textContent = present;
            if (absNum)  absNum.textContent  = absences;
            if (totNum)  totNum.textContent  = worked;

            if (badge) {
                var label, bg;
                if (pct >= 90)      { label = '🟢 Excellent'; bg = 'rgba(34,197,94,0.12)'; }
                else if (pct >= 75) { label = '🟡 Average';   bg = 'rgba(245,158,11,0.12)'; }
                else                { label = '🔴 Low';        bg = 'rgba(244,63,94,0.12)'; }
                badge.textContent       = label;
                badge.style.background  = bg;
                badge.style.color       = color;
            }
        })();
        // ===== END ATTENDANCE CHART =====

        // Absence warning
        const absBanner = document.getElementById('absenceWarningBanner');
        if (d.abs_warning) {
            absBanner.style.display = 'block';
            document.getElementById('abs-total').textContent  = d.absences;
            document.getElementById('abs-extra').textContent  = d.extra_absences;
            document.getElementById('abs-deduct').textContent = d.extra_absences > 0 ? '₨ ' + Number(d.abs_deduction).toLocaleString() : '₨ 0';
            
            let warnHtml = '';
            if (d.extra_absences > 0) {
                warnHtml = `<strong>⚠ SALARY DEDUCTION ACTIVE!</strong> You have ${d.absences} absences (${d.free_absences} allowed). ${d.extra_absences} extra day(s) × ₨ ${Number(d.per_day_salary).toLocaleString()} = <strong style="color:var(--red)">₨ ${Number(d.abs_deduction).toLocaleString()} deducted</strong> from salary.`;
            } else {
                warnHtml = `<strong>⚠ WARNING:</strong> You have used all ${d.free_absences} free absences this month. Next absence will deduct <strong>₨ ${Number(d.per_day_salary).toLocaleString()}/day</strong> from your salary.`;
            }
            document.getElementById('absenceWarningText').innerHTML = warnHtml;

            // Show absence dates
            const datesEl = document.getElementById('abs-dates-list');
            if (datesEl && d.absence_dates && d.absence_dates.length) {
                datesEl.innerHTML = '<div style="font-size:11px;color:var(--text-3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:6px;margin-top:12px">Days You Were Absent:</div>' +
                    d.absence_dates.map((dt,i) => {
                        const dateObj = new Date(dt + 'T00:00:00');
                        const dayName = dateObj.toLocaleDateString('en-US', {weekday:'short'});
                        const formatted = dateObj.toLocaleDateString('en-US', {month:'short', day:'numeric'});
                        const isFree = i < d.free_absences;
                        return `<span style="display:inline-flex;align-items:center;gap:4px;background:${isFree?'var(--bg-input)':'var(--red-dim)'};border:1px solid ${isFree?'var(--border)':'rgba(239,68,68,.2)'};border-radius:6px;padding:4px 10px;font-size:12px;font-family:'JetBrains Mono',monospace;color:${isFree?'var(--text-2)':'var(--red)'}">${dayName} ${formatted}${!isFree?' 💸':''}</span>`;
                    }).join(' ');
            }

            const absEl = document.getElementById('e-absences');
            if(absEl) absEl.style.color = 'var(--red)';
        } else {
            absBanner.style.display = 'none';
        }
        // Announcements
    jQuery.post(ajaxurl, {action:'dit_get_announcements', nonce}, function(res) {
        const el = document.getElementById('empAnnList');
        if (!res.success || !res.data.announcements.length) {
            el.innerHTML = '<div class="empty"><p>No announcements yet.</p></div>'; return;
        }
        el.innerHTML = res.data.announcements.map(a => `
            <div class="ann-item"><h4>${a.title}</h4><p>${a.content}</p>
            <div class="ann-meta">By ${a.author} · ${a.date}</div></div>`).join('');
    });
    }); // close jQuery.post dashboard
} // close loadEmpDashboard

// ===== MY TASKS =====
function loadMyTasks() {
    jQuery.post(ajaxurl, {action:'dit_emp_dashboard', nonce}, function(res) {
        if (!res.success) return;
        allMyTasks = res.data.tasks;
        renderTasks(allMyTasks);
    });
}
function filterTasks(status) {
    const filtered = status === 'all' ? allMyTasks : allMyTasks.filter(t => t.status === status);
    renderTasks(filtered);
}
function renderTasks(tasks) {
    const el = document.getElementById('myTasksList');
    if (!tasks.length) {
        el.innerHTML = '<div class="empty"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg><p>No tasks found.</p></div>';
        return;
    }
    const pc = {high:'b-red',medium:'b-yellow',low:'b-green'};
    el.innerHTML = tasks.map(t => `
        <div class="task-card">
            <div class="tc-header">
                <div class="tc-title">${t.title}</div>
                <span class="badge ${pc[t.priority]||'b-muted'}">${t.priority}</span>
            </div>
            ${t.desc ? `<p style="font-size:12px;color:var(--text-3);margin-bottom:8px">${t.desc}</p>` : ''}
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px">
                <div class="tc-meta">
                    ${t.due ? `<span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg> Due: ${t.due}</span>` : ''}
                </div>
                <select class="att-sel ${t.status==='done'?'present':t.status==='progress'?'late':'absent'}" onchange="updateTaskStatus(${t.id}, this.value)">
                    <option value="todo"     ${t.status==='todo'    ?'selected':''}>To Do</option>
                    <option value="progress" ${t.status==='progress'?'selected':''}>In Progress</option>
                    <option value="done"     ${t.status==='done'    ?'selected':''}>Done</option>
                </select>
            </div>
        </div>
    `).join('');
}
function updateTaskStatus(id, status) {
    jQuery.post(ajaxurl, {action:'dit_update_task_status', nonce, task_id:id, status}, function(res) {
        if (res.success) { showEmpToast('Task updated to ' + status, 'success'); loadMyTasks(); loadEmpDashboard(); }
        else showEmpToast(res.data.msg, 'error');
    });
}

// ===== LEAVE =====
function applyLeave() {
    const btn = event.target.closest('button'); btnLoad(btn);
    const data = {
        action:'dit_apply_leave', nonce,
        leave_type: document.getElementById('leaveType').value,
        from_date:  document.getElementById('leaveFrom').value,
        to_date:    document.getElementById('leaveTo').value,
        reason:     document.getElementById('leaveReason').value,
    };
    if (!data.from_date || !data.to_date) {
        document.getElementById('leaveApplyAlert').innerHTML = '<div class="dit-alert error">Please fill all required fields.</div>'; return;
    }
    jQuery.post(ajaxurl, data, function(res) {
        const al = document.getElementById('leaveApplyAlert');
        if (res.success) {
            al.innerHTML = `<div class="dit-alert success">${res.data.msg}</div>`;
            document.getElementById('leaveFrom').value = '';
            document.getElementById('leaveTo').value   = '';
            document.getElementById('leaveReason').value = '';
            loadMyLeaves();
        } else {
            al.innerHTML = `<div class="dit-alert error">${res.data.msg}</div>`;
        }
    });
}
function loadMyLeaves() {
    jQuery.post(ajaxurl, {action:'dit_get_my_leaves', nonce}, function(res) {
        const tb = document.getElementById('myLeaveBody');
        if (!res.success || !res.data.leaves.length) {
            tb.innerHTML = '<tr><td colspan="5"><div class="empty"><p>No leave requests yet.</p></div></td></tr>'; return;
        }
        tb.innerHTML = res.data.leaves.map(l => {
            const sc = l.status==='approved'?'b-green':l.status==='rejected'?'b-red':'b-yellow';
            return `<tr>
                <td>${l.type}</td><td>${l.from}</td><td>${l.to}</td><td>${l.days}</td>
                <td><span class="badge ${sc}">${l.status}</span></td>
            </tr>`;
        }).join('');
    });
}

// ===== SALARY =====
function loadSalary() {
    jQuery.post(ajaxurl, {action:'dit_emp_dashboard', nonce}, function(res) {
        if (!res.success) return;
        const d       = res.data;
        const basic   = parseInt(d.basic_salary) || 0;
        const deduct  = 0; // No standard deduction
        const absDeduct = d.abs_deduction || 0;
        const net       = basic - absDeduct; // Only absence deduction (after 3 free days)
        const absCount  = d.absences || 0;
        const absExtra  = d.extra_absences || 0;
        const perDay    = d.per_day_salary || 0;
        const freeAbs   = d.free_absences || 3;
        const absDates  = d.absence_dates || [];

        // Build absence dates HTML
        let datesHtml = '';
        if (absDates.length > 0) {
            datesHtml = '<div style="margin-top:12px"><div style="font-size:11px;color:var(--text-3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:8px">Absence Details:</div><div style="display:flex;flex-wrap:wrap;gap:6px">';
            absDates.forEach((dt,i) => {
                const dateObj = new Date(dt+'T00:00:00');
                const day = dateObj.toLocaleDateString('en-US',{weekday:'short'});
                const fmt = dateObj.toLocaleDateString('en-US',{month:'short',day:'numeric'});
                const isFree = i < freeAbs;
                datesHtml += '<span style="display:inline-flex;align-items:center;gap:4px;background:'+(isFree?'var(--bg-input)':'rgba(239,68,68,.1)')+';border:1px solid '+(isFree?'var(--border)':'rgba(239,68,68,.25)')+';border-radius:6px;padding:5px 10px;font-size:12px;font-family:\'JetBrains Mono\',monospace;color:'+(isFree?'var(--text-2)':'var(--red)')+'">'+day+' '+fmt+(isFree?' <span style=color:var(--green)>✓ Free</span>':' 💸 -₨'+perDay.toLocaleString())+'</span>';
            });
            datesHtml += '</div></div>';
        }

        document.getElementById('mySalaryBody').innerHTML = `
            <div class="grid-2" style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:20px">
                <div style="background:var(--bg-input);border-radius:var(--rs);padding:16px;text-align:center">
                    <div style="font-size:11px;color:var(--text-3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:6px">Basic Salary</div>
                    <div style="font-family:'JetBrains Mono',monospace;font-size:22px;font-weight:700">₨ ${basic.toLocaleString()}</div>
                    <div style="font-size:11px;color:var(--text-3);margin-top:4px">₨ ${perDay.toLocaleString()} / day</div>
                </div>
                <div style="background:var(--${absExtra>0?'red':'green'}-dim);border-radius:var(--rs);padding:16px;text-align:center">
                    <div style="font-size:11px;color:var(--text-3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:6px">Absence Deduction</div>
                    <div style="font-family:'JetBrains Mono',monospace;font-size:22px;font-weight:700;color:var(--${absExtra>0?'red':'green'})">₨ ${absDeduct.toLocaleString()}</div>
                    <div style="font-size:11px;color:var(--text-3);margin-top:4px">${absCount} absence(s) · ${freeAbs} free allowed</div>
                </div>
            </div>
            ${absExtra > 0 ? `
            <div class="abs-deduct-box" style="background:var(--abs-warn-bg,#1a0808);border:2px solid rgba(239,68,68,.3);border-radius:var(--r);padding:16px;margin-bottom:20px">
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px">
                    <div style="width:32px;height:32px;border-radius:50%;background:var(--red);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" style="width:16px;height:16px"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    </div>
                    <div>
                        <div style="font-weight:800;color:var(--red);font-size:14px">ABSENCE SALARY DEDUCTION</div>
                        <div style="font-size:12px;color:var(--text-3)">${freeAbs} free days used · ${absExtra} extra day(s) charged</div>
                    </div>
                </div>
                <div class="grid-3" style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;text-align:center">
                    <div style="background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.15);border-radius:8px;padding:10px">
                        <div style="font-family:'JetBrains Mono',monospace;font-size:18px;font-weight:800;color:var(--red)">${absCount}</div>
                        <div style="font-size:10px;color:var(--text-3)">Total Absences</div>
                    </div>
                    <div style="background:rgba(245,158,11,.08);border:1px solid rgba(245,158,11,.15);border-radius:8px;padding:10px">
                        <div style="font-family:'JetBrains Mono',monospace;font-size:18px;font-weight:800;color:var(--yellow)">${absExtra}</div>
                        <div style="font-size:10px;color:var(--text-3)">Extra Days</div>
                    </div>
                    <div style="background:rgba(239,68,68,.12);border:1px solid rgba(239,68,68,.2);border-radius:8px;padding:10px">
                        <div style="font-family:'JetBrains Mono',monospace;font-size:18px;font-weight:800;color:var(--red)">₨ ${absDeduct.toLocaleString()}</div>
                        <div style="font-size:10px;color:var(--text-3)">${absExtra} × ₨ ${perDay.toLocaleString()}</div>
                    </div>
                </div>
                ${datesHtml}
            </div>
            ` : absCount > 0 ? `
            <div style="background:rgba(245,158,11,.06);border:1px solid rgba(245,158,11,.15);border-radius:var(--r);padding:14px 16px;margin-bottom:20px">
                <div style="display:flex;align-items:center;gap:10px;font-size:12.5px;color:var(--yellow)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    ${absCount} absence(s) this month. ${freeAbs - absCount} free day(s) remaining before salary deduction starts.
                </div>
                ${datesHtml}
            </div>
            ` : `
            <div style="background:var(--green-dim);border:1px solid rgba(16,185,129,.15);border-radius:var(--r);padding:12px 16px;margin-bottom:20px;display:flex;align-items:center;gap:10px;font-size:12.5px;color:var(--green)">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px"><polyline points="20 6 9 17 4 12"/></svg>
                No absences this month. Great attendance! ${freeAbs} free days available.
            </div>
            `}
            <div style="background:linear-gradient(135deg,var(--accent-dim),transparent);border:1px solid rgba(212,74,0,.2);border-radius:var(--r);padding:20px;text-align:center">
                <div style="font-size:12px;color:var(--text-3);text-transform:uppercase;letter-spacing:.08em;margin-bottom:8px">Net Salary ${absExtra > 0 ? '(After All Deductions)' : ''}</div>
                <div style="font-family:'JetBrains Mono',monospace;font-size:36px;font-weight:700;color:var(--accent)">₨ ${net.toLocaleString()}</div>
                ${absExtra > 0 ? `<div style="font-size:12px;color:var(--red);margin-top:6px;font-weight:600">₨ ${absDeduct.toLocaleString()} deducted for ${absExtra} extra absence(s)</div>` : ''}
                <div style="font-size:11px;color:var(--text-3);margin-top:4px">Basic ₨${basic.toLocaleString()}${absExtra > 0 ? ' − Absence Deduction ₨'+absDeduct.toLocaleString() : ' · Full salary (no deductions this month)'}</div>
            </div>
        `;
    });
}

// ===== PROFILE EDIT =====
function toggleProfileEdit() {
    const viewMode = document.getElementById('profileViewMode');
    const editMode = document.getElementById('profileEditMode');
    const btn = document.getElementById('profileEditToggle');
    const isEditing = editMode.style.display !== 'none';
    if (isEditing) {
        viewMode.style.display = 'block';
        editMode.style.display = 'none';
        btn.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit Profile';
    } else {
        viewMode.style.display = 'none';
        editMode.style.display = 'block';
        btn.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg> Cancel';
    }
}

function previewProfileImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const editAvatar = document.getElementById('profileAvatarEdit');
            editAvatar.innerHTML = '<img src="' + e.target.result + '" alt="Profile" id="profileImgPreview" style="width:100%;height:100%;object-fit:cover;border-radius:13px">';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function toggleFieldPw(fieldId, btn) {
    const inp = document.getElementById(fieldId);
    if (!inp) return;
    inp.type = inp.type === 'password' ? 'text' : 'password';
    btn.style.color = inp.type === 'text' ? 'var(--accent)' : 'var(--text-3)';
}

function saveProfileEdit() {
    const name  = document.getElementById('profileEditName').value.trim();
    const email = document.getElementById('profileEditEmail').value.trim();
    const newPw  = document.getElementById('newPasswordField') ? document.getElementById('newPasswordField').value.trim() : '';
    const confPw = document.getElementById('confirmPasswordField') ? document.getElementById('confirmPasswordField').value.trim() : '';
    const imageInput = document.getElementById('profileImageInput');
    const btn = document.getElementById('btnSaveProfile');

    if (!name) { showEmpToast('Name cannot be empty.', 'error'); return; }
    if (!email || !email.includes('@')) { showEmpToast('Please enter a valid email.', 'error'); return; }
    if (newPw && newPw.length < 6) { showEmpToast('Password must be at least 6 characters.', 'error'); return; }
    if (newPw && newPw !== confPw) { showEmpToast('Passwords do not match.', 'error'); return; }

    if (btn) { btn.classList.add('loading'); btn.disabled = true; }

    const formData = new FormData();
    formData.append('action', 'dit_update_emp_profile');
    formData.append('nonce', nonce);
    formData.append('display_name', name);
    formData.append('user_email', email);
    if (newPw) formData.append('new_password', newPw);
    if (imageInput && imageInput.files[0]) formData.append('profile_image', imageInput.files[0]);

    jQuery.ajax({
        url: ajaxurl, type: 'POST', data: formData,
        processData: false, contentType: false,
        success: function(res) {
            if (btn) { btn.classList.remove('loading'); btn.disabled = false; }
            if (res.success) {
                showEmpToast('Profile updated successfully!', 'success');
                if (res.data.display_name) document.querySelector('.u-info strong') && (document.querySelector('.u-info strong').textContent = res.data.display_name);
                // Clear password fields
                if (document.getElementById('newPasswordField')) document.getElementById('newPasswordField').value = '';
                if (document.getElementById('confirmPasswordField')) document.getElementById('confirmPasswordField').value = '';
                toggleProfileEdit();
            } else {
                showEmpToast(res.data.msg || 'Update failed.', 'error');
            }
        },
        error: function() {
            if (btn) { btn.classList.remove('loading'); btn.disabled = false; }
            showEmpToast('Connection error. Try again.', 'error');
        }
    });
}

// ===== NOTIFICATIONS =====
document.getElementById('empNotifBtn').addEventListener('click', function(e) {
    e.stopPropagation();
    document.getElementById('empNotifDropdown').classList.toggle('open');
});
document.addEventListener('click', () => document.getElementById('empNotifDropdown').classList.remove('open'));

// ===== TOAST =====
function showEmpToast(msg, type) {
    const icons = {
        success:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>',
        error:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/></svg>',
        info:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/></svg>'
    };
    const t = document.createElement('div');
    t.className = `toast ${type||'info'}`;
    t.innerHTML = `${icons[type]||icons.info} ${msg}`;
    document.body.appendChild(t);
    setTimeout(() => t.remove(), 4000);
}

// ===== DARK / LIGHT MODE =====
function ditToggleTheme() {
    const html = document.documentElement;
    const curr = html.getAttribute('data-theme') || 'dark';
    const next = curr === 'dark' ? 'light' : 'dark';
    html.setAttribute('data-theme', next);
    localStorage.setItem('dit_theme', next);
    updateThemeIcons(next);
}
function updateThemeIcons(theme) {
    const thumb = document.getElementById('themeThumb');
    const track = document.getElementById('themeTrack');
    if (!thumb) return;
    if (theme === 'light') {
        thumb.style.transform = 'translateX(24px)';
        thumb.textContent = '☀️';
        if (track) track.style.background = 'rgba(212,74,0,0.15)';
    } else {
        thumb.style.transform = 'translateX(0)';
        thumb.textContent = '🌙';
        if (track) track.style.background = 'transparent';
    }
}
updateThemeIcons(document.documentElement.getAttribute('data-theme') || 'dark');


// ===== CHECK-IN / CHECK-OUT SYSTEM =====
var _empAttState = { windowOpen: false, punchedIn: false, punchedOut: false, checkInTime: null, checkOutTime: null };

function empFmtTime(t) {
    if (!t) return '—';
    try {
        var d = new Date(t);
        if (isNaN(d)) {
            // Try as "HH:MM:SS" or "HH:MM"
            var today = new Date().toISOString().split('T')[0];
            d = new Date(today + 'T' + t);
            if (isNaN(d)) return t;
        }
        return d.toLocaleTimeString('en-US', {hour:'2-digit', minute:'2-digit', hour12:true});
    } catch(e) { return t; }
}

function empUpdateAttUI() {
    var st     = _empAttState;
    var dot    = document.getElementById('empAttDot');
    var stTxt  = document.getElementById('empAttStatusText');
    var timLn  = document.getElementById('empAttTimeLine');
    var btnIn  = document.getElementById('empBtnCheckIn');
    var btnOut = document.getElementById('empBtnCheckOut');
    var wClosed= document.getElementById('empAttWindowClosed');

    if (!btnIn || !btnOut) return;

    function setBtn(btn, active) {
        btn.disabled = !active;
        btn.style.opacity = active ? '1' : '0.35';
        btn.style.cursor  = active ? 'pointer' : 'not-allowed';
    }

    if (st.punchedIn && st.punchedOut) {
        if (dot)   { dot.style.background = '#22c55e'; dot.style.boxShadow = '0 0 0 4px rgba(34,197,94,0.2)'; }
        if (stTxt) { stTxt.textContent = '✓ Day Complete'; stTxt.style.color = '#22c55e'; }
        var ciT = st.checkInTime  ? empFmtTime(st.checkInTime)  : '—';
        var coT = st.checkOutTime ? empFmtTime(st.checkOutTime) : '—';
        if (timLn) timLn.textContent = 'In: ' + ciT + '  ·  Out: ' + coT;
        var ci = document.getElementById('empCiTime'); if(ci) ci.textContent = ciT;
        var co = document.getElementById('empCoTime'); if(co) co.textContent = coT;
        setBtn(btnIn, false); setBtn(btnOut, false);
        if (wClosed) wClosed.style.display = 'none';

    } else if (st.punchedIn && !st.punchedOut) {
        if (dot)   { dot.style.background = '#f59e0b'; dot.style.boxShadow = '0 0 0 4px rgba(245,158,11,0.2)'; }
        if (stTxt) { stTxt.textContent = 'Working...'; stTxt.style.color = '#f59e0b'; }
        var ciT2 = st.checkInTime ? empFmtTime(st.checkInTime) : '—';
        if (timLn) timLn.textContent = 'In: ' + ciT2 + '  ·  Check out when done';
        var ci2 = document.getElementById('empCiTime'); if(ci2) ci2.textContent = ciT2;
        var co2 = document.getElementById('empCoTime'); if(co2) co2.textContent = '—';
        setBtn(btnIn, false);
        setBtn(btnOut, st.windowOpen);
        if (wClosed) wClosed.style.display = 'none';

    } else if (st.windowOpen) {
        if (dot)   { dot.style.background = '#22c55e'; dot.style.boxShadow = '0 0 0 4px rgba(34,197,94,0.2)'; }
        if (stTxt) { stTxt.textContent = 'Window Open — Check In Now'; stTxt.style.color = '#22c55e'; }
        if (timLn) timLn.textContent = '';
        var ci3 = document.getElementById('empCiTime'); if(ci3) ci3.textContent = '—';
        var co3 = document.getElementById('empCoTime'); if(co3) co3.textContent = '—';
        setBtn(btnIn, true); setBtn(btnOut, false);
        if (wClosed) wClosed.style.display = 'none';

    } else {
        if (dot)   { dot.style.background = '#6b7280'; dot.style.boxShadow = '0 0 0 4px rgba(107,114,128,0.12)'; }
        if (stTxt) { stTxt.textContent = 'Window Closed'; stTxt.style.color = 'var(--text-3)'; }
        if (timLn) timLn.textContent = '';
        var ci4 = document.getElementById('empCiTime'); if(ci4) ci4.textContent = '—';
        var co4 = document.getElementById('empCoTime'); if(co4) co4.textContent = '—';
        setBtn(btnIn, false); setBtn(btnOut, false);
        if (wClosed) {
            wClosed.style.display = 'block';
            wClosed.textContent = st.windowMsg || 'Window not open yet. Admin will activate it.';
        }
    }
}

function empShowAttMsg(msg, type) {
    var el = document.getElementById('empAttMsg');
    if (!el) return;
    el.style.display = 'block';
    el.textContent   = msg;
    el.style.background = type === 'success' ? 'rgba(34,197,94,0.12)'   : 'rgba(239,68,68,0.12)';
    el.style.color      = type === 'success' ? '#22c55e'                 : '#ef4444';
    el.style.border     = type === 'success' ? '1px solid rgba(34,197,94,0.3)' : '1px solid rgba(239,68,68,0.3)';
    setTimeout(function(){ el.style.display = 'none'; }, 5000);
}

function empLoadAttStatus() {
    // 1. Check window
    jQuery.post(ajaxurl, {action:'dit_get_attendance_window', nonce}, function(wRes) {
        if (wRes.success) {
            _empAttState.windowOpen = !!wRes.data.checkin_open;
            _empAttState.windowMsg  = wRes.data.msg || '';
        }
        // 2. Check today's punch state
        jQuery.post(ajaxurl, {action:'dit_emp_dashboard', nonce}, function(dRes) {
            if (dRes.success) {
                var d = dRes.data;
                _empAttState.punchedIn   = !!d.punched_in;
                _empAttState.punchedOut  = !!d.punched_out;
                _empAttState.checkInTime = d.check_in_time || null;
                // Get checkout time from attendance log if punched out
                if (d.punched_out) {
                    jQuery.post(ajaxurl, {action:'dit_get_my_attendance', nonce, month: new Date().toISOString().slice(0,7)}, function(aRes) {
                        if (aRes.success && aRes.data.records.length) {
                            var today = new Date().toISOString().split('T')[0];
                            var rec = aRes.data.records.find(function(r){ return r.date === today; });
                            if (rec && rec.check_out && rec.check_out !== '-') {
                                _empAttState.checkOutTime = rec.check_out;
                            }
                        }
                        empUpdateAttUI();
                    });
                } else {
                    empUpdateAttUI();
                }
            } else {
                empUpdateAttUI();
            }
        });
    });
}

function empDoCheckIn() {
    var btn = document.getElementById('empBtnCheckIn');
    if (btn) btn.disabled = true;
    jQuery.post(ajaxurl, {action:'dit_punch_in', nonce}, function(res) {
        if (res.success) {
            _empAttState.punchedIn   = true;
            _empAttState.punchedOut  = false;
            _empAttState.checkInTime = res.data.time || null;
            empShowAttMsg('✔ Checked In at ' + empFmtTime(res.data.time), 'success');
            empUpdateAttUI();
            loadEmpDashboard();
        } else {
            empShowAttMsg(res.data.msg || 'Check-In failed.', 'error');
            empUpdateAttUI();
        }
    }).fail(function(){
        empShowAttMsg('Connection error. Try again.', 'error');
        empUpdateAttUI();
    });
}

function empDoCheckOut() {
    var btn = document.getElementById('empBtnCheckOut');
    if (btn) btn.disabled = true;
    jQuery.post(ajaxurl, {action:'dit_punch_out', nonce}, function(res) {
        if (res.success) {
            _empAttState.punchedIn  = true;
            _empAttState.punchedOut = true;
            empShowAttMsg('✔ ' + (res.data.msg || 'Checked Out successfully.'), 'success');
            // Reload to get checkout time
            empLoadAttStatus();
            loadEmpDashboard();
        } else {
            empShowAttMsg(res.data.msg || 'Check-Out failed.', 'error');
            empUpdateAttUI();
        }
    }).fail(function(){
        empShowAttMsg('Connection error. Try again.', 'error');
        empUpdateAttUI();
    });
}

// Init attendance status on load
empLoadAttStatus();


// ===== LIVE DASHBOARD CLOCK =====
(function dashClock(){
    function tick(){
        var tz  = localStorage.getItem('dit_emp_timezone') || Intl.DateTimeFormat().resolvedOptions().timeZone;
        var now = new Date();
        try {
            var hm  = now.toLocaleTimeString('en-US',{timeZone:tz,hour:'2-digit',minute:'2-digit',hour12:true});
            var day = now.toLocaleDateString('en-US',{timeZone:tz,weekday:'long',month:'long',day:'numeric'});
            var el  = document.getElementById('empDashLiveTime'); if(el) el.textContent = hm;
            var de  = document.getElementById('empDashLiveDay');  if(de) de.textContent = day;
        } catch(e){}
    }
    tick(); setInterval(tick, 1000);
})();

// ===================================================
// ===== MY ATTENDANCE =====
// ===================================================
function initMyAttendance() {
    const mf = document.getElementById('myAttMonth');
    if (mf) {
        const t = new Date();
        mf.value = t.getFullYear() + '-' + String(t.getMonth()+1).padStart(2,'0');
    }
    loadMyAttendance();
}

function loadMyAttendance() {
    const mf    = document.getElementById('myAttMonth');
    const tb    = document.getElementById('myAttBody');
    if (!tb || !mf) return;

    // Always ensure month is set
    if (!mf.value) {
        const t = new Date();
        mf.value = t.getFullYear() + '-' + String(t.getMonth()+1).padStart(2,'0');
    }
    const month = mf.value;

    tb.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:24px;color:var(--text-3)">Loading...</td></tr>';

    jQuery.post(ajaxurl, {action:'dit_get_my_attendance', nonce, month}, function(res) {
        if (!res.success || !res.data.records.length) {
            tb.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:30px;color:var(--text-3)">No records found for this month.</td></tr>';
            // reset summary
            const sp = document.getElementById('myAttPresent'); if(sp) sp.textContent='Present: 0';
            const sa = document.getElementById('myAttAbsent');  if(sa) sa.textContent='Absent: 0';
            const sd = document.getElementById('myAttDays');    if(sd) sd.textContent='Total: 0';
            return;
        }
        const recs = res.data.records;
        let present=0, absent=0;
        const sc = {present:'#22c55e', absent:'#ef4444', late:'#f59e0b', leave:'var(--accent)'};
        const sl = {present:'Present', absent:'Absent', late:'Late', leave:'On Leave'};

        recs.forEach(r => {
            if (r.status==='present'||r.status==='late') present++;
            else if (r.status==='absent') absent++;
        });

        const spEl = document.getElementById('myAttPresent'); if(spEl) spEl.textContent='Present: '+present;
        const saEl = document.getElementById('myAttAbsent');  if(saEl) saEl.textContent='Absent: '+absent;
        const sdEl = document.getElementById('myAttDays');    if(sdEl) sdEl.textContent='Total: '+recs.length;
        

        const fmtTime = t => {
            if (!t||t==='-') return '—';
            try { const d=new Date(t); if(!isNaN(d)) return d.toLocaleTimeString([],{hour:'2-digit',minute:'2-digit'}); } catch(e){}
            return t;
        };

        tb.innerHTML = recs.map(r => {
            const dt      = new Date(r.date + 'T00:00:00');
            const dayName = dt.toLocaleDateString('en-US',{weekday:'short'});
            const dateFmt = dt.toLocaleDateString('en-US',{month:'short',day:'numeric'});
            const color   = sc[r.status] || 'var(--text-2)';
            const label   = sl[r.status] || (r.status||'—');
            const isWeekend = dt.getDay()===0||dt.getDay()===6;
            return `<tr style="${isWeekend?'opacity:.55':''}">
                <td style="font-family:'JetBrains Mono',monospace;font-size:12px">${dateFmt}</td>
                <td style="font-size:12px;color:var(--text-3)">${dayName}</td>
                <td><span style="display:inline-flex;align-items:center;gap:4px;background:${color}18;border:1px solid ${color}44;color:${color};font-size:11px;font-weight:700;padding:3px 9px;border-radius:20px">
                    <span style="width:5px;height:5px;border-radius:50%;background:${color};display:inline-block"></span>${label}</span></td>
                <td style="font-family:'JetBrains Mono',monospace;font-size:12px;color:#22c55e">${fmtTime(r.check_in)}</td>
                <td style="font-family:'JetBrains Mono',monospace;font-size:12px;color:var(--accent)">${fmtTime(r.check_out)}</td>
                <td style="font-family:'JetBrains Mono',monospace;font-size:12px;color:var(--text-2)">${r.hours&&r.hours!=='-'?r.hours:'—'}</td>
            </tr>`;
        }).join('');
    });
}

// ===================================================
// ===== TIMEZONE SETTINGS =====
// ===================================================
const _TZ_KEY = 'dit_emp_timezone';
let _tzInterval = null;

// All major timezones with friendly labels
const _TZ_LIST = [
    ['Pacific/Midway',       'UTC-11 — Midway Island'],
    ['Pacific/Honolulu',     'UTC-10 — Hawaii'],
    ['America/Anchorage',    'UTC-9  — Alaska'],
    ['America/Los_Angeles',  'UTC-8  — Pacific Time (US)'],
    ['America/Denver',       'UTC-7  — Mountain Time (US)'],
    ['America/Chicago',      'UTC-6  — Central Time (US)'],
    ['America/New_York',     'UTC-5  — Eastern Time (US)'],
    ['America/Caracas',      'UTC-4  — Caracas'],
    ['America/Sao_Paulo',    'UTC-3  — Sao Paulo'],
    ['Atlantic/South_Georgia','UTC-2 — South Georgia'],
    ['Atlantic/Azores',      'UTC-1  — Azores'],
    ['Europe/London',        'UTC+0  — London / GMT'],
    ['Europe/Paris',         'UTC+1  — Paris / Berlin / Rome'],
    ['Europe/Helsinki',      'UTC+2  — Helsinki / Cairo'],
    ['Europe/Moscow',        'UTC+3  — Moscow'],
    ['Asia/Dubai',           'UTC+4  — Dubai / Abu Dhabi'],
    ['Asia/Karachi',         'UTC+5  — Karachi / Islamabad'],
    ['Asia/Kolkata',         'UTC+5:30 — India (IST)'],
    ['Asia/Dhaka',           'UTC+6  — Dhaka'],
    ['Asia/Bangkok',         'UTC+7  — Bangkok / Jakarta'],
    ['Asia/Shanghai',        'UTC+8  — Beijing / Singapore'],
    ['Asia/Tokyo',           'UTC+9  — Tokyo / Seoul'],
    ['Australia/Sydney',     'UTC+10 — Sydney'],
    ['Pacific/Auckland',     'UTC+12 — Auckland'],
];

function initTimezone() {
    // Populate select
    const sel = document.getElementById('tzSelect');
    if (sel && sel.options.length <= 1) {
        _TZ_LIST.forEach(([tz, label]) => {
            const opt = document.createElement('option');
            opt.value = tz;
            opt.textContent = label;
            sel.appendChild(opt);
        });
    }

    // Load saved timezone
    const saved = localStorage.getItem(_TZ_KEY) || '';
    if (sel && saved) sel.value = saved;

    // Start live clock
    if (_tzInterval) clearInterval(_tzInterval);
    _tzTick();
    _tzInterval = setInterval(_tzTick, 1000);
}

function _tzTick() {
    const saved = localStorage.getItem(_TZ_KEY) || Intl.DateTimeFormat().resolvedOptions().timeZone;
    try {
        const now    = new Date();
        const timeFull = now.toLocaleTimeString('en-US', {timeZone: saved, hour:'2-digit', minute:'2-digit', second:'2-digit', hour12: true});
        const parts    = timeFull.match(/^(\d+):(\d+):(\d+)\s*(AM|PM)$/i);
        const hm       = parts ? parts[1] + ':' + parts[2] : '--:--';
        const ampm     = parts ? parts[4].toUpperCase() : '';
        const dayStr   = now.toLocaleDateString('en-US', {timeZone: saved, weekday:'long'});
        const dtStr    = now.toLocaleDateString('en-US', {timeZone: saved, year:'numeric', month:'long', day:'numeric'});
        const offset   = _tzGetOffset(saved, now);

        const el = document.getElementById('tzLiveTime');   if(el) el.textContent = hm;
        const ae = document.getElementById('tzLiveAmpm');   if(ae) ae.textContent = ampm;
        const dy = document.getElementById('tzLiveDay');    if(dy) dy.textContent = dayStr;
        const de = document.getElementById('tzLiveDate');   if(de) de.textContent = dtStr;
        const ne = document.getElementById('tzLiveName');   if(ne) ne.textContent = saved + (offset ? '  ·  ' + offset : '');
    } catch(e) { console.warn('TZ tick error:', e); }
}

function _tzGetOffset(tz, date) {
    try {
        const d = new Date(date);
        const utcStr = d.toLocaleString('en-US', {timeZone:'UTC'});
        const tzStr  = d.toLocaleString('en-US', {timeZone: tz});
        const diff   = (new Date(tzStr) - new Date(utcStr)) / 60000;
        const sign   = diff >= 0 ? '+' : '-';
        const h      = Math.floor(Math.abs(diff)/60);
        const m      = Math.abs(diff)%60;
        return 'UTC' + sign + String(h).padStart(2,'0') + ':' + String(m).padStart(2,'0');
    } catch(e) { return ''; }
}

function tzPreview() {
    const sel = document.getElementById('tzSelect');
    const box = document.getElementById('tzPreviewBox');
    const pre = document.getElementById('tzPreviewTime');
    if (!sel?.value) { if(box) box.style.display='none'; return; }
    try {
        const t = new Date().toLocaleTimeString('en-US', {timeZone: sel.value, hour:'2-digit', minute:'2-digit', second:'2-digit', hour12:true});
        if(pre) pre.textContent = t + '  —  ' + sel.value;
        if(box) box.style.display='block';
    } catch(e) { if(box) box.style.display='none'; }
}

function tzSave() {
    const sel = document.getElementById('tzSelect');
    const msg = document.getElementById('tzSaveMsg');
    const tz  = sel?.value || '';
    if (tz) localStorage.setItem(_TZ_KEY, tz);
    else    localStorage.removeItem(_TZ_KEY);
    if(msg) {
        msg.style.display='block';
        msg.textContent = tz ? ('✔ Timezone saved: ' + tz) : '✔ Reset to device timezone.';
        msg.style.background='rgba(34,197,94,0.12)'; msg.style.color='#22c55e'; msg.style.border='1px solid rgba(34,197,94,0.3)';
        setTimeout(()=>{ msg.style.display='none'; }, 3500);
    }
    _tzTick();
}

// ===== REAL-TIME SMART POLLING =====
// Polls a lightweight endpoint every 5s. If version changes → reload data.
// Also monitors attendance window state for instant open/close feedback.
(function startRealtimePolling() {
    var _lastVersion    = 0;
    var _lastWindowOpen = null;
    var _pollCount      = 0;

    function poll() {
        jQuery.post(ajaxurl, {action: 'dit_data_stamp', nonce}, function(res) {
            // Handle nonce expired — refresh and keep polling silently
            if (!res.success && res.data) {
                if (res.data.nonce_expired && res.data.new_nonce) {
                    // Silently update nonce — no page reload needed
                    nonce = res.data.new_nonce;
                    if (window.DIT) window.DIT._refreshNonce(res.data.new_nonce);
                    return; // skip this poll cycle, next one will work
                }
                if (res.data.redirect) {
                    // User logged out on server — redirect to login
                    window.location.href = res.data.redirect;
                    return;
                }
                return;
            }
            if (!res.success) return;
            var d = res.data;
            _pollCount++;

            // ---- Version change: admin updated data ----
            if (_lastVersion !== 0 && d.version !== _lastVersion) {
                // Reload dashboard silently
                loadEmpDashboard();
                // If on tasks page, reload tasks
                if (document.getElementById('emp-page-tasks').classList.contains('active')) {
                    loadMyTasks();
                }
                // If on leave page, reload leaves
                if (document.getElementById('emp-page-leave').classList.contains('active')) {
                    loadMyLeaves();
                }
                // If on salary page, reload salary
                if (document.getElementById('emp-page-salary').classList.contains('active')) {
                    loadSalary();
                }
                // Flash the stat cards to indicate live update
                document.querySelectorAll('.stat-card').forEach(function(c) {
                    c.classList.remove('data-refreshed');
                    void c.offsetWidth; // trigger reflow
                    c.classList.add('data-refreshed');
                });
            }

            // ---- Attendance window state changed ----
            var windowNowOpen = !!d.window_open;
            if (_lastWindowOpen !== null && windowNowOpen !== _lastWindowOpen) {
                // Window just opened or closed — update attendance UI immediately
                _empAttState.windowOpen = windowNowOpen;
                empUpdateAttUI();
                if (windowNowOpen) {
                    showEmpToast('✅ Attendance window is now OPEN!', 'success');
                    // Flash the check-in button area
                    var card = document.querySelector('.card');
                    if (card) card.classList.add('window-just-opened');
                } else {
                    showEmpToast('🔒 Attendance window has closed.', 'info');
                }
            }
            // Sync window state always
            _empAttState.windowOpen = windowNowOpen;
            empUpdateAttUI();

            _lastVersion    = d.version;
            _lastWindowOpen = windowNowOpen;
        });
    }

    // Initial values after first load
    setTimeout(function() {
        jQuery.post(ajaxurl, {action: 'dit_data_stamp', nonce}, function(res) {
            if (res.success) {
                _lastVersion    = res.data.version;
                _lastWindowOpen = !!res.data.window_open;
            }
        });
    }, 2000);

    // Poll every 5 seconds
    setInterval(poll, 5000);

    // Also do a full dashboard refresh every 60s as fallback
    setInterval(function() {
        loadEmpDashboard();
    }, 60000);
})();

// ===== WHATSAPP SETTINGS =====
function saveWASettings() {
    var phone  = (document.getElementById('waPhone')  || {}).value || '';
    var apikey = (document.getElementById('waApiKey') || {}).value || '';
    var msg    = document.getElementById('waMsg');
    if (!phone || !apikey) {
        if (msg) { msg.style.display='block'; msg.textContent='Please enter both your WhatsApp number and API key.'; msg.style.background='var(--red-dim)'; msg.style.color='var(--red)'; }
        return;
    }
    jQuery.post(ajaxurl, {action:'dit_save_wa_settings', nonce, wa_phone:phone, wa_apikey:apikey}, function(res) {
        if (msg) {
            msg.style.display = 'block';
            msg.textContent   = res.data.msg || (res.success ? 'Saved!' : 'Error saving settings.');
            msg.style.background = res.success ? 'var(--green-dim)' : 'var(--red-dim)';
            msg.style.color      = res.success ? 'var(--green)' : 'var(--red)';
            msg.style.border     = '1px solid '+(res.success ? 'rgba(16,185,129,.2)' : 'rgba(239,68,68,.2)');
        }
        var badge = document.getElementById('waBadge');
        if (res.success && badge) badge.style.display = 'inline-flex';
    });
}

// Show WA connected badge on load if already set
(function() {
    var phone  = document.getElementById('waPhone');
    var apikey = document.getElementById('waApiKey');
    var badge  = document.getElementById('waBadge');
    if (phone && apikey && badge && phone.value && apikey.value) {
        badge.style.display = 'inline-flex';
    }
})();

// ===== INIT =====
loadEmpDashboard();

</script>
</body>
</html>
