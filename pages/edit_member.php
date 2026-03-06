<?php
include '../includes/header.php';
require_once '../config/database.php';

$error = '';
$success = '';
$member_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$member_id) {
    header("Location: members.php");
    exit();
}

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
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE members SET name=?, gender=?, age=?, phone=?, email=?, address=?, joining_date=?, membership_plan_id=?, trainer_name=?, status=? WHERE member_id=?");
    $stmt->bind_param("ssissssisss", $name, $gender, $age, $phone, $email, $address, $joining_date, $plan_id, $trainer, $status, $member_id);

    if ($stmt->execute()) {
        $success = "Member updated successfully!";
    } else {
        $error = "Error updating member.";
    }
}

// Fetch member data
$stmt = $conn->prepare("SELECT * FROM members WHERE member_id = ?");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$member = $stmt->get_result()->fetch_assoc();

if (!$member) {
    header("Location: members.php");
    exit();
}

// Fetch plans
$plans = $conn->query("SELECT plan_id, plan_name FROM membership_plans");
?>

<div class="mb-4">
    <h5 class="fw-bold">Edit Member: #GYM-<?php echo $member_id; ?></h5>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="members.php" class="text-decoration-none">Members</a></li>
            <li class="breadcrumb-item active">Edit Member</li>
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
                    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($member['name']); ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label small fw-600">Gender *</label>
                    <select name="gender" class="form-select" required>
                        <option value="Male" <?php echo $member['gender'] == 'Male' ? 'selected' : ''; ?>>Male</option>
                        <option value="Female" <?php echo $member['gender'] == 'Female' ? 'selected' : ''; ?>>Female</option>
                        <option value="Other" <?php echo $member['gender'] == 'Other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label small fw-600">Status</label>
                    <select name="status" class="form-select">
                        <option value="Active" <?php echo $member['status'] == 'Active' ? 'selected' : ''; ?>>Active</option>
                        <option value="Inactive" <?php echo $member['status'] == 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                        <option value="Expired" <?php echo $member['status'] == 'Expired' ? 'selected' : ''; ?>>Expired</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label small fw-600">Age *</label>
                    <input type="number" name="age" class="form-control" value="<?php echo $member['age']; ?>" required min="10" max="100">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label small fw-600">Phone Number *</label>
                    <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($member['phone']); ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label small fw-600">Email Address</label>
                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($member['email']); ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-600">Address</label>
                <textarea name="address" class="form-control" rows="2"><?php echo htmlspecialchars($member['address']); ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label small fw-600">Joining Date *</label>
                    <input type="date" name="joining_date" class="form-control" value="<?php echo $member['joining_date']; ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label small fw-600">Membership Plan *</label>
                    <select name="membership_plan_id" class="form-select" required>
                        <option value="">Select Plan</option>
                        <?php while ($plan = $plans->fetch_assoc()): ?>
                            <option value="<?php echo $plan['plan_id']; ?>" <?php echo $member['membership_plan_id'] == $plan['plan_id'] ? 'selected' : ''; ?>>
                                <?php echo $plan['plan_name']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label small fw-600">Trainer Name</label>
                    <input type="text" name="trainer_name" class="form-control" value="<?php echo htmlspecialchars($member['trainer_name']); ?>">
                </div>
            </div>

            <hr class="my-4 text-muted opacity-25">

            <div class="d-flex justify-content-end gap-2">
                <a href="members.php" class="btn btn-light btn-sm border px-4">Cancel</a>
                <button type="submit" class="btn btn-primary btn-sm px-4">Update Member</button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>