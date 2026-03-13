<?php
/**
 * Template Name: Admin Dashboard
 */
// No-cache: always serve fresh HTML so nonce + data are never stale
header('Cache-Control: no-cache, no-store, must-revalidate, private');
header('Pragma: no-cache');
header('Expires: 0');
header('Vary: Cookie');

if (!is_user_logged_in()) { wp_redirect(home_url('/login/')); exit; }
$user = wp_get_current_user();
$user_roles = (array)$user->roles;
if (!in_array('dit_ceo', $user_roles) && !in_array('administrator', $user_roles) && !in_array('dit_head', $user_roles)) {
    wp_redirect(home_url('/dit-employee/')); exit;
}
$is_ceo     = in_array('dit_ceo', $user_roles) || in_array('administrator', $user_roles);
$is_head    = in_array('dit_head', $user_roles) && !$is_ceo; // head but not CEO
$company_id       = get_user_meta($user->ID, 'dit_company_id', true);
$company_name     = $company_id ? get_the_title($company_id) : get_option('dit_company_name', 'DI Tech Solutions');
$company_industry = $company_id ? get_post_meta($company_id, '_industry', true) : '';
$company_phone    = $company_id ? get_post_meta($company_id, '_phone', true) : '';
$company_address  = $company_id ? get_post_meta($company_id, '_address', true) : '';
$company_wa       = get_option('dit_wa_company_number', '');
$initials         = strtoupper(substr($user->display_name, 0, 1) . (strpos($user->display_name, ' ') !== false ? substr($user->display_name, strpos($user->display_name, ' ') + 1, 1) : ''));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo esc_html($company_name); ?> — Admin Portal | DI TECH PORTAL v10</title>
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
@media(max-width:900px){
  #attAdminGrid { grid-template-columns: 1fr !important; }
}
@media(max-width:768px){
  div[style*="grid-template-columns:1fr 1fr 1fr"]{grid-template-columns:1fr 1fr !important}
  div[style*="grid-template-columns:repeat(3"]{grid-template-columns:1fr 1fr !important}
  div[style*="grid-template-columns:repeat(4"]{grid-template-columns:1fr 1fr !important}
  div[style*="grid-template-columns:1fr 1fr"]:not(.emp-dash-grid):not(.punch-btns):not(.stats-row){
    grid-template-columns:1fr !important;
  }
  .dit-content *{max-width:100%;box-sizing:border-box !important}
  .table-wrap *{max-width:none !important}
}

