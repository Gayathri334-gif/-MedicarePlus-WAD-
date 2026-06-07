<?php
session_start();
include('../dbconnect.php'); // Assuming dbconnect.php is one directory up
error_reporting(0);

// Define upload directory and allowed file types
$upload_dir = '../includes/image/doctors/'; // Path from manage_doctors.php to the target folder
$allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
$max_file_size = 5 * 1024 * 1024; // 5 MB

// Ensure the directory exists
if (!is_dir($upload_dir)) {
    if (!mkdir($upload_dir, 0777, true)) {
        die("Fatal Error: Failed to create upload directory {$upload_dir}. Check permissions.");
    }
}

// --- 🔒 Access Control: Check if user is logged in AND is an admin ---
$isLoggedIn = isset($_SESSION['username']);
$isAdmin = (isset($_SESSION['role']) && $_SESSION['role'] == 'admin');

if (!$isLoggedIn || !$isAdmin) {
    header('Location: ../login.php');
    exit;
}

$message = '';
$edit_doctor = null;

// Helper function to handle image file upload
function handle_image_upload($file_data, $upload_dir, $allowed_types, $max_file_size, $full_name, $conn) {
    global $message;
    
    if ($file_data['error'] === UPLOAD_ERR_NO_FILE) {
        return ['success' => true, 'path' => null];
    }
    
    if ($file_data['error'] !== UPLOAD_ERR_OK) {
        $message .= "<p class='error'>File upload failed with error code: {$file_data['error']}</p>";
        return ['success' => false];
    }

    $file_name = basename($file_data["name"]);
    $file_tmp = $file_data["tmp_name"];
    $file_size = $file_data["size"];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    if (!in_array($file_ext, $allowed_types)) {
        $message .= "<p class='error'>Invalid file type. Only JPG, JPEG, PNG, GIF allowed.</p>";
        return ['success' => false];
    }
    
    if ($file_size > $max_file_size) {
        $message .= "<p class='error'>File is too large (max 5MB).</p>";
        return ['success' => false];
    }

    // Create a unique, safe filename
    $safe_name = preg_replace('/[^A-Za-z0-9\-\.]/', '_', $full_name) . '_' . time() . '.' . $file_ext;
    $target_file = $upload_dir . $safe_name;
    
    if (move_uploaded_file($file_tmp, $target_file)) {
        // Return the path relative to the project root for database storage
        $db_path = str_replace('../', '', $target_file);
        return ['success' => true, 'path' => $db_path];
    } else {
        $message .= "<p class='error'>Error moving uploaded file.</p>";
        return ['success' => false];
    }
}


// --- 1. Handle Doctor Deletion ---
if (isset($_GET['delete_id']) && isset($conn)) {
    $delete_id = $_GET['delete_id'];
    
    // Start a transaction for safe deletion
    $conn->begin_transaction();
    $success = true;

    try {
        // Fetch image path before deletion to remove file from server
        $stmt_fetch = $conn->prepare("SELECT profile_image_path FROM doctors WHERE doctor_id = ?");
        $stmt_fetch->bind_param("i", $delete_id);
        $stmt_fetch->execute();
        $result_fetch = $stmt_fetch->get_result();
        $image_row = $result_fetch->fetch_assoc();
        $stmt_fetch->close();
        
        $old_image_path = $image_row['profile_image_path'] ?? null;

        // Delete from doctors table
        $stmt_d = $conn->prepare("DELETE FROM doctors WHERE doctor_id = ?");
        $stmt_d->bind_param("i", $delete_id);
        $stmt_d->execute();
        $stmt_d->close();

        // Delete from users table
        $stmt_u = $conn->prepare("DELETE FROM users WHERE user_id = ? AND role = 'doctor'");
        $stmt_u->bind_param("i", $delete_id);
        $stmt_u->execute();
        $stmt_u->close();
        
        $conn->commit();
        $message = "<p class='success'>Doctor ID {$delete_id} deleted successfully!</p>";

        // Delete the image file from the server
        if (!empty($old_image_path) && file_exists('../' . $old_image_path)) {
            unlink('../' . $old_image_path);
        }

    } catch (Exception $e) {
        $conn->rollback();
        $message = "<p class='error'>Error deleting doctor: " . $e->getMessage() . "</p>";
    }
}

