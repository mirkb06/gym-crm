<?php
include '../includes/header.php';
require_once '../config/database.php';

$message = '';
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM members WHERE member_id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "Member deleted successfully.";
    }
}

// Search and Filter
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';

$sql = "SELECT m.*, p.plan_name FROM members m LEFT JOIN membership_plans p ON m.membership_plan_id = p.plan_id WHERE 1=1";
if ($search) {
    $sql .= " AND (m.name LIKE '%$search%' OR m.phone LIKE '%$search%' OR m.email LIKE '%$search%')";
}
if ($status_filter) {
    $sql .= " AND m.status = '$status_filter'";
}
$sql .= " ORDER BY m.member_id DESC";
$members = $conn->query($sql);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Members</h5>
    <a href="add_member.php" class="btn btn-primary btn-sm">
        <i class="fas fa-plus me-1"></i> Add Member
    </a>
</div>

<?php if ($message): ?>
    <div class="alert alert-success py-2 small"><?php echo $message; ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-lg mb-4">
    <div class="card-body">
        <form class="row g-2 align-items-center">
            <div class="col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search by name, phone..." value="<?php echo $search; ?>">
                </div>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="Active" <?php echo $status_filter == 'Active' ? 'selected' : ''; ?>>Active</option>
                    <option value="Inactive" <?php echo $status_filter == 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                    <option value="Expired" <?php echo $status_filter == 'Expired' ? 'selected' : ''; ?>>Expired</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-light btn-sm border w-100 text-muted">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-lg">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Member ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Plan</th>
                        <th>Status</th>
                        <th>Join Date</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $members->fetch_assoc()): ?>
                        <tr>
                            <td class="ps-4 text-muted">#GYM-<?php echo $row['member_id']; ?></td>
                            <td class="fw-600"><?php echo $row['name']; ?></td>
                            <td><?php echo $row['phone']; ?></td>
                            <td><span class="small"><?php echo $row['plan_name'] ? $row['plan_name'] : 'N/A'; ?></span></td>
                            <td>
                                <span class="badge bg-<?php echo $row['status'] == 'Active' ? 'success' : ($row['status'] == 'Expired' ? 'danger' : 'warning'); ?> rounded-pill font-xs">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($row['joining_date'])); ?></td>
                            <td class="text-end pe-4">
                                <a href="edit_member.php?id=<?php echo $row['member_id']; ?>" class="btn btn-sm btn-light text-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?delete=<?php echo $row['member_id']; ?>" class="btn btn-sm btn-light text-danger" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile;
                    if ($members->num_rows == 0): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted small">No members found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>