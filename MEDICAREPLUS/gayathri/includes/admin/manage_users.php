<?php
session_start();
include('../dbconnect.php'); // Assuming dbconnect.php is one directory up
error_reporting(0);

// --- 🔒 Access Control: Check if user is logged in AND is an admin ---
$isLoggedIn = isset($_SESSION['username']);
$isAdmin = (isset($_SESSION['role']) && $_SESSION['role'] == 'admin');

if (!$isLoggedIn || !$isAdmin) {
    header('Location: ../login.php');
    exit;
}

$message = '';
$edit_user = null;

// --- 1. Handle User Deletion ---
if (isset($_GET['delete_id']) && isset($conn)) {
    $delete_id = $_GET['delete_id'];
    
    // Use prepared statement to delete the user
    $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ? AND role != 'admin' AND role != 'doctor'");
    $stmt->bind_param("i", $delete_id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            $message = "<p class='success'>User ID {$delete_id} deleted successfully!</p>";
        } else {
            $message = "<p class='error'>User not found or cannot delete Admin/Doctor role.</p>";
        }
    } else {
        $message = "<p class='error'>Error deleting user: " . $stmt->error . "</p>";
    }
    $stmt->close();
}

// --- 2. Handle Add/Edit Form Submission ---
if (isset($_POST['submit_user']) && isset($conn)) {
    $is_edit = isset($_POST['user_id']) && !empty($_POST['user_id']);
    $user_id = $is_edit ? $_POST['user_id'] : null;
    $username = $_POST['username'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $password = $_POST['password'] ?? '';

    if ($is_edit) {
        // --- EDIT LOGIC ---
        // Start building the update query for non-password fields
        $sql = "UPDATE users SET username=?, email=?, role=? WHERE user_id=?";
        $types = "sssi";
        $params = [$username, $email, $role, $user_id];

        // If password is provided, include it in the update
        if (!empty($password)) {
            $hashed_pwd = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET username=?, email=?, role=?, pwd=? WHERE user_id=?";
            $types = "sssi"; // ssssi -> string, string, string, string, integer
            $params = [$username, $email, $role, $hashed_pwd, $user_id];
        }

        // Execute the update
        $stmt = $conn->prepare($sql);
        // Correctly bind parameters dynamically based on whether password is included
        if (!empty($password)) {
            $stmt->bind_param("ssssi", $username, $email, $role, $hashed_pwd, $user_id);
        } else {
            $stmt->bind_param("sssi", $username, $email, $role, $user_id);
        }

        if ($stmt->execute()) {
            $message = "<p class='success'>User **{$username}** updated successfully!</p>";
        } else {
            $message = "<p class='error'>Error updating user: " . $stmt->error . "</p>";
        }
        $stmt->close();

    } else {
        // --- ADD LOGIC ---
        if (empty($password)) {
            $message = "<p class='error'>Password is required for a new user.</p>";
        } else {
            $hashed_pwd = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert new user
            $stmt = $conn->prepare("INSERT INTO users (username, pwd, email, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $username, $hashed_pwd, $email, $role);
            
            if ($stmt->execute()) {
                $message = "<p class='success'>New User **{$username}** added successfully!</p>";
            } else {
                $message = "<p class='error'>Error adding user: " . $stmt->error . "</p>";
            }
            $stmt->close();
        }
    }
}

// --- 3. Handle Edit Request (Pre-fill Form) ---
if (isset($_GET['edit_id']) && isset($conn)) {
    $edit_id = $_GET['edit_id'];
    
    $stmt = $conn->prepare("SELECT user_id, username, email, role FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_user = $result->fetch_assoc();
    $stmt->close();
}


// --- 4. Fetch All Manageable Users (Patients and Staff) for Display ---
$users = [];
if (isset($conn)) {
    // Exclude Admin and Doctor roles from the main list for safety/simplicity
    $sql = "SELECT user_id, username, email, role, registration_date FROM users WHERE role IN ('patient', 'staff') ORDER BY role, username";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
    }
}

// Close connection
if (isset($conn) && $conn->ping()) {
    // Note: Connection will be closed in the final PHP block
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Patients & Staff</title>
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
        .form-container input[type="password"],
        .form-container select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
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

        /* Table Styling */
        .user-table {
            width: 100%;
            border-collapse: collapse;
            background-color: var(--main-bg-color);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        .user-table th, .user-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
            font-size: 0.9em;
        }
        .user-table th { background-color: #f0f0f0; font-weight: bold; color: #555; }
        .action-links a { color: var(--primary-color); margin-right: 10px; text-decoration: none; }
        .action-links .delete { color: var(--cancel-color); }

        /* Role Badge Styling */
        .role-badge {
            padding: 3px 8px;
            border-radius: 4px;
            text-transform: capitalize;
            font-weight: bold;
            font-size: 0.8em;
        }
        .role-patient { background-color: #e6f7ff; color: #007bff; border: 1px solid #91d5ff; }
        .role-staff { background-color: #fff7e6; color: #faad14; border: 1px solid #ffe58f; }
    </style>
</head>
<body>

<div class="main-container">

    <div class="sidebar">
        <div class="sidebar-logo">🏥 Clinic Admin</div>
        <a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="manage_appointments.php"><i class="fas fa-calendar-check"></i> Manage Appointments</a>
        <a href="manage_doctors.php"><i class="fas fa-user-md"></i> Manage Doctors</a>
        <a href="manage_users.php" class="active"><i class="fas fa-users"></i> Manage Patients & Staff</a>
        <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="content-area">
        <h1><?php echo $edit_user ? 'Edit User' : 'Add New User'; ?></h1>

        <?php echo $message; ?>

        <div class="form-container">
            <form method="POST" action="manage_users.php">
                
                <?php if ($edit_user): ?>
                    <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($edit_user['user_id']); ?>">
                <?php endif; ?>

                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required 
                    value="<?php echo htmlspecialchars($edit_user['username'] ?? ''); ?>">

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required 
                    value="<?php echo htmlspecialchars($edit_user['email'] ?? ''); ?>">

                <label for="role">Role:</label>
                <select id="role" name="role" required>
                    <?php 
                        $current_role = $edit_user['role'] ?? 'patient';
                    ?>
                    <option value="patient" <?php echo ($current_role == 'patient') ? 'selected' : ''; ?>>Patient</option>
                    <option value="staff" <?php echo ($current_role == 'staff') ? 'selected' : ''; ?>>Staff</option>
                    </select>

                <label for="password"><?php echo $edit_user ? 'New Password (Leave blank to keep existing)' : 'Password'; ?>:</label>
                <input type="password" id="password" name="password" <?php echo $edit_user ? '' : 'required'; ?>>

                <button type="submit" name="submit_user"><?php echo $edit_user ? 'Save Changes' : 'Add User'; ?></button>
                <?php if ($edit_user): ?>
                    <a href="manage_users.php" class="cancel-edit">Cancel Edit</a>
                <?php endif; ?>
            </form>
        </div>
        
        <h1>Current Patients & Staff</h1>
        <?php if (!empty($users)): ?>
        <table class="user-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Registration Date</th>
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
                    <td class="action-links">
                        <a href="manage_users.php?edit_id=<?php echo htmlspecialchars($user['user_id']); ?>"><i class="fas fa-edit"></i> Edit</a>
                        <a href="manage_users.php?delete_id=<?php echo htmlspecialchars($user['user_id']); ?>" 
                           class="delete" 
                           onclick="return confirm('Are you sure you want to delete user <?php echo htmlspecialchars($user['username']); ?>? This action is irreversible.');">
                           <i class="fas fa-trash-alt"></i> Delete
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p>No patients or staff found in the system (excluding doctors and admins).</p>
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