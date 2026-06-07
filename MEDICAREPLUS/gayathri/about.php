<?php
// Start the session
session_start();

// Check if the user is logged in
$isLoggedIn = isset($_SESSION['username']); 

// Handle Search functionality
$searchMessage = '';
if (isset($_POST['search'])) { 
    $query = trim($_POST['query']);

    if (strtolower($query) == "mri scan") { 
        header("Location: includes/mri.php"); 
        exit();
    } elseif (strtolower($query) == "emergency care") { 
        header("Location: emergency.php"); 
        exit();
    } else {
        $searchMessage = "<div class='container text-center' style='background: #dc3545; color: white; padding: 10px; border-radius: 5px; margin-top: 20px;'>No specific page found. Try searching 'MRI Scan' or 'Emergency Care'.</div>"; 
    }
}

// Page Specific Content Variables
$pageTitle = "About Us";
$companyName = "Medicare Plus";
$missionStatement = "We strive to provide the highest quality medical care, empowering patients with health solutions that transform lives.";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title><?php echo $pageTitle; ?> | <?php echo $companyName; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <style>
        /* --- 1. GLOBAL STYLES --- */
         :root {
            --primary: #267ea3d2; /* Bright Blue */
            --secondary: #6c757d; 
            --dark: #143747ff; /* Dark Blue/Black */
            --light: #d9e1e9ff;
            --white: #c9daf3ff;
            --spacing: 25px;
            --font-open-sans: 'Open Sans', sans-serif;
            --font-roboto: 'Roboto', sans-serif;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: var(--font-open-sans);
            line-height: 1.6;
            color: var(--dark);
            background-color: var(--light);
        }
        h1, h2, h3, h4, h5, h6 { font-family: var(--font-roboto); font-weight: 700; }
        h1 { font-size: 2.5rem; }
        
        .container { max-width: 1200px; margin: 0 auto; padding: 0 var(--spacing); }
        .section-padding { padding: 90px 0; }
        .text-center { text-align: center; }
        .text-primary { color: var(--primary); }
        .rounded-pill { border: 1px solid var(--primary); padding: 5px 20px; border-radius: 50px; font-size: 0.9em; display: inline-block; margin-bottom: 10px; }
        
        /* Header & Nav */
        .topbar { background-color: var(--light); color: var(--dark); padding: 10px 5%; font-size: 0.9em; display: flex; justify-content: space-between; border-bottom: 1px solid #ddd; }
        
        .navbar {
            background-color: #e6f2ff; /* Matched Home Page Color */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 5%;
            position: sticky;
            top: 0;
            z-index: 100;
            flex-wrap: wrap; 
        }
        .navbar-brand h1 { color: var(--primary); font-size: 1.8rem; margin: 0; display: flex; align-items: center; }
        .navbar-brand img { height: 35px; width: auto; margin-right: 10px; }
        
        .nav-links { list-style: none; display: flex; align-items: center; margin-left: auto; }
        .nav-links a { padding: 15px 10px; text-decoration: none; color: var(--dark); font-weight: 500; transition: color 0.3s; }
        .nav-links a:hover, .nav-links a.active { color: var(--primary); font-weight: 700; }
        
        /* --- SEARCH FORM (Home Page Style) --- */
        .nav-search-form {
            display: flex;
            align-items: center;
            margin-right: 15px; 
        }
        .nav-search-form input {
            padding: 8px 15px;
            border: 1px solid var(--primary);
            border-right: none;
            border-radius: 50px 0 0 50px;
            outline: none;
            width: 200px; 
            font-size: 0.9rem;
        }
        .nav-search-form button {
            padding: 8px 15px;
            background-color: var(--primary);
            color: white;
            border: 1px solid var(--primary);
            border-radius: 0 50px 50px 0;
            cursor: pointer;
            font-size: 0.9rem;
            transition: 0.3s;
        }
        .nav-search-form button:hover { background-color: var(--dark); border-color: var(--dark); }

        /* --- APPOINTMENT BUTTON (Home Page Style) --- */
        .btn-appointment { 
            background-color: var(--primary); 
            color: var(--white); 
            padding: 10px 20px; 
            border-radius: 50px; 
            margin-left: 10px; 
            animation: pulse 2s infinite; 
            white-space: nowrap;
            text-decoration: none;
        }
        .btn-appointment:hover { background-color: #007bbd; }

        /* Hero Section */
        .page-header {
            background-color: var(--primary);
            background-image: url('includes/image/br.png'); 
            background-size: cover;
            background-position: center;
            padding: 80px 0;
            text-align: center;
            color: var(--white);
            margin-bottom: 50px;
        }
        .page-header h1 { font-size: 3rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.5); }

        /* --- 2. CONTENT SPECIFIC STYLES --- */
        
        /* Mission Box */
        .mission-content { display: flex; gap: 50px; align-items: center; }
        .mission-text h2 { margin-bottom: 20px; color: var(--dark); }
        .mission-text p { margin-bottom: 15px; color: var(--secondary); }
        
        /* --- HORIZONTAL SCROLL TEAM SECTION --- */
        .team-scroll-container {
            display: flex;
            overflow-x: auto; /* Enables horizontal scrolling */
            gap: 30px;
            padding: 20px 5px;
            scroll-behavior: smooth;
            /* Custom Scrollbar Styling */
            scrollbar-width: thin;
            scrollbar-color: var(--primary) #e0e0e0;
        }

        /* Webkit Scrollbar (Chrome/Safari/Edge) */
        .team-scroll-container::-webkit-scrollbar {
            height: 10px;
        }
        .team-scroll-container::-webkit-scrollbar-track {
            background: #e0e0e0;
            border-radius: 10px;
        }
        .team-scroll-container::-webkit-scrollbar-thumb {
            background-color: var(--primary);
            border-radius: 10px;
            border: 2px solid #e0e0e0;
        }

        .team-member { 
            background-color: var(--white); 
            border-radius: 8px; 
            overflow: hidden; 
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05); 
            text-align: center; 
            transition: transform 0.3s, box-shadow 0.3s; 
            /* Fixed width is required for horizontal scroll items */
            flex: 0 0 300px; 
            display: flex;
            flex-direction: column;
        }
        
        .team-member:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15); 
        }

        .team-img-wrapper {
            width: 100%;
            height: 250px;
            background-color: #e9ecef;
            overflow: hidden;
        }
        
        .team-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .member-info { padding: 25px; flex-grow: 1; }
        .member-info h3 { margin-bottom: 5px; color: var(--dark); font-size: 1.2rem;}
        .member-info span { color: var(--primary); font-weight: bold; display: block; margin-bottom: 10px; font-size: 0.9rem; }
        .member-info p { color: var(--secondary); font-size: 0.9rem; line-height: 1.4; }

        /* Footer */
        .footer { background-color: var(--dark); color: var(--light); padding: 60px 0 20px; border-top: 5px solid var(--primary); margin-top: 50px; }
        .footer-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px; border-bottom: 1px solid #333; padding-bottom: 30px; margin-bottom: 20px;}
        .footer h5 { color: var(--white); margin-bottom: var(--spacing); font-size: 1.2rem; }
        .footer a { color: #adb5bd; display: block; margin-bottom: 8px; font-size: 0.95rem; }
        .footer a:hover { color: var(--primary); padding-left: 5px; }
        .newsletter-form input { padding: 10px; border: none; width: 100%; margin-bottom: 10px; border-radius: 5px; }
        .newsletter-form button { padding: 10px; width: 100%; background: var(--primary); color: white; border: none; cursor: pointer; font-weight: bold; border-radius: 5px; }

        /* Animations */
        @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(0, 156, 255, 0.7); } 70% { box-shadow: 0 0 0 10px rgba(0, 156, 255, 0); } 100% { box-shadow: 0 0 0 0 rgba(0, 156, 255, 0); } }
        @keyframes fadeInSlideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .animated-section { opacity: 0; animation: fadeInSlideUp 1s ease-out forwards; }

        /* Responsive Tweaks */
        @media (max-width: 768px) {
            .mission-content { flex-direction: column; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }

    </style>
</head>

<body>
    
    <header class="topbar">
        <div class="topbar-info">
            <span class="text-primary">&#9993;</span> info@medicareplus.com
            <span class="text-primary" style="margin-left: 10px;">&#9742;</span> +012 345 6789
        </div>
        <div class="topbar-info">
            <span class="text-primary">&#9200;</span> Mon - Fri: 09.00 AM - 09.00 PM
        </div>
    </header>

    <nav class="navbar">
        <a href="index.php" class="navbar-brand">
            <h1>
                <img src="includes/image/logo.jpg" alt="Medicare Plus Logo">
                Medicare Plus
            </h1>
        </a>
        
        <ul class="nav-links">
            <li>
                <form method="POST" class="nav-search-form">
                    <input type="text" name="query" placeholder="Search services..." required>
                    <button type="submit" name="search">Search</button>
                </form>
            </li>

            <li><a href="index.php">Home</a></li>
            <li><a href="about.php" class="active">About</a></li> 
            <li><a href="service.php">Service</a></li>
            <li><a href="includes/doctor.php">Our Doctors</a></li>
            
            <?php if ($isLoggedIn): ?>
                <li><a href="#" style="color: var(--primary); font-weight: bold;">Hi, <?php echo htmlspecialchars($_SESSION['username']); ?></a></li>
                <li><a href="includes/logout.php" style="color: #dc3545;">Logout</a></li>
                <li><a href="includes/appointment.php" class="btn-appointment">Book Now</a></li>
            <?php else: ?>
                <li><a href="includes/login.php">Login</a></li>
                <li><a href="includes/register.php">Register</a></li>
                <li><a href="includes/appointment.php" class="btn-appointment">Book Now</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <?php echo $searchMessage; ?>

    <div class="page-header">
        <div class="container animated-section" style="animation-delay: 0.2s;">
            <h1>About Us</h1>
            <p>Innovating for the future of Healthcare, today.</p>
        </div>
    </div>

    <section class="section-padding bg-white">
        <div class="container animated-section">
            <div class="mission-content">
                <div style="flex: 1;">
                    <img src="includes/image/ha.png" alt="Medical Team" style="width: 100%; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                </div>
                
                <div class="mission-text" style="flex: 1.5;">
                    <span class="rounded-pill text-primary" style="border-color: var(--primary);">Our Mission</span>
                    <h2><?php echo $missionStatement; ?></h2>
                    <p>
                        Founded in 2015, <?php echo $companyName; ?> started as a small group of passionate medical professionals. 
                        Today, we have grown into a full-service clinic helping patients across the region. 
                    </p>
                    <p>
                        We believe in transparency, hard work, and care that speaks for itself. Our facilities are equipped with state-of-the-art technology to ensure precision in every diagnosis and treatment.
                    </p>
                    <ul>
                        <li><span class="text-primary">&#10003;</span> Patient-Centered Approach</li>
                        <li><span class="text-primary">&#10003;</span> Cutting-Edge Technology</li>
                        <li><span class="text-primary">&#10003;</span> Compassionate Care</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-light">
        <div class="container animated-section">
            <div class="text-center">
                <span class="rounded-pill text-primary" style="border-color: var(--primary);">Our Team</span>
                <h2 class="mb-4">Meet Our Specialists</h2>
                <p class="mb-4" style="font-size: 0.9rem; color: var(--secondary);">Swipe or scroll right to view more specialists &rarr;</p>
            </div>

            <div class="team-scroll-container">
                
                <?php
                // 1. Include Database Connection
                if (file_exists('includes/dbconnect.php')) {
                    include 'includes/dbconnect.php';
                } else {
                    $conn = false;
                }

                if ($conn) {
                    // 2. Query the doctors table
                    $sql = "SELECT full_name, specialization, bio, profile_image_path FROM doctors ORDER BY doctor_id ASC";
                    $result = mysqli_query($conn, $sql);

                    if (mysqli_num_rows($result) > 0) {
                        // 3. Loop through data
                        while ($row = mysqli_fetch_assoc($result)) {
                            $name = htmlspecialchars($row['full_name']);
                            $specialization = htmlspecialchars($row['specialization']);
                            $bio = htmlspecialchars($row['bio']);
                            
                            $imgParams = $row['profile_image_path'];
                            if (!empty($imgParams) && file_exists($imgParams)) {
                                $imageDisplay = '<img src="' . $imgParams . '" alt="' . $name . '">';
                            } else {
                                $imageDisplay = '<div style="height:100%; display:flex; align-items:center; justify-content:center; color:#aaa; background:#eee;">No Photo</div>';
                            }
                            ?>

                            <div class="team-member">
                                <div class="team-img-wrapper">
                                    <?php echo $imageDisplay; ?>
                                </div>
                                <div class="member-info">
                                    <h3><?php echo $name; ?></h3>
                                    <span><?php echo $specialization; ?></span>
                                    <p><?php 
                                        echo (strlen($bio) > 80) ? substr($bio, 0, 80) . '...' : $bio; 
                                    ?></p>
                                </div>
                            </div>

                            <?php
                        }
                    } else {
                        echo "<p class='text-center'>No doctors found in the database.</p>";
                    }
                }
                ?>

            </div>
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
                    <h5>Services</h5>
                    <a href="service.php">Cardiology</a>
                    <a href="service.php">Pulmonary</a>
                    <a href="service.php">Neurology</a>
                    <a href="service.php">Orthopedics</a>
                    <a href="service.php">Laboratory</a>
                </div>
                <div>
                    <h5>Quick Links</h5>
                    <a href="index.php">Home</a>
                    <a href="about.php">About Us</a>
                    <a href="service.php">Our Services</a>
                    <a href="includes/doctor.php">Find a Doctor</a>
                    <a href="includes/login.php">Patient Login</a>
                </div>
                <div>
                    <h5>Newsletter</h5>
                    <p style="font-size: 0.9em;">Stay updated with our latest news and offers.</p>
                    <form class="newsletter-form">
                        <input type="email" placeholder="Your email">
                        <button type="submit">Subscribe</button>
                    </form>
                </div>
            </div>
            <div class="text-center" style="font-size: 0.85rem; padding-top: 15px; border-top: 1px solid #444; margin-top: 20px;">
                &copy; <?php echo date("Y"); ?> <?php echo $companyName; ?>, All Rights Reserved.
            </div>
        </div>
    </footer>

</body>
</html>