.day-tab{padding:5px 13px;border-radius:20px;font-size:12px;font-weight:600;cursor:pointer;border:1px solid var(--border);background:var(--bg-input);color:var(--text-2);transition:all .18s;font-family:inherit}
.day-tab:hover{border-color:var(--accent);color:var(--accent)}
.day-tab.active{background:var(--accent);border-color:var(--accent);color:#fff}
.day-tab.has-windows{border-color:var(--green);color:var(--green)}
.day-tab.has-windows.active{background:var(--green);border-color:var(--green);color:#fff}
.day-tab.day-off{opacity:.45}
.aw-tab{padding:5px 13px;border-radius:20px;font-size:12px;font-weight:600;cursor:pointer;border:1px solid var(--border);background:var(--bg-input);color:var(--text-2);transition:all .18s;font-family:inherit}
.aw-tab:hover{border-color:var(--accent);color:var(--accent)}
.aw-tab.active{background:var(--accent);border-color:var(--accent);color:#fff}
.window-row{display:grid;grid-template-columns:1fr 1fr 1fr auto;gap:10px;align-items:end;background:var(--bg-card);border:1px solid var(--border);border-radius:8px;padding:10px 12px}
.window-row label{font-size:10px;font-weight:700;color:var(--text-3);text-transform:uppercase;letter-spacing:.05em;display:block;margin-bottom:4px}
.window-row input[type=time]{width:100%;background:var(--bg-input);border:1px solid var(--border);border-radius:6px;padding:7px 10px;color:var(--text-1);font-size:12px;font-family:'JetBrains Mono',monospace;outline:none;transition:border .18s}
.window-row input[type=time]:focus{border-color:var(--accent)}
.window-ampm{font-size:10px;font-weight:700;margin-top:2px;font-family:'JetBrains Mono',monospace}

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
            <span>Admin Portal v10</span>
        </div>
    </div>
    <nav class="sb-nav">
        <div class="sb-section">
            <div class="sb-section-label">Main</div>
            <button class="nav-item active" data-page="overview">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                Dashboard
            </button>
            <button class="nav-item" data-page="employees">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                Employees
                <span class="nav-badge zero" id="nb-emp">0</span>
            </button>

        </div>
        <div class="sb-section">
            <div class="sb-section-label">Management</div>
            <button class="nav-item" data-page="attendance">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/><polyline points="9 16 11 18 15 14"/></svg>
                Attendance
                <span class="nav-badge zero" id="nb-present">0</span>
            </button>
            <button class="nav-item" data-page="tasks">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                Tasks
            </button>
            <button class="nav-item" data-page="leaves">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg>
                Leave Requests
                <span class="nav-badge zero" id="nb-leave">0</span>
            </button>
            <button class="nav-item" data-page="payroll">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                Payroll
            </button>
            <button class="nav-item" data-page="announcements">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                Announcements
            </button>
            <button class="nav-item" data-page="hiring">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                Hiring
            </button>
            <button class="nav-item" data-page="expenses">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                Expenses
            </button>
        </div>
        <div class="sb-section">
            <div class="sb-section-label">System</div>
            <?php if ($is_ceo): ?>
            <button class="nav-item" data-page="company">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                Company Settings
                <span class="role-badge-ceo" style="margin-left:auto;font-size:9px">CEO</span>
            </button>
            <?php endif; ?>
            <button class="nav-item" data-page="admin-profile">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                My Profile
            </button>
        </div>
    </nav>
    <div class="sb-user">
        <div class="u-avatar"><?php echo esc_html($initials ?: 'U'); ?></div>
        <div class="u-info">
            <strong><?php echo esc_html($user->display_name); ?></strong>
            <span><?php echo $is_head ? 'Dept. Head' : 'CEO — Admin'; ?></span>
        </div>
        <a href="#" onclick="if(typeof DIT!=='undefined'&&DIT.logout){DIT.logout();}else{window.location.href='<?php echo esc_url(wp_nonce_url(home_url('/?dit_do_logout=1'), 'dit_logout')); ?>';}return false;" class="logout-btn" title="Sign Out">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        </a>
    </div>
</aside>

<!-- MAIN -->
<div class="dit-main">
    <!-- TOPBAR -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
    <header class="dit-topbar">
        <div style="display:flex;align-items:center;gap:12px">
            <button class="menu-toggle" onclick="toggleSidebar()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:24px;height:24px"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
            <h2 class="topbar-title" id="pageTitle">Dashboard</h2>
        </div>
        <div class="topbar-right">
            <div class="topbar-clock-wrap" style="display:flex;align-items:center;gap:5px;font-family:'JetBrains Mono',monospace;background:var(--bg-input);border:1px solid var(--border);border-radius:6px;padding:5px 11px;color:var(--text-2)">
                <svg class="topbar-clock-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:12px;height:12px;color:var(--accent);flex-shrink:0"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <span id="adminLiveClock" style="font-size:12px;font-weight:600;letter-spacing:.02em;white-space:nowrap">--:-- --</span>
                <span id="adminLiveDate" class="topbar-clock-date" style="font-size:10px;color:var(--text-3);margin-left:4px;white-space:nowrap"></span>
            </div>
            <button class="dit-theme-btn" id="adminThemeToggle" onclick="ditToggleTheme()" title="Toggle Dark/Light Mode" style="position:relative;width:52px;height:28px;border-radius:99px;border:1.5px solid var(--border-l);background:var(--bg-input);cursor:pointer;padding:0;transition:all .2s;flex-shrink:0">
                <span id="themeTrack" style="position:absolute;inset:0;border-radius:99px;transition:background .3s"></span>
                <span id="themeThumb" style="position:absolute;top:3px;left:3px;width:20px;height:20px;border-radius:50%;background:#fff;box-shadow:0 1px 4px rgba(0,0,0,0.3);transition:transform .3s,background .3s;display:flex;align-items:center;justify-content:center;font-size:11px">🌙</span>
            </button>
            <div class="notif-wrap">
                <button class="notif-btn" id="notifBtn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    <span class="notif-dot" id="notifDot"></span>
                </button>
                <div class="notif-dropdown" id="notifDropdown">
                    <div class="notif-head">Notifications</div>
                    <div id="notifList"><div class="notif-item" style="color:var(--text-3)">No new notifications.</div></div>
                </div>
            </div>
        </div>
    </header>

    <!-- CONTENT -->
    <main class="dit-content">

        <!-- PAGE: OVERVIEW -->
        <div class="dit-page active" id="page-overview">
            <div class="stats-row" id="overviewStats">
                <div class="stat-card"><div class="stat-icon orange"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div><div class="stat-info"><h3 id="stat-total">—</h3><p>Total Employees</p></div></div>
                <div class="stat-card"><div class="stat-icon yellow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></div><div class="stat-info"><h3 id="stat-leaves">—</h3><p>Pending Leaves</p></div></div>
                <div class="stat-card"><div class="stat-icon blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg></div><div class="stat-info"><h3 id="stat-jobs">—</h3><p>Open Positions</p></div></div>
                <div class="stat-card"><div class="stat-icon orange"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div><div class="stat-info"><h3 id="stat-payroll">—</h3><p>Total Salary/Mo</p></div></div>
            </div>

            <div class="grid-2">
                <!-- Attendance Chart -->
                <div class="card" style="margin-bottom:0">
                    <div class="card-header">
                        <span class="card-title">
                            <svg viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2" style="width:15px;height:15px"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            Employee Attendance
                        </span>
                        <span id="adminAttMonthLabel" style="font-size:11px;color:var(--text-3);font-family:'JetBrains Mono',monospace"></span>
                    </div>
                    <div class="card-body" style="padding:16px 18px 18px">
                        <!-- Vertical bars -->
                        <div id="adminAttChartWrap" style="display:flex;align-items:flex-end;justify-content:flex-start;gap:6px;height:150px;margin-bottom:6px;padding:0 2px;overflow-x:auto">
                            <div style="color:var(--text-3);font-size:12px;padding:20px 0">Loading...</div>
                        </div>
                        <!-- X labels -->
                        <div id="adminAttChartLabels" style="display:flex;justify-content:flex-start;gap:6px;padding:0 2px;margin-bottom:14px;overflow:hidden"></div>
                        <!-- Divider -->
                        <div style="height:1px;background:var(--border);margin-bottom:12px"></div>
                        <!-- Legend -->
                        <div style="display:flex;gap:14px;flex-wrap:wrap">
                            <div style="display:flex;align-items:center;gap:5px;font-size:11px;color:var(--text-3)"><span style="width:9px;height:9px;border-radius:3px;background:#22c55e;display:inline-block"></span>Good (≥90%)</div>
                            <div style="display:flex;align-items:center;gap:5px;font-size:11px;color:var(--text-3)"><span style="width:9px;height:9px;border-radius:3px;background:#f59e0b;display:inline-block"></span>Average (75–89%)</div>
                            <div style="display:flex;align-items:center;gap:5px;font-size:11px;color:var(--text-3)"><span style="width:9px;height:9px;border-radius:3px;background:#f43f5e;display:inline-block"></span>Low (&lt;75%)</div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="card" style="margin-bottom:0">
                    <div class="card-header"><span class="card-title">Recent Activity</span></div>
                    <div class="card-body"><div class="activity-list" id="recentActivity"><div class="a-item"><div class="a-dot green"></div><div><div class="a-text">Dashboard loaded successfully.</div><div class="a-time">Just now</div></div></div></div></div>
                </div>
            </div>

            <div class="grid-2" style="margin-top:16px">
                <!-- Quick Actions -->
                <div class="card">
                    <div class="card-header"><span class="card-title">Quick Actions</span></div>
                    <div class="card-body">
                        <div class="quick-grid">
                            <div class="quick-card" onclick="openModal('modal-add-employee')"><div class="qc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg></div><h4>Add Employee</h4><p>Add new team member</p></div>
                            <div class="quick-card" onclick="openModal('modal-assign-task')"><div class="qc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></div><h4>Assign Task</h4><p>Send task to employee</p></div>
                            <div class="quick-card" onclick="openModal('modal-announcement')"><div class="qc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg></div><h4>Announcement</h4><p>Broadcast to all staff</p></div>
                            <div class="quick-card" onclick="switchPage('payroll')"><div class="qc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div><h4>Run Payroll</h4><p>Process this month</p></div>
                        </div>
                    </div>
                </div>

                <!-- Salary & Expense Chart -->
                <div class="card" style="margin-bottom:0">
                    <div class="card-header">
                        <span class="card-title">
                            <svg viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2" style="width:15px;height:15px"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                            Salary & Expenses
                        </span>
                        <div style="display:flex;gap:10px">
                            <div style="display:flex;align-items:center;gap:4px;font-size:11px;color:var(--text-3)"><span style="width:9px;height:9px;border-radius:3px;background:#60a5fa;display:inline-block"></span>Salary Budget</div>
                            <div style="display:flex;align-items:center;gap:4px;font-size:11px;color:var(--text-3)"><span style="width:9px;height:9px;border-radius:3px;background:#f59e0b;display:inline-block"></span>Expenses</div>
                        </div>
                    </div>
                    <div class="card-body" style="padding:16px 18px 18px">
                        <!-- Grouped vertical bars -->
                        <div id="adminFinChartWrap" style="display:flex;align-items:flex-end;justify-content:space-between;gap:6px;height:150px;margin-bottom:6px;padding:0 2px">
                            <div style="color:var(--text-3);font-size:12px;padding:20px 0">Loading...</div>
                        </div>
                        <!-- X labels -->
                        <div id="adminFinChartLabels" style="display:flex;justify-content:space-between;padding:0 2px;margin-bottom:14px"></div>
                        <!-- Divider -->
                        <div style="height:1px;background:var(--border);margin-bottom:12px"></div>
                        <!-- Totals row -->
                        <div style="display:flex;gap:20px">
                            <div>
                                <div id="adminFinSalaryTotal" style="font-family:'JetBrains Mono',monospace;font-size:16px;font-weight:800;color:#60a5fa">—</div>
                                <div style="font-size:10px;color:var(--text-3);text-transform:uppercase;letter-spacing:.06em;margin-top:1px">Monthly Salary Budget</div>
                            </div>
                            <div style="width:1px;background:var(--border)"></div>
                            <div>
                                <div id="adminFinExpTotal" style="font-family:'JetBrains Mono',monospace;font-size:16px;font-weight:800;color:#f59e0b">—</div>
                                <div style="font-size:10px;color:var(--text-3);text-transform:uppercase;letter-spacing:.06em;margin-top:1px">This Month Expenses</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Leaves -->
            <div style="margin-top:16px">
                <div class="card">
                    <div class="card-header">
                        <span class="card-title">Pending Leave Requests</span>
                        <button class="btn btn-outline btn-sm" onclick="switchPage('leaves')">View All</button>
                    </div>
                    <div class="card-body" style="padding:0">
                        <table style="width:100%">
                            <thead><tr><th>Employee</th><th>Type</th><th>Days</th><th>Action</th></tr></thead>
                            <tbody id="dashLeaveTable"><tr><td colspan="4"><div class="empty"><p>Loading...</p></div></td></tr></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- PAGE: EMPLOYEES -->
        <div class="dit-page" id="page-employees">
            <div class="card">
                <div class="card-header">
                    <span class="card-title">All Employees</span>
                    <div style="display:flex;gap:8px">
                        <button class="btn btn-outline btn-sm" onclick="exportCSV()">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                            Export
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="confirmBulkDeleteEmployees()" title="Delete all employees permanently">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                            Delete All
                        </button>
                        <button class="btn btn-primary btn-sm" onclick="openModal('modal-add-employee')">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            <span class="btn-label">Add Employee</span>
                        </button>
                    </div>
                </div>
                <div class="card-body" style="padding:0">
                    <div class="table-wrap">
                        <table>
                            <thead><tr><th>Employee</th><th>Department</th><th>Designation</th><th>Employee ID</th><th>Status</th><th>Action</th></tr></thead>
                            <tbody id="employeeTableBody"><tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text-3)">Loading employees...</td></tr></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>


        <!-- PAGE: TASKS -->
        <div class="dit-page" id="page-tasks">
            <div class="card">
                <div class="card-header">
                    <span class="card-title">Task Management</span>
                    <button class="btn btn-primary btn-sm" onclick="openModal('modal-assign-task')">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            <span class="btn-label">Assign Task</span>
                        </button>
                </div>
                <div class="card-body" style="padding:0">
                    <div class="table-wrap">
                        <table>
                            <thead><tr><th>Task</th><th>Assigned To</th><th>Priority</th><th>Due Date</th><th>Status</th><th>Action</th></tr></thead>
                            <tbody id="tasksTableBody"><tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text-3)">Loading tasks...</td></tr></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- PAGE: LEAVES -->
        <div class="dit-page" id="page-leaves">
            <div class="card">
                <div class="card-header">
                    <span class="card-title">Leave Requests</span>
                    <div style="display:flex;gap:6px">
                        <button class="btn btn-outline btn-sm" onclick="loadLeaves('pending')">Pending</button>
                        <button class="btn btn-outline btn-sm" onclick="loadLeaves('all')">All</button>
                    </div>
                </div>
                <div class="card-body" style="padding:0">
                    <div class="table-wrap">
                        <table>
                            <thead><tr><th>Employee</th><th>Type</th><th>From</th><th>To</th><th>Days</th><th>Reason</th><th>Status</th><th>Action</th></tr></thead>
                            <tbody id="leaveTableBody"><tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-3)">Loading...</td></tr></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- PAGE: PAYROLL -->
        <div class="dit-page" id="page-payroll">
            <div class="card">
                <div class="card-header">
                    <span class="card-title">Payroll Management</span>
                    <div style="display:flex;gap:8px;align-items:center">
                        <input type="month" id="payrollMonth" class="form-control" style="width:auto;padding:7px 11px;font-size:12px" value="<?php echo date('Y-m'); ?>">
                        <button class="btn btn-primary btn-sm" onclick="loadPayroll()">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
                            <span class="btn-label">Load</span>
                        </button>
                        <button class="btn btn-sm" style="background:var(--green-dim);color:var(--green);border:1px solid rgba(16,185,129,.2)" onclick="exportData('payroll')">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                            Export CSV
                        </button>
                    </div>
                </div>
                <div class="card-body" style="padding:0">
                    <div class="table-wrap">
                        <table>
                            <thead><tr><th>Employee</th><th>Department</th><th>Basic Salary</th><th>Absences</th><th>Abs. Deduction</th><th>Net Pay</th><th>Status</th><th>Action</th></tr></thead>
                            <tbody id="payrollTableBody"><tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-3)">Select month and click Load.</td></tr></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- PAGE: ANNOUNCEMENTS -->
        <div class="dit-page" id="page-announcements">
            <div class="grid-2">
                <div class="card">
                    <div class="card-header"><span class="card-title">Post Announcement</span></div>
                    <div class="card-body">
                        <div id="annAlert"></div>
                        <div class="form-group"><label>Title</label><input type="text" id="annTitle" class="form-control" placeholder="Announcement title"></div>
                        <div class="form-group"><label>Message</label><textarea id="annContent" class="form-control" placeholder="Write your announcement..."></textarea></div>
                        <button class="btn btn-primary" onclick="postAnnouncement()">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                            <span class="btn-label">Post & Broadcast WhatsApp</span>
                        </button>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header"><span class="card-title">Previous Announcements</span></div>
                    <div class="card-body" id="announcementList"><div class="empty"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg><p>No announcements yet.</p></div></div>
                </div>
            </div>
        </div>

        <!-- PAGE: HIRING -->
        <div class="dit-page" id="page-hiring">
            <div class="grid-2">
                <div class="card">
                    <div class="card-header"><span class="card-title">Post Job Opening</span></div>
                    <div class="card-body">
                        <div class="form-group"><label>Job Title</label><input type="text" id="jobTitle" class="form-control" placeholder="e.g. Senior React Developer"></div>
                        <div class="form-group"><label>Department</label>
                            <select id="jobDept" class="form-control"><option>Engineering</option><option>Design</option><option>Marketing</option><option>Operations</option><option>HR</option></select>
                        </div>
                        <div class="form-group"><label>Description</label><textarea id="jobDesc" class="form-control" placeholder="Job responsibilities, requirements..."></textarea></div>
                        <button class="btn btn-primary" onclick="postJob()">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            <span class="btn-label">Post Job</span>
                        </button>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header"><span class="card-title">Open Positions</span></div>
                    <div class="card-body" style="padding:0">
                        <div class="table-wrap">
                            <table>
                                <thead><tr><th>Position</th><th>Department</th><th>Posted</th><th>Status</th><th>Action</th></tr></thead>
                                <tbody id="jobsTableBody"><tr><td colspan="5" style="text-align:center;padding:30px;color:var(--text-3)">Loading...</td></tr></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PAGE: COMPANY -->
        <div class="dit-page" id="page-company">
            <div class="grid-2">
                <div class="card">
                    <div class="card-header"><span class="card-title">Company Info</span></div>
                    <div class="card-body">
                        <div id="coAlert"></div>
                        <div class="form-group"><label>Company Name</label><input type="text" id="co-name" class="form-control" value="<?php echo esc_attr($company_name); ?>"></div>
                        <div class="form-group"><label>Industry</label><input type="text" id="co-industry" class="form-control" value="<?php echo esc_attr($company_industry); ?>" placeholder="Software / IT"></div>
                        <div class="form-group"><label>Phone</label><input type="text" id="co-phone" class="form-control" value="<?php echo esc_attr($company_phone); ?>" placeholder="+92..."></div>
                        <div class="form-group"><label>Address</label><input type="text" id="co-address" class="form-control" value="<?php echo esc_attr($company_address); ?>" placeholder="Office address"></div>
                        <button class="btn btn-primary" onclick="saveCompany()">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                            <span class="btn-label">Save Settings</span>
                        </button>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header"><span class="card-title">WhatsApp Notifications</span></div>
                    <div class="card-body">
                        <p style="color:var(--text-3);font-size:13px;margin-bottom:12px">For WhatsApp notifications, install one of these WordPress plugins:</p>
                        <div style="display:flex;flex-direction:column;gap:8px">
                            <div style="background:var(--bg-input);border-radius:8px;padding:12px">
                                <strong style="color:var(--accent)">WPNotif</strong>
                                <p style="font-size:12px;color:var(--text-3);margin:4px 0 0">Best for Pakistan. Auto-sends WhatsApp on user registration, order updates, custom events. Supports official WhatsApp Business API.</p>
                            </div>
                            <div style="background:var(--bg-input);border-radius:8px;padding:12px">
                                <strong style="color:var(--accent)">Suspended After Contact Form 7</strong>
                                <p style="font-size:12px;color:var(--text-3);margin:4px 0 0">Free plugin. Sends WhatsApp via web hook when forms are submitted.</p>
                            </div>
                            <div style="background:var(--bg-input);border-radius:8px;padding:12px">
                                <strong style="color:var(--accent)">Suspended After WooCommerce</strong>
                                <p style="font-size:12px;color:var(--text-3);margin:4px 0 0">Free. Auto-sends WhatsApp for WooCommerce order status changes.</p>
                            </div>
                        </div>
                        <a href="<?php echo admin_url('plugin-install.php?s=wpnotif+whatsapp&tab=search'); ?>" class="btn btn-outline" target="_blank" style="margin-top:14px">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M4.93 4.93a10 10 0 0 0 0 14.14"/></svg>
                            Browse Plugins
                        </a>
                    </div>
                </div>
            </div>


        </div><!-- end page-company -->

        <!-- ====================================================
             ATTENDANCE PAGE
             ==================================================== -->
        <div class="dit-page" id="page-attendance">

            <!-- Live Status Banner -->
            <div id="attLiveBanner" style="margin-bottom:16px;padding:14px 20px;border-radius:var(--rl);border:1.5px solid var(--border);background:var(--surface);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px">
                <div style="display:flex;align-items:center;gap:10px">
                    <div id="attBannerDot" style="width:12px;height:12px;border-radius:50%;background:#6b7280;flex-shrink:0"></div>
                    <div>
                        <div id="attBannerStatus" style="font-size:14px;font-weight:800;color:var(--text-1)">Loading...</div>
                        <div id="attBannerSub" style="font-size:12px;color:var(--text-3);margin-top:1px"></div>
                    </div>
                </div>
                <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                    <span id="attBannerPresent" style="font-size:12px;font-weight:700;color:#22c55e;background:rgba(34,197,94,0.1);border:1px solid rgba(34,197,94,0.25);padding:5px 12px;border-radius:20px">Present: 0</span>
                    <span id="attBannerAbsent"  style="font-size:12px;font-weight:700;color:#ef4444;background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.25);padding:5px 12px;border-radius:20px">Absent: 0</span>
                    <button class="btn btn-outline btn-sm" onclick="attAdminRefresh()" style="gap:5px">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:13px;height:13px"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.51"/></svg>
                        Refresh
                    </button>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 340px;gap:16px;align-items:start" id="attAdminGrid">

                <!-- Left: Employee Status Table -->
                <div class="card">
                    <div class="card-header">
                        <span class="card-title">Today's Attendance</span>
                        <div style="display:flex;align-items:center;gap:8px">
                            <input type="date" id="attAdminDateFilter" class="form-control" style="width:160px;padding:5px 10px;font-size:12px" onchange="attAdminRefresh()">
                        </div>
                    </div>
                    <div class="card-body" style="padding:0">
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Employee</th>
                                        <th>Status</th>
                                        <th>Check-In</th>
                                        <th>Check-Out</th>
                                        <th>Hours</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="attAdminTableBody">
                                    <tr><td colspan="6" style="text-align:center;padding:30px;color:var(--text-3)">Loading...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Right: Window Control Panel -->
                <div>
                    <!-- Current Window Status -->
                    <div class="card" style="margin-bottom:16px">
                        <div class="card-header"><span class="card-title">⏰ Attendance Window</span></div>
                        <div class="card-body">
                            <div id="attWindowCurrentStatus" style="padding:12px 14px;border-radius:8px;background:var(--surface-2);border:1px solid var(--border);margin-bottom:16px;text-align:center">
                                <div id="attWinStatusDot" style="width:10px;height:10px;border-radius:50%;background:#6b7280;display:inline-block;margin-right:6px"></div>
                                <span id="attWinStatusTxt" style="font-size:13px;font-weight:700;color:var(--text-2)">Checking...</span>
                            </div>

                            <!-- Quick Buttons -->
                            <div style="margin-bottom:14px">
                                <div style="font-size:11px;text-transform:uppercase;letter-spacing:.08em;color:var(--text-3);margin-bottom:8px;font-weight:600">Quick Open Window</div>
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
                                    <button class="btn btn-outline btn-sm" onclick="attQuickOpen(1)" style="font-size:11px;padding:7px 4px">+1 Hour</button>
                                    <button class="btn btn-outline btn-sm" onclick="attQuickOpen(2)" style="font-size:11px;padding:7px 4px">+2 Hours</button>
                                    <button class="btn btn-outline btn-sm" onclick="attQuickOpen(4)" style="font-size:11px;padding:7px 4px">+4 Hours</button>
                                    <button class="btn btn-outline btn-sm" onclick="attQuickOpen(8)" style="font-size:11px;padding:7px 4px">Full Day (8h)</button>
                                </div>
                            </div>

                            <!-- Custom Time -->
                            <div style="border-top:1px solid var(--border);padding-top:14px">
                                <div style="font-size:11px;text-transform:uppercase;letter-spacing:.08em;color:var(--text-3);margin-bottom:8px;font-weight:600">Set Custom Window — Today</div>
                                <div class="form-group" style="margin-bottom:8px">
                                    <label style="font-size:11px">Open From</label>
                                    <input type="time" id="attWinOpenTime" class="form-control" style="font-size:13px">
                                </div>
                                <div class="form-group" style="margin-bottom:12px">
                                    <label style="font-size:11px">Close At</label>
                                    <input type="time" id="attWinCloseTime" class="form-control" style="font-size:13px">
                                </div>
                                <button class="btn btn-primary" style="width:100%" onclick="attSaveWindowToday()">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                                    Activate Window
                                </button>
                                <button class="btn btn-outline" style="width:100%;margin-top:8px;color:#ef4444;border-color:rgba(239,68,68,0.3)" onclick="attCloseWindowNow()">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                                    Close Window Now
                                </button>
                                <div id="attWinMsg" style="display:none;margin-top:10px;padding:8px 12px;border-radius:6px;font-size:12px;text-align:center"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Weekly Schedule -->
                    <div class="card">
                        <div class="card-header"><span class="card-title">Weekly Schedule</span></div>
                        <div class="card-body">
                            <p style="font-size:12px;color:var(--text-3);margin:0 0 12px">Set recurring open/close times for each day of the week. "Today" override takes priority.</p>
                            <div id="attWeeklyForm" style="display:grid;gap:10px">
                                <?php foreach(['mon'=>'Monday','tue'=>'Tuesday','wed'=>'Wednesday','thu'=>'Thursday','fri'=>'Friday','sat'=>'Saturday','sun'=>'Sunday'] as $dk=>$dn): ?>
                                <div style="display:grid;grid-template-columns:60px 1fr 1fr;gap:6px;align-items:center">
                                    <span style="font-size:12px;font-weight:600;color:var(--text-2)"><?php echo $dn; ?></span>
                                    <input type="time" id="attSch_<?php echo $dk; ?>_open"  class="form-control" style="padding:4px 8px;font-size:11px" placeholder="Open">
                                    <input type="time" id="attSch_<?php echo $dk; ?>_close" class="form-control" style="padding:4px 8px;font-size:11px" placeholder="Close">
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <button class="btn btn-outline btn-sm" style="width:100%;margin-top:12px" onclick="attSaveWeekly()">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:13px;height:13px"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/></svg>
                                Save Weekly Schedule
                            </button>
                            <div id="attWeeklyMsg" style="display:none;margin-top:8px;padding:7px 12px;border-radius:6px;font-size:12px;text-align:center"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Override Modal -->
            <div id="attOverrideModal" class="dit-modal" style="display:none" onclick="if(event.target===this){this.style.display='none'}">
                <div class="modal-box" style="max-width:420px;width:92%">
                    <!-- Header -->
                    <div class="modal-header" style="display:flex;align-items:center;justify-content:space-between;padding:18px 20px 14px;border-bottom:1px solid var(--border)">
                        <div style="display:flex;align-items:center;gap:10px">
                            <div style="width:34px;height:34px;border-radius:9px;background:var(--accent-dim);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                <svg viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2.2" style="width:16px;height:16px"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            </div>
                            <div>
                                <h3 style="margin:0;font-size:14px;font-weight:700">Manual Override</h3>
                                <p id="attOvrName" style="margin:0;font-size:11px;color:var(--text-3)"></p>
                            </div>
                        </div>
                        <button onclick="document.getElementById('attOverrideModal').style.display='none'" style="background:var(--bg-input);border:1px solid var(--border);border-radius:7px;width:30px;height:30px;display:flex;align-items:center;justify-content:center;cursor:pointer;color:var(--text-2);padding:0;flex-shrink:0">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:13px;height:13px"><path d="M18 6L6 18M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <!-- Body -->
                    <div style="padding:18px 20px">
                        <input type="hidden" id="attOvrEmpId">
                        <!-- Status Select -->
                        <div class="form-group" style="margin-bottom:14px">
                            <label style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--text-3);margin-bottom:6px;display:block">Attendance Status</label>
                            <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:6px" id="attOvrStatusGrid">
                                <button class="ovr-status-btn active" data-val="present" onclick="ovrSelectStatus(this,'present')" style="padding:8px 4px;border-radius:8px;border:1.5px solid var(--accent);background:var(--accent-dim);color:var(--accent);font-size:11px;font-weight:600;cursor:pointer;transition:all .15s;text-align:center">
                                    <div style="font-size:16px;margin-bottom:2px">✅</div>Present
                                </button>
                                <button class="ovr-status-btn" data-val="absent" onclick="ovrSelectStatus(this,'absent')" style="padding:8px 4px;border-radius:8px;border:1.5px solid var(--border);background:transparent;color:var(--text-2);font-size:11px;font-weight:600;cursor:pointer;transition:all .15s;text-align:center">
                                    <div style="font-size:16px;margin-bottom:2px">❌</div>Absent
                                </button>
                                <button class="ovr-status-btn" data-val="late" onclick="ovrSelectStatus(this,'late')" style="padding:8px 4px;border-radius:8px;border:1.5px solid var(--border);background:transparent;color:var(--text-2);font-size:11px;font-weight:600;cursor:pointer;transition:all .15s;text-align:center">
                                    <div style="font-size:16px;margin-bottom:2px">⏰</div>Late
                                </button>
                                <button class="ovr-status-btn" data-val="leave" onclick="ovrSelectStatus(this,'leave')" style="padding:8px 4px;border-radius:8px;border:1.5px solid var(--border);background:transparent;color:var(--text-2);font-size:11px;font-weight:600;cursor:pointer;transition:all .15s;text-align:center">
                                    <div style="font-size:16px;margin-bottom:2px">🏖️</div>Leave
                                </button>
                            </div>
                            <select id="attOvrStatus" style="display:none">
                                <option value="present">Present</option>
                                <option value="absent">Absent</option>
                                <option value="late">Late</option>
                                <option value="leave">On Leave</option>
                            </select>
                        </div>
                        <!-- Time Inputs -->
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:6px">
                            <div class="form-group" style="margin:0">
                                <label style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--text-3);margin-bottom:6px;display:flex;align-items:center;gap:5px">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="2" style="width:11px;height:11px"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    Check-In
                                </label>
                                <input type="time" id="attOvrCI" class="form-control" style="font-size:13px">
                            </div>
                            <div class="form-group" style="margin:0">
                                <label style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--text-3);margin-bottom:6px;display:flex;align-items:center;gap:5px">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--red)" stroke-width="2" style="width:11px;height:11px"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    Check-Out
                                </label>
                                <input type="time" id="attOvrCO" class="form-control" style="font-size:13px">
                            </div>
                        </div>
                        <p style="font-size:10px;color:var(--text-3);margin:6px 0 16px">Leave times blank to keep existing check-in/out times</p>
                        <!-- Actions -->
                        <div style="display:flex;gap:8px">
                            <button class="btn btn-primary" style="flex:1;gap:6px" onclick="attSubmitOverride()">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="width:13px;height:13px"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/></svg>
                                Save Override
                            </button>
                            <button class="btn btn-outline" style="width:90px" onclick="document.getElementById('attOverrideModal').style.display='none'">Cancel</button>
                        </div>
                        <div id="attOvrMsg" style="display:none;margin-top:10px;padding:8px 12px;border-radius:8px;font-size:12px;text-align:center"></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END ATTENDANCE PAGE -->

        <!-- PAGE: ADMIN PROFILE -->
        <div class="dit-page" id="page-admin-profile">
            <div class="card" style="max-width:600px">
                <div class="card-header"><span class="card-title">My Profile</span></div>
                <div class="card-body">
                    <div id="adminProfileAlert"></div>
                    <div class="profile-avatar-wrap" style="margin-bottom:20px">
                        <div class="profile-avatar-img" id="adminAvatarDisplay" style="width:64px;height:64px;border-radius:13px;background:var(--accent);display:flex;align-items:center;justify-content:center;font-size:22px;font-weight:700;color:#fff;overflow:hidden;flex-shrink:0">
                            <?php
                            $admin_avatar = get_user_meta($user->ID, 'dit_profile_image', true);
                            if ($admin_avatar): ?>
                                <img src="<?php echo esc_url($admin_avatar); ?>" alt="Profile" style="width:100%;height:100%;object-fit:cover">
                            <?php else: ?>
                                <?php echo esc_html($initials ?: 'A'); ?>
                            <?php endif; ?>
                        </div>
                        <div>
                            <label class="avatar-upload-btn" for="adminImageInput" style="cursor:pointer;display:inline-flex;align-items:center;gap:6px;font-size:12px;color:var(--accent);padding:6px 12px;border:1px solid var(--accent);border-radius:8px">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:13px;height:13px"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                Change Photo
                            </label>
                            <input type="file" id="adminImageInput" accept="image/*" style="display:none" onchange="previewAdminImage(this)">
                            <p style="font-size:11px;color:var(--text-3);margin-top:6px">JPG/PNG max 2MB</p>
                        </div>
                    </div>
                    <div class="grid-2" style="margin-bottom:14px">
                        <div class="form-group">
                            <label>Display Name</label>
                            <input type="text" id="adminProfileName" class="form-control" value="<?php echo esc_attr($user->display_name); ?>" placeholder="Your name">
                        </div>
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" id="adminProfileEmail" class="form-control" value="<?php echo esc_attr($user->user_email); ?>" placeholder="your@email.com">
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom:14px">
                        <label>New Password <span style="font-size:11px;color:var(--text-3)">(leave blank to keep current)</span></label>
                        <input type="password" id="adminProfilePass" class="form-control" placeholder="Enter new password">
                    </div>
                    <button class="btn btn-primary" onclick="saveAdminProfile()">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                            <span class="btn-label">Save Changes</span>
                        </button>
                </div>
            </div>
        </div>

        <!-- PAGE: EXPENSES -->
        <div class="dit-page" id="page-expenses">
            <!-- Tab Navigation -->
            <div class="card" style="margin-bottom:16px">
                <div class="card-body" style="padding:12px 18px!important">
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                        <button class="month-tab active" id="expTab-office" onclick="switchExpTab('office')">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:13px;height:13px;display:inline;vertical-align:middle;margin-right:4px"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                            Office Expenses
                        </button>
                        <button class="month-tab" id="expTab-salary" onclick="switchExpTab('salary')">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:13px;height:13px;display:inline;vertical-align:middle;margin-right:4px"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                            Salary Overview
                        </button>
                        <button class="month-tab" id="expTab-marketing" onclick="switchExpTab('marketing')">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:13px;height:13px;display:inline;vertical-align:middle;margin-right:4px"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                            Marketing Expense
                        </button>
                        <button class="month-tab" id="expTab-earning" onclick="switchExpTab('earning')" style="background:linear-gradient(135deg,rgba(16,185,129,.18),rgba(16,185,129,.06));border-color:rgba(16,185,129,.35);color:var(--green)">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:13px;height:13px;display:inline;vertical-align:middle;margin-right:4px"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
                            DI Earning
                        </button>
                    </div>
                </div>
            </div>

            <!-- Office Expenses Tab -->
            <div class="exp-tab-content active" id="expContent-office">
                <div class="card" style="margin-bottom:20px">
                    <div class="card-header">
                        <span class="card-title">Office Expenses</span>
                        <div class="action-btns">
                            <input type="month" id="expenseMonth" class="form-control" style="width:160px;padding:6px 10px;font-size:12px" value="<?php echo date('Y-m'); ?>">
                            <button class="btn btn-primary btn-sm" onclick="loadExpenses()">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
                            <span class="btn-label">Load</span>
                        </button>
                            <button class="btn btn-success btn-sm" onclick="openModal('modal-add-expense')">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg> Add Expense
                            </button>
                            <button class="btn btn-outline btn-sm" onclick="exportCSV('expenses')">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg> Export
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Summary Cards (only expenses, no salary) -->
                        <div id="expenseSummary" style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:20px">
                            <div style="background:var(--bg-input);border-radius:var(--rs);padding:16px;text-align:center">
                                <div style="font-size:11px;color:var(--text-3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:6px">Total Expenses</div>
                                <div style="font-family:'JetBrains Mono',monospace;font-size:22px;font-weight:700;color:var(--red)" id="exp-total">₨ 0</div>
                            </div>
                            <div style="background:var(--bg-input);border-radius:var(--rs);padding:16px;text-align:center">
                                <div style="font-size:11px;color:var(--text-3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:6px">No. of Entries</div>
                                <div style="font-family:'JetBrains Mono',monospace;font-size:22px;font-weight:700;color:var(--blue)" id="exp-count">0</div>
                            </div>
                            <div style="background:linear-gradient(135deg,var(--red-dim),transparent);border:1px solid rgba(239,68,68,.2);border-radius:var(--rs);padding:16px;text-align:center">
                                <div style="font-size:11px;color:var(--text-3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:6px">This Month</div>
                                <div style="font-family:'JetBrains Mono',monospace;font-size:14px;font-weight:700;color:var(--text-2)" id="exp-month-label"><?php echo date('F Y'); ?></div>
                            </div>
                        </div>
                        <!-- Category Breakdown -->
                        <div id="expCatBreakdown" style="margin-bottom:20px"></div>
                        <!-- Expenses Table -->
                        <div class="table-wrap">
                            <table>
                                <thead><tr><th>Date</th><th>Title</th><th>Category</th><th>Amount</th><th>Notes</th><th>Action</th></tr></thead>
                                <tbody id="expenseTableBody"><tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text-3)">Select month and click Load.</td></tr></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Salary Overview Tab -->
            <div class="exp-tab-content" id="expContent-salary">
                <div class="card" style="margin-bottom:20px">
                    <div class="card-header">
                        <span class="card-title">Monthly Salary Overview</span>
                        <div class="action-btns">
                            <input type="month" id="salaryOverviewMonth" class="form-control" style="width:160px;padding:6px 10px;font-size:12px" value="<?php echo date('Y-m'); ?>">
                            <button class="btn btn-primary btn-sm" onclick="loadSalaryOverview()">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
                            <span class="btn-label">Load</span>
                        </button>
                            <button class="btn btn-outline btn-sm" onclick="exportCSV('payroll')">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg> Export
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Salary Summary Cards -->
                        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:20px" id="salarySummary">
                            <div style="background:var(--bg-input);border-radius:var(--rs);padding:16px;text-align:center">
                                <div style="font-size:11px;color:var(--text-3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:6px">Total Salaries</div>
                                <div style="font-family:'JetBrains Mono',monospace;font-size:22px;font-weight:700;color:var(--yellow)" id="sal-total">₨ 0</div>
                            </div>
                            <div style="background:var(--bg-input);border-radius:var(--rs);padding:16px;text-align:center">
                                <div style="font-size:11px;color:var(--text-3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:6px">Employees</div>
                                <div style="font-family:'JetBrains Mono',monospace;font-size:22px;font-weight:700" id="sal-count">0</div>
                            </div>
                            <div style="background:var(--bg-input);border-radius:var(--rs);padding:16px;text-align:center">
                                <div style="font-size:11px;color:var(--text-3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:6px">Paid</div>
                                <div style="font-family:'JetBrains Mono',monospace;font-size:22px;font-weight:700;color:var(--green)" id="sal-paid">0</div>
                            </div>
                            <div style="background:var(--yellow-dim);border:1px solid rgba(245,158,11,.2);border-radius:var(--rs);padding:16px;text-align:center">
                                <div style="font-size:11px;color:var(--text-3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:6px">Pending</div>
                                <div style="font-family:'JetBrains Mono',monospace;font-size:22px;font-weight:700;color:var(--yellow)" id="sal-pending">0</div>
                            </div>
                        </div>
                        <!-- Salary Table -->
                        <div class="table-wrap">
                            <table>
                                <thead><tr><th>Employee</th><th>Department</th><th>Basic</th><th>Deductions</th><th>Net Pay</th><th>Status</th></tr></thead>
                                <tbody id="salaryOverviewBody"><tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text-3)">Select month and click Load.</td></tr></tbody>
                            </table>
                        </div>
                        <!-- Hidden fields for backward compat -->
                        <span id="exp-salary" style="display:none">0</span>
                        <span id="exp-emps" style="display:none">0</span>
                        <span id="exp-grand" style="display:none">0</span>
                    </div>
                </div>
            </div>

            <!-- Marketing Expense Tab -->
            <div class="exp-tab-content" id="expContent-marketing">
                <div class="card" style="margin-bottom:20px">
                    <div class="card-header">
                        <span class="card-title">Marketing Expenses</span>
                        <div class="action-btns">
                            <input type="month" id="marketingExpenseMonth" class="form-control" style="width:160px;padding:6px 10px;font-size:12px" value="<?php echo date('Y-m'); ?>">
                            <button class="btn btn-primary btn-sm" onclick="loadMarketingExpenses()">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
                                <span class="btn-label">Load</span>
                            </button>
                            <button class="btn btn-success btn-sm" onclick="openAddMarketingExpense()">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg> Add Expense
                            </button>
                            <button class="btn btn-outline btn-sm" onclick="exportMarketingCSV()">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg> Export
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="marketingExpenseSummary" style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:20px">
                            <div style="background:var(--bg-input);border-radius:var(--rs);padding:16px;text-align:center">
                                <div style="font-size:11px;color:var(--text-3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:6px">Total Marketing</div>
                                <div style="font-family:'JetBrains Mono',monospace;font-size:22px;font-weight:700;color:#a855f7" id="mkt-total">&#x20a8; 0</div>
                            </div>
                            <div style="background:var(--bg-input);border-radius:var(--rs);padding:16px;text-align:center">
                                <div style="font-size:11px;color:var(--text-3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:6px">No. of Entries</div>
                                <div style="font-family:'JetBrains Mono',monospace;font-size:22px;font-weight:700" id="mkt-count">0</div>
                            </div>
                            <div style="background:linear-gradient(135deg,rgba(168,85,247,.12),transparent);border:1px solid rgba(168,85,247,.2);border-radius:var(--rs);padding:16px;text-align:center">
                                <div style="font-size:11px;color:var(--text-3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:6px">This Month</div>
                                <div style="font-family:'JetBrains Mono',monospace;font-size:14px;font-weight:700;color:var(--text-2)" id="mkt-month-label"><?php echo date('F Y'); ?></div>
                            </div>
                        </div>
                        <div id="mktCatBreakdown" style="margin-bottom:20px"></div>
                        <div class="table-wrap">
                            <table>
                                <thead><tr><th>Date</th><th>Title</th><th>Category</th><th>Amount</th><th>Notes</th><th>Action</th></tr></thead>
                                <tbody id="marketingExpenseTableBody"><tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text-3)">Select month and click Load.</td></tr></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DI Earning Tab -->
            <div class="exp-tab-content" id="expContent-earning">
                <!-- P&L Banner -->
                <div id="diPLBanner" style="display:none;margin-bottom:16px;border-radius:var(--rs);padding:22px 28px">
                    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px">
                        <div>
                            <div style="font-size:12px;text-transform:uppercase;letter-spacing:.1em;font-weight:600;opacity:1;margin-bottom:6px" id="plBannerLabel">Net Result</div>
                            <div style="font-family:'JetBrains Mono',monospace;font-size:34px;font-weight:800;line-height:1" id="plBannerAmount">&#x20a8; 0</div>
                        </div>
                        <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
                            <div style="text-align:center">
                                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;margin-bottom:5px;opacity:1">Earning</div>
                                <div style="font-family:'JetBrains Mono',monospace;font-size:15px;font-weight:700" id="plEarning">&#x20a8; 0</div>
                            </div>
                            <div style="font-size:22px;font-weight:700;opacity:.9;padding-bottom:2px">&#x2212;</div>
                            <div style="text-align:center">
                                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;margin-bottom:5px;opacity:1">Office Exp</div>
                                <div style="font-family:'JetBrains Mono',monospace;font-size:15px;font-weight:700" id="plOffice">&#x20a8; 0</div>
                            </div>
                            <div style="font-size:22px;font-weight:700;opacity:.9;padding-bottom:2px">&#x2212;</div>
                            <div style="text-align:center">
                                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;margin-bottom:5px;opacity:1">Marketing</div>
                                <div style="font-family:'JetBrains Mono',monospace;font-size:15px;font-weight:700" id="plMarketing">&#x20a8; 0</div>
                            </div>
                            <div style="font-size:22px;font-weight:700;opacity:.9;padding-bottom:2px">&#x2212;</div>
                            <div style="text-align:center">
                                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;margin-bottom:5px;opacity:1">Salary</div>
                                <div style="font-family:'JetBrains Mono',monospace;font-size:15px;font-weight:700" id="plSalary">&#x20a8; 0</div>
                            </div>
                            <div style="font-size:22px;font-weight:700;opacity:.9;padding-bottom:2px">=</div>
                            <div style="text-align:center">
                                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;margin-bottom:5px;opacity:1" id="plNetLabel">Profit</div>
                                <div style="font-family:'JetBrains Mono',monospace;font-size:18px;font-weight:800" id="plNet">&#x20a8; 0</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <span class="card-title">DI Earning</span>
                        <div class="action-btns">
                            <input type="month" id="earningMonth" class="form-control" style="width:160px;padding:6px 10px;font-size:12px" value="<?php echo date('Y-m'); ?>">
                            <button class="btn btn-primary btn-sm" onclick="loadDIEarning()">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
                                <span class="btn-label">Load</span>
                            </button>
                            <button class="btn btn-success btn-sm" onclick="openModal('modal-add-earning')">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg> Add Earning
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:20px">
                            <div style="background:var(--bg-input);border-radius:var(--rs);padding:16px;text-align:center">
                                <div style="font-size:10px;color:var(--text-3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:6px">Total Earning</div>
                                <div style="font-family:'JetBrains Mono',monospace;font-size:20px;font-weight:700;color:var(--green)" id="earn-total-disp">&#x20a8; 0</div>
                            </div>
                            <div style="background:var(--bg-input);border-radius:var(--rs);padding:16px;text-align:center">
                                <div style="font-size:10px;color:var(--text-3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:6px">Total Expenses</div>
                                <div style="font-family:'JetBrains Mono',monospace;font-size:20px;font-weight:700;color:var(--red)" id="earn-exp-disp">&#x20a8; 0</div>
                            </div>
                            <div style="background:var(--bg-input);border-radius:var(--rs);padding:16px;text-align:center">
                                <div style="font-size:10px;color:var(--text-3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:6px">Entries</div>
                                <div style="font-family:'JetBrains Mono',monospace;font-size:20px;font-weight:700" id="earn-count-disp">0</div>
                            </div>
                            <div id="earnNetCard" style="background:var(--bg-input);border-radius:var(--rs);padding:16px;text-align:center">
                                <div style="font-size:10px;color:var(--text-3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:6px" id="earnNetCardLabel">Net</div>
                                <div style="font-family:'JetBrains Mono',monospace;font-size:20px;font-weight:700" id="earn-net-disp">&#x20a8; 0</div>
                            </div>
                        </div>
                        <div class="table-wrap">
                            <table>
                                <thead><tr><th>Date</th><th>Title / Source</th><th>Amount</th><th>Notes</th><th>Action</th></tr></thead>
                                <tbody id="earningTableBody"><tr><td colspan="5" style="text-align:center;padding:40px;color:var(--text-3)">Select month and click Load.</td></tr></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>

