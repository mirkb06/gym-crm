<?php
include '../includes/header.php';
require_once '../config/database.php';

$message = '';
$date_filter = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// Handle Check-in
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['member_id'])) {
    $member_id = (int)$_POST['member_id'];
    $checkin_date = date('Y-m-d');
    $checkin_time = date('H:i:s');

    // Check if already checked in today
    $check = $conn->prepare("SELECT * FROM attendance WHERE member_id = ? AND checkin_date = ?");
    $check->bind_param("is", $member_id, $checkin_date);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $message = "Member already checked in today.";
    } else {
        $stmt = $conn->prepare("INSERT INTO attendance (member_id, checkin_date, checkin_time) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $member_id, $checkin_date, $checkin_time);
        if ($stmt->execute()) {
            $message = "Check-in successful!";
        }
    }
}

// Fetch active members for check-in dropdown
$active_members = $conn->query("SELECT member_id, name FROM members WHERE status = 'Active'");

// Fetch attendance for the selected date
$sql = "SELECT a.*, m.name, m.phone FROM attendance a JOIN members m ON a.member_id = m.member_id WHERE a.checkin_date = ? ORDER BY a.checkin_time DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $date_filter);
$stmt->execute();
$attendance_list = $stmt->get_result();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Attendance Management</h5>
</div>

<?php if ($message): ?>
    <div class="alert alert-info py-2 small"><?php echo $message; ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-lg mb-4">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="mb-0 fw-bold">Mark Attendance</h6>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-600 text-muted">Select Member</label>
                        <select name="member_id" class="form-select" required>
                            <option value="">-- Choose Member --</option>
                            <?php while ($m = $active_members->fetch_assoc()): ?>
                                <option value="<?php echo $m['member_id']; ?>"><?php echo $m['name']; ?> (#<?php echo $m['member_id']; ?>)</option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">Check In Today</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-lg">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Logs for <?php echo date('M d, Y', strtotime($date_filter)); ?></h6>
                <form class="d-flex gap-2">
                    <input type="date" name="date" class="form-control form-control-sm" value="<?php echo $date_filter; ?>" onchange="this.form.submit()">
                </form>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Name</th>
                                <th>Phone</th>
                                <th>Check-in Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $attendance_list->fetch_assoc()): ?>
                                <tr>
                                    <td class="ps-4 fw-600"><?php echo $row['name']; ?></td>
                                    <td><?php echo $row['phone']; ?></td>
                                    <td><?php echo date('h:i A', strtotime($row['checkin_time'])); ?></td>
                                </tr>
                            <?php endwhile;
                            if ($attendance_list->num_rows == 0): ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted small">No attendance records for this date.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>