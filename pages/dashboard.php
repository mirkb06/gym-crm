<?php
include '../includes/header.php';
require_once '../config/database.php';

// Fetch stats
$total_members = $conn->query("SELECT COUNT(*) as count FROM members")->fetch_assoc()['count'];
$active_members = $conn->query("SELECT COUNT(*) as count FROM members WHERE status = 'Active'")->fetch_assoc()['count'];
$expired_members = $conn->query("SELECT COUNT(*) as count FROM members WHERE status = 'Expired'")->fetch_assoc()['count'];
$today_attendance = $conn->query("SELECT COUNT(*) as count FROM attendance WHERE checkin_date = CURDATE()")->fetch_assoc()['count'];
$monthly_revenue = $conn->query("SELECT SUM(amount) as total FROM payments WHERE MONTH(payment_date) = MONTH(CURRENT_DATE()) AND YEAR(payment_date) = YEAR(CURRENT_DATE())")->fetch_assoc()['total'] ?? 0;
$upcoming_payments = $conn->query("SELECT COUNT(*) as count FROM payments WHERE next_due_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY) AND status = 'Pending'")->fetch_assoc()['count'];

?>

<div class="row g-3 mb-4">
    <div class="col-md-2 col-sm-4">
        <div class="stat-card">
            <div class="card-title">Total Members</div>
            <div class="card-value"><?php echo $total_members; ?></div>
        </div>
    </div>
    <div class="col-md-2 col-sm-4">
        <div class="stat-card">
            <div class="card-title">Active Members</div>
            <div class="card-value"><?php echo $active_members; ?></div>
        </div>
    </div>
    <div class="col-md-2 col-sm-4">
        <div class="stat-card">
            <div class="card-title">Expired</div>
            <div class="card-value"><?php echo $expired_members; ?></div>
        </div>
    </div>
    <div class="col-md-2 col-sm-4">
        <div class="stat-card">
            <div class="card-title">Attendance (Today)</div>
            <div class="card-value"><?php echo $today_attendance; ?></div>
        </div>
    </div>
    <div class="col-md-2 col-sm-4">
        <div class="stat-card">
            <div class="card-title">Month Revenue</div>
            <div class="card-value">$<?php echo number_format($monthly_revenue, 2); ?></div>
        </div>
    </div>
    <div class="col-md-2 col-sm-4">
        <div class="stat-card">
            <div class="card-title">Due Payments</div>
            <div class="card-value text-danger"><?php echo $upcoming_payments; ?></div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-lg mb-4">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="mb-0 fw-bold">Recent Members</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Plan</th>
                                <th>Joined</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $recent_sql = "SELECT m.*, p.plan_name FROM members m LEFT JOIN membership_plans p ON m.membership_plan_id = p.plan_id ORDER BY m.created_at DESC LIMIT 5";
                            $result = $conn->query($recent_sql);
                            while ($row = $result->fetch_assoc()):
                            ?>
                                <tr>
                                    <td class="fw-600"><?php echo $row['name']; ?></td>
                                    <td><?php echo $row['phone']; ?></td>
                                    <td><?php echo $row['plan_name']; ?></td>
                                    <td><?php echo date('M d, Y', strtotime($row['joining_date'])); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $row['status'] == 'Active' ? 'success' : ($row['status'] == 'Expired' ? 'danger' : 'warning'); ?> rounded-pill font-xs">
                                            <?php echo $row['status']; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-lg">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="mb-0 fw-bold">Active Plans</h6>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <?php
                    $plans = $conn->query("SELECT * FROM membership_plans LIMIT 5");
                    while ($plan = $plans->fetch_assoc()):
                    ?>
                        <div class="list-group-item px-0 py-2 border-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold small"><?php echo $plan['plan_name']; ?></div>
                                    <div class="text-muted text-xs"><?php echo $plan['duration']; ?> Month(s)</div>
                                </div>
                                <div class="fw-bold text-primary">$<?php echo $plan['price']; ?></div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>