// --- 2. Handle Add/Edit Form Submission ---
if (isset($_POST['submit_doctor']) && isset($conn)) {
    $is_edit = isset($_POST['doctor_id']) && !empty($_POST['doctor_id']);
    $user_id = $is_edit ? $_POST['doctor_id'] : null;
    $full_name = $_POST['full_name'];
    $specialization = $_POST['specialization'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $bio = $_POST['bio'];
    $username = preg_replace('/[^A-Za-z0-9]/', '', strtolower(explode(' ', $full_name)[0] . explode(' ', $full_name)[1] ?? $full_name)); 
    $password = $_POST['password'] ?? '';
    
    $image_path = null; // Path to be saved in DB
    $old_image_path = $_POST['existing_image_path'] ?? null;
    
    $conn->begin_transaction();
    $success = true;

    // Handle Image Upload first
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $upload_result = handle_image_upload($_FILES['profile_image'], $upload_dir, $allowed_types, $max_file_size, $full_name, $conn);
        if (!$upload_result['success']) {
            $conn->rollback();
            goto end_submission; // Jumps to the end if upload fails
        }
        $image_path = $upload_result['path'];
    }

    if ($is_edit) {
        // --- EDIT LOGIC ---
        try {
            // Update users table
            $stmt_u = $conn->prepare("UPDATE users SET username=?, email=? WHERE user_id=? AND role='doctor'");
            $stmt_u->bind_param("ssi", $username, $email, $user_id);
            $stmt_u->execute();
            $stmt_u->close();

            // Update doctors table
            if ($image_path) {
                // If a new image was uploaded, update path and delete old file
                $stmt_d = $conn->prepare("UPDATE doctors SET full_name=?, specialization=?, email=?, phone_number=?, bio=?, profile_image_path=? WHERE doctor_id=?");
                $stmt_d->bind_param("ssssssi", $full_name, $specialization, $email, $phone_number, $bio, $image_path, $user_id);
                // Delete old image if it exists and a new one was uploaded
                if (!empty($old_image_path) && file_exists('../' . $old_image_path)) {
                    unlink('../' . $old_image_path);
                }
            } else {
                // No new image uploaded, keep existing path (which is already set via old_image_path if needed, but not changed here)
                $stmt_d = $conn->prepare("UPDATE doctors SET full_name=?, specialization=?, email=?, phone_number=?, bio=? WHERE doctor_id=?");
                $stmt_d->bind_param("sssssi", $full_name, $specialization, $email, $phone_number, $bio, $user_id);
            }
            $stmt_d->execute();
            $stmt_d->close();

            // Optionally update password if provided
            if (!empty($password)) {
                $hashed_pwd = password_hash($password, PASSWORD_DEFAULT);
                $stmt_p = $conn->prepare("UPDATE users SET pwd=? WHERE user_id=?");
                $stmt_p->bind_param("si", $hashed_pwd, $user_id);
                $stmt_p->execute();
                $stmt_p->close();
            }

            $conn->commit();
            $message = "<p class='success'>Doctor **{$full_name}** updated successfully!</p>";

        } catch (Exception $e) {
            $conn->rollback();
            $message = "<p class='error'>Error updating doctor: " . $e->getMessage() . "</p>";
        }

    } else {
        // --- ADD LOGIC ---
        if (empty($password)) {
            $message = "<p class='error'>Password is required for a new doctor.</p>";
        } else {
            try {
                $hashed_pwd = password_hash($password, PASSWORD_DEFAULT);

                // 1. Insert into users table
                $stmt_u = $conn->prepare("INSERT INTO users (username, pwd, email, role) VALUES (?, ?, ?, 'doctor')");
                $stmt_u->bind_param("sss", $username, $hashed_pwd, $email);
                $stmt_u->execute();
                $new_user_id = $conn->insert_id;
                $stmt_u->close();

                // 2. Insert into doctors table (using new_user_id for doctor_id)
                $stmt_d = $conn->prepare("INSERT INTO doctors (doctor_id, full_name, specialization, email, phone_number, bio, profile_image_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt_d->bind_param("issssss", $new_user_id, $full_name, $specialization, $email, $phone_number, $bio, $image_path);
                $stmt_d->execute();
                $stmt_d->close();

                $conn->commit();
                $message = "<p class='success'>New Doctor **{$full_name}** added successfully!</p>";

            } catch (Exception $e) {
                $conn->rollback();
                // If user insertion succeeded but doctor failed, we must delete the user to clean up.
                $conn->query("DELETE FROM users WHERE user_id = {$new_user_id}");
                $message = "<p class='error'>Error adding doctor: " . $e->getMessage() . "</p>";
            }
        }
    }
}
end_submission: // Jump point for failed image upload

// --- 3. Handle Edit Request (Pre-fill Form) ---
if (isset($_GET['edit_id']) && isset($conn)) {
    $edit_id = $_GET['edit_id'];
    
    $stmt = $conn->prepare("
        SELECT 
            u.user_id, 
            u.username, 
            d.full_name, 
            d.specialization, 
            d.email, 
            d.phone_number, 
            d.bio,
            d.profile_image_path
        FROM users u
        JOIN doctors d ON u.user_id = d.doctor_id
        WHERE u.user_id = ? AND u.role = 'doctor'
    ");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_doctor = $result->fetch_assoc();
    $stmt->close();
}


// --- 4. Fetch All Doctors for Display ---
$doctors = [];
if (isset($conn)) {
    $sql = "
        SELECT 
            u.user_id, 
            u.username, 
            d.full_name, 
            d.specialization, 
            d.phone_number,
            d.email
        FROM users u
        JOIN doctors d ON u.user_id = d.doctor_id
        WHERE u.role = 'doctor'
        ORDER BY d.specialization, d.full_name
    ";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $doctors[] = $row;
        }
    }
}

