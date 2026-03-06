<?php
include '../includes/header.php';
require_once '../config/database.php';

$message = '';
// Handle Add Workout
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_workout'])) {
    $member_id = (int)$_POST['member_id'];
    $day = $_POST['day'];
    $exercise = $_POST['exercise'];
    $sets = (int)$_POST['sets'];
    $reps = (int)$_POST['reps'];

    $stmt = $conn->prepare("INSERT INTO workouts (member_id, day, exercise, sets, reps) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isssi", $member_id, $day, $exercise, $sets, $reps);
    if ($stmt->execute()) {
        $message = "Workout added successfully.";
    }
}

// Handle Delete Workout
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM workouts WHERE workout_id = $id");
    $message = "Workout removed.";
}

// Fetch Workout Plans grouped by member
$sql = "SELECT w.*, m.name FROM workouts w JOIN members m ON w.member_id = m.member_id ORDER BY m.name, FIELD(day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')";
$workouts = $conn->query($sql);

$members_list = $conn->query("SELECT member_id, name FROM members WHERE status = 'Active'");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Workout Routines</h5>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#workoutModal">
        <i class="fas fa-plus me-1"></i> Add Workout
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
                        <th>Day</th>
                        <th>Exercise</th>
                        <th>Sets x Reps</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $current_member = '';
                    while ($row = $workouts->fetch_assoc()):
                    ?>
                        <tr>
                            <td class="ps-4">
                                <?php if ($current_member != $row['name']): ?>
                                    <span class="fw-bold text-primary"><?php echo $row['name']; ?></span>
                                    <?php $current_member = $row['name']; ?>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge bg-light text-dark border font-xs"><?php echo $row['day']; ?></span></td>
                            <td class="fw-600"><?php echo $row['exercise']; ?></td>
                            <td><?php echo $row['sets']; ?> x <?php echo $row['reps']; ?></td>
                            <td class="text-end pe-4">
                                <a href="?delete=<?php echo $row['workout_id']; ?>" class="text-danger small" onclick="return confirm('Remove this exercise?')"><i class="fas fa-times"></i></a>
                            </td>
                        </tr>
                    <?php endwhile;
                    if ($workouts->num_rows == 0): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted small">No workout plans assigned.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Workout Modal -->
<div class="modal fade" id="workoutModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header border-bottom py-3">
                <h6 class="modal-title fw-bold">Assign Exercise</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="add_workout" value="1">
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
                        <label class="form-label small fw-600">Day</label>
                        <select name="day" class="form-select" required>
                            <option value="Monday">Monday</option>
                            <option value="Tuesday">Tuesday</option>
                            <option value="Wednesday">Wednesday</option>
                            <option value="Thursday">Thursday</option>
                            <option value="Friday">Friday</option>
                            <option value="Saturday">Saturday</option>
                            <option value="Sunday">Sunday</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-600">Exercise Name</label>
                        <input type="text" name="exercise" class="form-control" placeholder="e.g. Bench Press" required>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label small fw-600">Sets</label>
                                <input type="number" name="sets" class="form-control" required min="1">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label small fw-600">Reps</label>
                                <input type="number" name="reps" class="form-control" required min="1">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top py-3">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm">Add to Plan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>