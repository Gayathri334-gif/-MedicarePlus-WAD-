<?php
// --- VIVA TIP: Always start sessions at the very top before any HTML ---
session_start();

// Check if the user is already logged in
$isLoggedIn = isset($_SESSION['username']); 

// --- SEARCH LOGIC ---
$searchMessage = '';

// Check if the 'Search' button was clicked
if (isset($_POST['search'])) { 
    $query = trim($_POST['query']); // Remove extra spaces

    // Simple redirection logic based on keywords
    if (strtolower($query) == "mri scan") { 
        header("Location: includes/mri.php"); // Redirect user
        exit(); 
    } elseif (strtolower($query) == "emergency care") { 
        header("Location: emergency.php"); 
        exit();
    } else {
        // If no match found, show this message
        $searchMessage = "<div class='container text-center' style='background: #dc3545; color: white; padding: 10px; border-radius: 5px; margin-top: 20px;'>No specific page found. Try searching 'MRI Scan' or 'Emergency Care'.</div>"; 
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Medicare Plus - Home</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Medicare Plus Clinic Homepage">
    
    <style>
        /* --- CSS VARIABLES --- */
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

        /* --- BASIC RESET --- */
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body { 
            font-family: var(--font-open-sans); 
            line-height: 1.6; 
            color: var(--dark); 
            background-color: var(--light); 
        }
        
        h1, h2, h3 { font-family: var(--font-roboto); font-weight: 700; }
        a { text-decoration: none; transition: 0.3s; }
        
        /* --- LAYOUT UTILITIES --- */
        .container { max-width: 1200px; margin: 0 auto; padding: 0 var(--spacing); }
        .section-padding { padding: 90px 0; }
        .text-center { text-align: center; }
        .text-primary { color: var(--primary); }
        .bg-white { background-color: #ffffff; }
        .bg-light { background-color: var(--light); }
        .mb-4 { margin-bottom: 1.5rem; }
        .rounded-pill { border: 1px solid var(--primary); padding: 5px 20px; border-radius: 50px; font-size: 0.9em; display: inline-block; margin-bottom: 10px; }
        
        /* --- TOP BAR & NAVBAR --- */
        .topbar { background-color: var(--light); color: var(--dark); padding: 10px 5%; font-size: 0.9em; display: flex; justify-content: space-between; border-bottom: 1px solid #ddd; }
        
        .navbar { 
            background-color: #e6f2ff; 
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
        
        /* --- NAV LINKS --- */
        .nav-links { list-style: none; display: flex; align-items: center; margin-left: auto; }
        .nav-links a { padding: 15px 10px; color: var(--dark); font-weight: 500; font-size: 0.95rem; }
        .nav-links a:hover, .nav-links a.active { color: var(--primary); font-weight: 700; }
        
        /* --- UPDATED NAVBAR SEARCH FORM --- */
        /* Adjusted to fit inside the UL list */
        .nav-search-form {
            display: flex;
            align-items: center;
            margin-right: 15px; /* Spacing before Home link */
        }

        .nav-search-form input {
            padding: 8px 15px;
            border: 1px solid var(--primary);
            border-right: none;
            border-radius: 50px 0 0 50px;
            outline: none;
            width: 200px; /* Fixed width to fit nicely */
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

        .btn-appointment { 
            background-color: var(--primary); 
            color: var(--white); 
            padding: 10px 20px; 
            border-radius: 50px; 
            margin-left: 10px; 
            animation: pulse 2s infinite; 
            white-space: nowrap;
        }
        .btn-appointment:hover { background-color: #007bbd; }

        /* --- HERO SECTION --- */
        .hero { 
            background-color: var(--primary); 
            color: var(--white); 
            padding: 100px 0; 
            height: 600px; 
            text-align: center; 
            background-image: url('includes/image/br.png'); 
            background-size: cover; 
            background-position: center; 
        }
        .hero h1 { font-size: 3.5rem; margin-bottom: var(--spacing); text-shadow: 2px 2px 4px rgba(0,0,0,0.5); }

        /* --- ABOUT & SERVICES --- */
        .about-content { display: flex; gap: 100px; align-items: flex-start; text-align: left; }
        .about-image { flex: 1; position: relative; }
        .about-image img { border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .about-text { flex: 2; }
        .about-text ul { list-style: none; padding: 0; margin: 20px 0; }
        .about-text ul li { margin-bottom: 10px; font-weight: 500; }
        
        .service-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-top: 40px; }
        .service-item { 
            background-color: var(--white); 
            padding: 40px 30px; 
            border-radius: 8px; 
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05); 
            text-align: center; 
            transition: transform 0.3s; 
        }
        .service-item:hover { background-color: var(--light); transform: translateY(-5px); }
        .service-item h4 { color: var(--dark); margin-top: 15px; margin-bottom: 10px; }
        
        /* --- FOOTER --- */
        .footer { background-color: var(--dark); color: var(--light); padding: 60px 0 20px; border-top: 5px solid var(--primary); }
        .footer-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px; border-bottom: 1px solid #333; padding-bottom: 30px; margin-bottom: 20px;}
        .footer h5 { color: var(--white); margin-bottom: var(--spacing); font-size: 1.2rem; }
        .footer a { color: #adb5bd; display: block; margin-bottom: 8px; font-size: 0.95rem; }
        .footer a:hover { color: var(--primary); padding-left: 5px; }
        
        .newsletter-form input { padding: 10px; width: 100%; margin-bottom: 10px; border-radius: 5px; border: none; }
        .newsletter-form button { padding: 10px; width: 100%; background: var(--primary); color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }

        /* --- ANIMATIONS --- */
        @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(0, 156, 255, 0.7); } 70% { box-shadow: 0 0 0 10px rgba(0, 156, 255, 0); } 100% { box-shadow: 0 0 0 0 rgba(0, 156, 255, 0); } }
        @keyframes fadeInSlideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .animated-section { opacity: 0; animation: fadeInSlideUp 1s ease-out forwards; }
        .section-padding:nth-of-type(1) .animated-section { animation-delay: 0.3s; }
        .section-padding:nth-of-type(2) .animated-section { animation-delay: 0.6s; }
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

            <li><a href="index.php" class="active">Home</a></li>
            <li><a href="about.php">About</a></li>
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

    <section class="hero">
        <div class="container animated-section" style="animation-delay: 0.2s;">
            <h1 class="display-4 text-white">Good Health Is The Root Of All Happiness</h1>
            <p style="max-width: 700px; margin: 0 auto; font-size: 1.1rem; color: rgba(255, 255, 255, 0.8);">We are dedicated to providing the highest quality medical care.</p>
        </div>
    </section>

    <section class="section-padding bg-white">
        <div class="container animated-section">
            <div class="about-content">
                <div class="about-image">
                    <img src="includes/image/2.png" alt="Clinic interior" style="width: 100%; height: auto;">
                    <img src="includes/image/su.png" alt="Clinic staff" style="width: 60%; position: absolute; bottom: -25%; right: -25%; background: var(--white); padding: 10px; border-radius: 8px;">
                </div>
                <div class="about-text">
                    <span class="rounded-pill text-primary" style="border-color: var(--primary);">About Us</span>
                    <h2 class="mb-4">Why You Should Trust Us? Get Know About Us!</h2>
                    <p>We provide world-class healthcare with a personal touch. Our team of dedicated professionals is here to ensure your well-being with state-of-the-art facilities.</p>
                    <p>From routine check-ups to complex surgeries, Medicare Plus is your partner in health.</p>
                    <ul>
                        <li><span class="text-primary">&#10003;</span> Quality Health Care</li>
                        <li><span class="text-primary">&#10003;</span> Only Qualified Doctors</li>
                        <li><span class="text-primary">&#10003;</span> Medical Research Professionals</li>
                    </ul>
                    <a href="about.php" class="btn-appointment" style="border-radius: 50px; padding: 15px 35px; animation: none;">Read More</a>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-light">
        <div class="container text-center animated-section">
            <span class="rounded-pill text-primary" style="border-color: var(--primary);">Services</span>
            <h2 class="section-heading mb-4">Health Care Solutions</h2>
            <div class="service-grid">
                <div class="service-item">
                    <span style="font-size: 2em; color: var(--primary);">&#9829;</span>
                    <h4>Cardiology</h4>
                    <p>Expert care for heart health and cardiovascular issues.</p>
                </div>
                <div class="service-item">
                    <span style="font-size: 2em; color: var(--primary);">&#10006;</span>
                    <h4>Pulmonary</h4>
                    <p>Diagnosis and treatment of respiratory tract illnesses.</p>
                </div>
                <div class="service-item">
                    <span style="font-size: 2em; color: var(--primary);">&#129504;</span>
                    <h4>Neurology</h4>
                    <p>Specialized treatment for disorders of the nervous system.</p>
                </div>
                <div class="service-item">
                    <span style="font-size: 2em; color: var(--primary);">&#9855;</span>
                    <h4>Orthopedics</h4>
                    <p>Surgery and treatment for the musculoskeletal system.</p>
                </div>
                <div class="service-item">
                    <span style="font-size: 2em; color: var(--primary);">&#129486;</span>
                    <h4>Dental Surgery</h4>
                    <p>Comprehensive oral and maxiofacial surgical procedures.</p>
                </div>
                <div class="service-item">
                    <span style="font-size: 2em; color: var(--primary);">&#128296;</span>
                    <h4>Laboratory</h4>
                    <p>Accurate and timely medical testing and analysis.</p>
                </div>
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
                    <h5>Medical Services</h5>
                    <a href="service.php">Cardiology</a>
                    <a href="service.php">Neurology</a>
                    <a href="service.php">Orthopedics</a>
                    <a href="service.php">Laboratory</a>
                    <a href="service.php">Dental Surgery</a>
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