<?php
// dashboard.php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'] ?? 'Member';
$page_title = "FITNESSGYM - Dashboard";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?php echo $page_title; ?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <style>
    :root {
      --primary: #f59e0b;       /* orange accent */
      --blue: #3b82f6;
      --green: #10b981;
      --red: #ef4444;
      --dark: #0f0f0f;
      --sidebar: #111827;
      --card: #1f2937;
      --text: #e5e7eb;
      --gray: #9ca3af;
    }
    * { margin:0; padding:0; box-sizing:border-box; }
    body {
      font-family: 'Segoe UI', system-ui, sans-serif;
      background: var(--dark);
      color: var(--text);
      min-height: 100vh;
    }
    .layout { display: flex; }
    .sidebar {
      width: 260px;
      background: var(--sidebar);
      position: fixed;
      height: 100%;
      overflow-y: auto;
      border-right: 1px solid #1f2937;
    }
    .sidebar-header {
      padding: 1.5rem 1.25rem;
      border-bottom: 1px solid #1f2937;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .sidebar-header h2 {
      color: var(--primary);
      font-size: 1.75rem;
      font-weight: bold;
      letter-spacing: 0.1em;
    }
    .top-icons { display: flex; gap: 1rem; color: var(--gray); }
    .nav-menu { padding: 1rem 0; }
    .nav-item {
      padding: 0.875rem 1.5rem;
      display: flex;
      align-items: center;
      gap: 0.75rem;
      color: var(--gray);
      cursor: pointer;
      transition: all 0.2s;
    }
    .nav-item:hover, .nav-item.active {
      background: rgba(245,158,11,0.1);
      color: white;
    }
    .main-content {
      margin-left: 260px;
      flex: 1;
      padding: 2rem;
    }
    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 2rem;
    }
    .breadcrumb {
      color: var(--gray);
      font-size: 0.95rem;
    }
    .breadcrumb span { color: white; }
    .date-filter {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      background: var(--card);
      padding: 0.5rem 1rem;
      border-radius: 0.5rem;
      border: 1px solid #374151;
    }
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 2.5rem;
      padding-bottom: 1.5rem;
      border-bottom: 1px solid #374151;
    }
    .welcome h1 { font-size: 1.875rem; }
    .user-section { display: flex; align-items: center; gap: 1.25rem; }
    .avatar {
      width: 44px; height: 44px; border-radius: 50%;
      background: var(--primary);
      display: flex; align-items: center; justify-content: center;
      font-weight: bold; color: black;
    }
    .logout-btn {
      background: var(--red);
      color: white;
      border: none;
      padding: 0.5rem 1.25rem;
      border-radius: 0.375rem;
      cursor: pointer;
    }

    .stats-row {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 1.5rem;
      margin-bottom: 3rem;
    }
    .stat-card {
      background: var(--card);
      border-radius: 0.75rem;
      padding: 1.5rem;
      border: 1px solid #374151;
    }
    .stat-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1rem;
    }
    .stat-icon { font-size: 1.5rem; opacity: 0.8; }
    .stat-number {
      font-size: 2.25rem;
      font-weight: 700;
    }
    .progress {
      height: 8px;
      background: #374151;
      border-radius: 4px;
      margin: 0.75rem 0 0.5rem;
      overflow: hidden;
    }
    .progress-fill { height: 100%; transition: width 0.5s; }

    .charts-section {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 1.5rem;
      margin-bottom: 3rem;
    }
    .chart-card {
      background: var(--card);
      border-radius: 0.75rem;
      padding: 1.5rem;
      border: 1px solid #374151;
    }
    .chart-title { font-size: 1.25rem; font-weight: 600; margin-bottom: 1rem; }
    .chart-placeholder {
      height: 320px;
      background: #111827;
      border-radius: 0.5rem;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--gray);
      font-style: italic;
    }

    .projects-section {
      background: var(--card);
      border-radius: 0.75rem;
      padding: 1.5rem;
      border: 1px solid #374151;
      margin-bottom: 3rem;
    }
    .project-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 0;
      border-bottom: 1px solid #374151;
    }
    .project-item:last-child { border-bottom: none; }
    .project-name { font-weight: 600; color: var(--primary); }
    .project-price { font-size: 1.4rem; font-weight: 700; color: var(--green); }

    .summary-row {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 1.5rem;
    }
    .summary-card {
      background: var(--card);
      border-radius: 0.75rem;
      padding: 1.25rem;
      text-align: center;
      border: 1px solid #374151;
    }
    .summary-number { font-size: 1.6rem; font-weight: 700; margin: 0.5rem 0; }

    @media (max-width: 1024px) {
      .sidebar { width: 80px; }
      .sidebar-header h2, .nav-item span { display: none; }
      .main-content { margin-left: 80px; }
      .charts-section { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

<div class="layout">
  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="sidebar-header">
      <h2>FITNESSGYM</h2>
      <div class="top-icons">
        <i class="fas fa-plus"></i>
      </div>
    </div>
    <nav class="nav-menu">
      <div class="nav-item"><i class="fas fa-home"></i> <span>Dashboard</span></div>
      <div class="nav-item"><i class="fas fa-chart-line"></i> <span>Reports</span></div>
      <div class="nav-item"><i class="fas fa-file-alt"></i> <span>Applications</span></div>
      <div class="nav-item"><i class="fas fa-envelope"></i> <span>Proposal</span></div>
      <div class="nav-item"><i class="fas fa-dollar-sign"></i> <span>Payment</span></div>
      <div class="nav-item"><i class="fas fa-users"></i> <span>Customers</span></div>
      <div class="nav-item"><i class="fas fa-funnel-dollar"></i> <span>Leads</span></div>
      <div class="nav-item"><i class="fas fa-tasks"></i> <span>Projects</span></div>
      <div class="nav-item"><i class="fas fa-cog"></i> <span>Settings</span></div>
      <div class="nav-item"><i class="fas fa-question-circle"></i> <span>Help Center</span></div>
    </nav>
  </aside>

  

  <!-- Main Content -->
  <main class="main-content">
    <div class="top-bar">
      <div class="breadcrumb">
        Dashboard <span>› Home › Dashboard</span>
      </div>
      <div class="date-filter">
        JAN 26 – FEB 26 <i class="fas fa-filter" style="margin-left:0.75rem;"></i>
      </div>
    </div>

    <header>
      <div class="welcome">
        <h1>Dashboard</h1>
      </div>
      <div class="user-section">
        <div class="avatar"><?php echo strtoupper(substr($username, 0, 1)); ?></div>
        <form action="logout.php" method="post" style="margin:0;">
          <button type="submit" class="logout-btn">Logout</button>
        </form>
      </div>
    </header>

    <!-- Stats Cards -->
    <div class="stats-row">
      <div class="stat-card">
        <div class="stat-header">
          <span>Invoices Awaiting Payment</span>
          <i class="fas fa-dollar-sign stat-icon" style="color:var(--primary);"></i>
        </div>
        <div class="stat-number">45/76</div>
        <div class="progress"><div class="progress-fill" style="width:56%; background:var(--primary);"></div></div>
        <div style="margin-top:0.5rem;">$5,569 (56%)</div>
      </div>

      <div class="stat-card">
        <div class="stat-header">
          <span>Converted Leads</span>
          <i class="fas fa-bullseye stat-icon" style="color:var(--green);"></i>
        </div>
        <div class="stat-number">48/86</div>
        <div class="progress"><div class="progress-fill" style="width:63%; background:var(--green);"></div></div>
        <div style="margin-top:0.5rem;">52 Completed (63%)</div>
      </div>

      <div class="stat-card">
        <div class="stat-header">
          <span>Projects In Progress</span>
          <i class="fas fa-briefcase stat-icon" style="color:var(--blue);"></i>
        </div>
        <div class="stat-number">16/20</div>
        <div class="progress"><div class="progress-fill" style="width:78%; background:var(--blue);"></div></div>
        <div style="margin-top:0.5rem;">16 Completed (78%)</div>
      </div>

      <div class="stat-card">
        <div class="stat-header">
          <span>Conversion Rate</span>
          <i class="fas fa-percentage stat-icon" style="color:var(--red);"></i>
        </div>
        <div class="stat-number">46.59%</div>
        <div class="progress"><div class="progress-fill" style="width:46%; background:var(--red);"></div></div>
        <div style="margin-top:0.5rem;">$2,254 (46%)</div>
      </div>
    </div>

    <!-- Charts + Total Sales -->
    <div class="charts-section">
      <div class="chart-card">
        <div class="chart-title">Payment Record</div>
        <div class="chart-placeholder">
          [Bar + Area Chart: JAN'23 – DEC'23 – Payment trends with white line overlay]
          <!-- Add Chart.js here for real chart -->
        </div>
      </div>

      <div class="chart-card" style="background: linear-gradient(to bottom right, #1e40af, #1e3a8a);">
        <div class="chart-title" style="color:white;">Total Sales</div>
        <div style="font-size:3rem; font-weight:700; color:white;">30,569</div>
        <div style="color:rgba(255,255,255,0.8);">+12%</div>
        <div class="chart-placeholder" style="background:rgba(255,255,255,0.08); margin-top:1rem;">
          [Smooth blue area chart trend]
        </div>
      </div>
    </div>

    <!-- Recent Projects -->
    <div class="projects-section">
      <div class="chart-title">Recent Projects</div>
      <div class="project-item">
        <div>
          <div class="project-name">Shopify eCommerce Store</div>
          <div style="color:var(--gray);">Development • 6 Projects</div>
        </div>
        <div class="project-price">$1200</div>
      </div>
      <div class="project-item">
        <div>
          <div class="project-name">iOS Apps Development</div>
          <div style="color:var(--gray);">Development • 3 Projects</div>
        </div>
        <div class="project-price">$1450</div>
      </div>
      <div class="project-item">
        <div>
          <div class="project-name">Figma Dashboard Design</div>
          <div style="color:var(--gray);">UI/UX Design • 5 Projects</div>
        </div>
        <div class="project-price">$1250</div>
      </div>
    </div>

    <!-- Summary Bars -->
    <div class="summary-row">
      <div class="summary-card">
        <div>Awaiting</div>
        <div class="summary-number">$5,486</div>
        <div class="progress"><div class="progress-fill" style="width:100%; background:var(--blue);"></div></div>
      </div>
      <div class="summary-card">
        <div>Completed</div>
        <div class="summary-number">$9,275</div>
        <div class="progress"><div class="progress-fill" style="width:100%; background:var(--green);"></div></div>
      </div>
      <div class="summary-card">
        <div>Rejected</div>
        <div class="summary-number">$3,868</div>
        <div class="progress"><div class="progress-fill" style="width:100%; background:var(--red);"></div></div>
      </div>
      <div class="summary-card">
        <div>Revenue</div>
        <div class="summary-number">$50,668</div>
        <div class="progress"><div class="progress-fill" style="width:100%; background:var(--gray);"></div></div>
      </div>
    </div>

  </main>
</div>

</body>
</html>