<!-- ADD EARNING MODAL -->
<div class="dit-modal" id="modal-add-earning">
    <div class="modal-box" style="max-width:480px">
        <div class="modal-head">
            <h3><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;display:inline;vertical-align:middle;margin-right:6px"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg> Add Earning</h3>
            <button class="modal-close" onclick="closeModal('modal-add-earning')"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
        </div>
        <div class="modal-body">
            <div id="earningAlert"></div>
            <div class="form-group"><label>Title / Source</label><input type="text" id="earn-title" class="form-control" placeholder="e.g. Client Payment, Project Invoice"></div>
            <div class="form-row" style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                <div class="form-group"><label>Amount (PKR)</label><input type="number" id="earn-amount" class="form-control" placeholder="0" min="1"></div>
                <div class="form-group"><label>Date</label><input type="date" id="earn-date" class="form-control" value="<?php echo date('Y-m-d'); ?>"></div>
            </div>
            <div class="form-group"><label>Notes (optional)</label><textarea id="earn-notes" class="form-control" rows="2" placeholder="Any details..."></textarea></div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="closeModal('modal-add-earning')">Cancel</button>
            <button class="btn btn-success" onclick="addEarning()" style="gap:6px">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:15px;height:15px"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                <span class="btn-label">Add Earning</span>
            </button>
        </div>
    </div>
</div>
</div><!-- end main -->
</div><!-- end layout -->

<!-- ===== MODALS ===== -->

<!-- ADD EMPLOYEE -->
<div class="dit-modal" id="modal-add-employee">
    <div class="modal-box">
        <div class="modal-header">
            <h3><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg> Add New Employee</h3>
            <button class="modal-close" onclick="closeModal('modal-add-employee')"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
        </div>
        <div class="modal-body">
            <div id="addEmpAlert"></div>
            <div class="grid-2">
                <div class="form-group"><label>Full Name *</label><input type="text" id="empName" class="form-control" placeholder="Muhammad Ali"></div>
                <div class="form-group"><label>Email *</label><input type="email" id="empEmail" class="form-control" placeholder="ali@company.com"></div>
                <div class="form-group"><label>Phone</label><input type="text" id="empPhone" class="form-control" placeholder="03001234567"></div>
                <div class="form-group"><label>WhatsApp *</label><input type="text" id="empWhatsapp" class="form-control" placeholder="923001234567"></div>
                <div class="form-group"><label>Department</label><select id="empDept" class="form-control"><option>Engineering</option><option>Design</option><option>Marketing</option><option>Operations</option><option>HR</option></select></div>
                <div class="form-group"><label>Designation</label><input type="text" id="empDesignation" class="form-control" placeholder="Senior Developer"></div>
                <div class="form-group"><label>Joining Date</label><input type="date" id="empJoining" class="form-control"></div>
                <div class="form-group"><label>Basic Salary (PKR)</label><input type="number" id="empSalary" class="form-control" placeholder="80000"></div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="closeModal('modal-add-employee')">Cancel</button>
            <button class="btn btn-primary" onclick="addEmployee()">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            <span class="btn-label">Add & Send Credentials</span>
                        </button>
        </div>
    </div>
</div>

