<?php
require_once '../config/db.php';
include 'header.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category = trim($_POST['category']);
    $job_type = $_POST['job_type'];
    $salary = trim($_POST['salary']);
    $location = trim($_POST['location']);

    if (empty($title) || empty($description)) {
        $error = "Title and Description are required.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO jobs (title, description, category, job_type, salary, location) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$title, $description, $category, $job_type, $salary, $location])) {
            $success = "Job posted successfully!";
        } else {
            $error = "Failed to post job.";
        }
    }
}
?>

<div class="auth-card" style="max-width: 600px; margin: 0 auto;">
    <h2>Add New Job</h2>
    <?php if ($success): ?>
        <div class="alert alert-success">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>
    <form action="add-job.php" method="POST">
        <div class="form-group">
            <label for="title">Job Title</label>
            <input type="text" id="title" name="title" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="5" required></textarea>
        </div>
        <div class="form-group">
            <label for="category">Category</label>
            <input type="text" id="category" name="category" placeholder="e.g. IT, Design, Marketing">
        </div>
        <div class="form-group">
            <label for="job_type">Job Type</label>
            <select name="job_type" id="job_type">
                <option value="Full-time">Full-time</option>
                <option value="Part-time">Part-time</option>
                <option value="Contract">Contract</option>
                <option value="Remote">Remote</option>
            </select>
        </div>
        <div class="form-group">
            <label for="salary">Salary Range</label>
            <input type="text" id="salary" name="salary" placeholder="e.g. $50k - $70k">
        </div>
        <div class="form-group">
            <label for="location">Location</label>
            <input type="text" id="location" name="location" placeholder="e.g. New York, NY">
        </div>
        <button type="submit" class="btn btn-primary">Post Job</button>
    </form>
</div>

</div> <!-- End main-content -->
</div> <!-- End admin-container -->
</body>

</html>