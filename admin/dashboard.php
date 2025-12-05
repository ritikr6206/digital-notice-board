<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once '../db.php';

// Fetch notices with department names
$sql = "SELECT n.*, d.name as department_name 
        FROM notices n 
        JOIN departments d ON n.department_id = d.id 
        ORDER BY n.created_at DESC";
$result = $conn->query($sql);

// We need to include header but adjust paths since we are in /admin
// A simple way is to use absolute paths in header.php (which we did) or adjust include path
// Since header.php uses absolute URLs for links, we just need to include it correctly.
// But header.php assumes it's in the root for some relative includes if any.
// Actually, header.php uses /mini project/css/style.css so it's fine.
// But we need to include the file itself.
include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Admin Dashboard</h2>
    <a href="add_notice.php" class="btn btn-success"><i class="fas fa-plus me-2"></i>Add New Notice</a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Department</th>
                        <th>Category</th>
                        <th>Created Date</th>
                        <th>Expiry Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['title']); ?></td>
                                <td><span
                                        class="badge bg-secondary"><?php echo htmlspecialchars($row['department_name']); ?></span>
                                </td>
                                <td>
                                    <?php
                                    $badgeClass = 'bg-secondary';
                                    switch (strtolower($row['category'])) {
                                        case 'exam':
                                            $badgeClass = 'bg-danger';
                                            break;
                                        case 'event':
                                            $badgeClass = 'bg-success';
                                            break;
                                        case 'placement':
                                            $badgeClass = 'bg-primary';
                                            break;
                                    }
                                    ?>
                                    <span
                                        class="badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($row['category']); ?></span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <?php
                                    if ($row['expiry_date']) {
                                        $expiry = strtotime($row['expiry_date']);
                                        $isExpired = $expiry < time();
                                        echo '<span class="' . ($isExpired ? 'text-danger fw-bold' : '') . '">' . date('M d, Y', $expiry) . '</span>';
                                        if ($isExpired)
                                            echo ' <small>(Expired)</small>';
                                    } else {
                                        echo '<span class="text-muted">No Expiry</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <a href="edit_notice.php?id=<?php echo $row['id']; ?>"
                                        class="btn btn-sm btn-primary me-1"><i class="fas fa-edit"></i></a>
                                    <a href="delete_notice.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this notice?');"><i
                                            class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4">No notices found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>