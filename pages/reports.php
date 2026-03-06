<?php
include '../includes/header.php';
require_once '../config/database.php';

// Revenue Report
$revenue_sql = "SELECT MONTHNAME(payment_date) as month, SUM(amount) as total FROM payments GROUP BY MONTH(payment_date) ORDER BY MONTH(payment_date) LIMIT 12";
$revenue_data = $conn->query($revenue_sql);

// Membership Expiry Report
$expiry_sql = "SELECT m.name, m.phone, p.next_due_date FROM members m JOIN payments p ON m.member_id = p.member_id WHERE p.next_due_date < CURDATE() AND m.status = 'Active' GROUP BY m.member_id";
$expired_members = $conn->query($expiry_sql);
?>

<div class="mb-4">
    <h5 class="fw-bold">Business Reports</h5>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm rounded-lg">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="mb-0 fw-bold">Monthly Revenue</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Month</th>
                                <th class="text-end pe-4">Total Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $revenue_data->fetch_assoc()): ?>
                                <tr>
                                    <td class="ps-4"><?php echo $row['month']; ?></td>
                                    <td class="text-end pe-4 fw-bold text-primary">$<?php echo number_format($row['total'], 2); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm rounded-lg">
            <div class="card-header bg-white py-3 border-bottom text-danger">
                <h6 class="mb-0 fw-bold">Expired / Overdue Members</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Member Name</th>
                                <th>Phone</th>
                                <th class="text-end pe-4">Expiry Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $expired_members->fetch_assoc()): ?>
                                <tr>
                                    <td class="ps-4 fw-600"><?php echo $row['name']; ?></td>
                                    <td><?php echo $row['phone']; ?></td>
                                    <td class="text-end pe-4 text-danger small"><?php echo date('M d, Y', strtotime($row['next_due_date'])); ?></td>
                                </tr>
                            <?php endwhile;
                            if ($expired_members->num_rows == 0): ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted small">No expired memberships found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-lg mb-4">
    <div class="card-header bg-white py-3 border-bottom">
        <h6 class="mb-0 fw-bold">Member Attendance Summary (Current Month)</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Member Name</th>
                        <th>Days Attended</th>
                        <th>Last Seen</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $att_summary = $conn->query("SELECT m.name, COUNT(a.attendance_id) as days, MAX(a.checkin_date) as last_date FROM members m LEFT JOIN attendance a ON m.member_id = a.member_id WHERE MONTH(a.checkin_date) = MONTH(CURRENT_DATE) OR a.attendance_id IS NULL GROUP BY m.member_id");
                    while ($row = $att_summary->fetch_assoc()):
                    ?>
                        <tr>
                            <td class="ps-4 fw-600"><?php echo $row['name']; ?></td>
                            <td><span class="badge bg-light text-dark border"><?php echo $row['days']; ?> Days</span></td>
                            <td><?php echo $row['last_date'] ? date('M d, Y', strtotime($row['last_date'])) : 'Never'; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>