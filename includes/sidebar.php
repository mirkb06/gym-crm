<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav id="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-dumbbell me-2"></i> GYM CRM
    </div>

    <ul class="sidebar-menu">
        <li class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
            <a href="dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a>
        </li>
        <li class="<?php echo ($current_page == 'members.php' || $current_page == 'add_member.php' || $current_page == 'edit_member.php') ? 'active' : ''; ?>">
            <a href="members.php"><i class="fas fa-users"></i> Members</a>
        </li>
        <li class="<?php echo $current_page == 'membership_plans.php' ? 'active' : ''; ?>">
            <a href="membership_plans.php"><i class="fas fa-list-alt"></i> Plans</a>
        </li>
        <li class="<?php echo $current_page == 'attendance.php' ? 'active' : ''; ?>">
            <a href="attendance.php"><i class="fas fa-calendar-check"></i> Attendance</a>
        </li>
        <li class="<?php echo $current_page == 'payments.php' ? 'active' : ''; ?>">
            <a href="payments.php"><i class="fas fa-credit-card"></i> Payments</a>
        </li>
        <li class="<?php echo $current_page == 'workouts.php' ? 'active' : ''; ?>">
            <a href="workouts.php"><i class="fas fa-running"></i> Workouts</a>
        </li>
        <li class="<?php echo $current_page == 'progress.php' ? 'active' : ''; ?>">
            <a href="progress.php"><i class="fas fa-chart-line"></i> Progress</a>
        </li>
        <li class="<?php echo $current_page == 'reports.php' ? 'active' : ''; ?>">
            <a href="reports.php"><i class="fas fa-file-alt"></i> Reports</a>
        </li>
    </ul>
</nav>