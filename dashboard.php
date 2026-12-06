<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.html");
    exit();
}
include("db_connect.php");

$emp_res = mysqli_query($conn, "SELECT COUNT(Emp_ID) AS total_emp FROM EMPLOYEE");
$total_emp = mysqli_fetch_assoc($emp_res)['total_emp'];

$dept_res = mysqli_query($conn, "SELECT COUNT(Dept_ID) AS total_dept FROM DEPARTMENT");
$total_dept = mysqli_fetch_assoc($dept_res)['total_dept'];

$today = date("Y-m-d");
$att_res = mysqli_query($conn, "SELECT COUNT(Att_ID) AS today_present FROM ATTENDANCE WHERE Att_Date = '$today' AND Status IN ('Present', 'Late')");
$today_present = mysqli_fetch_assoc($att_res)['today_present'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Employee Attendance System</title>
    <link rel="stylesheet" href="style.css?v=5">
</head>
<body>

<div class="bga-07 bga-07--dashboard" aria-label="Sunset background">
  <div class="bga-07__sky" aria-hidden="true"></div>
  <div class="bga-07__sun" aria-hidden="true"></div>

  <div class="bga-07__stage bga-07__stage--dashboard">
    <div class="dashboard-wrapper">

      <div class="header-bar glass-surface">
          <h1>Employee Attendance Management System</h1>
          <div>
              Welcome, <b><?php echo $_SESSION['username']; ?></b> (<?php echo $_SESSION['role']; ?>) |
              <a href="logout.php" class="btn btn-danger">Logout</a>
          </div>
      </div>

      <div class="nav-menu glass-surface" style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
          <a href="dashboard.php" class="btn btn-primary" style="margin-right: 0;">Main Dashboard</a>
          <a href="manage_employees.php" class="btn btn-primary" style="margin-right: 0;">Manage Employees (Add/Update/Delete)</a>
          <a href="mark_attendance.php" class="btn btn-success" style="margin-right: 0;">Mark Daily Attendance</a>
          <a href="attendance_report.php" class="btn btn-warning" style="margin-right: 0;">Attendance Reports</a>
      </div>

      <div class="container glass-panel">
          <div class="bga-07__ticks" aria-hidden="true"><span></span><span></span><span></span></div>
          <h2>Main Control Dashboard</h2>
          <p style="color: #cbd5e1;">Select an operational module from the menu above or use the quick links below.</p>

          <div class="card-grid">
              <div class="card">
                  <h3>Total Employees</h3>
                  <p style="font-size: 26px; font-weight: bold; color: #fde047; margin: 8px 0 14px;"><?php echo $total_emp; ?></p>
                  <a href="manage_employees.php" class="btn btn-primary">Manage Employees</a>
              </div>

              <div class="card">
                  <h3>Active Departments</h3>
                  <p style="font-size: 26px; font-weight: bold; color: #fde047; margin: 8px 0 14px;"><?php echo $total_dept; ?></p>
                  <a href="attendance_report.php" class="btn btn-primary">View Dept Reports</a>
              </div>

              <div class="card">
                  <h3>Today's Attendance (<?php echo $today; ?>)</h3>
                  <p style="font-size: 26px; font-weight: bold; color: #86efac; margin: 8px 0 14px;"><?php echo $today_present; ?> Present/Late</p>
                  <a href="mark_attendance.php" class="btn btn-success">Mark Attendance</a>
              </div>
          </div>
      </div>

    </div>
  </div>
</div>

</body>
</html>