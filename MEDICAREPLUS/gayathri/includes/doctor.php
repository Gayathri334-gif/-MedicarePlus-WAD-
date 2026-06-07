<?php
// Start the session
session_start();

// Connection path relative to this file
include('dbconnect.php'); 
error_reporting(0);

$isLoggedIn = isset($_SESSION['username']); 

// --- Fetch Doctors ---
$doctors = [];
$dbError = '';

if (isset($conn)) {
    $sql = "SELECT doctor_id, full_name, specialization, profile_image_path FROM doctors ORDER BY specialization, full_name";
    $result = $conn->query($sql);
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $doctors[] = $row;
        }
    } else {
        $dbError = "Error fetching doctors: " . $conn->error;
    }

    if (isset($conn) && $conn->ping()) {
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Our Doctors - Medicare Plus</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        /* --- 1. Variables and Fonts (MATCHING INDEX.PHP EXACTLY) --- */
        :root {
            --primary: #267ea3d2; 
            --secondary: #6c757d; 
            --dark: #143747ff; 
            --light: #d9e1e9ff;
            --white: #c9daf3ff;
            --spacing: 25px;
            --font-open-sans: 'Open Sans', sans-serif;
            --font-roboto: 'Roboto', sans-serif;
        }

        /* --- 2. Base Reset --- */
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: var(--font-open-sans);
            line-height: 1.6;
            color: var(--dark);
            background-color: var(--light);
        }
        h1, h2, h3, h4, h5, h6 { font-family: var(--font-roboto); font-weight: 700; }
        a { text-decoration: none; transition: 0.3s; }
        
        /* --- 3. Layout and Utilities --- */
        .container { max-width: 1200px; margin: 0 auto; padding: 0 var(--spacing); }
        .section-padding { padding: 90px 0; }
        .text-center { text-align: center; }
        .text-primary { color: var(--primary); }
        .bg-white { background-color: #ffffff; }
        .bg-light { background-color: var(--light); }
        .mb-4 { margin-bottom: 1.5rem; }
        .rounded-pill { border: 1px solid var(--primary); padding: 5px 20px; border-radius: 50px; font-size: 0.9em; display: inline-block; margin-bottom: 10px; }
        
        /* --- 4. Header and Navigation (MATCHING INDEX.PHP) --- */
        .topbar { background-color: var(--light); color: var(--dark); padding: 10px 5%; font-size: 0.9em; display: flex; justify-content: space-between; border-bottom: 1px solid #ddd; }
        
        .navbar {
            background-color: #e6f2ff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 5%;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .navbar-brand h1 { color: var(--primary); font-size: 2rem; margin: 0; display: flex; align-items: center; }
        .navbar-brand img { height: 35px; width: auto; margin-right: 10px; }
        
        .nav-links { list-style: none; display: flex; align-items: center; }
        .nav-links a { padding: 20px 15px; text-decoration: none; color: var(--dark); font-weight: 500; transition: color 0.3s; }
        .nav-links a:hover, .nav-links a.active { color: var(--primary); font-weight: 700; }
        
        .btn-appointment { 
            background-color: var(--primary); color: #fff !important; padding: 15px 30px; border: none; cursor: pointer; text-decoration: none; display: inline-block; 
            border-radius: 50px; margin-left: var(--spacing); animation: pulse 2s infinite; 
        }
        .btn-appointment:hover { background-color: #007bbd; }

        /* --- 5. Page Header --- */
        .page-header { 
            background-color: var(--primary); 
            color: #fff; 
            padding: 80px 0; 
            text-align: center; 
            /* Correct path for inside includes folder */
            background-image: linear-gradient(rgba(38, 126, 163, 0.9), rgba(20, 55, 71, 0.8)), url('image/br.png');
            background-size: cover;
            background-position: center;
        }
        .page-header h1 { font-size: 3rem; margin-bottom: 10px; }
        .page-header p { font-size: 1.2rem; color: #e6f2ff; }

        /* --- 6. MODERN CARD DESIGN (Your Request) --- */
        .doctor-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); 
            gap: 30px; 
            margin-top: 40px; 
        }

        .doctor-card {
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
            position: relative;
            /* Professional Blue Top Border */
            border-top: 4px solid var(--primary); 
        }

        .doctor-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .img-container {
            width: 100%;
            height: 260px;
            overflow: hidden;
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .doctor-card:hover .img-container img {
            transform: scale(1.08); /* Soft Zoom Effect */
        }

        .info-container {
            padding: 25px 20px;
            text-align: center;
        }

        .info-container h4 {
            color: var(--dark);
            margin-bottom: 5px;
            font-size: 1.3rem;
        }

        .info-container .specialty {
            color: var(--primary);
            font-size: 0.9rem;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
            display: block;
        }

        .book-btn {
            display: inline-block;
            width: 100%;
            padding: 10px 0;
            border: 1px solid var(--primary);
            color: var(--primary);
            border-radius: 5px;
            font-weight: 600;
            transition: 0.3s;
        }

        .book-btn:hover {
            background-color: var(--primary);
            color: #fff;
        }

        /* --- 7. Footer (MATCHING INDEX.PHP) --- */
        .footer { background-color: var(--dark); color: var(--light); padding: 60px 0 20px; border-top: 5px solid var(--primary); }
        .footer-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px; border-bottom: 1px solid #333; padding-bottom: 30px; margin-bottom: 20px;}
        .footer h5 { color: #fff; margin-bottom: var(--spacing); font-size: 1.2rem; }
        .footer a { color: #adb5bd; display: block; margin-bottom: 8px; font-size: 0.95rem; }
        .footer a:hover { color: var(--primary); padding-left: 5px; }
        
        .newsletter-form input { padding: 10px; width: 100%; margin-bottom: 10px; border-radius: 5px; border: none; }
        .newsletter-form button { padding: 10px; width: 100%; background: var(--primary); color: #fff; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }

        @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(0, 156, 255, 0.7); } 70% { box-shadow: 0 0 0 10px rgba(0, 156, 255, 0); } 100% { box-shadow: 0 0 0 0 rgba(0, 156, 255, 0); } }
        @keyframes fadeInSlideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .animated-section { opacity: 0; animation: fadeInSlideUp 1s ease-out forwards; }
    </style>
</head>

<body>
    
    <header class="topbar">
        <div class="topbar-info">
            <span class="text-primary">&#9993;</span> info@medicareplus.lk
            <span class="text-primary" style="margin-left: 15px;">&#9742;</span> +94 81 220 3366
        </div>
        <div class="topbar-info">
            <span class="text-primary">&#9200;</span> Mon - Fri: 09.00 AM - 09.00 PM
        </div>
    </header>

    <nav class="navbar">
        <a href="../index.php" class="navbar-brand">
            <h1>
                <img src="image/logo.jpg" alt="Medicare Plus Logo">
                Medicare Plus
            </h1>
        </a>
        <ul class="nav-links">
            <li><a href="../index.php">Home</a></li>
            <li><a href="../about.php">About</a></li>
            <li><a href="../service.php">Service</a></li>
            <li><a href="doctor.php" class="active">Our Doctors</a></li>
            
            <?php if ($isLoggedIn): ?>
                <li><a href="#" style="color: var(--primary); font-weight: bold;">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</a></li>
                <li><a href="logout.php" style="color: #dc3545;">Logout</a></li>
                <li><a href="appointment.php" class="btn-appointment">Book Appointment</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
                <li><a href="appointment.php" class="btn-appointment">Appointment</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <section class="page-header animated-section">
        <div class="container">
            <h1>Meet Our Specialists</h1>
            <p>Expert medical care from Sri Lanka's top professionals</p>
        </div>
    </section>

    <section class="section-padding bg-light animated-section" style="animation-delay: 0.2s;">
        <div class="container">
            <div class="text-center">
                <span class="rounded-pill text-primary" style="background: transparent; border: 1px solid var(--primary); margin-bottom: 15px;">Our Team</span>
                <h2 class="mb-4">Qualified & Dedicated Doctors</h2>
            </div>

            <?php if (!empty($dbError)): ?>
                <div style="background: #ffebee; color: #c62828; padding: 15px; border-radius: 5px; text-align: center;">
                    <?php echo htmlspecialchars($dbError); ?>
                </div>
            <?php elseif (empty($doctors)): ?>
                <div style="text-align: center; padding: 40px; color: #666;">
                    No doctors found in the database.
                </div>
            <?php else: ?>
                
                <div class="doctor-grid">
                    <?php foreach ($doctors as $doctor): ?>
                        <div class="doctor-card">
                            <div class="img-container">
                                <?php 
                                    // Fix Image Path
                                    $dbPath = htmlspecialchars($doctor['profile_image_path']);
                                    $imagePath = !empty($dbPath) ? '../' . $dbPath : 'image/su.png'; 
                                ?>
                                <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($doctor['full_name']); ?>">
                            </div>
                            <div class="info-container">
                                <h4><?php echo htmlspecialchars($doctor['full_name']); ?></h4>
                                <span class="specialty"><?php echo htmlspecialchars($doctor['specialization']); ?></span>
                                
                                <a href="appointment.php" class="book-btn">Book Appointment</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            <?php endif; ?>
        </div>
    </section>

    <footer class="footer">
        <div class="container animated-section">
            <div class="footer-grid">
                <div>
                    <h5>Contact Info</h5>
                    <p>665/A, Peradeniya Road,<br>Kandy, Sri Lanka</p>
                    <p style="margin-top: 10px; font-weight: bold; color: var(--primary);">+94 81 220 3366</p>
                    <p>info@medicareplus.lk</p>
                </div>
                
                <div>
                    <h5>Medical Services</h5>
                    <a href="../service.php">Cardiology</a>
                    <a href="../service.php">Neurology</a>
                    <a href="../service.php">Orthopedics</a>
                    <a href="../service.php">Laboratory</a>
                    <a href="../service.php">Dental Surgery</a>
                </div>
                
                <div>
                    <h5>Quick Links</h5>
                    <a href="../index.php">Home</a>
                    <a href="../about.php">About Us</a>
                    <a href="../service.php">Our Services</a>
                    <a href="doctor.php">Find a Doctor</a>
                    <a href="login.php">Patient Login</a>
                </div>
                
                <div>
                    <h5>Newsletter</h5>
                    <p style="font-size: 0.9em;">Subscribe for health tips and updates.</p>
                    <form class="newsletter-form">
                        <input type="email" placeholder="Your email">
                        <button type="submit">Subscribe</button>
                    </form>
                </div>
            </div>
            <div class="text-center" style="font-size: 0.85rem; padding-top: 15px; border-top: 1px solid #444; margin-top: 20px;">
                &copy; 2025 Medicare Plus Hospitals. All Rights Reserved.
            </div>
        </div>
    </footer>

</body>
</html>