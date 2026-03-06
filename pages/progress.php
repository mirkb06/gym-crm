<?php
include '../includes/header.php';
require_once '../config/database.php';

$message = '';
// Handle Progress Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_progress'])) {
    $member_id = (int)$_POST['member_id'];
    $weight = (float)$_POST['weight'];
    $bmi = (float)$_POST['bmi'];
    $body_fat = (float)$_POST['body_fat'];
    $notes = $_POST['measurement_notes'];
    $record_date = $_POST['record_date'];

    $stmt = $conn->prepare("INSERT INTO member_progress (member_id, weight, bmi, body_fat, measurement_notes, record_date) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("idddss", $member_id, $weight, $bmi, $body_fat, $notes, $record_date);
    if ($stmt->execute()) {
        $message = "Progress record saved.";
    }
}

// Fetch Progress logs
$sql = "SELECT mp.*, m.name FROM member_progress mp JOIN members m ON mp.member_id = m.member_id ORDER BY mp.record_date DESC";
$progress_logs = $conn->query($sql);

$members_list = $conn->query("SELECT member_id, name FROM members WHERE status = 'Active'");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Progress Tracking</h5>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#progressModal">
        <i class="fas fa-plus me-1"></i> Update Progress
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
                        <th class="ps-4">Member</th>
                        <th>Date</th>
                        <th>Weight (kg)</th>
                        <th>BMI</th>
                        <th>Body Fat %</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $progress_logs->fetch_assoc()): ?>
                        <tr>
                            <td class="ps-4 fw-600"><?php echo $row['name']; ?></td>
                            <td><?php echo date('M d, Y', strtotime($row['record_date'])); ?></td>
                            <td class="fw-bold"><?php echo $row['weight']; ?></td>
                            <td><?php echo $row['bmi']; ?></td>
                            <td><?php echo $row['body_fat']; ?>%</td>
                            <td class="small text-muted"><?php echo $row['measurement_notes']; ?></td>
                        </tr>
                    <?php endwhile;
                    if ($progress_logs->num_rows == 0): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted small">No progress records yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Progress Modal -->
<div class="modal fade" id="progressModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header border-bottom py-3">
                <h6 class="modal-title fw-bold">Add Progress Log</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="add_progress" value="1">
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
                    <div class="row">
                        <div class="col-4">
                            <div class="mb-3">
                                <label class="form-label small fw-600">Weight (kg)</label>
                                <input type="number" step="0.1" name="weight" class="form-control">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="mb-3">
                                <label class="form-label small fw-600">BMI</label>
                                <input type="number" step="0.1" name="bmi" class="form-control">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="mb-3">
                                <label class="form-label small fw-600">Fat %</label>
                                <input type="number" step="0.1" name="body_fat" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-600">Date</label>
                        <input type="date" name="record_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-600">Notes / Remarks</label>
                        <textarea name="measurement_notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top py-3">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm">Save Log</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>