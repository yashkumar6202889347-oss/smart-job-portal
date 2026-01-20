<?php
require_once '../config/db.php';
include 'header.php';

$stmt = $pdo->prepare("SELECT a.*, j.title, j.location, j.job_type FROM applications a 
                       JOIN jobs j ON a.job_id = j.id 
                       WHERE a.user_id = ? 
                       ORDER BY a.applied_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$applications = $stmt->fetchAll();
?>

<h2 style="margin-top: 2rem;">My Applications</h2>

<div class="job-grid" style="margin-top: 2rem;">
    <?php foreach ($applications as $app): ?>
        <div class="job-card">
            <div>
                <h3>
                    <?php echo $app['title']; ?>
                </h3>
                <div class="job-info">
                    <span>📍
                        <?php echo $app['location']; ?>
                    </span>
                    <span>💼
                        <?php echo $app['job_type']; ?>
                    </span>
                </div>
                <p>Applied on:
                    <?php echo date('M d, Y', strtotime($app['applied_at'])); ?>
                </p>
            </div>
            <div class="text-center">
                <span class="badge badge-<?php echo strtolower($app['status']); ?>"
                    style="font-size: 1rem; padding: 0.5rem 1rem;">
                    <?php echo $app['status']; ?>
                </span>
            </div>
        </div>
    <?php endforeach; ?>
    <?php if (empty($applications)): ?>
        <p class="text-center" style="grid-column: 1/-1; margin-top: 2rem;">You haven't applied for any jobs yet.</p>
    <?php endif; ?>
</div>

</div> <!-- End container -->
</body>

</html>