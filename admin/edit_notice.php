<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once '../db.php';

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = $_GET['id'];

// Fetch existing notice
$stmt = $conn->prepare("SELECT * FROM notices WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Notice not found.");
}

$notice = $result->fetch_assoc();

// Fetch departments
$dept_sql = "SELECT * FROM departments ORDER BY name";
$dept_result = $conn->query($dept_sql);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $body = trim($_POST['body']);
    $department_id = $_POST['department_id'];
    $category = $_POST['category'];
    $expiry_date = !empty($_POST['expiry_date']) ? $_POST['expiry_date'] : NULL;

    if (empty($title) || empty($body) || empty($department_id) || empty($category)) {
        $error = "Please fill in all required fields.";
    } else {
        $update_stmt = $conn->prepare("UPDATE notices SET title = ?, body = ?, department_id = ?, category = ?, expiry_date = ? WHERE id = ?");
        $update_stmt->bind_param("ssissi", $title, $body, $department_id, $category, $expiry_date, $id);

        if ($update_stmt->execute()) {
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Error updating notice: " . $conn->error;
        }
    }
}

include '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white">
                <h4 class="mb-0">Edit Notice</h4>
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title"
                            value="<?php echo htmlspecialchars($notice['title']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="body" class="form-label">Notice Body <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="body" name="body" rows="5"
                            required><?php echo htmlspecialchars($notice['body']); ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="department_id" class="form-label">Department <span
                                    class="text-danger">*</span></label>
                            <select class="form-select" id="department_id" name="department_id" required>
                                <option value="">Select Department</option>
                                <?php while ($dept = $dept_result->fetch_assoc()): ?>
                                    <option value="<?php echo $dept['id']; ?>" <?php echo ($dept['id'] == $notice['department_id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($dept['name']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="">Select Category</option>
                                <?php
                                $categories = ['General', 'Exam', 'Event', 'Placement'];
                                foreach ($categories as $cat) {
                                    $selected = ($cat == $notice['category']) ? 'selected' : '';
                                    echo "<option value=\"$cat\" $selected>$cat</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="expiry_date" class="form-label">Expiry Date (Optional)</label>
                        <input type="date" class="form-control" id="expiry_date" name="expiry_date"
                            value="<?php echo $notice['expiry_date']; ?>">
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Notice</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>