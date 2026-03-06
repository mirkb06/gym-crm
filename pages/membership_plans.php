<?php
include '../includes/header.php';
require_once '../config/database.php';

$message = '';
$error = '';

// Handle Plan Deletion
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    try {
        $stmt = $conn->prepare("DELETE FROM membership_plans WHERE plan_id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $message = "Plan deleted successfully.";
        }
    } catch (Exception $e) {
        $error = "Cannot delete plan. It might be assigned to members.";
    }
}

// Handle Add/Edit Plan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['plan_name']);
    $duration = (int)$_POST['duration'];
    $price = (float)$_POST['price'];
    $plan_id = isset($_POST['plan_id']) ? (int)$_POST['plan_id'] : null;

    if ($plan_id) {
        $stmt = $conn->prepare("UPDATE membership_plans SET plan_name = ?, duration = ?, price = ? WHERE plan_id = ?");
        $stmt->bind_param("sidi", $name, $duration, $price, $plan_id);
    } else {
        $stmt = $conn->prepare("INSERT INTO membership_plans (plan_name, duration, price) VALUES (?, ?, ?)");
        $stmt->bind_param("sid", $name, $duration, $price);
    }

    if ($stmt->execute()) {
        $message = $plan_id ? "Plan updated successfully." : "Plan added successfully.";
    } else {
        $error = "Operation failed.";
    }
}

// Fetch Plans
$plans = $conn->query("SELECT * FROM membership_plans ORDER BY plan_id DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Membership Plans</h5>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#planModal">
        <i class="fas fa-plus me-1"></i> Add Plan
    </button>
</div>

<?php if ($message): ?>
    <div class="alert alert-success py-2 small"><?php echo $message; ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-danger py-2 small"><?php echo $error; ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-lg">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Plan Name</th>
                        <th>Duration (Months)</th>
                        <th>Price</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($plan = $plans->fetch_assoc()): ?>
                        <tr>
                            <td class="ps-4 fw-600"><?php echo $plan['plan_name']; ?></td>
                            <td><?php echo $plan['duration']; ?></td>
                            <td>$<?php echo number_format($plan['price'], 2); ?></td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-light text-primary edit-plan"
                                    data-id="<?php echo $plan['plan_id']; ?>"
                                    data-name="<?php echo $plan['plan_name']; ?>"
                                    data-duration="<?php echo $plan['duration']; ?>"
                                    data-price="<?php echo $plan['price']; ?>"
                                    data-bs-toggle="modal" data-bs-target="#planModal">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="?delete=<?php echo $plan['plan_id']; ?>" class="btn btn-sm btn-light text-danger" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Plan Modal -->
<div class="modal fade" id="planModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header border-bottom py-3">
                <h6 class="modal-title fw-bold" id="modalTitle">Add Membership Plan</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="plan_id" id="plan_id">
                    <div class="mb-3">
                        <label class="form-label small fw-600">Plan Name</label>
                        <input type="text" name="plan_name" id="plan_name" class="form-control" placeholder="e.g. Monthly Basic" required>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label small fw-600">Duration (Months)</label>
                                <input type="number" name="duration" id="duration" class="form-control" required min="1">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label small fw-600">Price ($)</label>
                                <input type="number" step="0.01" name="price" id="price" class="form-control" required min="0">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top py-3">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm">Save Plan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const editBtns = document.querySelectorAll('.edit-plan');
        editBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('modalTitle').innerText = 'Edit Membership Plan';
                document.getElementById('plan_id').value = this.dataset.id;
                document.getElementById('plan_name').value = this.dataset.name;
                document.getElementById('duration').value = this.dataset.duration;
                document.getElementById('price').value = this.dataset.price;
            });
        });

        document.getElementById('planModal').addEventListener('hidden.bs.modal', function() {
            document.getElementById('modalTitle').innerText = 'Add Membership Plan';
            document.getElementById('plan_id').value = '';
            document.getElementById('plan_name').value = '';
            document.getElementById('duration').value = '';
            document.getElementById('price').value = '';
        });
    });
</script>

<?php include '../includes/footer.php'; ?>