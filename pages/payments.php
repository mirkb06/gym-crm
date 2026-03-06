<?php
include '../includes/header.php';
require_once '../config/database.php';

$message = '';
// Record Payment
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['record_payment'])) {
    $member_id = (int)$_POST['member_id'];
    $amount = (float)$_POST['amount'];
    $payment_date = $_POST['payment_date'];
    $next_due_date = $_POST['next_due_date'];
    $status = 'Paid';

    $stmt = $conn->prepare("INSERT INTO payments (member_id, amount, payment_date, next_due_date, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("idsss", $member_id, $amount, $payment_date, $next_due_date, $status);
    if ($stmt->execute()) {
        $message = "Payment recorded successfully.";
    }
}

// Fetch payments
$sql = "SELECT p.*, m.name, m.phone FROM payments p JOIN members m ON p.member_id = m.member_id ORDER BY p.payment_date DESC";
$payments = $conn->query($sql);

// Fetch members for dropdown
$members_list = $conn->query("SELECT member_id, name FROM members WHERE status = 'Active'");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Payments & Billing</h5>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#paymentModal">
        <i class="fas fa-plus me-1"></i> Record Payment
    </button>
</div>

<?php if ($message): ?>
    <div class="alert alert-success py-2 small"><?php echo $message; ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-lg">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Member Name</th>
                        <th>Amount</th>
                        <th>Payment Date</th>
                        <th>Next Due Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $payments->fetch_assoc()):
                        $is_overdue = (strtotime($row['next_due_date']) < time() && $row['status'] != 'Paid');
                    ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-600"><?php echo $row['name']; ?></div>
                                <div class="text-muted text-xs"><?php echo $row['phone']; ?></div>
                            </td>
                            <td class="fw-bold text-primary">$<?php echo number_format($row['amount'], 2); ?></td>
                            <td><?php echo date('M d, Y', strtotime($row['payment_date'])); ?></td>
                            <td>
                                <span class="<?php echo $is_overdue ? 'text-danger fw-bold' : ''; ?>">
                                    <?php echo date('M d, Y', strtotime($row['next_due_date'])); ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo $row['status'] == 'Paid' ? 'success' : 'danger'; ?> rounded-pill font-xs">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile;
                    if ($payments->num_rows == 0): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted small">No payments recorded.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header border-bottom py-3">
                <h6 class="modal-title fw-bold">Record Member Payment</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="record_payment" value="1">
                    <div class="mb-3">
                        <label class="form-label small fw-600">Select Member</label>
                        <select name="member_id" class="form-select" required>
                            <option value="">-- Choose Member --</option>
                            <?php
                            $members_list->data_seek(0);
                            while ($m = $members_list->fetch_assoc()): ?>
                                <option value="<?php echo $m['member_id']; ?>"><?php echo $m['name']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-600">Amount Paid ($)</label>
                        <input type="number" step="0.01" name="amount" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label small fw-600">Payment Date</label>
                                <input type="date" name="payment_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label small fw-600">Next Due Date</label>
                                <input type="date" name="next_due_date" class="form-control" value="<?php echo date('Y-m-d', strtotime('+1 month')); ?>" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top py-3">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm">Save Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>