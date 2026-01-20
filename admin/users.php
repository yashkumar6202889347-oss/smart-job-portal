<?php
require_once '../config/db.php';
include 'header.php';

$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();
?>

<h2>Registered Users</h2>

<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Joined On</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td>
                    <?php echo $user['name']; ?>
                </td>
                <td>
                    <?php echo $user['email']; ?>
                </td>
                <td><span class="badge" style="background: #e2e8f0; color: #475569;">
                        <?php echo ucfirst($user['role']); ?>
                    </span></td>
                <td>
                    <?php echo date('M d, Y', strtotime($user['created_at'])); ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</div> <!-- End main-content -->
</div> <!-- End admin-container -->
</body>

</html>