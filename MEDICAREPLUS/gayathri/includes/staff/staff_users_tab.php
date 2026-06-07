<div id="users_tab">
    <h1>Patient & Staff User Management</h1>
    <p>Manage patient and staff login accounts (excluding Doctors and Admins).</p>

    <?php 
    // Data is already fetched in staff_dashboard.php as $data['users']
    $users = $data['users'] ?? [];
    ?>

    <?php if (!empty($users)): ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Reg. Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo htmlspecialchars($user['user_id']); ?></td>
                <td><?php echo htmlspecialchars($user['username']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td>
                    <span class="role-badge role-<?php echo htmlspecialchars($user['role']); ?>">
                        <?php echo htmlspecialchars($user['role']); ?>
                    </span>
                </td>
                <td><?php echo htmlspecialchars($user['registration_date']); ?></td>
                <td class="action-form">
                    <a href="../admin/manage_users.php?edit_id=<?php echo htmlspecialchars($user['user_id']); ?>" style="text-decoration: none; color: var(--staff-primary);">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No manageable users found (excluding Doctors and Admins).</p>
    <?php endif; ?>
</div>