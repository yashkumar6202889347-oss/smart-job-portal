<?php
require_once '../config/db.php';
include 'header.php';

// Fetch stats
$jobCount = $pdo->query("SELECT COUNT(*) FROM jobs")->fetchColumn();
$userCount = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$appCount = $pdo->query("SELECT COUNT(*) FROM applications")->fetchColumn();

// Fetch recent applications
$stmt = $pdo->query("SELECT a.*, j.title, u.name as user_name FROM applications a 
                     JOIN jobs j ON a.job_id = j.id 
                     JOIN users u ON a.user_id = u.id 
                     ORDER BY a.applied_at DESC LIMIT 5");
$recentApps = $stmt->fetchAll();
?>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Total Jobs</h3>
        <p>
            <?php echo $jobCount; ?>
        </p>
    </div>
    <div class="stat-card">
        <h3>Job Seekers</h3>
        <p>
            <?php echo $userCount; ?>
        </p>
    </div>
    <div class="stat-card">
        <h3>Applications</h3>
        <p>
            <?php echo $appCount; ?>
        </p>
    </div>
</div>

<h2>Recent Applications</h2>
<table>
    <thead>
        <tr>
            <th>Applicant</th>
            <th>Job Title</th>
            <th>Status</th>
            <th>Applied At</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($recentApps as $app): ?>
            <tr>
                <td>
                    <?php echo $app['user_name']; ?>
                </td>
                <td>
                    <?php echo $app['title']; ?>
                </td>
                <td><span class="badge badge-<?php echo strtolower($app['status']); ?>">
                        <?php echo $app['status']; ?>
                    </span></td>
                <td>
                    <?php echo date('M d, Y', strtotime($app['applied_at'])); ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($recentApps)): ?>
            <tr>
                <td colspan="4" class="text-center">No applications found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

</div> <!-- End main-content -->
</div> <!-- End admin-container -->
</body>

</html>