<!-- ========== EDIT EMPLOYEE MODAL ========== -->
<div class="dit-modal" id="modal-edit-employee">
    <div class="modal-box" style="max-width:680px">
        <div class="modal-header">
            <h3><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit Employee</h3>
            <button class="modal-close" onclick="closeModal('modal-edit-employee')"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
        </div>
        <div class="modal-body">
            <div id="editEmpAlert"></div>
            <input type="hidden" id="editEmpId">

            <!-- TABS -->
            <div class="page-tabs" style="margin-bottom:18px">
                <button class="tab-btn active" onclick="switchEditTab('info',this)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:13px;height:13px"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    Personal Info
                </button>
                <button class="tab-btn" onclick="switchEditTab('salary',this)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:13px;height:13px"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    Salary & Job
                </button>
                <button class="tab-btn" onclick="switchEditTab('security',this)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:13px;height:13px"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    Login & Password
                </button>
            </div>

            <!-- TAB: PERSONAL INFO -->
            <div id="editTab-info">
                <div class="grid-2">
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" id="editEmpName" class="form-control" placeholder="Muhammad Ali">
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" id="editEmpPhone" class="form-control" placeholder="03001234567">
                    </div>
                    <div class="form-group">
                        <label>WhatsApp Number</label>
                        <input type="text" id="editEmpWhatsapp" class="form-control" placeholder="923001234567">
                    </div>
                    <div class="form-group">
                        <label>Department</label>
                        <select id="editEmpDept" class="form-control">
                            <option>Engineering</option>
                            <option>Design</option>
                            <option>Marketing</option>
                            <option>Operations</option>
                            <option>HR</option>
                            <option>Finance</option>
                            <option>Sales</option>
                            <option>Management</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Designation</label>
                        <input type="text" id="editEmpDesignation" class="form-control" placeholder="Senior Developer">
                    </div>
                    <div class="form-group">
                        <label>Joining Date</label>
                        <input type="date" id="editEmpJoining" class="form-control">
                    </div>
                </div>
            </div>

            <!-- TAB: SALARY & JOB -->
            <div id="editTab-salary" style="display:none">
                <div class="grid-2">
                    <div class="form-group">
                        <label>Basic Salary (PKR)</label>
                        <input type="number" id="editEmpSalary" class="form-control" placeholder="80000" min="0">
                    </div>
                    <div class="form-group">
                        <label>Employee ID</label>
                        <input type="text" id="editEmpCode" class="form-control" placeholder="DIT-2025-0001" readonly style="opacity:0.6;cursor:not-allowed">
                    </div>
                    <div class="form-group">
                        <label>Bank Name</label>
                        <input type="text" id="editEmpBank" class="form-control" placeholder="HBL / Meezan / UBL">
                    </div>
                    <div class="form-group">
                        <label>Bank Account Number</label>
                        <input type="text" id="editEmpBankAcc" class="form-control" placeholder="PK60MEZN0001234567890101">
                    </div>
                    <div class="form-group">
                        <label>Fixed Deduction (PKR)</label>
                        <input type="number" id="editEmpDeduction" class="form-control" placeholder="0" min="0">
                        <small style="color:var(--text-3);font-size:11px">Monthly fixed deduction from salary (e.g. loan installment)</small>
                    </div>
                    <div class="form-group">
                        <label>Role</label>
                        <select id="editEmpRole" class="form-control">
                            <option value="dit_employee">Employee</option>
                            <option value="dit_head">Department Head</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- TAB: LOGIN & PASSWORD -->
            <div id="editTab-security" style="display:none">
                <div class="grid-2">
                    <div class="form-group">
                        <label>Email (Login Username)</label>
                        <input type="email" id="editEmpEmail" class="form-control" placeholder="ali@company.com">
                        <small style="color:var(--text-3);font-size:11px">Changing email updates their login username</small>
                    </div>
                    <div class="form-group" style="display:flex;flex-direction:column;justify-content:center">
                        <div style="background:var(--accent-dim);border:1px solid var(--accent-soft);border-radius:8px;padding:10px 14px">
                            <p style="font-size:12px;color:var(--text-2);margin:0">Current email login will be updated if you change it here. Employee must use new email to login.</p>
                        </div>
                    </div>
                </div>
                <div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--border)">
                    <div style="margin-bottom:10px">
                        <span style="font-size:12px;font-weight:700;color:var(--text-2);text-transform:uppercase;letter-spacing:.05em">Set New Password</span>
                        <small style="color:var(--text-3);font-size:11px;display:block;margin-top:2px">Leave blank to keep current password unchanged</small>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label>New Password</label>
                            <div style="position:relative">
                                <input type="password" id="editEmpPass" class="form-control" placeholder="Min 8 characters" style="padding-right:40px">
                                <button type="button" onclick="toggleEditPassVis('editEmpPass','editPassEye')" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-3);padding:0;display:flex">
                                    <svg id="editPassEye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:15px;height:15px"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Confirm Password</label>
                            <input type="password" id="editEmpPassConfirm" class="form-control" placeholder="Re-enter password">
                        </div>
                    </div>
                    <div style="margin-top:8px">
                        <button class="btn btn-outline btn-sm" onclick="generateRandomPassword()" type="button">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:13px;height:13px"><path d="M23 4v6h-6"/><path d="M1 20v-6h6"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg>
                            Auto-Generate Password
                        </button>
                        <span id="genPassDisplay" style="margin-left:10px;font-size:12px;font-family:monospace;color:var(--accent);font-weight:700"></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="closeModal('modal-edit-employee')">Cancel</button>
            <button class="btn btn-primary" onclick="saveEditEmployee()" id="editEmpSaveBtn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                Save Changes
            </button>
        </div>
    </div>
</div>

<!-- ASSIGN TASK -->
<div class="dit-modal" id="modal-assign-task">
    <div class="modal-box">
        <div class="modal-header">
            <h3><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg> Assign Task</h3>
            <button class="modal-close" onclick="closeModal('modal-assign-task')"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
        </div>
        <div class="modal-body">
            <div id="taskAlert"></div>
            <div class="form-group"><label>Assign To *</label><select id="taskEmployee" class="form-control"><option value="">-- Select Employee --</option></select></div>
            <div class="form-group"><label>Task Title *</label><input type="text" id="taskTitle" class="form-control" placeholder="Complete API Integration"></div>
            <div class="form-group"><label>Description</label><textarea id="taskDesc" class="form-control" placeholder="Task details..."></textarea></div>
            <div class="grid-2">
                <div class="form-group"><label>Due Date</label><input type="date" id="taskDue" class="form-control"></div>
                <div class="form-group"><label>Priority</label><select id="taskPriority" class="form-control"><option value="high">High</option><option value="medium" selected>Medium</option><option value="low">Low</option></select></div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="closeModal('modal-assign-task')">Cancel</button>
            <button class="btn btn-primary" onclick="assignTask()">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                            <span class="btn-label">Assign & Notify</span>
                        </button>
        </div>
    </div>
</div>

<!-- ANNOUNCEMENT -->
<div class="dit-modal" id="modal-announcement">
    <div class="modal-box">
        <div class="modal-header">
            <h3><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg> New Announcement</h3>
            <button class="modal-close" onclick="closeModal('modal-announcement')"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
        </div>
        <div class="modal-body">
            <div id="annModalAlert"></div>
            <div class="form-group"><label>Title *</label><input type="text" id="annModalTitle" class="form-control" placeholder="Announcement title"></div>
            <div class="form-group"><label>Message *</label><textarea id="annModalContent" class="form-control" rows="4" placeholder="Write your message..."></textarea></div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="closeModal('modal-announcement')">Cancel</button>
            <button class="btn btn-primary" onclick="postAnnouncementModal()">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                            <span class="btn-label">Post & Broadcast</span>
                        </button>
        </div>
    </div>
</div>

<!-- CONFIRM DELETE MODAL -->
<div class="dit-modal" id="modal-confirm">
    <div class="modal-box modal-sm">
        <div class="modal-body" style="padding:30px 22px 22px">
            <div class="confirm-icon danger">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
            </div>
            <div class="confirm-text" id="confirmTitle">Are you sure?</div>
            <div class="confirm-sub" id="confirmMsg">This action cannot be undone.</div>
            <div class="confirm-actions">
                <button class="btn btn-outline" onclick="closeModal('modal-confirm')">Cancel</button>
                <button class="btn btn-danger" id="confirmBtn" onclick="executeConfirm()">Delete</button>
            </div>
        </div>
    </div>
</div>

<!-- ADD EXPENSE MODAL -->
<div class="dit-modal" id="modal-add-expense">
    <div class="modal-box">
        <div class="modal-header">
            <h3><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg> Add Expense</h3>
            <button class="modal-close" onclick="closeModal('modal-add-expense')"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
        </div>
        <div class="modal-body">
            <div id="expAlert"></div>
            <div class="form-group"><label>Title</label><input type="text" id="exp-title" class="form-control" placeholder="e.g. Internet Bill, Rent, Office Supplies"></div>
            <div class="grid-2">
                <div class="form-group"><label>Amount (PKR)</label><input type="number" id="exp-amount" class="form-control" placeholder="25000"></div>
                <div class="form-group"><label>Date</label><input type="date" id="exp-date" class="form-control"></div>
            </div>
            <div class="form-group"><label>Category</label>
                <select id="exp-cat" class="form-control">
                    <option value="rent">Rent</option>
                    <option value="utilities">Utilities (Electric/Gas/Water)</option>
                    <option value="internet">Internet / Phone</option>
                    <option value="equipment">Equipment / Hardware</option>
                    <option value="software">Software / Subscriptions</option>
                    <option value="travel">Travel / Transport</option>
                    <option value="food">Food / Tea / Kitchen</option>
                    <option value="maintenance">Maintenance / Repairs</option>
                    <option value="marketing">Marketing / Ads</option>
                    <option value="legal">Legal / Compliance</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div class="form-group"><label>Notes (optional)</label><textarea id="exp-notes" class="form-control" rows="2" placeholder="Any details..."></textarea></div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="closeModal('modal-add-expense')">Cancel</button>
            <button class="btn btn-primary" onclick="addExpense()">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            <span class="btn-label">Add Expense</span>
                        </button>
        </div>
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
                window.location.href = res.data.redirect;
            } else if (res.data.nonce_expired && res.data.new_nonce) {
                nonce = res.data.new_nonce;
            }
        }
    } catch(e) {}
});

// Mobile sidebar toggle
function toggleSidebar() {
    document.querySelector('.dit-sidebar').classList.toggle('open');
    document.getElementById('sidebarOverlay').classList.toggle('open');
}
// Close sidebar when clicking nav item on mobile
document.querySelectorAll('.nav-item').forEach(btn => {
    btn.addEventListener('click', () => {
        if (window.innerWidth <= 768) {
            document.querySelector('.dit-sidebar').classList.remove('open');
            document.getElementById('sidebarOverlay').classList.remove('open');
        }
    });
});
let confirmCallback = null;

// ===== CONFIRM MODAL =====
function showConfirm(title, msg, btnText, callback) {
    document.getElementById('confirmTitle').textContent = title;
    document.getElementById('confirmMsg').textContent   = msg;
    const btn = document.getElementById('confirmBtn');
    btn.textContent = btnText || 'Delete';
    btn.classList.remove('loading');
    btn.disabled = false;
    confirmCallback = callback;
    openModal('modal-confirm');
}
function executeConfirm() {
    // Do NOT close modal here — let callback close it after async completes
    if (confirmCallback) {
        const cb = confirmCallback;
        confirmCallback = null;
        cb();
    }
}

// ===== PAGE SWITCHER =====
document.querySelectorAll('.nav-item[data-page]').forEach(el => {
    el.addEventListener('click', function(e) {
        e.preventDefault();
        switchPage(this.dataset.page);
    });
});

// ===== BUTTON LOADING HELPER =====
function btnLoad(btn) {
    if (typeof btn === 'string') btn = document.querySelector(btn);
    if (!btn) return;
    btn.classList.add('loading');
    btn.disabled = true;
}
function btnDone(btn) {
    if (typeof btn === 'string') btn = document.querySelector(btn);
    if (!btn) return;
    btn.classList.remove('loading');
    btn.disabled = false;
}
// alias — btnReset = btnDone (some code uses btnReset)
function btnReset(btn) { btnDone(btn); }

function switchPage(id) {
    _currentPage = id;
    // Fade out current page
    const currentActive = document.querySelector('.dit-page.active');
    if (currentActive) {
        currentActive.style.opacity = '0';
        currentActive.style.transform = 'translateY(6px)';
    }
    setTimeout(function() {
        document.querySelectorAll('.dit-page').forEach(p => { p.classList.remove('active'); p.style.opacity=''; p.style.transform=''; });
        document.querySelectorAll('.nav-item[data-page]').forEach(n => n.classList.remove('active'));
        const page = document.getElementById('page-' + id);
        const nav  = document.querySelector('[data-page="' + id + '"]');
        if (page) page.classList.add('active');
        if (nav)  nav.classList.add('active');
        const titles = {overview:'Dashboard',employees:'Employees',attendance:'Attendance',tasks:'Tasks',leaves:'Leave Requests',payroll:'Payroll',announcements:'Announcements',hiring:'Hiring',company:'Company Settings',expenses:'Expenses','admin-profile':'My Profile'};
        document.getElementById('pageTitle').textContent = titles[id] || 'Dashboard';
        if (id === 'overview')      loadOverview(true); // force refresh on manual nav click
        if (id === 'employees')     loadEmployees();

        if (id === 'attendance')    attAdminInit();
        if (id === 'tasks')         loadTasks();
        if (id === 'leaves')        loadLeaves('pending');
        if (id === 'payroll')       loadPayroll();
        if (id === 'announcements') loadAnnouncements();
        if (id === 'hiring')        loadJobs();
        if (id === 'expenses')      loadExpenses();
        if (id === 'company')       { }
    }, 120);
}

// ===== OVERVIEW =====
// ===== OVERVIEW =====
let _overviewLoaded = false;

function loadOverview(force) {
    if (_overviewLoaded && !force) return; // prevent redundant reloads
    _overviewLoaded = true;
    jQuery.post(ajaxurl, {action:'dit_ceo_dashboard', nonce}, function(res) {
        if (!res.success) return;
        const d = res.data;
        document.getElementById('stat-total').textContent   = d.total_employees;
        document.getElementById('stat-leaves').textContent  = d.pending_leaves;
        document.getElementById('stat-jobs').textContent    = d.open_jobs;

        if (document.getElementById('stat-payroll')) {
            document.getElementById('stat-payroll').textContent = '₨' + Number(d.total_salary || 0).toLocaleString();
        }

        // Nav badges
        const nb = document.getElementById('nb-emp');
        if (nb) { nb.textContent = d.total_employees; nb.className = 'nav-badge ' + (d.total_employees > 0 ? '' : 'zero'); }
        const nl = document.getElementById('nb-leave');
        if (nl) { nl.textContent = d.pending_leaves; nl.className = 'nav-badge ' + (d.pending_leaves > 0 ? '' : 'zero'); }

        // ===== EMPLOYEE ATTENDANCE VERTICAL BAR CHART =====
        (function() {
            var chart   = d.emp_att_chart || [];
            var wrap    = document.getElementById('adminAttChartWrap');
            var labels  = document.getElementById('adminAttChartLabels');
            var monthLbl= document.getElementById('adminAttMonthLabel');
            if (monthLbl) monthLbl.textContent = d.curr_month_label || '';
            if (!wrap || !chart.length) {
                if (wrap) wrap.innerHTML = '<div style="color:var(--text-3);font-size:12px;padding:20px 0">No employees yet.</div>';
                return;
            }
            function attColor(p) { return p >= 90 ? '#22c55e' : p >= 75 ? '#f59e0b' : '#f43f5e'; }
            var chartH   = 150;
            var barWidth = Math.max(28, Math.min(52, Math.floor((wrap.offsetWidth || 320) / chart.length) - 8));
            var barsHtml = '', labelsHtml = '';
            chart.forEach(function(emp, idx) {
                var color  = attColor(emp.pct);
                var fillH  = emp.working > 0 ? Math.max(Math.round((emp.pct / 100) * chartH), emp.pct > 0 ? 6 : 2) : 2;
                var isLow  = emp.pct < 75;
                var shadow = isLow ? 'box-shadow:0 0 0 2px ' + color + ',0 4px 12px rgba(244,63,94,0.3);' : '';
                barsHtml += '<div style="display:flex;flex-direction:column;align-items:center;justify-content:flex-end;gap:4px;height:100%;flex-shrink:0;width:' + barWidth + 'px">';
                barsHtml += '<div style="font-family:\'JetBrains Mono\',monospace;font-size:10px;font-weight:800;color:' + color + ';line-height:1;white-space:nowrap">' + (emp.working > 0 ? emp.pct + '%' : '—') + '</div>';
                barsHtml += '<div class="adm-att-bar" data-h="' + fillH + '" style="width:100%;height:0px;border-radius:6px 6px 3px 3px;background:' + color + ';transition:height 0.7s cubic-bezier(0.4,0,0.2,1) ' + (idx*60) + 'ms;position:relative;' + shadow + '">';
                if (fillH >= 32) barsHtml += '<div style="position:absolute;bottom:5px;left:0;right:0;text-align:center;font-family:\'JetBrains Mono\',monospace;font-size:9px;font-weight:700;color:rgba(255,255,255,0.9)">' + emp.present + '</div>';
                barsHtml += '</div></div>';
                var shortName = emp.short.length > 6 ? emp.short.slice(0,5)+'.' : emp.short;
                labelsHtml += '<div style="flex-shrink:0;width:' + barWidth + 'px;text-align:center;font-size:10px;font-weight:' + (isLow?'800':'600') + ';color:' + (isLow?color:'var(--text-3)') + ';white-space:nowrap;overflow:hidden;text-overflow:ellipsis" title="' + emp.name + ' — ' + emp.pct + '%">' + shortName + '</div>';
            });
            wrap.innerHTML = barsHtml; labels.innerHTML = labelsHtml;
            setTimeout(function() { wrap.querySelectorAll('.adm-att-bar').forEach(function(b){ b.style.height = b.getAttribute('data-h')+'px'; }); }, 80);
        })();

        // ===== SALARY & EXPENSE VERTICAL BAR CHART =====
        (function() {
            var chart  = d.fin_chart || [];
            var wrap   = document.getElementById('adminFinChartWrap');
            var labels = document.getElementById('adminFinChartLabels');
            if (!wrap || !chart.length) return;

            var chartH    = 150;
            var maxVal    = 1;
            chart.forEach(function(m) { maxVal = Math.max(maxVal, m.salary, m.expense); });

            var barsHtml = '', labelsHtml = '';
            var now      = new Date();
            var currYm   = now.toISOString().slice(0,7);

            chart.forEach(function(m, idx) {
                var isCurr    = (m.ym === currYm);
                var salH      = Math.max(m.salary  > 0 ? Math.round((m.salary  / maxVal) * chartH) : 0, m.salary  > 0 ? 6 : 0);
                var expH      = Math.max(m.expense > 0 ? Math.round((m.expense / maxVal) * chartH) : 0, m.expense > 0 ? 6 : 0);
                var opacity   = isCurr ? '1' : '0.65';
                var delay     = idx * 70;

                // Salary bar (blue)
                var salAmtK = m.salary >= 1000 ? Math.round(m.salary/1000)+'K' : m.salary;
                // Expense bar (amber)
                var expAmtK = m.expense >= 1000 ? Math.round(m.expense/1000)+'K' : (m.expense || '0');

                barsHtml += '<div style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:flex-end;height:100%;gap:2px">';
                barsHtml += '<div style="font-family:\'JetBrains Mono\',monospace;font-size:9px;font-weight:800;color:#60a5fa;opacity:' + opacity + ';line-height:1;white-space:nowrap">' + salAmtK + '</div>';
                // Two bars side by side
                barsHtml += '<div style="display:flex;gap:3px;align-items:flex-end;width:100%">';
                // Salary bar
                barsHtml += '<div class="adm-fin-bar" data-h="' + salH + '" style="flex:1;height:0px;border-radius:5px 5px 2px 2px;background:#60a5fa;opacity:' + opacity + ';transition:height 0.7s cubic-bezier(0.4,0,0.2,1) ' + delay + 'ms;' + (isCurr ? 'box-shadow:0 0 0 1px #60a5fa,0 4px 12px rgba(96,165,250,0.3);' : '') + '"></div>';
                // Expense bar
                barsHtml += '<div class="adm-fin-bar" data-h="' + expH + '" style="flex:1;height:0px;border-radius:5px 5px 2px 2px;background:#f59e0b;opacity:' + opacity + ';transition:height 0.7s cubic-bezier(0.4,0,0.2,1) ' + (delay+30) + 'ms;' + (isCurr ? 'box-shadow:0 0 0 1px #f59e0b,0 4px 12px rgba(245,158,11,0.3);' : '') + '"></div>';
                barsHtml += '</div>';
                barsHtml += '</div>';

                labelsHtml += '<div style="flex:1;text-align:center;font-size:11px;font-weight:' + (isCurr?'800':'600') + ';color:' + (isCurr?'var(--accent)':'var(--text-3)') + '">' + m.label + '</div>';
            });

            wrap.innerHTML = barsHtml; labels.innerHTML = labelsHtml;
            setTimeout(function() { wrap.querySelectorAll('.adm-fin-bar').forEach(function(b){ b.style.height = b.getAttribute('data-h')+'px'; }); }, 80);

            // Current month totals
            var curr = chart[chart.length - 1];
            var salEl = document.getElementById('adminFinSalaryTotal');
            var expEl = document.getElementById('adminFinExpTotal');
            if (salEl) salEl.textContent = curr && curr.salary  ? '₨' + Number(curr.salary).toLocaleString()  : '₨ 0';
            if (expEl) expEl.textContent = curr && curr.expense ? '₨' + Number(curr.expense).toLocaleString() : '₨ 0';
        })();
        // ===== END CHARTS =====
    });

    // Pending leaves for dashboard
    jQuery.post(ajaxurl, {action:'dit_get_leaves', nonce, status:'pending'}, function(res) {
        const tb = document.getElementById('dashLeaveTable');
        if (!tb) return;
        if (!res.success || !res.data.leaves.length) {
            tb.innerHTML = '<tr><td colspan="4"><div class="empty"><p>No pending leave requests.</p></div></td></tr>'; return;
        }
        tb.innerHTML = res.data.leaves.slice(0,5).map(l => `<tr>
            <td><strong>${l.emp_name}</strong></td>
            <td>${l.type}</td>
            <td>${l.days}d</td>
            <td><div style="display:flex;gap:4px">
                <button class="btn btn-outline btn-xs" style="color:var(--green);border-color:var(--green)" onclick="quickLeaveAction(${l.id},'approved')">✓</button>
                <button class="btn btn-outline btn-xs" style="color:var(--red);border-color:var(--red)" onclick="quickLeaveAction(${l.id},'rejected')">✗</button>
            </div></td>
        </tr>`).join('');
    });
}

