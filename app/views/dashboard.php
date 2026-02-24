<?php
// dashboard.php
session_start();

// If not logged in → redirect to login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'] ?? 'Member';
$page_title = "FitnessGym - Dashboard";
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
      --primary: #f39c12;
      --primary-dark: #e67e22;
      --dark: #111;
      --sidebar-dark: #1a1a1a;
      --card-bg: #1e1e1e;
      --text: #e0e0e0;
      --gray: #888;
    }
    * { margin:0; padding:0; box-sizing:border-box; }
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #0f0f0f;
      color: var(--text);
      min-height: 100vh;
    }
    .layout { display: flex; min-height: 100vh; }
    .sidebar {
      width: 260px;
      background: var(--sidebar-dark);
      border-right: 1px solid #2a2a2a;
      position: fixed;
      height: 100%;
      overflow-y: auto;
    }
    .sidebar-header {
      padding: 24px 20px;
      border-bottom: 1px solid #2a2a2a;
      text-align: center;
    }
    .sidebar-header h2 { color: var(--primary); font-size: 1.8rem; letter-spacing: 3px; }
    .nav-menu { padding: 20px 0; }
    .nav-item {
      padding: 14px 24px;
      color: #bbb;
      display: flex;
      align-items: center;
      gap: 12px;
      cursor: pointer;
      transition: all 0.2s;
    }
    .nav-item:hover, .nav-item.active {
      background: rgba(243,156,18,0.12);
      color: white;
      border-left: 4px solid var(--primary);
    }
    .main-content {
      margin-left: 260px;
      flex: 1;
      padding: 30px;
    }
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
      padding-bottom: 20px;
      border-bottom: 1px solid #2a2a2a;
    }
    .welcome h1 { font-size: 1.8rem; margin-bottom: 6px; }
    .welcome p { color: var(--gray); }
    .user-info { display: flex; align-items: center; gap: 16px; }
    .user-avatar {
      width: 48px; height: 48px; border-radius: 50%;
      background: var(--primary); display: flex; align-items: center; justify-content: center;
      font-weight: bold; color: black; font-size: 1.3rem;
    }
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 24px;
      margin-bottom: 40px;
    }
    .card {
      background: var(--card-bg);
      border-radius: 12px;
      padding: 24px;
      border: 1px solid #2a2a2a;
    }
    .card h3 { margin-bottom: 16px; color: var(--primary); }
    .stat-number { font-size: 2.4rem; font-weight: 700; margin: 8px 0; }
    .logout-btn {
      background: #e74c3c; color: white; border: none;
      padding: 10px 24px; border-radius: 8px; cursor: pointer; font-weight: 500;
    }
    .logout-btn:hover { background: #c0392b; }
    @media (max-width: 992px) {
      .sidebar { width: 80px; }
      .sidebar-header h2, .nav-item span { display: none; }
      .main-content { margin-left: 80px; }
    }
  </style>
</head>
<body>

  <div class="layout">
    <!-- Sidebar -->
    <aside class="sidebar">
      <div class="sidebar-header">
        <h2>FITNESSGYM</h2>
      </div>
      <nav class="nav-menu">
        <div class="nav-item"><i class="fas fa-home"></i> <span>Dashboard</span></div>
        <div class="nav-item"><i class="fas fa-dumbbell"></i> <span>Workouts</span></div>
        <div class="nav-item"><i class="fas fa-calendar-alt"></i> <span>Schedule</span></div>
        <div class="nav-item"><i class="fas fa-weight"></i> <span>Progress</span></div>
        <div class="nav-item"><i class="fas fa-users"></i> <span>Trainers</span></div>
        <div class="nav-item"><i class="fas fa-ticket-alt"></i> <span>Membership</span></div>
        <div class="nav-item"><i class="fas fa-cog"></i> <span>Settings</span></div>
      </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      <header>
        <div class="welcome">
          <h1>Welcome back, <?php echo htmlspecialchars($username); ?></h1>
          <p>Here's what's happening with your fitness journey</p>
        </div>
        <div class="user-info">
          <div class="user-avatar"><?php echo strtoupper(substr($username, 0, 1)); ?></div>
          <form action="logout.php" method="post" style="margin:0;">
            <button type="submit" class="logout-btn">Logout</button>
          </form>
        </div>
      </header>

      <div class="cards">
        <div class="card">
          <h3>Current Plan</h3>
          <div class="stat-number">Premium</div>
          <p>Valid until March 15, 2026</p>
        </div>
        <div class="card">
          <h3>Classes Attended</h3>
          <div class="stat-number">47</div>
          <p>This month: +12</p>
        </div>
        <div class="card">
          <h3>Total Workouts</h3>
          <div class="stat-number">189</div>
          <p>Goal: 200 this quarter</p>
        </div>
        <div class="card">
          <h3>Body Weight</h3>
          <div class="stat-number">78.4 kg</div>
          <p>-1.2 kg this month</p>
        </div>
      </div>

      <!-- You can later add: upcoming classes, progress graph, recent activity, etc. -->
    </main>
  </div>

</body>
</html>