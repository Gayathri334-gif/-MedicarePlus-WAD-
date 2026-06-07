<div id="appointments_tab">
    <h1>Appointment Status Management</h1>
    <p>Use this table to view all appointments and change their status.</p>
    
    <?php 
    // Data is already fetched in staff_dashboard.php as $data['appointments']
    $appointments = $data['appointments'] ?? [];
    ?>

    <?php if (!empty($appointments)): ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Service</th>
                <th>Date & Time</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($appointments as $app): ?>
            <tr>
                <td><?php echo htmlspecialchars($app['appointment_id']); ?></td>
                <td><?php echo htmlspecialchars($app['patient_name']); ?></td>
                <td><?php echo htmlspecialchars($app['doctor_name']); ?></td>
                <td><?php echo htmlspecialchars($app['service_type']); ?></td>
                <td><?php echo htmlspecialchars($app['appointment_date']) . " @ " . htmlspecialchars($app['appointment_time']); ?></td>
                <td>
                    <span class="status-badge status-<?php echo strtolower($app['status']); ?>">
                        <?php echo htmlspecialchars($app['status']); ?>
                    </span>
                </td>
                <td style="display: flex; align-items: center; gap: 5px;">
                    <form method="POST" class="action-form">
                        <input type="hidden" name="appointment_id" value="<?php echo htmlspecialchars($app['appointment_id']); ?>">
                        <select name="new_status" required>
                            <option value="pending" <?php echo ($app['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="confirmed" <?php echo ($app['status'] == 'confirmed') ? 'selected' : ''; ?>>Confirm</option>
                            <option value="cancelled" <?php echo ($app['status'] == 'cancelled') ? 'selected' : ''; ?>>Cancel</option>
                            <option value="complete" <?php echo ($app['status'] == 'complete') ? 'selected' : ''; ?>>Complete</option>
                        </select>
                        <button type="submit" name="update_status">Update</button>
                    </form>
                    
                    <a href="../update_appointment.php?update_id=<?php echo htmlspecialchars($app['appointment_id']); ?>" style="text-decoration: none; color: var(--staff-primary); font-size: 0.9em;">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No appointments found in the system.</p>
    <?php endif; ?>
</div>