// Close connection (done at the bottom)
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Doctors</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Base styles inherited from admin_dashboard.php */
        :root {
            --bg-color: #f4f6f9;
            --main-bg-color: #ffffff;
            --text-color: #333;
            --header-bg: #007bff;
            --header-text: white;
            --sidebar-bg: #2c3e50;
            --sidebar-link: #ecf0f1;
            --sidebar-link-hover: #3498db;
            --primary-color: #009CFF;
            --success-color: #28a745;
            --cancel-color: #dc3545;
        }

        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--bg-color);
            color: var(--text-color);
            display: flex;
        }
        .main-container { display: flex; width: 100%; }
        /* Sidebar Styling (Simplified for inclusion here) */
        .sidebar { width: 250px; background-color: var(--sidebar-bg); padding-top: 20px; height: 100vh; }
        .sidebar-logo { color: var(--header-text); text-align: center; padding: 10px 0 30px 0; font-size: 1.5em; font-weight: bold; }
        .sidebar a { display: block; color: var(--sidebar-link); padding: 15px 20px; text-decoration: none; transition: background-color 0.2s; }
        .sidebar a:hover, .sidebar a.active { background-color: var(--sidebar-link-hover); color: var(--main-bg-color); }

        /* Content Styling */
        .content-area { flex-grow: 1; padding: 20px; }
        h1 { color: var(--primary-color); border-bottom: 2px solid #e0e0e0; padding-bottom: 10px; margin-bottom: 20px; }
        
        /* Message Styling */
        .message { padding: 10px; border-radius: 4px; margin-bottom: 15px; font-weight: bold; }
        .success { background-color: #d4edda; color: var(--success-color); border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: var(--cancel-color); border: 1px solid #f5c6cb; }

        /* Form Styling */
        .form-container {
            background-color: var(--main-bg-color);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 1px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        .form-container label { display: block; margin-bottom: 5px; font-weight: bold; color: var(--text-color); }
        .form-container input[type="text"], 
        .form-container input[type="email"],
        .form-container input[type="tel"],
        .form-container input[type="password"],
        .form-container input[type="file"], /* New File Input Style */
        .form-container select,
        .form-container textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .form-container textarea { resize: vertical; }
        .form-container button {
            background-color: var(--primary-color);
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .form-container button:hover { background-color: #007bbd; }
        .cancel-edit { margin-left: 15px; color: #777; text-decoration: none; }
        
        /* Image Preview Style */
        .current-image-preview { margin-bottom: 15px; }
        .current-image-preview img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #ddd;
        }

        /* Table Styling */
        .doctor-table {
            width: 100%;
            border-collapse: collapse;
            background-color: var(--main-bg-color);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        .doctor-table th, .doctor-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
            font-size: 0.9em;
        }
        .doctor-table th { background-color: #f0f0f0; font-weight: bold; color: #555; }
        .action-links a { color: var(--primary-color); margin-right: 10px; text-decoration: none; }
        .action-links .delete { color: var(--cancel-color); }
    </style>
</head>
<body>

<div class="main-container">

    <div class="sidebar">
        <div class="sidebar-logo">🏥 Clinic Admin</div>
        <a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="manage_appointments.php"><i class="fas fa-calendar-check"></i> Manage Appointments</a>
        <a href="manage_doctors.php" class="active"><i class="fas fa-user-md"></i> Manage Doctors</a>
        <a href="manage_users.php"><i class="fas fa-users"></i> Manage Patients</a>
        <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="content-area">
        <h1><?php echo $edit_doctor ? 'Edit Doctor' : 'Add New Doctor'; ?></h1>

        <?php echo $message; ?>

        <div class="form-container">
            <form method="POST" action="manage_doctors.php" enctype="multipart/form-data"> 
                
                <?php if ($edit_doctor): ?>
                    <input type="hidden" name="doctor_id" value="<?php echo htmlspecialchars($edit_doctor['user_id']); ?>">
                    <input type="hidden" name="existing_image_path" value="<?php echo htmlspecialchars($edit_doctor['profile_image_path'] ?? ''); ?>"> 
                <?php endif; ?>

                <label for="full_name">Full Name:</label>
                <input type="text" id="full_name" name="full_name" required 
                    value="<?php echo htmlspecialchars($edit_doctor['full_name'] ?? ''); ?>">

                <label for="specialization">Specialization:</label>
                <select id="specialization" name="specialization" required>
                    <option value="">-- Select Specialization --</option>
                    <?php
                        // Updated to include the specializations used in your recent insertions
                        $departments = ['Cardiology', 'Neurology', 'Orthopedics', 'Dental Surgery', 'Pulmonary', 'General Practice', 'Pediatrics', 'Dermatology', 'Gastroenterology', 'Psychiatry', 'Obstetrics/Gynaecology', 'Endocrinology', 'Oncology', 'Radiology'];
                        $current_spec = $edit_doctor['specialization'] ?? '';
                        foreach ($departments as $dept) {
                            $selected = ($dept == $current_spec) ? 'selected' : '';
                            echo "<option value='{$dept}' {$selected}>{$dept}</option>";
                        }
                    ?>
                </select>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required 
                    value="<?php echo htmlspecialchars($edit_doctor['email'] ?? ''); ?>">
                
                <label for="phone_number">Phone Number:</label>
                <input type="tel" id="phone_number" name="phone_number" 
                    value="<?php echo htmlspecialchars($edit_doctor['phone_number'] ?? ''); ?>">

                <label for="bio">Bio / Description:</label>
                <textarea id="bio" name="bio" rows="3"><?php echo htmlspecialchars($edit_doctor['bio'] ?? ''); ?></textarea>
                
                <label for="profile_image">Profile Image (PNG/JPG/GIF):</label>
                <?php 
                $current_image_path = $edit_doctor['profile_image_path'] ?? null;
                if ($edit_doctor && !empty($current_image_path)): 
                    // Calculate relative path for display: 'includes/image/doctors/...' needs '../' prepended
                    $display_path = '../' . htmlspecialchars($current_image_path);
                ?>
                <div class="current-image-preview">
                    <p>Current Photo:</p>
                    <img src="<?php echo $display_path; ?>" alt="Current Doctor Photo">
                </div>
                <?php endif; ?>
                <input type="file" id="profile_image" name="profile_image" accept=".jpg, .jpeg, .png, .gif">
                
                <label for="password"><?php echo $edit_doctor ? 'New Password (Leave blank to keep existing)' : 'Password'; ?>:</label>
                <input type="password" id="password" name="password" <?php echo $edit_doctor ? '' : 'required'; ?>>

                <button type="submit" name="submit_doctor"><?php echo $edit_doctor ? 'Save Changes' : 'Add Doctor'; ?></button>
                <?php if ($edit_doctor): ?>
                    <a href="manage_doctors.php" class="cancel-edit">Cancel Edit</a>
                <?php endif; ?>
            </form>
        </div>
        
        <h1>Current Doctors</h1>
        <?php if (!empty($doctors)): ?>
        <table class="doctor-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Specialization</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($doctors as $doc): ?>
                <tr>
                    <td><?php echo htmlspecialchars($doc['user_id']); ?></td>
                    <td><?php echo htmlspecialchars($doc['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($doc['username']); ?></td>
                    <td><?php echo htmlspecialchars($doc['specialization']); ?></td>
                    <td><?php echo htmlspecialchars($doc['email']); ?></td>
                    <td><?php echo htmlspecialchars($doc['phone_number']); ?></td>
                    <td class="action-links">
                        <a href="manage_doctors.php?edit_id=<?php echo htmlspecialchars($doc['user_id']); ?>"><i class="fas fa-edit"></i> Edit</a>
                        <a href="manage_doctors.php?delete_id=<?php echo htmlspecialchars($doc['user_id']); ?>" 
                           class="delete" 
                           onclick="return confirm('Are you sure you want to delete Dr. <?php echo htmlspecialchars($doc['full_name']); ?>? This action is irreversible.');">
                           <i class="fas fa-trash-alt"></i> Delete
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p>No doctors currently registered in the system.</p>
        <?php endif; ?>

    </div>
</div>

</body>
</html>

<?php 
// Final closing of the connection
if (isset($conn) && $conn->ping()) {
    $conn->close();
}
?>