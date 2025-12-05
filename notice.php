<?php
require_once 'db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// Fetch notice details
$stmt = $conn->prepare("SELECT n.*, d.name as department_name, u.name as author_name 
                        FROM notices n 
                        JOIN departments d ON n.department_id = d.id 
                        LEFT JOIN users u ON n.created_by = u.id
                        WHERE n.id = ? AND (n.expiry_date IS NULL OR n.expiry_date >= CURDATE())");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // Check if it exists but expired or just doesn't exist
    // For simplicity, just redirect or show error
    include 'includes/header.php';
    echo '<div class="alert alert-warning">Notice not found or has expired.</div>';
    echo '<a href="index.php" class="btn btn-primary">Back to Home</a>';
    include 'includes/footer.php';
    exit;
}

$notice = $result->fetch_assoc();

include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Notice Details</li>
            </ol>
        </nav>

        <div class="glass-panel">
            <div class="mb-4">
                <span
                    class="badge-pill position-relative top-0 start-0 d-inline-block me-2"><?php echo htmlspecialchars($notice['department_name']); ?></span>
                <?php
                $catClass = 'cat-general';
                switch (strtolower($notice['category'])) {
                    case 'exam':
                        $catClass = 'cat-exam';
                        break;
                    case 'event':
                        $catClass = 'cat-event';
                        break;
                    case 'placement':
                        $catClass = 'cat-placement';
                        break;
                }
                ?>
                <span
                    class="badge-category position-relative top-0 end-0 d-inline-block <?php echo $catClass; ?>"><?php echo htmlspecialchars($notice['category']); ?></span>
            </div>

            <h1 class="display-5 fw-bold mb-3 text-white"><?php echo htmlspecialchars($notice['title']); ?></h1>

            <div class="card-meta mb-4 pb-3 border-bottom border-secondary">
                <i class="far fa-calendar-alt me-2"></i> Posted on
                <?php echo date('F d, Y', strtotime($notice['created_at'])); ?>
                <?php if ($notice['author_name']): ?>
                    <span class="ms-3"><i class="far fa-user me-2"></i> by
                        <?php echo htmlspecialchars($notice['author_name']); ?></span>
                <?php endif; ?>
            </div>

            <div class="notice-content text-white-50"
                style="white-space: pre-wrap; line-height: 1.8; font-size: 1.1rem;">
                <?php echo htmlspecialchars($notice['body']); ?>
            </div>

            <div class="mt-5 text-center">
                <a href="index.php" class="btn-3d btn-3d-secondary">Back to Notices</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>