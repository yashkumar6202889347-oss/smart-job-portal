<?php
require_once '../config/db.php';
include 'header.php';

$search = $_GET['search'] ?? '';
$where = $search ? "WHERE title LIKE ? OR category LIKE ?" : "";
$params = $search ? ["%$search%", "%$search%"] : [];

$stmt = $pdo->prepare("SELECT * FROM jobs $where ORDER BY created_at DESC");
$stmt->execute($params);
$jobs = $stmt->fetchAll();

// Handle Application
$applied_jobs = [];
$stmt = $pdo->prepare("SELECT job_id FROM applications WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$applied_jobs = $stmt->fetchAll(PDO::FETCH_COLUMN);

if (isset($_POST['apply_job'])) {
    $job_id = $_POST['job_id'];
    if (!in_array($job_id, $applied_jobs)) {
        $stmt = $pdo->prepare("INSERT INTO applications (job_id, user_id) VALUES (?, ?)");
        $stmt->execute([$job_id, $_SESSION['user_id']]);
        header("Location: applications.php");
        exit();
    }
}
?>

<div class="search-bar">
    <form action="jobs.php" method="GET" style="display: flex; width: 100%; gap: 1rem;">
        <input type="text" name="search" placeholder="Search by job title or category..."
            value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>
</div>

<div class="job-grid">
    <?php foreach ($jobs as $job): ?>
        <div class="job-card">
            <div>
                <h3>
                    <?php echo $job['title']; ?>
                </h3>
                <div class="job-info">
                    <span>📍
                        <?php echo $job['location']; ?>
                    </span>
                    <span>💼
                        <?php echo $job['job_type']; ?>
                    </span>
                    <span>💰
                        <?php echo $job['salary']; ?>
                    </span>
                </div>
                <p>
                    <?php echo substr($job['description'], 0, 100); ?>...
                </p>
            </div>
            <?php if (in_array($job['id'], $applied_jobs)): ?>
                <button class="btn" style="background: #e2e8f0; color: #64748b; cursor: not-allowed;" disabled>Applied</button>
            <?php else: ?>
                <form action="jobs.php" method="POST">
                    <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
                    <button type="submit" name="apply_job" class="btn btn-primary">Apply Now</button>
                </form>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
    <?php if (empty($jobs)): ?>
        <p class="text-center" style="grid-column: 1/-1; margin-top: 2rem;">No jobs found. Try searching for something else.
        </p>
    <?php endif; ?>
</div>

</div> <!-- End container -->
</body>

</html>