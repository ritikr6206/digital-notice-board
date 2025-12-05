<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once '../db.php';

// Fetch departments for dropdown
$dept_sql = "SELECT * FROM departments ORDER BY name";
$dept_result = $conn->query($dept_sql);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $body = trim($_POST['body']);
    $department_id = $_POST['department_id'];
    $category = $_POST['category'];
    $expiry_date = !empty($_POST['expiry_date']) ? $_POST['expiry_date'] : NULL;
    $created_by = $_SESSION['user_id'];

    if (empty($title) || empty($body) || empty($department_id) || empty($category)) {
        $error = "Please fill in all required fields.";
    } else {
        $stmt = $conn->prepare("INSERT INTO notices (title, body, department_id, category, created_at, expiry_date, created_by) VALUES (?, ?, ?, ?, NOW(), ?, ?)");
        $stmt->bind_param("ssissi", $title, $body, $department_id, $category, $expiry_date, $created_by);

        if ($stmt->execute()) {
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Error creating notice: " . $conn->error;
        }
    }
}

include '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white">
                <h4 class="mb-0">Add New Notice</h4>
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>

                    <div class="mb-3">
                        <label for="body" class="form-label">Notice Body <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="body" name="body" rows="5" required></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="department_id" class="form-label">Department <span
                                    class="text-danger">*</span></label>
                            <select class="form-select" id="department_id" name="department_id" required>
                                <option value="">Select Department</option>
                                <?php while ($dept = $dept_result->fetch_assoc()): ?>
                                    <option value="<?php echo $dept['id']; ?>">
                                        <?php echo htmlspecialchars($dept['name']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="">Select Category</option>
                                <option value="General">General</option>
                                <option value="Exam">Exam</option>
                                <option value="Event">Event</option>
                                <option value="Placement">Placement</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="expiry_date" class="form-label">Expiry Date (Optional)</label>
                        <input type="date" class="form-control" id="expiry_date" name="expiry_date">
                        <div class="form-text">Notice will be hidden from public view after this date.</div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Publish Notice</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>