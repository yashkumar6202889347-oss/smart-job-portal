<?php
require_once '../config/db.php';
include 'header.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM jobs WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: manage-jobs.php");
    exit();
}

$stmt = $pdo->query("SELECT * FROM jobs ORDER BY created_at DESC");
$jobs = $stmt->fetchAll();
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2>Manage Job Listings</h2>
    <a href="add-job.php" class="btn btn-primary" style="width: auto;">Add New Job</a>
</div>

<table>
    <thead>
        <tr>
            <th>Title</th>
            <th>Category</th>
            <th>Type</th>
            <th>Location</th>
            <th>Posted On</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($jobs as $job): ?>
            <tr>
                <td>
                    <?php echo $job['title']; ?>
                </td>
                <td>
                    <?php echo $job['category']; ?>
                </td>
                <td>
                    <?php echo $job['job_type']; ?>
                </td>
                <td>
                    <?php echo $job['location']; ?>
                </td>
                <td>
                    <?php echo date('M d, Y', strtotime($job['created_at'])); ?>
                </td>
                <td>
                    <a href="?delete=<?php echo $job['id']; ?>" style="color: var(--error);"
                        onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($jobs)): ?>
            <tr>
                <td colspan="6" class="text-center">No jobs found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

</div> <!-- End main-content -->
</div> <!-- End admin-container -->
</body>

</html>