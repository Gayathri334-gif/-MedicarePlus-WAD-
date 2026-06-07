<div id="reports_tab">
    <h1>Create Patient Report</h1>
    <p>Document patient details and assign the report to the treating doctor.</p>

    <div class="report-form" style="background-color: var(--main-bg-color); padding: 20px; border-radius: 8px;">
        <form method="POST" action="staff_dashboard.php?tab=reports" enctype="multipart/form-data">
            
            <label for="patient_id">Patient:</label>
            <select name="patient_id" required>
                <option value="">-- Select Patient --</option>
                <?php
                    // $users_list contains both patients and doctors from staff_dashboard.php
                    foreach ($users_list as $user) {
                        if ($user['role'] == 'patient') {
                            echo "<option value='" . htmlspecialchars($user['user_id']) . "'>" . htmlspecialchars($user['username']) . "</option>";
                        }
                    }
                ?>
            </select>

            <label for="doctor_id">Doctor (Report Receiver):</label>
            <select name="doctor_id" required>
                <option value="">-- Select Doctor --</option>
                <?php
                    foreach ($users_list as $user) {
                        if ($user['role'] == 'doctor') {
                            echo "<option value='" . htmlspecialchars($user['user_id']) . "'>" . htmlspecialchars($user['username']) . "</option>";
                        }
                    }
                ?>
            </select>
            
            <label for="report_title">Report Title:</label>
            <input type="text" name="report_title" required placeholder="e.g., Initial Consultation Summary">

            <label for="report_content">Report Content:</label>
            <textarea name="report_content" rows="6" required placeholder="Detailed notes about the patient's condition, diagnosis, and treatment plan."></textarea>
            
            <label for="report_file">Upload Supporting Document (Optional):</label>
            <input type="file" name="report_file" accept=".pdf, .doc, .docx, image/*">

            <input type="hidden" name="created_by" value="<?php echo $_SESSION['user_id']; ?>">
            <button type="submit" name="submit_report">Submit Report</button>
        </form>
    </div>

    <h2 style="margin-top: 40px; color: var(--text-color);">Recent Reports (For Staff Reference)</h2>
    
    <?php if (isset($data['reports']) && !empty($data['reports'])): ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Patient</th>
                <th>Assigned Doctor</th>
                <th>Created By</th>
                <th>Date</th>
                <th>Attachment</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data['reports'] as $report): ?>
            <tr>
                <td><?php echo htmlspecialchars($report['report_id']); ?></td>
                <td><?php echo htmlspecialchars($report['title']); ?></td>
                <td><?php echo htmlspecialchars($report['patient_name']); ?></td>
                <td><?php echo htmlspecialchars($report['doctor_name']); ?></td>
                <td><?php echo htmlspecialchars($report['staff_creator']); ?></td>
                <td><?php echo date('Y-m-d H:i', strtotime($report['created_at'])); ?></td>
                <td>
                    <?php if ($report['attachment_path']): ?>
                        <a href="<?php echo htmlspecialchars($report['attachment_path']); ?>" target="_blank" title="View Attachment">
                            <i class="fas fa-file-download"></i> Download
                        </a>
                    <?php else: ?>
                        None
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No patient reports found in the system.</p>
    <?php endif; ?>

</div>