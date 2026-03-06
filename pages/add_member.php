<?php
include '../includes/header.php';
require_once '../config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $gender = $_POST['gender'];
    $age = (int)$_POST['age'];
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $joining_date = $_POST['joining_date'];
    $plan_id = (int)$_POST['membership_plan_id'];
    $trainer = trim($_POST['trainer_name']);

    if (empty($name) || empty($phone) || empty($joining_date)) {
        $error = "Please fill in all required fields.";
    } else {
        $stmt = $conn->prepare("INSERT INTO members (name, gender, age, phone, email, address, joining_date, membership_plan_id, trainer_name) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssissssis", $name, $gender, $age, $phone, $email, $address, $joining_date, $plan_id, $trainer);

        if ($stmt->execute()) {
            $success = "Member added successfully!";
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}

// Fetch plans for dropdown
$plans = $conn->query("SELECT plan_id, plan_name FROM membership_plans");
?>

<div class="mb-4">
    <h5 class="fw-bold">Add New Member</h5>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="members.php" class="text-decoration-none">Members</a></li>
            <li class="breadcrumb-item active">Add Member</li>
        </ol>
    </nav>
</div>

<?php if ($success): ?>
    <div class="alert alert-success py-2 small"><?php echo $success; ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-danger py-2 small"><?php echo $error; ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-lg">
    <div class="card-body p-4">
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label small fw-600">Full Name *</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. John Doe" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label small fw-600">Gender *</label>
                    <select name="gender" class="form-select" required>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label small fw-600">Age *</label>
                    <input type="number" name="age" class="form-control" required min="10" max="100">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label small fw-600">Phone Number *</label>
                    <input type="text" name="phone" class="form-control" placeholder="e.g. 1234567890" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label small fw-600">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="e.g. john@example.com">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-600">Address</label>
                <textarea name="address" class="form-control" rows="2" placeholder="Member's residential address"></textarea>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label small fw-600">Joining Date *</label>
                    <input type="date" name="joining_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label small fw-600">Membership Plan *</label>
                    <select name="membership_plan_id" class="form-select" required>
                        <option value="">Select Plan</option>
                        <?php while ($plan = $plans->fetch_assoc()): ?>
                            <option value="<?php echo $plan['plan_id']; ?>"><?php echo $plan['plan_name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label small fw-600">Trainer Name</label>
                    <input type="text" name="trainer_name" class="form-control" placeholder="e.g. Mike Trainer">
                </div>
            </div>

            <hr class="my-4 text-muted opacity-25">

            <div class="d-flex justify-content-end gap-2">
                <a href="members.php" class="btn btn-light btn-sm border px-4">Cancel</a>
                <button type="submit" class="btn btn-primary btn-sm px-4">Save Member</button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>