function quickLeaveAction(leaveId, action) {
    jQuery.post(ajaxurl, {action:'dit_update_leave', nonce, leave_id:leaveId, leave_action:action}, function(res) {
        if (res.success) { showToast('Leave ' + action, 'success'); loadLeaves('pending'); _overviewLoaded = false; }
        else showToast(res.data.msg, 'error');
    });
}

// ===== EMPLOYEES =====
function loadEmployees() {
    const tb = document.getElementById('employeeTableBody');
    if (tb) tb.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:30px;color:var(--text-3)"><svg style="width:20px;height:20px;animation:spin 0.8s linear infinite;margin-bottom:8px;display:block;margin:0 auto 8px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>Loading...</td></tr>';
    jQuery.post(ajaxurl, {action:'dit_get_employees', nonce}, function(res) {
        if (!res.success || !res.data.employees.length) {
            tb.innerHTML = '<tr><td colspan="6"><div class="empty"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg><p>No employees yet. Add your first employee!</p></div></td></tr>';
            return;
        }
        const colors = ['#d44a00','#e85a10','#f59e0b','#60a5fa','#22c55e','#f43f5e'];
        tb.innerHTML = res.data.employees.map((emp, i) => {
            const c = colors[i % colors.length];
            const esc = emp.name.replace(/'/g, "\\'");
            return `<tr>
                <td><div class="emp-cell"><div class="e-av" style="background:${c}">${emp.name.substring(0,2).toUpperCase()}</div><div><strong>${emp.name}</strong><small>${emp.dept || '—'}</small></div></div></td>
                <td>${emp.dept || '—'}</td>
                <td>${emp.designation || '—'}</td>
                <td><span class="eid">${emp.emp_id || '—'}</span></td>
                <td><span class="badge b-green">Active</span></td>
                <td><div class="tbl-actions">
                    <button class="btn btn-primary btn-xs" onclick="openEditEmployee(${emp.id})" title="Edit Info, Salary & Password">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:12px;height:12px"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit
                    </button>
                    <button class="btn btn-xs btn-wa" onclick="adminSendWA(${emp.id},'${esc}')" style="font-size:11px;padding:5px 10px">💬 WA</button>
                    <button class="btn btn-danger btn-xs" onclick="confirmRemoveEmployee(${emp.id},'${esc}')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:12px;height:12px"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg> Remove
                    </button>
                </div></td>
            </tr>`;
        }).join('');
    });
}

function confirmBulkDeleteEmployees() {
    showConfirm(
        'Delete ALL Employees?',
        'This will permanently delete ALL employees, their attendance, tasks, leaves, and salary records. Their login access will also be revoked. This CANNOT be undone.',
        'Delete All',
        function() {
            const confirmBtn = document.getElementById('confirmBtn');
            if (confirmBtn) btnLoad(confirmBtn);
            jQuery.post(ajaxurl, {action:'dit_bulk_delete_employees', nonce}, function(res) {
                if (confirmBtn) btnReset(confirmBtn);
                closeModal('modal-confirm');
                if (res.success) {
                    showToast(res.data.msg, 'success');
                    loadEmployees();
                    _overviewLoaded = false;
                } else {
                    showToast(res.data.msg || 'Error deleting employees.', 'error');
                }
            }).fail(function() {
                if (confirmBtn) btnReset(confirmBtn);
                closeModal('modal-confirm');
                showToast('Connection error.', 'error');
            });
        }
    );
}

function confirmRemoveEmployee(id, name) {
    showConfirm('Remove Employee?', `This will permanently remove "${name}" and all their data (attendance, tasks, leaves, payroll). This cannot be undone.`, 'Remove Employee', function() {
        const confirmBtn = document.getElementById('confirmBtn');
        if (confirmBtn) btnLoad(confirmBtn);
        // OPTIMISTIC: remove row from table immediately
        const rows = document.querySelectorAll('#employeeTableBody tr');
        let removedRow = null;
        rows.forEach(function(row) {
            if (row.innerHTML.includes('openEditEmployee(' + id + ')') || row.innerHTML.includes('confirmRemoveEmployee(' + id + ',')) {
                removedRow = row.cloneNode(true);
                row.style.transition = 'opacity 0.2s';
                row.style.opacity = '0';
                setTimeout(function() { row.remove(); }, 200);
            }
        });
        jQuery.post(ajaxurl, {action:'dit_remove_employee', nonce, emp_id:id}, function(res) {
            if (confirmBtn) btnReset(confirmBtn);
            closeModal('modal-confirm');
            if (res.success) {
                showToast('Employee removed.', 'success');
                loadEmployees(); // sync with server silently
                _overviewLoaded = false;
            } else {
                showToast(res.data.msg || 'Delete failed.', 'error');
                // Restore row if failed
                if (removedRow) {
                    const tb = document.getElementById('employeeTableBody');
                    if (tb) { removedRow.style.opacity = '1'; tb.appendChild(removedRow); }
                }
            }
        }).fail(function() {
            if (confirmBtn) btnReset(confirmBtn);
            closeModal('modal-confirm');
            showToast('Connection error.', 'error');
            if (removedRow) {
                const tb = document.getElementById('employeeTableBody');
                if (tb) { removedRow.style.opacity = '1'; tb.appendChild(removedRow); }
            }
        });
    });
}

function openAssignTaskForEmp(id, name) {
    openModal('modal-assign-task');
    loadEmployeeSelect(id);
}
function loadEmployeeSelect(selectedId) {
    jQuery.post(ajaxurl, {action:'dit_get_employees', nonce}, function(res) {
        if (!res.success) return;
        const sel = document.getElementById('taskEmployee');
        sel.innerHTML = '<option value="">-- Select Employee --</option>' +
            res.data.employees.map(e => `<option value="${e.id}" ${e.id==selectedId?'selected':''}>${e.name}${e.dept?' ('+e.dept+')':''}</option>`).join('');
    });
}
function exportData(type) {
    let month = '';
    if (type === 'payroll') month = document.getElementById('payrollMonth').value;
    else if (type === 'expenses') month = document.getElementById('expenseMonth') ? document.getElementById('expenseMonth').value : '';
    if (!month) month = new Date().toISOString().substring(0,7);

    const actionMap = {payroll:'dit_export_payroll', expenses:'dit_export_expenses'};
    jQuery.post(ajaxurl, {action: actionMap[type], nonce, month}, function(res) {
        if (!res.success || !res.data.csv) { showToast('Export failed.', 'error'); return; }
        const rows = res.data.csv;
        let csv = rows.map(r => r.map(c => '"' + String(c).replace(/"/g,'""') + '"').join(',')).join('\n');
        const blob = new Blob(['\ufeff' + csv], {type:'text/csv;charset=utf-8'});
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url; a.download = type + '-' + month + '.csv';
        document.body.appendChild(a); a.click(); document.body.removeChild(a);
        URL.revokeObjectURL(url);
        showToast(type + ' exported successfully!', 'success');
    });
}
function exportCSV(type) { exportData(type || 'payroll'); }

// ===== EXPENSES =====
function switchExpTab(tab) {
    document.querySelectorAll('.month-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.exp-tab-content').forEach(c => c.classList.remove('active'));
    document.getElementById('expTab-' + tab).classList.add('active');
    document.getElementById('expContent-' + tab).classList.add('active');
    if (tab === 'salary') loadSalaryOverview();
    if (tab === 'marketing') loadMarketingExpenses();
    if (tab === 'earning') loadDIEarning();
}

function openAddMarketingExpense() {
    openModal('modal-add-expense');
    // Pre-select marketing category
    const catEl = document.getElementById('exp-cat');
    if (catEl) catEl.value = 'marketing';
}

function loadMarketingExpenses() {
    const monthEl = document.getElementById('marketingExpenseMonth');
    const month = monthEl ? monthEl.value : new Date().toISOString().substring(0,7);
    const ml = document.getElementById('mkt-month-label');
    if (ml && month) {
        const d = new Date(month + '-01');
        ml.textContent = d.toLocaleString('default',{month:'long',year:'numeric'});
    }
    jQuery.post(ajaxurl, {action:'dit_get_expenses', nonce, month}, function(res) {
        if (!res.success) return;
        const d = res.data;
        // Filter only marketing category
        const mktExpenses = (d.expenses || []).filter(e => e.category === 'marketing');
        const total = mktExpenses.reduce((s, e) => s + Number(e.amount || 0), 0);
        const setEl = (id, val) => { const el = document.getElementById(id); if(el) el.textContent = val; };
        setEl('mkt-total', '\u20a8 ' + Number(total).toLocaleString());
        setEl('mkt-count', mktExpenses.length);
        const tb = document.getElementById('marketingExpenseTableBody');
        if (!tb) return;
        if (!mktExpenses.length) {
            tb.innerHTML = '<tr><td colspan="6"><div class="empty"><p>No marketing expenses for this month.</p></div></td></tr>';
            return;
        }
        tb.innerHTML = mktExpenses.map(e => `<tr>
            <td>${e.date}</td>
            <td><strong>${e.title}</strong></td>
            <td><span class="badge" style="background:rgba(168,85,247,.15);color:#a855f7">${e.category}</span></td>
            <td style="font-family:'JetBrains Mono',monospace;font-weight:700;color:#a855f7">\u20a8 ${Number(e.amount).toLocaleString()}</td>
            <td style="color:var(--text-3);font-size:12px">${e.notes || '\u2014'}</td>
            <td><button class="btn btn-danger btn-xs" onclick="confirmDeleteExpense(${e.id},'${e.title.replace(/'/g,"\\'")}')">Delete</button></td>
        </tr>`).join('');
    });
}

function exportMarketingCSV() {
    const monthEl = document.getElementById('marketingExpenseMonth');
    const month = monthEl ? monthEl.value : new Date().toISOString().substring(0,7);
    const rows = document.querySelectorAll('#marketingExpenseTableBody tr');
    let csv = 'Date,Title,Category,Amount,Notes\n';
    rows.forEach(function(row) {
        const cells = row.querySelectorAll('td');
        if (cells.length < 5) return;
        const date = cells[0].textContent.trim();
        const title = cells[1].textContent.trim();
        const cat = cells[2].textContent.trim();
        const amt = cells[3].textContent.replace(/[^\d.]/g,'').trim();
        const notes = cells[4].textContent.trim();
        csv += `"${date}","${title}","${cat}","${amt}","${notes}"\n`;
    });
    const blob = new Blob([csv], {type:'text/csv'});
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'marketing-expenses-' + month + '.csv';
    a.click();
}

// ===== DI EARNING =====
function loadDIEarning() {
    const monthEl = document.getElementById('earningMonth');
    const month = monthEl ? monthEl.value : new Date().toISOString().substring(0,7);

    jQuery.post(ajaxurl, {action:'dit_get_earnings', nonce, month}, function(res) {
        if (!res.success) return;
        const d = res.data;
        const fmt = v => '\u20a8 ' + Number(v).toLocaleString();
        const setEl = (id, val) => { const e = document.getElementById(id); if(e) e.textContent = val; };

        // Summary cards
        setEl('earn-total-disp', fmt(d.total_earning));
        setEl('earn-exp-disp',   fmt(d.total_expenses));
        setEl('earn-count-disp', d.earnings.length);

        const net = d.net;
        const isProfit = net >= 0;
        const netEl = document.getElementById('earn-net-disp');
        const netCard = document.getElementById('earnNetCard');
        const netLbl = document.getElementById('earnNetCardLabel');
        if (netEl) {
            netEl.textContent = fmt(Math.abs(net));
            netEl.style.color = isProfit ? 'var(--green)' : 'var(--red)';
        }
        if (netLbl) netLbl.textContent = isProfit ? '\u2713 Profit' : '\u2715 Loss';
        if (netCard) {
            netCard.style.background = isProfit
                ? 'linear-gradient(135deg,rgba(16,185,129,.15),var(--bg-input))'
                : 'linear-gradient(135deg,rgba(239,68,68,.15),var(--bg-input))';
            netCard.style.border = isProfit
                ? '1px solid rgba(16,185,129,.3)'
                : '1px solid rgba(239,68,68,.3)';
        }

        // P&L Banner
        const banner = document.getElementById('diPLBanner');
        if (banner) {
            banner.style.display = 'block';
            banner.style.background = isProfit
                ? 'linear-gradient(135deg,rgba(16,185,129,.18),rgba(16,185,129,.06))'
                : 'linear-gradient(135deg,rgba(239,68,68,.18),rgba(239,68,68,.06))';
            banner.style.border = isProfit
                ? '1px solid rgba(16,185,129,.3)'
                : '1px solid rgba(239,68,68,.3)';
            banner.style.color = isProfit ? 'var(--green)' : 'var(--red)';
        }
        const mthLabel = month ? new Date(month + '-01').toLocaleString('default',{month:'long',year:'numeric'}) : '';
        setEl('plBannerLabel', mthLabel + ' \u2014 ' + (isProfit ? 'PROFIT' : 'LOSS'));
        setEl('plBannerAmount', (isProfit ? '+' : '\u2212') + '\u20a8 ' + Number(Math.abs(net)).toLocaleString());
        setEl('plEarning',  fmt(d.total_earning));
        setEl('plOffice',   fmt(d.total_office));
        setEl('plMarketing',fmt(d.total_marketing));
        setEl('plSalary',   fmt(d.total_salary));
        setEl('plNetLabel', isProfit ? 'Net Profit' : 'Net Loss');
        setEl('plNet', (isProfit ? '+' : '\u2212') + '\u20a8 ' + Number(Math.abs(net)).toLocaleString());
        const plNetEl = document.getElementById('plNet');
        if (plNetEl) plNetEl.style.color = isProfit ? 'var(--green)' : 'var(--red)';

        // Table
        const tb = document.getElementById('earningTableBody');
        if (!tb) return;
        if (!d.earnings.length) {
            tb.innerHTML = '<tr><td colspan="5"><div class="empty"><p>No earnings recorded for this month. Click \u201cAdd Earning\u201d to record income.</p></div></td></tr>';
            return;
        }
        tb.innerHTML = d.earnings.map(e => `<tr>
            <td>${e.date}</td>
            <td><strong>${e.title}</strong></td>
            <td style="font-family:'JetBrains Mono',monospace;font-weight:700;color:var(--green)">\u20a8 ${Number(e.amount).toLocaleString()}</td>
            <td style="color:var(--text-3);font-size:12px">${e.notes || '\u2014'}</td>
            <td><button class="btn btn-danger btn-xs" onclick="confirmDeleteEarning(${e.id},'${e.title.replace(/'/g,"\\'")}')">Delete</button></td>
        </tr>`).join('');
    });
}

function addEarning() {
    const al     = document.getElementById('earningAlert');
    const title  = document.getElementById('earn-title').value.trim();
    const amount = document.getElementById('earn-amount').value;
    const dateEl = document.getElementById('earn-date');
    const date   = dateEl ? dateEl.value || new Date().toISOString().split('T')[0] : new Date().toISOString().split('T')[0];
    const notes  = document.getElementById('earn-notes').value;

    if (al) al.innerHTML = '';
    if (!title) {
        if (al) al.innerHTML = '<div class="dit-alert error"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/></svg>Title is required.</div>';
        return;
    }
    if (!amount || parseFloat(amount) <= 0) {
        if (al) al.innerHTML = '<div class="dit-alert error"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/></svg>Please enter a valid amount.</div>';
        return;
    }

    const btn = document.querySelector('#modal-add-earning .btn-success');
    if (btn) btnLoad(btn);

    jQuery.post(ajaxurl, {
        action: 'dit_add_earning',
        nonce,
        earning_title:  title,
        earning_amount: amount,
        earning_date:   date,
        earning_notes:  notes,
    }, function(res) {
        if (btn) btnReset(btn);
        if (res.success) {
            showToast(res.data.msg || 'Earning added!', 'success');
            document.getElementById('earn-title').value  = '';
            document.getElementById('earn-amount').value = '';
            document.getElementById('earn-notes').value  = '';
            if (al) al.innerHTML = '';
            closeModal('modal-add-earning');
            loadDIEarning();
        } else {
            const msg = (res.data && res.data.msg) ? res.data.msg : 'Failed to add earning.';
            if (al) al.innerHTML = '<div class="dit-alert error"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/></svg>' + msg + '</div>';
        }
    }).fail(function() {
        if (btn) btnReset(btn);
        if (al) al.innerHTML = '<div class="dit-alert error">Connection error. Please try again.</div>';
    });
}

function confirmDeleteEarning(id, title) {
    showConfirm('Delete Earning?', 'Delete earning "' + title + '"? This cannot be undone.', 'Delete', function() {
        const rows = document.querySelectorAll('#earningTableBody tr');
        rows.forEach(function(row) {
            if (row.innerHTML.includes('confirmDeleteEarning(' + id + ',')) {
                row.style.transition = 'opacity 0.2s';
                row.style.opacity = '0';
                setTimeout(function() { row.remove(); }, 200);
            }
        });
        closeModal('modal-confirm');
        jQuery.post(ajaxurl, {action:'dit_delete_earning', nonce, earning_id: id}, function(res) {
            if (res.success) {
                showToast('Earning deleted.', 'success');
                loadDIEarning();
            } else {
                showToast((res.data && res.data.msg) ? res.data.msg : 'Delete failed.', 'error');
                loadDIEarning();
            }
        }).fail(function() { showToast('Connection error.', 'error'); });
    });
}

function loadSalaryOverview() {
    const monthEl = document.getElementById('salaryOverviewMonth');
    const month = monthEl ? monthEl.value : new Date().toISOString().substring(0,7);
    jQuery.post(ajaxurl, {action:'dit_get_payroll', nonce, month}, function(res) {
        const tb = document.getElementById('salaryOverviewBody');
        if (!res.success || !res.data.payroll.length) {
            if (tb) tb.innerHTML = '<tr><td colspan="6"><div class="empty"><p>No salary data for this month. Go to Payroll to process.</p></div></td></tr>';
            const setZ = id => { const e=document.getElementById(id); if(e) e.textContent='0'; };
            ['sal-total','sal-count','sal-paid','sal-pending'].forEach(id => { const e=document.getElementById(id); if(e) e.textContent = id==='sal-total'?'\u20a8 0':'0'; });
            return;
        }
        const payroll = res.data.payroll;
        let total = 0, paid = 0, pending = 0;
        payroll.forEach(p => {
            total += Number(p.net_pay || 0);
            if (p.status === 'paid') paid++; else pending++;
        });
        document.getElementById('sal-total').textContent = '\u20a8 ' + Number(total).toLocaleString();
        document.getElementById('sal-count').textContent = payroll.length;
        document.getElementById('sal-paid').textContent = paid;
        document.getElementById('sal-pending').textContent = pending;
        if (tb) tb.innerHTML = payroll.map(p => `<tr>
            <td><div class="emp-cell"><div class="e-av" style="background:#d44a00">${(p.name||'?').substring(0,2).toUpperCase()}</div><div><strong>${p.name}</strong></div></div></td>
            <td style="color:var(--text-3);font-size:12px">${p.dept || '\u2014'}</td>
            <td style="font-family:'JetBrains Mono',monospace">\u20a8 ${Number(p.basic||0).toLocaleString()}</td>
            <td style="font-family:'JetBrains Mono',monospace;color:var(--red)">\u20a8 ${Number((p.deduction||0) + (p.absence_ded||0)).toLocaleString()}</td>
            <td style="font-family:'JetBrains Mono',monospace;font-weight:700;color:var(--green)">\u20a8 ${Number(p.net_pay||0).toLocaleString()}</td>
            <td><span class="badge ${p.status==='paid'?'b-green':'b-yellow'}">${p.status||'pending'}</span></td>
        </tr>`).join('');
    });
}

function loadExpenses() {
    const monthEl = document.getElementById('expenseMonth');
    const month = monthEl ? monthEl.value : new Date().toISOString().substring(0,7);
    const ml = document.getElementById('exp-month-label');
    if (ml && month) {
        const d = new Date(month + '-01');
        ml.textContent = d.toLocaleString('default',{month:'long',year:'numeric'});
    }
    jQuery.post(ajaxurl, {action:'dit_get_expenses', nonce, month}, function(res) {
        if (!res.success) return;
        const d = res.data;
        const setEl = (id, val) => { const e = document.getElementById(id); if(e) e.textContent = val; };
        setEl('exp-total', '\u20a8 ' + Number(d.total_expenses).toLocaleString());
        setEl('exp-count', d.expenses ? d.expenses.length : 0);
        setEl('exp-salary', '\u20a8 ' + Number(d.total_salary).toLocaleString());
        setEl('exp-grand', '\u20a8 ' + Number(d.grand_total).toLocaleString());
        setEl('exp-emps', d.emp_count);
        const tb = document.getElementById('expenseTableBody') || document.getElementById('expTableBody');
        if (!tb) return;
        if (!d.expenses.length) {
            tb.innerHTML = '<tr><td colspan="6"><div class="empty"><p>No expenses for this month.</p></div></td></tr>';
            return;
        }
        tb.innerHTML = d.expenses.map(e => `<tr>
            <td>${e.date}</td>
            <td><strong>${e.title}</strong></td>
            <td><span class="badge b-blue">${e.category}</span></td>
            <td style="font-family:'JetBrains Mono',monospace;font-weight:700;color:var(--red)">\u20a8 ${Number(e.amount).toLocaleString()}</td>
            <td style="color:var(--text-3);font-size:12px">${e.notes || '\u2014'}</td>
            <td><button class="btn btn-danger btn-xs" onclick="confirmDeleteExpense(${e.id},'${e.title.replace(/'/g,"\\'")}')">Delete</button></td>
        </tr>`).join('');
    });
}
function addExpense() {
    const al     = document.getElementById('expAlert');
    const title  = document.getElementById('exp-title').value.trim();
    const amount = document.getElementById('exp-amount').value;
    const cat    = document.getElementById('exp-cat').value;
    const dateEl = document.getElementById('exp-date');
    const date   = dateEl ? dateEl.value || new Date().toISOString().split('T')[0] : new Date().toISOString().split('T')[0];
    const notes  = document.getElementById('exp-notes').value;

    if (al) al.innerHTML = '';

    if (!title) {
        if (al) al.innerHTML = '<div class="dit-alert error"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/></svg>Expense title is required.</div>';
        return;
    }
    if (!amount || parseFloat(amount) <= 0) {
        if (al) al.innerHTML = '<div class="dit-alert error"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/></svg>Please enter a valid amount.</div>';
        return;
    }

    const btn = document.querySelector('#modal-add-expense .btn-primary');
    if (btn) btnLoad(btn);

    jQuery.post(ajaxurl, {
        action:           'dit_add_expense',
        nonce,
        expense_title:    title,
        expense_amount:   amount,
        expense_category: cat,
        expense_date:     date,
        expense_notes:    notes
    }, function(res) {
        if (btn) btnReset(btn);
        if (res.success) {
            showToast(res.data.msg || 'Expense added!', 'success');
            // Clear form
            document.getElementById('exp-title').value  = '';
            document.getElementById('exp-amount').value = '';
            document.getElementById('exp-notes').value  = '';
            if (dateEl) dateEl.value = '';
            if (al) al.innerHTML = '';
            closeModal('modal-add-expense');
            loadExpenses();
        } else {
            const msg = (res.data && res.data.msg) ? res.data.msg : 'Failed to add expense. Please try again.';
            if (al) al.innerHTML = '<div class="dit-alert error"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/></svg>' + msg + '</div>';
            showToast(msg, 'error');
        }
    }).fail(function(xhr) {
        if (btn) btnReset(btn);
        const msg = 'Connection error. Please try again.';
        if (al) al.innerHTML = '<div class="dit-alert error"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/></svg>' + msg + '</div>';
        showToast(msg, 'error');
    });
}

function confirmDeleteExpense(id, title) {
    showConfirm('Delete Expense?', 'Delete expense "'+title+'"? This cannot be undone.', 'Delete', function() {
        const confirmBtn = document.getElementById('confirmBtn');
        if (confirmBtn) btnLoad(confirmBtn);
        // OPTIMISTIC: hide row immediately
        const rows = document.querySelectorAll('#expenseTableBody tr');
        let removedRow = null;
        rows.forEach(function(row) {
            if (row.innerHTML.includes('confirmDeleteExpense(' + id + ',')) {
                removedRow = row.cloneNode(true);
                row.style.transition = 'opacity 0.2s';
                row.style.opacity = '0';
                setTimeout(function() { row.remove(); }, 200);
            }
        });
        closeModal('modal-confirm'); // close immediately for speed
        if (confirmBtn) btnReset(confirmBtn);
        jQuery.post(ajaxurl, {action:'dit_delete_expense', nonce, expense_id: id}, function(res) {
            if (res.success) {
                showToast('Expense deleted.', 'success');
                loadExpenses(); // sync counts
            } else {
                showToast((res.data && res.data.msg) ? res.data.msg : 'Delete failed.', 'error');
                if (removedRow) {
                    const tb = document.getElementById('expenseTableBody');
                    if (tb) { removedRow.style.opacity='1'; tb.appendChild(removedRow); }
                }
            }
        }).fail(function() {
            showToast('Connection error.', 'error');
            if (removedRow) {
                const tb = document.getElementById('expenseTableBody');
                if (tb) { removedRow.style.opacity='1'; tb.appendChild(removedRow); }
            }
        });
    });
}


// ===== TASKS =====
function loadTasks() {
    loadEmployeeSelect(0);
    jQuery.post(ajaxurl, {action:'dit_ceo_tasks', nonce}, function(res) {
        const tb = document.getElementById('tasksTableBody');
        if (!res.success || !res.data.tasks.length) {
            tb.innerHTML = '<tr><td colspan="6"><div class="empty"><p>No tasks yet. Assign your first task!</p></div></td></tr>';
            return;
        }
        tb.innerHTML = res.data.tasks.map(t => {
            const pc = t.priority==='high'?'b-red':t.priority==='medium'?'b-yellow':'b-green';
            const sc = t.status==='done'?'b-green':t.status==='progress'?'b-blue':'b-muted';
            const esc = t.title.replace(/'/g, "\\'");
            return `<tr>
                <td><strong style="color:var(--text-1)">${t.title}</strong></td>
                <td>${t.assigned_to}</td>
                <td><span class="badge ${pc}">${t.priority}</span></td>
                <td>${t.due||'—'}</td>
                <td><span class="badge ${sc}">${t.status}</span></td>
                <td><button class="btn btn-danger btn-xs" onclick="confirmDeleteTask(${t.id},'${esc}')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/></svg> Delete
                </button></td>
            </tr>`;
        }).join('');
    });
}

function confirmDeleteTask(id, title) {
    showConfirm('Delete Task?', `Permanently delete task "${title}"? This cannot be undone.`, 'Delete Task', function() {
        const cb = document.getElementById('confirmBtn'); if(cb) btnLoad(cb);
        // Optimistic: hide row immediately
        const rows = document.querySelectorAll('#tasksTableBody tr');
        let removedRow = null;
        rows.forEach(function(row) {
            if (row.innerHTML.includes('confirmDeleteTask(' + id + ',')) {
                removedRow = row.cloneNode(true);
                row.style.opacity = '0'; row.style.transition = 'opacity 0.2s';
                setTimeout(function(){ row.remove(); }, 200);
            }
        });
        closeModal('modal-confirm'); if(cb) btnReset(cb);
        jQuery.post(ajaxurl, {action:'dit_delete_task', nonce, task_id:id}, function(res) {
            if (res.success) { showToast('Task deleted.', 'success'); loadTasks(); }
            else {
                showToast(res.data.msg || 'Delete failed.', 'error');
                if(removedRow){ const tb=document.getElementById('tasksTableBody'); if(tb){removedRow.style.opacity='1';tb.appendChild(removedRow);} }
            }
        }).fail(function(){
            showToast('Connection error.','error');
            if(removedRow){ const tb=document.getElementById('tasksTableBody'); if(tb){removedRow.style.opacity='1';tb.appendChild(removedRow);} }
        });
    });
}

// ===== LEAVES =====
function loadLeaves(status) {
    jQuery.post(ajaxurl, {action:'dit_get_leaves', nonce, status: status||'pending'}, function(res) {
        const tb = document.getElementById('leaveTableBody');
        if (!res.success || !res.data.leaves.length) {
            tb.innerHTML = `<tr><td colspan="8"><div class="empty"><p>No ${status} leave requests.</p></div></td></tr>`;
            return;
        }
        tb.innerHTML = res.data.leaves.map(l => {
            const sc = l.status==='approved'?'b-green':l.status==='rejected'?'b-red':'b-yellow';
            return `<tr>
                <td><div class="emp-cell"><div class="e-av" style="background:var(--accent)">${l.emp_name.substring(0,2).toUpperCase()}</div><strong>${l.emp_name}</strong></div></td>
                <td>${l.type}</td>
                <td>${l.from}</td>
                <td>${l.to}</td>
                <td>${l.days}</td>
                <td style="max-width:130px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">${l.reason}</td>
                <td><span class="badge ${sc}">${l.status}</span></td>
                <td><div class="action-btns">
                    ${l.status==='pending'?`
                        <button class="btn btn-success btn-xs" onclick="updateLeave(${l.id},'approved')">✓</button>
                        <button class="btn btn-danger btn-xs"  onclick="updateLeave(${l.id},'rejected')">✕</button>
                    `:''}
                    <button class="btn btn-outline btn-xs" onclick="confirmDeleteLeave(${l.id})" title="Delete">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:12px;height:12px"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/></svg>
                    </button>
                </div></td>
            </tr>`;
        }).join('');
    });
}
function updateLeave(id, action) {
    jQuery.post(ajaxurl, {action:'dit_update_leave', nonce, leave_id:id, leave_action:action}, function(res) {
        if (res.success) { showToast(res.data.msg, 'success'); loadLeaves('pending'); _overviewLoaded = false; }
        else showToast(res.data.msg, 'error');
    });
}
function confirmDeleteLeave(id) {
    showConfirm('Delete Leave Request?', 'This will permanently remove this leave request.', 'Delete', function() {
        closeModal('modal-confirm');
        jQuery.post(ajaxurl, {action:'dit_delete_leave', nonce, leave_id:id}, function(res) {
            if (res.success) { showToast('Leave deleted.', 'success'); loadLeaves('pending'); }
            else showToast(res.data.msg || 'Delete failed.', 'error');
        }).fail(function(){ showToast('Connection error.','error'); });
    });
}

// ===== PAYROLL =====
function loadPayroll() {
    const month = document.getElementById('payrollMonth').value;
    jQuery.post(ajaxurl, {action:'dit_get_payroll', nonce, month}, function(res) {
        const tb = document.getElementById('payrollTableBody');
        if (!res.success || !res.data.payroll.length) {
            tb.innerHTML = '<tr><td colspan="9"><div class="empty"><p>No employees found.</p></div></td></tr>';
            return;
        }
        tb.innerHTML = res.data.payroll.map(p => {
            const absWarn = p.abs_extra > 0;
            return `<tr>
            <td><div class="emp-cell"><div class="e-av" style="background:var(--accent)">${p.name.substring(0,2).toUpperCase()}</div><strong>${p.name}</strong></div></td>
            <td>${p.dept||'—'}</td>
            <td style="font-family:'JetBrains Mono',monospace">₨ ${Number(p.basic).toLocaleString()}</td>
            <td>${absWarn
                ? `<span class="badge b-red">${p.abs_count} (${p.abs_extra} extra)</span>`
                : `<span class="badge ${p.abs_count >= 3 ? 'b-yellow' : 'b-green'}">${p.abs_count}</span>`
            }</td>
            <td style="color:${absWarn?'var(--red)':'var(--green)'}; font-weight:${absWarn?'700':'400'}; font-family:'JetBrains Mono',monospace">${absWarn ? '₨ '+Number(p.abs_deduction).toLocaleString() : '₨ 0'}</td>
            <td style="color:var(--green);font-weight:700;font-family:'JetBrains Mono',monospace">₨ ${Number(p.net).toLocaleString()}</td>
            <td><span class="badge ${p.status==='paid'?'b-green':'b-yellow'}">${p.status}</span></td>
            <td>${p.status!=='paid'?`<button class="btn btn-success btn-xs" onclick="markPaid(${p.id},'${month}')">Mark Paid</button>`:'<span style="color:var(--text-3);font-size:11px">✓ Paid</span>'}</td>
        </tr>`}).join('');
    });
}
function markPaid(empId, month) {
    jQuery.post(ajaxurl, {action:'dit_mark_paid', nonce, emp_id:empId, month}, function(res) {
        if (res.success) { showToast(res.data.msg, 'success'); loadPayroll(); }
        else showToast(res.data.msg, 'error');
    });
}

// ===== ANNOUNCEMENTS =====
function loadAnnouncements() {
    jQuery.post(ajaxurl, {action:'dit_get_announcements', nonce}, function(res) {
        const el = document.getElementById('announcementList');
        if (!res.success || !res.data.announcements.length) {
            el.innerHTML = '<div class="empty"><p>No announcements yet.</p></div>'; return;
        }
        el.innerHTML = res.data.announcements.map(a => `
            <div class="ann-item">
                <h4>${a.title}</h4>
                <p>${a.content}</p>
                <div class="ann-meta">By ${a.author} · ${a.date}</div>
                ${a.id ? `<div class="ann-delete"><button class="btn btn-danger btn-xs" onclick="confirmDeleteAnn(${a.id},'${a.title.replace(/'/g,"\\'")}')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:12px;height:12px"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/></svg> Delete
                </button></div>` : ''}
            </div>`).join('');
    });
}
function confirmDeleteAnn(id, title) {
    showConfirm('Delete Announcement?', `Permanently delete "${title}"?`, 'Delete', function() {
        const cb = document.getElementById('confirmBtn'); if(cb) btnLoad(cb);
        closeModal('modal-confirm'); if(cb) btnReset(cb);
        jQuery.post(ajaxurl, {action:'dit_delete_announcement', nonce, ann_id:id}, function(res) {
            if (res.success) { showToast('Announcement deleted.', 'success'); loadAnnouncements(); }
            else showToast(res.data.msg || 'Delete failed.', 'error');
        }).fail(function(){ showToast('Connection error.','error'); });
    });
}
function postAnnouncement() {
    const title = document.getElementById('annTitle').value.trim();
    const content = document.getElementById('annContent').value.trim();
    if (!title) { document.getElementById('annAlert').innerHTML = '<div class="dit-alert error"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/></svg>Title is required.</div>'; return; }
    jQuery.post(ajaxurl, {action:'dit_post_announcement', nonce, ann_title:title, ann_content:content}, function(res) {
        if (res.success) {
            showToast(res.data.msg, 'success');
            document.getElementById('annTitle').value = '';
            document.getElementById('annContent').value = '';
            document.getElementById('annAlert').innerHTML = '';
            loadAnnouncements();
        } else showToast(res.data.msg, 'error');
    });
}
function postAnnouncementModal() {
    const _btn = event ? event.target.closest('button') : null; if(_btn) btnLoad(_btn);
    const title = document.getElementById('annModalTitle').value.trim();
    const content = document.getElementById('annModalContent').value.trim();
    if (!title) { if(_btn) btnDone(_btn); document.getElementById('annModalAlert').innerHTML = '<div class="dit-alert error">Title required.</div>'; return; }
    jQuery.post(ajaxurl, {action:'dit_post_announcement', nonce, ann_title:title, ann_content:content}, function(res) {
        if(_btn) btnDone(_btn);
        if (res.success) { closeModal('modal-announcement'); showToast(res.data.msg, 'success'); loadAnnouncements(); _overviewLoaded = false; }
        else document.getElementById('annModalAlert').innerHTML = `<div class="dit-alert error">${res.data.msg}</div>`;
    });
}

// ===== HIRING =====
function loadJobs() {
    jQuery.post(ajaxurl, {action:'dit_get_jobs', nonce}, function(res) {
        const tb = document.getElementById('jobsTableBody');
        if (!res.success || !res.data.jobs.length) {
            tb.innerHTML = '<tr><td colspan="5"><div class="empty"><p>No job postings yet.</p></div></td></tr>'; return;
        }
        tb.innerHTML = res.data.jobs.map(j => {
            const esc = j.title.replace(/'/g, "\\'");
            return `<tr>
                <td><strong style="color:var(--text-1)">${j.title}</strong></td>
                <td>${j.dept}</td><td>${j.date}</td>
                <td><span class="badge ${j.status==='open'?'b-green':'b-muted'}">${j.status}</span></td>
                <td><button class="btn btn-danger btn-xs" onclick="confirmDeleteJob(${j.id},'${esc}')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:12px;height:12px"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/></svg> Delete
                </button></td>
            </tr>`;
        }).join('');
    });
}
function confirmDeleteJob(id, title) {
    showConfirm('Delete Job Posting?', `Permanently delete "${title}" from job listings?`, 'Delete Job', function() {
        const cb = document.getElementById('confirmBtn'); if(cb) btnLoad(cb);
        closeModal('modal-confirm'); if(cb) btnReset(cb);
        jQuery.post(ajaxurl, {action:'dit_delete_job', nonce, job_id:id}, function(res) {
            if (res.success) { showToast('Job posting deleted.', 'success'); loadJobs(); _overviewLoaded = false; }
            else showToast(res.data.msg || 'Delete failed.', 'error');
        }).fail(function(){ showToast('Connection error.','error'); });
    });
}
function postJob() {
    const _btn = event ? event.target.closest('button') : null; if(_btn) btnLoad(_btn);
    const title = document.getElementById('jobTitle').value.trim();
    if (!title) { if(_btn) btnDone(_btn); showToast('Job title required.', 'error'); return; }
    jQuery.post(ajaxurl, {action:'dit_post_job', nonce, job_title:title, job_dept:document.getElementById('jobDept').value, job_desc:document.getElementById('jobDesc').value}, function(res) {
        if(_btn) btnDone(_btn); if (res.success) { showToast(res.data.msg, 'success'); document.getElementById('jobTitle').value=''; document.getElementById('jobDesc').value=''; loadJobs(); }
        else showToast(res.data.msg, 'error');
    });
}

// ===== ADD EMPLOYEE =====
// ===== EDIT EMPLOYEE =====
function openEditEmployee(empId) {
    // Reset tabs
    switchEditTab('info', document.querySelector('#modal-edit-employee .tab-btn'));
    document.getElementById('editEmpAlert').innerHTML = '';
    document.getElementById('editEmpId').value = empId;
    document.getElementById('editEmpPass').value = '';
    document.getElementById('editEmpPassConfirm').value = '';
    document.getElementById('genPassDisplay').textContent = '';
    // Load employee data
    jQuery.post(ajaxurl, {action:'dit_get_employee_detail', nonce, emp_id:empId}, function(res) {
        if (!res.success) { showToast('Could not load employee data.', 'error'); return; }
        const e = res.data;
        document.getElementById('editEmpName').value        = e.name || '';
        document.getElementById('editEmpEmail').value       = e.email || '';
        document.getElementById('editEmpPhone').value       = e.phone || '';
        document.getElementById('editEmpWhatsapp').value    = e.whatsapp || '';
        document.getElementById('editEmpSalary').value      = e.salary || '';
        document.getElementById('editEmpCode').value        = e.emp_id || '';
        document.getElementById('editEmpBank').value        = e.bank_name || '';
        document.getElementById('editEmpBankAcc').value     = e.bank_account || '';
        document.getElementById('editEmpDeduction').value   = e.deduction || '';
        document.getElementById('editEmpJoining').value     = e.joining || '';
        // Department
        const deptSel = document.getElementById('editEmpDept');
        let deptFound = false;
        for (let opt of deptSel.options) { if (opt.value === e.dept) { opt.selected = true; deptFound = true; break; } }
        if (!deptFound) {
            const o = document.createElement('option');
            o.value = o.textContent = e.dept || '';
            deptSel.appendChild(o); deptSel.value = e.dept;
        }
        document.getElementById('editEmpDesignation').value = e.designation || '';
        // Role
        const roleSel = document.getElementById('editEmpRole');
        roleSel.value = e.role || 'dit_employee';
        openModal('modal-edit-employee');
    });
}

function switchEditTab(tab, btn) {
    ['info','salary','security'].forEach(t => {
        const el = document.getElementById('editTab-' + t);
        if (el) el.style.display = (t === tab) ? 'block' : 'none';
    });
    document.querySelectorAll('#modal-edit-employee .tab-btn').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');
}

function toggleEditPassVis(inputId, iconId) {
    const inp = document.getElementById(inputId);
    const ico = document.getElementById(iconId);
    if (inp.type === 'password') {
        inp.type = 'text';
        ico.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
    } else {
        inp.type = 'password';
        ico.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
    }
}

function generateRandomPassword() {
    const chars = 'ABCDEFGHJKMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789!@#$';
    let pass = '';
    for (let i = 0; i < 12; i++) pass += chars[Math.floor(Math.random() * chars.length)];
    document.getElementById('editEmpPass').value = pass;
    document.getElementById('editEmpPassConfirm').value = pass;
    document.getElementById('editEmpPass').type = 'text';
    document.getElementById('genPassDisplay').textContent = '✓ ' + pass;
}

function saveEditEmployee() {
    const al   = document.getElementById('editEmpAlert');
    const empId = document.getElementById('editEmpId').value;
    const pass  = document.getElementById('editEmpPass').value;
    const passC = document.getElementById('editEmpPassConfirm').value;
    if (pass && pass !== passC) {
        al.innerHTML = '<div class="dit-alert error"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/></svg>Passwords do not match.</div>';
        switchEditTab('security', document.querySelectorAll('#modal-edit-employee .tab-btn')[2]);
        return;
    }
    if (pass && pass.length < 6) {
        al.innerHTML = '<div class="dit-alert error"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/></svg>Password must be at least 6 characters.</div>';
        return;
    }
    const btn = document.getElementById('editEmpSaveBtn');
    if (btn) btnLoad(btn);
    const data = {
        action:       'dit_update_employee',
        nonce,
        emp_id:       empId,
        emp_name:     document.getElementById('editEmpName').value,
        emp_email:    document.getElementById('editEmpEmail').value,
        emp_phone:    document.getElementById('editEmpPhone').value,
        emp_whatsapp: document.getElementById('editEmpWhatsapp').value,
        emp_dept:     document.getElementById('editEmpDept').value,
        emp_designation: document.getElementById('editEmpDesignation').value,
        emp_salary:   document.getElementById('editEmpSalary').value,
        emp_joining:  document.getElementById('editEmpJoining').value,
        emp_bank:     document.getElementById('editEmpBank').value,
        emp_bank_acc: document.getElementById('editEmpBankAcc').value,
        emp_deduction:document.getElementById('editEmpDeduction').value,
        emp_role:     document.getElementById('editEmpRole').value,
        new_password: pass,
    };
    jQuery.post(ajaxurl, data, function(res) {
        if (btn) btnReset(btn);
        al.scrollIntoView({behavior:'smooth', block:'nearest'});
        if (res.success) {
            al.innerHTML = '<div class="dit-alert success"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>' + res.data.msg + '</div>';
            loadEmployees();
            setTimeout(() => { closeModal('modal-edit-employee'); }, 2000);
        } else {
            al.innerHTML = '<div class="dit-alert error"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/></svg>' + (res.data.msg || 'Update failed.') + '</div>';
        }
    }).fail(function() {
        if (btn) btnReset(btn);
        al.innerHTML = '<div class="dit-alert error">Connection error. Please try again.</div>';
    });
}

function addEmployee() {
    const _btn = document.querySelector('#modal-add-employee .btn-primary'); if(_btn) btnLoad(_btn);
    const data = {
        action:'dit_add_employee', nonce,
        emp_name:        document.getElementById('empName').value,
        emp_email:       document.getElementById('empEmail').value,
        emp_phone:       document.getElementById('empPhone').value,
        whatsapp:        document.getElementById('empWhatsapp').value,
        emp_dept:        document.getElementById('empDept').value,
        emp_designation: document.getElementById('empDesignation').value,
        joining_date:    document.getElementById('empJoining').value,
        basic_salary:    document.getElementById('empSalary').value,
    };
    const al = document.getElementById('addEmpAlert');
    jQuery.post(ajaxurl, data, function(res) {
        if (_btn) btnReset(_btn);
        if (res.success) {
            showToast('✓ Employee added! Credentials sent.', 'success');
            // Reset form
            ['empName','empEmail','empPhone','empWhatsapp','empDesignation','empJoining','empSalary'].forEach(id => {
                const el = document.getElementById(id); if(el) el.value = '';
            });
            al.innerHTML = '';
            closeModal('modal-add-employee');
            loadEmployees();
            // Update nav badge count instantly
            const nb = document.getElementById('nb-emp');
            if (nb) { const cur = parseInt(nb.textContent)||0; nb.textContent = cur+1; nb.classList.remove('zero'); }
            _overviewLoaded = false;
        } else {
            al.innerHTML = `<div class="dit-alert error"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/></svg>${res.data.msg}</div>`;
        }
    }).fail(function() {
        if (_btn) btnReset(_btn);
        al.innerHTML = '<div class="dit-alert error">Connection error. Please try again.</div>';
    });
}

// ===== ASSIGN TASK =====
function assignTask() {
    const _btn = event ? event.target.closest('button') : null; if(_btn) btnLoad(_btn);
    const al = document.getElementById('taskAlert');
    const data = {
        action:'dit_assign_task', nonce,
        emp_id:     document.getElementById('taskEmployee').value,
        task_title: document.getElementById('taskTitle').value,
        task_desc:  document.getElementById('taskDesc').value,
        due_date:   document.getElementById('taskDue').value,
        priority:   document.getElementById('taskPriority').value,
    };
    if (!data.emp_id || !data.task_title) { al.innerHTML = '<div class="dit-alert error">Please select employee and enter task title.</div>'; return; }
    jQuery.post(ajaxurl, data, function(res) {
        if(_btn) btnDone(_btn); if (res.success) { al.innerHTML = `<div class="dit-alert success">${res.data.msg}</div>`; loadTasks(); _overviewLoaded = false; setTimeout(() => closeModal('modal-assign-task'), 2000); }
        else al.innerHTML = `<div class="dit-alert error">${res.data.msg}</div>`;
    });
}

// ===== ADMIN PROFILE =====
function previewAdminImage(input) {
    if (!input.files || !input.files[0]) return;
    const reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('adminAvatarDisplay').innerHTML = '<img src="' + e.target.result + '" alt="Profile" style="width:100%;height:100%;object-fit:cover">';
    };
    reader.readAsDataURL(input.files[0]);
}

function saveAdminProfile() {
    const _btn = event ? event.target.closest('button') : null; if(_btn) btnLoad(_btn);
    const name  = document.getElementById('adminProfileName').value.trim();
    const email = document.getElementById('adminProfileEmail').value.trim();
    const pass  = document.getElementById('adminProfilePass').value;
    const al    = document.getElementById('adminProfileAlert');

    if (!name)  { al.innerHTML = '<div class="dit-alert error">Name cannot be empty.</div>'; return; }
    if (!email || !email.includes('@')) { al.innerHTML = '<div class="dit-alert error">Please enter a valid email.</div>'; return; }

    const formData = new FormData();
    formData.append('action', 'dit_update_admin_profile');
    formData.append('nonce', nonce);
    formData.append('display_name', name);
    formData.append('user_email', email);
    if (pass) formData.append('user_pass', pass);
    const imgInput = document.getElementById('adminImageInput');
    if (imgInput.files && imgInput.files[0]) formData.append('profile_image', imgInput.files[0]);

    jQuery.ajax({
        url: ajaxurl, type: 'POST', data: formData, processData: false, contentType: false,
        success: function(res) {
            if(_btn) btnDone(_btn);
            if (res.success) {
                al.innerHTML = '<div class="dit-alert success">' + (res.data.msg || 'Profile updated!') + '</div>';
                // Update sidebar display name
                const sbName = document.querySelector('.u-info strong');
                if (sbName) sbName.textContent = name;
                // Update avatar initials in sidebar
                const sbAvatar = document.querySelector('.sb-user .u-avatar');
                if (sbAvatar && !res.data.image_url) sbAvatar.textContent = name.charAt(0).toUpperCase();
                if (res.data.image_url) {
                    document.getElementById('adminAvatarDisplay').innerHTML = '<img src="' + res.data.image_url + '" alt="Profile" style="width:100%;height:100%;object-fit:cover">';
                }
                // Clear password field after save
                document.getElementById('adminProfilePass').value = '';
            } else {
                al.innerHTML = '<div class="dit-alert error">' + (res.data.msg || 'Update failed.') + '</div>';
            }
        },
        error: function() { al.innerHTML = '<div class="dit-alert error">Connection error. Try again.</div>'; }
    });
}

// ===== ATTENDANCE WINDOW (Simple Open/Close) =====


document.addEventListener('keydown', e => {
    if (e.key === 'Escape') document.querySelectorAll('.dit-modal.open').forEach(m => m.classList.remove('open'));
});

// ===== NOTIFICATIONS =====
document.getElementById('notifBtn').addEventListener('click', function(e) {
    e.stopPropagation();
    const dd = document.getElementById('notifDropdown');
    dd.classList.toggle('open');
    if (dd.classList.contains('open')) {
        jQuery.post(ajaxurl, {action:'dit_get_notifications', nonce}, function(res) {
            if (res.success) {
                const list = res.data.notifications;
                document.getElementById('notifList').innerHTML = list.length
                    ? list.map(n => `<div class="notif-item">${n.msg||n.title||'Notification'}</div>`).join('')
                    : '<div class="notif-item" style="color:var(--text-3)">No new notifications.</div>';
            }
        });
    }
});
document.addEventListener('click', () => document.getElementById('notifDropdown').classList.remove('open'));

// ===== TOAST =====
function showToast(msg, type) {
    const icons = {
        success: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>',
        error:   '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>',
        info:    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>',
    };
    const t = document.createElement('div');
    t.className = `toast ${type||'info'}`;
    t.innerHTML = `${icons[type]||icons.info} ${msg}`;
    document.body.appendChild(t);
    setTimeout(() => t.remove(), 4000);
}

// ===== ADMIN LIVE CLOCK (topbar) =====
function tickAdminClock() {
    const now  = new Date();
    const h    = now.getHours(), m = now.getMinutes(), s = now.getSeconds();
    const ap   = h >= 12 ? 'PM' : 'AM';
    const hh   = h % 12 || 12;
    const timeStr = String(hh).padStart(2,'0') + ':' + String(m).padStart(2,'0') + ':' + String(s).padStart(2,'0') + ' ' + ap;
    const days  = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
    const mons  = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    const dateStr = days[now.getDay()].substring(0,3) + ', ' + mons[now.getMonth()] + ' ' + now.getDate();
    const clk = document.getElementById('adminLiveClock');
    const dat = document.getElementById('adminLiveDate');
    if (clk) clk.textContent = timeStr;
    if (dat) dat.textContent = dateStr;
}
tickAdminClock();
setInterval(tickAdminClock, 1000);

// ===== AUTO REFRESH =====
let _currentPage = 'overview';
setInterval(function() {
    // Only auto-refresh leaves badge count & attendance — not heavy charts
    if (_currentPage === 'leaves')     loadLeaves('pending');
    if (_currentPage === 'attendance') attAdminRefresh();
}, 30000); // every 30s — charts load on demand only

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

// ===== MODAL HELPERS =====
function openModal(id) {
    const m = document.getElementById(id);
    if (m) { m.classList.add('open'); document.body.style.overflow = 'hidden'; }
}
function closeModal(id) {
    const m = document.getElementById(id);
    if (m) { m.classList.remove('open'); document.body.style.overflow = ''; }
}
// Close modal on backdrop click
document.querySelectorAll('.dit-modal').forEach(function(m) {
    m.addEventListener('click', function(e) {
        if (e.target === m) closeModal(m.id);
    });
});

// ===== SAVE COMPANY SETTINGS =====
function saveCompany() {
    const name     = (document.getElementById('co-name')     || {}).value || '';
    const industry = (document.getElementById('co-industry') || {}).value || '';
    const phone    = (document.getElementById('co-phone')    || {}).value || '';
    const address  = (document.getElementById('co-address')  || {}).value || '';
    const btn      = document.querySelector('[onclick="saveCompany()"]');
    const al       = document.getElementById('windowAlert') || document.createElement('div');
    if (btn) btnLoad(btn);
    jQuery.post(ajaxurl, {
        action: 'dit_save_company',
        nonce,
        company_name:     name,
        company_industry: industry,
        company_phone:    phone,
        company_address:  address,
    }, function(res) {
        if (btn) btnDone(btn);
        showToast(res.success ? (res.data.msg || 'Company saved!') : (res.data?.msg || 'Error saving.'), res.success ? 'success' : 'error');
    }).fail(function() {
        if (btn) btnDone(btn);
        showToast('Connection error.', 'error');
    });
}



// ===================================================
// ===== ATTENDANCE MANAGEMENT (ADMIN) =====
// ===================================================

(function initAttDate() {
    var el = document.getElementById('attAdminDateFilter');
    if (el) {
        var t  = new Date();
        var mm = String(t.getMonth()+1).padStart(2,'0');
        var dd = String(t.getDate()).padStart(2,'0');
        el.value = t.getFullYear() + '-' + mm + '-' + dd;
    }
})();

function attAdminInit() {
    attLoadWindowStatus();
    attAdminRefresh();
    attLoadWeeklySchedule();
}

// ---- Display window status ----
function attLoadWindowStatus() {
    jQuery.post(ajaxurl, {action:'dit_get_att_window_utc', nonce}, function(res) {
        if (!res.success) return;
        var d = res.data;
        _attRenderWindowStatus(d.is_open, d.utc_open, d.utc_close, d.server_time_utc);
    });
}

function _attRenderWindowStatus(isOpen, utcOpen, utcClose, serverNow) {
    var dot = document.getElementById('attWinStatusDot');
    var txt = document.getElementById('attWinStatusTxt');
    var banDot = document.getElementById('attBannerDot');
    var banSt  = document.getElementById('attBannerStatus');
    var banSub = document.getElementById('attBannerSub');

    var nowLocal = new Date();
    var openStr  = utcOpen  ? new Date(utcOpen  * 1000).toLocaleTimeString([], {hour:'2-digit',minute:'2-digit'}) : '';
    var closeStr = utcClose ? new Date(utcClose * 1000).toLocaleTimeString([], {hour:'2-digit',minute:'2-digit'}) : '';

    if (dot) dot.style.background = isOpen ? '#22c55e' : '#6b7280';
    if (txt) {
        if (isOpen) {
            txt.textContent = '✓ Window OPEN' + (closeStr ? ' — closes ' + closeStr : '');
            txt.style.color = '#22c55e';
        } else {
            txt.textContent = '✗ Window CLOSED' + (openStr ? ' — opens ' + openStr : '');
            txt.style.color = 'var(--text-3)';
        }
    }
    if (banDot) banDot.style.background = isOpen ? '#22c55e' : '#6b7280';
    if (banSt)  { banSt.textContent = isOpen ? 'Attendance Window: OPEN' : 'Attendance Window: CLOSED'; banSt.style.color = isOpen ? '#22c55e' : 'var(--text-2)'; }
    if (banSub) banSub.textContent = 'Your local time: ' + nowLocal.toLocaleTimeString([], {hour:'2-digit',minute:'2-digit'});

    // Populate time inputs from UTC timestamps
    if (utcOpen) {
        var od = new Date(utcOpen * 1000);
        var oh = od.getHours().toString().padStart(2,'0');
        var om = od.getMinutes().toString().padStart(2,'0');
        var el = document.getElementById('attWinOpenTime');
        if (el) el.value = oh + ':' + om;
    }
    if (utcClose) {
        var cd = new Date(utcClose * 1000);
        var ch = cd.getHours().toString().padStart(2,'0');
        var cm = cd.getMinutes().toString().padStart(2,'0');
        var el2 = document.getElementById('attWinCloseTime');
        if (el2) el2.value = ch + ':' + cm;
    }
}

// ---- Quick open: hours from now (uses browser local time → UTC) ----
function attQuickOpen(hours) {
    var now   = new Date();
    var close = new Date(now.getTime() + hours * 3600 * 1000);

    // Show local times in inputs
    var oH = now.getHours().toString().padStart(2,'0') + ':' + now.getMinutes().toString().padStart(2,'0');
    var cH = close.getHours().toString().padStart(2,'0') + ':' + close.getMinutes().toString().padStart(2,'0');
    var el1 = document.getElementById('attWinOpenTime');
    var el2 = document.getElementById('attWinCloseTime');
    if (el1) el1.value = oH;
    if (el2) el2.value = cH;

    // Send UTC timestamps
    var utcOpen  = Math.floor(now.getTime()   / 1000);
    var utcClose = Math.floor(close.getTime() / 1000);
    _attSendUTCWindow(utcOpen, utcClose);
}

// ---- Save custom window from time inputs ----
function attSaveWindowToday() {
    var openVal  = document.getElementById('attWinOpenTime')  ? document.getElementById('attWinOpenTime').value  : '';
    var closeVal = document.getElementById('attWinCloseTime') ? document.getElementById('attWinCloseTime').value : '';

    if (!openVal && !closeVal) {
        _attShowWinMsg('Please set at least an open or close time.', false);
        return;
    }

    // Convert HH:MM (local browser time) to UTC Unix timestamp for today
    var today = new Date();
    var utcOpen = 0, utcClose = 0;

    if (openVal) {
        var op = openVal.split(':');
        var od = new Date(today.getFullYear(), today.getMonth(), today.getDate(), parseInt(op[0]), parseInt(op[1]), 0);
        utcOpen = Math.floor(od.getTime() / 1000);
    }
    if (closeVal) {
        var cp = closeVal.split(':');
        var cd = new Date(today.getFullYear(), today.getMonth(), today.getDate(), parseInt(cp[0]), parseInt(cp[1]), 0);
        utcClose = Math.floor(cd.getTime() / 1000);
    }

    _attSendUTCWindow(utcOpen, utcClose);
}

function _attSendUTCWindow(utcOpen, utcClose) {
    jQuery.post(ajaxurl, {action:'dit_save_att_window_utc', nonce, utc_open: utcOpen, utc_close: utcClose}, function(res) {
        _attShowWinMsg(res.success ? ('✔ ' + res.data.msg) : (res.data.msg || 'Error.'), res.success);
        if (res.success) {
            attLoadWindowStatus();
            attAdminRefresh();
        }
    });
}

function attCloseWindowNow() {
    jQuery.post(ajaxurl, {action:'dit_save_att_window_utc', nonce, close_now: 1}, function(res) {
        _attShowWinMsg('✔ Window closed.', false);
        if (document.getElementById('attWinOpenTime'))  document.getElementById('attWinOpenTime').value  = '';
        if (document.getElementById('attWinCloseTime')) document.getElementById('attWinCloseTime').value = '';
        attLoadWindowStatus();
        attAdminRefresh();
    });
}

function _attShowWinMsg(msg, success) {
    var msgEl = document.getElementById('attWinMsg');
    if (!msgEl) return;
    msgEl.style.display    = 'block';
    msgEl.textContent      = msg;
    msgEl.style.background = success ? 'rgba(34,197,94,0.12)' : 'rgba(239,68,68,0.08)';
    msgEl.style.color      = success ? '#22c55e' : '#f59e0b';
    msgEl.style.border     = success ? '1px solid rgba(34,197,94,0.3)' : '1px solid rgba(245,158,11,0.3)';
    setTimeout(function(){ msgEl.style.display = 'none'; }, 4000);
}

// ---- Save Weekly Schedule (HH:MM local → UTC stored per day) ----
function attLoadWeeklySchedule() {
    jQuery.post(ajaxurl, {action:'dit_get_att_window', nonce}, function(res) {
        if (!res.success) return;
        var sch = res.data.schedule || {};
        ['mon','tue','wed','thu','fri','sat','sun'].forEach(function(dk) {
            var slot = sch[dk] || {};
            var oEl = document.getElementById('attSch_' + dk + '_open');
            var cEl = document.getElementById('attSch_' + dk + '_close');
            if (oEl && slot.open)  oEl.value = slot.open;
            if (cEl && slot.close) cEl.value = slot.close;
        });
    });
}

function attSaveWeekly() {
    var schedule = {};
    ['mon','tue','wed','thu','fri','sat','sun'].forEach(function(dk) {
        var o = document.getElementById('attSch_' + dk + '_open');
        var c = document.getElementById('attSch_' + dk + '_close');
        schedule[dk] = {open: o ? o.value : '', close: c ? c.value : ''};
    });
    var todayO = document.getElementById('attWinOpenTime');
    var todayC = document.getElementById('attWinCloseTime');
    schedule['today'] = {open: todayO ? todayO.value : '', close: todayC ? todayC.value : ''};

    var days = Object.keys(schedule);
    var done = 0;
    days.forEach(function(dk) {
        var slot = schedule[dk];
        jQuery.post(ajaxurl, {action:'dit_save_att_window', nonce, day:dk, open_time:slot.open, close_time:slot.close, schedule: JSON.stringify(schedule)}, function() {
            done++;
            if (done === days.length) {
                var msgEl = document.getElementById('attWeeklyMsg');
                if (msgEl) {
                    msgEl.style.display = 'block';
                    msgEl.textContent = '✔ Weekly schedule saved.';
                    msgEl.style.background = 'rgba(34,197,94,0.12)';
                    msgEl.style.color = '#22c55e';
                    msgEl.style.border = '1px solid rgba(34,197,94,0.3)';
                    setTimeout(function(){ msgEl.style.display='none'; }, 3000);
                }
            }
        });
    });
}

// ---- Attendance Table ----
function attAdminRefresh() {
    var dateEl = document.getElementById('attAdminDateFilter');
    var date   = dateEl ? dateEl.value : '';
    var tb     = document.getElementById('attAdminTableBody');
    if (!tb) return;
    tb.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:24px;color:var(--text-3)">Loading...</td></tr>';

    jQuery.post(ajaxurl, {action:'dit_get_attendance', nonce, date:date}, function(res) {
        if (!res.success) {
            tb.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:24px;color:#ef4444">Failed to load.</td></tr>';
            return;
        }
        var recs = res.data.records;
        var present = 0, absent = 0;
        var sc = {present:'#22c55e', absent:'#ef4444', late:'#f59e0b', leave:'var(--accent)'};
        var sl = {present:'Present', absent:'Absent', late:'Late', leave:'On Leave'};

        recs.forEach(function(r) {
            if (r.status === 'present' || r.status === 'late') present++;
            else absent++;
        });

        var bp = document.getElementById('attBannerPresent'); if (bp) bp.textContent = 'Present: ' + present;
        var ba = document.getElementById('attBannerAbsent');  if (ba) ba.textContent = 'Absent: '  + absent;
        var nb = document.getElementById('nb-present');
        if (nb) { nb.textContent = present; nb.className = 'nav-badge ' + (present > 0 ? '' : 'zero'); }

        function fmtT(t) {
            if (!t || t === '-') return '—';
            try { var d = new Date(t); if (!isNaN(d)) return d.toLocaleTimeString([], {hour:'2-digit',minute:'2-digit'}); } catch(e){}
            return t;
        }
        function fmtForInput(t) {
            if (!t || t === '-') return '';
            try { var d = new Date(t); if (!isNaN(d)) return d.getHours().toString().padStart(2,'0') + ':' + d.getMinutes().toString().padStart(2,'0'); } catch(e){}
            return '';
        }

        if (!recs.length) {
            tb.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:30px;color:var(--text-3)">No records for this date.</td></tr>';
            return;
        }

        tb.innerHTML = recs.map(function(r) {
            var color = sc[r.status] || 'var(--text-2)';
            var label = sl[r.status] || r.status;
            return '<tr>' +
                '<td><strong style="font-size:13px">' + (r.name||'—') + '</strong>' +
                '<div style="font-size:11px;color:var(--text-3)">' + (r.dept||'') + '</div></td>' +
                '<td><span style="display:inline-flex;align-items:center;gap:4px;background:' + color + '18;border:1px solid ' + color + '44;color:' + color + ';font-size:11px;font-weight:700;padding:3px 9px;border-radius:20px">' +
                '<span style="width:5px;height:5px;border-radius:50%;background:' + color + ';display:inline-block"></span>' + label + '</span></td>' +
                '<td style="font-family:\'JetBrains Mono\',monospace;font-size:12px;color:#22c55e">' + fmtT(r.check_in)  + '</td>' +
                '<td style="font-family:\'JetBrains Mono\',monospace;font-size:12px;color:var(--accent)">' + fmtT(r.check_out) + '</td>' +
                '<td style="font-family:\'JetBrains Mono\',monospace;font-size:12px">' + ((r.hours && r.hours !== '-') ? r.hours : '—') + '</td>' +
                '<td><button class="btn btn-outline btn-sm" onclick="attOpenOverride(' + r.emp_id + ',\'' + (r.name||'').replace(/\'/g,"\\'") + '\',\'' + date + '\',\'' + r.status + '\',\'' + fmtForInput(r.check_in) + '\',\'' + fmtForInput(r.check_out) + '\')" style="font-size:11px;padding:4px 10px">' +
                'Override</button></td>' +
                '</tr>';
        }).join('');
    });

    attLoadWindowStatus();
}

// ---- Override Modal ----
function ovrSelectStatus(btn, val) {
    document.querySelectorAll('.ovr-status-btn').forEach(function(b) {
        b.style.borderColor = 'var(--border)';
        b.style.background  = 'transparent';
        b.style.color       = 'var(--text-2)';
    });
    btn.style.borderColor = 'var(--accent)';
    btn.style.background  = 'var(--accent-dim)';
    btn.style.color       = 'var(--accent)';
    document.getElementById('attOvrStatus').value = val;
}

function attOpenOverride(empId, name, date, status, ci, co) {
    var s = status || 'present';
    document.getElementById('attOvrEmpId').value      = empId;
    document.getElementById('attOvrName').textContent = name;
    document.getElementById('attOvrStatus').value     = s;
    document.getElementById('attOvrCI').value          = ci || '';
    document.getElementById('attOvrCO').value          = co || '';
    document.getElementById('attOvrMsg').style.display = 'none';
    // Sync grid buttons to current status
    document.querySelectorAll('.ovr-status-btn').forEach(function(b) {
        if (b.dataset.val === s) {
            b.style.borderColor = 'var(--accent)';
            b.style.background  = 'var(--accent-dim)';
            b.style.color       = 'var(--accent)';
        } else {
            b.style.borderColor = 'var(--border)';
            b.style.background  = 'transparent';
            b.style.color       = 'var(--text-2)';
        }
    });
    document.getElementById('attOverrideModal').style.display = 'flex';
}

function attSubmitOverride() {
    var empId  = document.getElementById('attOvrEmpId').value;
    var date   = document.getElementById('attAdminDateFilter').value;
    var status = document.getElementById('attOvrStatus').value;
    var ci     = document.getElementById('attOvrCI').value;
    var co     = document.getElementById('attOvrCO').value;
    var msgEl  = document.getElementById('attOvrMsg');

    jQuery.post(ajaxurl, {action:'dit_manual_att_status', nonce, emp_id:empId, date:date, status:status}, function(res) {
        if (res.success) {
            if (ci || co) {
                jQuery.post(ajaxurl, {action:'dit_admin_update_att_times', nonce, emp_id:empId, date:date, check_in:ci, check_out:co});
            }
            msgEl.style.display = 'block';
            msgEl.textContent   = '✔ Updated.';
            msgEl.style.background = 'rgba(34,197,94,0.12)'; msgEl.style.color = '#22c55e'; msgEl.style.border = '1px solid rgba(34,197,94,0.3)';
            setTimeout(function() { document.getElementById('attOverrideModal').style.display = 'none'; attAdminRefresh(); }, 1000);
        } else {
            msgEl.style.display = 'block';
            msgEl.textContent   = (res.data && res.data.msg) ? res.data.msg : 'Failed.';
            msgEl.style.background = 'rgba(239,68,68,0.12)'; msgEl.style.color = '#ef4444'; msgEl.style.border = '1px solid rgba(239,68,68,0.3)';
        }
    });
}

window.addEventListener('click', function(e) {
    var modal = document.getElementById('attOverrideModal');
    if (modal && e.target === modal) modal.style.display = 'none';
});

setInterval(function() {
    if (typeof _currentPage !== 'undefined' && _currentPage === 'attendance') {
        attAdminRefresh();
    }
}, 30000);

// ===== INIT =====
loadOverview();

// ===== DEPARTMENT HEADS (CEO only) =====


function showMsg(el, msg, type) {
    el.style.display='block';
    el.textContent=msg;
    el.style.background = type==='success' ? 'var(--green-dim)' : 'var(--red-dim)';
    el.style.color = type==='success' ? 'var(--green)' : 'var(--red)';
    el.style.border = '1px solid '+(type==='success' ? 'rgba(16,185,129,.2)' : 'rgba(239,68,68,.2)');
}

// ===== WHATSAPP SEND (Admin → Employee) =====
function adminSendWA(empId, name) {
    var msg = prompt('WhatsApp message to send to '+name+':', '');
    if (!msg) return;
    jQuery.post(ajaxurl, {action:'dit_send_wa_to_emp', nonce, emp_id:empId, message:msg}, function(res) {
        showAdminToast(res.data.msg || (res.success ? 'Sent!' : 'Failed'), res.success ? 'success' : 'error');
    });
}

</script>
</body>
</html>
