<?php
require_once 'db.php';

// Fetch departments for filter
$dept_sql = "SELECT * FROM departments ORDER BY name";
$dept_result = $conn->query($dept_sql);

// Build query with filters
$where_clauses = ["(expiry_date IS NULL OR expiry_date >= CURDATE())"];
$params = [];
$types = "";

if (isset($_GET['department']) && !empty($_GET['department'])) {
    $where_clauses[] = "n.department_id = ?";
    $params[] = $_GET['department'];
    $types .= "i";
}

if (isset($_GET['category']) && !empty($_GET['category'])) {
    $where_clauses[] = "n.category = ?";
    $params[] = $_GET['category'];
    $types .= "s";
}

$where_sql = implode(" AND ", $where_clauses);

$sql = "SELECT n.*, d.name as department_name 
        FROM notices n 
        JOIN departments d ON n.department_id = d.id 
        WHERE $where_sql 
        ORDER BY n.created_at DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

include 'includes/header.php';
?>

<div class="row mb-5">
    <div class="col-md-12">
        <div class="glass-filter-container">
            <form method="GET" action="" class="row g-4 align-items-end">
                <div class="col-md-4">
                    <label for="department" class="form-label">Filter by Department</label>
                    <select class="form-select form-select-custom" name="department" onchange="this.form.submit()">
                        <option value="">All Departments</option>
                        <?php
                        $dept_result->data_seek(0); // Reset pointer
                        while ($dept = $dept_result->fetch_assoc()):
                            ?>
                            <option value="<?php echo $dept['id']; ?>" <?php echo (isset($_GET['department']) && $_GET['department'] == $dept['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($dept['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="category" class="form-label">Filter by Category</label>
                    <select class="form-select form-select-custom" name="category" onchange="this.form.submit()">
                        <option value="">All Categories</option>
                        <?php
                        $categories = ['General', 'Exam', 'Event', 'Placement'];
                        foreach ($categories as $cat) {
                            $selected = (isset($_GET['category']) && $_GET['category'] == $cat) ? 'selected' : '';
                            echo "<option value=\"$cat\" $selected>$cat</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <a href="index.php" class="btn-3d btn-3d-secondary w-100">Clear Filters</a>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="notice-grid">
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <?php
            $bgClass = 'bg-general';
            $catClass = 'cat-general';
            switch (strtolower($row['category'])) {
                case 'exam':
                    $bgClass = 'bg-exam';
                    $catClass = 'cat-exam';
                    break;
                case 'event':
                    $bgClass = 'bg-event';
                    $catClass = 'cat-event';
                    break;
                case 'placement':
                    $bgClass = 'bg-placement';
                    $catClass = 'cat-placement';
                    break;
            }
            ?>
            <div class="notice-card-3d">
                <div class="card-img-bg <?php echo $bgClass; ?>">
                    <span class="badge-pill"><?php echo htmlspecialchars($row['department_name']); ?></span>
                    <span
                        class="badge-category <?php echo $catClass; ?>"><?php echo htmlspecialchars($row['category']); ?></span>
                </div>
                <div class="card-content">
                    <h5 class="card-title">
                        <a href="notice.php?id=<?php echo $row['id']; ?>">
                            <?php echo htmlspecialchars($row['title']); ?>
                        </a>
                    </h5>
                    <div class="card-meta">
                        <i class="far fa-calendar-alt"></i>
                        <span><?php echo date('M d, Y', strtotime($row['created_at'])); ?></span>
                    </div>
                    <p class="card-text">
                        <?php
                        $body = htmlspecialchars($row['body']);
                        echo (strlen($body) > 120) ? substr($body, 0, 120) . '...' : $body;
                        ?>
                    </p>
                    <div class="mt-auto text-center">
                        <a href="notice.php?id=<?php echo $row['id']; ?>" class="btn-3d">Read More</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12 text-center py-5 text-white">
            <h4 class="text-white-50">No notices found.</h4>
            <p class="text-white-50">Try adjusting your filters.</p>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>