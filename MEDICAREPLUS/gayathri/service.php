<?php
// Start the session
session_start();

// Check if the user is logged in
$isLoggedIn = isset($_SESSION['username']); 
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Services - Medicare Plus</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Medical Services offered by Medicare Plus.">
    
    <style>
        /* --- 1. Global Variables & Reset (Matches Index) --- */
        :root {
            --primary: #267ea3d2;
            --primary-dark: #1a5c7a;
            --secondary: #6c757d; 
            --dark: #143747ff;
            --light: #f0f4f8; /* Slightly lighter for clean look */
            --white: #d9e1ecef;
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
        a { text-decoration: none; transition: 0.3s; }
        
        /* --- 2. Layout & Utilities --- */
        .container { max-width: 1200px; margin: 0 auto; padding: 0 var(--spacing); }
        .section-padding { padding: 80px 0; }
        .text-center { text-align: center; }
        .text-primary { color: var(--primary); }
        .bg-white { background-color: var(--white); }
        .bg-light { background-color: var(--light); }
        .mb-4 { margin-bottom: 1.5rem; }
        
        /* Badge Style */
        .section-badge { 
            display: inline-block;
            border: 2px solid var(--primary); 
            color: var(--primary);
            padding: 5px 25px; 
            border-radius: 50px; 
            font-weight: bold;
            font-size: 0.9rem; 
            margin-bottom: 15px; 
            background: rgba(38, 126, 163, 0.1);
        }

        /* --- 3. Navigation Bar --- */
        .topbar { background-color: var(--light); color: var(--dark); padding: 10px 5%; font-size: 0.9em; display: flex; justify-content: space-between; border-bottom: 1px solid #ddd; }
        
        .navbar {
            background-color: #e6f2ff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 5%;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .navbar-brand h1 { color: var(--primary); font-size: 2rem; margin: 0; display: flex; align-items: center; }
        .navbar-brand img { height: 35px; width: auto; margin-right: 10px; }
        
        .nav-links { list-style: none; display: flex; align-items: center; gap: 5px; }
        .nav-links a { padding: 10px 15px; color: var(--dark); font-weight: 600; border-radius: 5px; }
        .nav-links a:hover, .nav-links a.active { color: var(--primary); background: rgba(38, 126, 163, 0.1); }
        
        .btn-appointment { 
            background-color: var(--primary); color: var(--white) !important; padding: 12px 25px !important; border-radius: 50px; margin-left: 15px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .btn-appointment:hover { background-color: var(--primary-dark) !important; transform: translateY(-2px); }

        /* --- 4. Page Header Banner (Improved) --- */
        .page-header { 
            background: linear-gradient(135deg, rgba(20, 55, 71, 0.9), rgba(38, 126, 163, 0.8)), url('includes/image/br.png');
            background-size: cover;
            background-position: center;
            color: var(--white); 
            padding: 100px 0; 
            text-align: center;
            margin-bottom: 0;
        }
        .page-header h1 { font-size: 3.5rem; margin-bottom: 15px; text-shadow: 2px 2px 10px rgba(0,0,0,0.3); }
        .page-header p { font-size: 1.3rem; color: #e6f2ff; max-width: 600px; margin: 0 auto; }

        /* --- 5. Service Grid Cards --- */
        .service-grid { 
            display: grid; 
            grid-template-columns: repeat(3, 1fr); 
            gap: 30px; 
            margin-top: 40px; 
        }
        
        @media (max-width: 992px) { .service-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 768px) { 
            .service-grid { grid-template-columns: 1fr; } 
            .navbar { flex-direction: column; gap: 15px; padding: 20px; }
            .nav-links { flex-direction: column; width: 100%; }
            .page-header h1 { font-size: 2.5rem; }
        }

        .service-item { 
            background-color: var(--white); 
            padding: 40px 30px; 
            border-radius: 15px; 
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05); 
            text-align: center; 
            transition: all 0.3s ease; 
            border-bottom: 4px solid transparent;
            position: relative;
            overflow: hidden;
        }
        .service-item:hover { 
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(38, 126, 163, 0.15);
            border-bottom: 4px solid var(--primary);
        }
        .service-icon { 
            font-size: 3.5em; 
            color: var(--primary); 
            margin-bottom: 20px; 
            display: inline-block;
            transition: transform 0.3s;
        }
        .service-item:hover .service-icon { transform: scale(1.1); }
        
        .service-item h4 { color: var(--dark); font-size: 1.5rem; margin-bottom: 15px; }
        .service-item p { color: #666; margin-bottom: 25px; line-height: 1.7; }
        .service-link { color: var(--primary); font-weight: bold; font-size: 0.9rem; letter-spacing: 1px; text-transform: uppercase; }
        .service-link:hover { color: var(--primary-dark); }

        /* --- 6. CTA Section --- */
        .cta-section { 
            background: var(--dark); 
            color: var(--white); 
            padding: 80px 0; 
            text-align: center; 
            margin-top: 50px;
        }
        .cta-section h2 { font-size: 2.5rem; margin-bottom: 15px; }
        .cta-section p { color: #aaa; margin-bottom: 30px; }
        .btn-cta { background: var(--white); color: var(--dark) !important; padding: 15px 40px; border-radius: 50px; font-weight: bold; }
        .btn-cta:hover { background: var(--primary); color: var(--white) !important; }

        /* --- 7. Footer --- */
        .footer { background-color: #0f2a36; color: #adb5bd; padding: 60px 0 20px; border-top: 5px solid var(--primary); }
        .footer-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px; padding-bottom: 30px; border-bottom: 1px solid #333; margin-bottom: 20px;}
        .footer h5 { color: var(--white); margin-bottom: 20px; font-size: 1.2rem; position: relative; padding-bottom: 10px; }
        .footer h5::after { content: ''; position: absolute; left: 0; bottom: 0; width: 40px; height: 2px; background: var(--primary); }
        .footer a { color: #adb5bd; display: block; margin-bottom: 10px; font-size: 0.95rem; }
        .footer a:hover { color: var(--primary); padding-left: 5px; }
        
        .newsletter-form input { padding: 12px; width: 100%; border-radius: 5px; border: none; margin-bottom: 10px; background: rgba(255,255,255,0.1); color: #fff; }
        .newsletter-form button { padding: 12px; width: 100%; background: var(--primary); color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .newsletter-form button:hover { background: var(--primary-dark); }

        /* Animations */
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .animated-section { animation: fadeIn 0.8s ease-out forwards; }
    </style>
</head>

<body>
    
    <header class="topbar">
        <div class="topbar-info">
            <span class="text-primary">&#9993;</span> info@medicareplus.com
            <span class="text-primary" style="margin-left: 15px;">&#9742;</span> +012 345 6789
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
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="service.php" class="active">Service</a></li>
            <li><a href="includes/doctor.php">Our Doctors</a></li>
            
            <?php if ($isLoggedIn): ?>
                <li><a href="#" style="color: var(--primary); font-weight: bold;">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</a></li>
                <li><a href="includes/logout.php" style="color: #dc3545;">Logout</a></li>
                <li><a href="includes/appointment.php" class="btn-appointment">Book Appointment</a></li>
            <?php else: ?>
                <li><a href="includes/login.php">Login</a></li>
                <li><a href="includes/register.php">Register</a></li>
                <li><a href="includes/appointment.php" class="btn-appointment">Appointment</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <section class="page-header animated-section">
        <div class="container">
            <h1>Medical Services</h1>
            <p>World-class healthcare facilities and expert medical treatments for you and your family.</p>
        </div>
    </section>

    <section class="section-padding bg-white animated-section">
        <div class="container text-center">
            <span class="section-badge">Clinical Departments</span>
            <h2 class="mb-4">Specialized Medical Care</h2>
            
            <div class="service-grid">
                <div class="service-item">
                    <span class="service-icon">&#9829;</span>
                    <h4>Cardiology</h4>
                    <p>Expert care for heart health, including advanced diagnostics, surgery, and rehabilitation managed by top heart specialists.</p>
                    <a href="#" class="service-link">View Details &rarr;</a>
                </div>
                <div class="service-item">
                    <span class="service-icon">&#129504;</span>
                    <h4>Neurology</h4>
                    <p>Comprehensive treatment for brain, spine, and nervous system disorders using state-of-the-art technology.</p>
                    <a href="#" class="service-link">View Details &rarr;</a>
                </div>
                <div class="service-item">
                    <span class="service-icon">&#9855;</span>
                    <h4>Orthopedics</h4>
                    <p>Specialized care for bone, joint, and muscle conditions ranging from sports injuries to joint replacements.</p>
                    <a href="#" class="service-link">View Details &rarr;</a>
                </div>
                <div class="service-item">
                    <span class="service-icon">&#128118;</span>
                    <h4>Pediatrics</h4>
                    <p>Compassionate and friendly medical care dedicated to the health of infants, children, and adolescents.</p>
                    <a href="#" class="service-link">View Details &rarr;</a>
                </div>
                <div class="service-item">
                    <span class="service-icon">&#10006;</span>
                    <h4>Pulmonology</h4>
                    <p>Diagnosis and management of lung conditions, respiratory tract diseases, and sleep disorders.</p>
                    <a href="#" class="service-link">View Details &rarr;</a>
                </div>
                <div class="service-item">
                    <span class="service-icon">&#128065;</span>
                    <h4>Ophthalmology</h4>
                    <p>Complete eye care services including vision testing, cataract surgery, and treatment of eye diseases.</p>
                    <a href="#" class="service-link">View Details &rarr;</a>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-light animated-section" style="animation-delay: 0.2s;">
        <div class="container text-center">
            <span class="section-badge">Our Facilities</span>
            <h2 class="mb-4">Diagnostics & Support Services</h2>
            
            <div class="service-grid">
                <div class="service-item">
                    <span class="service-icon">&#128296;</span>
                    <h4>24/7 Laboratory</h4>
                    <p>Fully automated lab providing accurate blood, urine, and pathology results with quick turnaround times.</p>
                </div>
                <div class="service-item">
                    <span class="service-icon">&#128247;</span>
                    <h4>Radiology & Imaging</h4>
                    <p>High-resolution imaging services including Digital X-Ray, CT Scans, MRI, and 4D Ultrasound.</p>
                </div>
                <div class="service-item">
                    <span class="service-icon">&#128657;</span>
                    <h4>Emergency Unit</h4>
                    <p>Round-the-clock accident and emergency unit equipped for trauma care and critical medical situations.</p>
                </div>
                <div class="service-item">
                    <span class="service-icon">&#128138;</span>
                    <h4>Pharmacy</h4>
                    <p>Well-stocked in-house pharmacy providing prescription and over-the-counter medications 24/7.</p>
                </div>
                <div class="service-item">
                    <span class="service-icon">&#129486;</span>
                    <h4>Dental Clinic</h4>
                    <p>Advanced cosmetic and surgical dental procedures to ensure your oral health and perfect smile.</p>
                </div>
                <div class="service-item">
                    <span class="service-icon">&#129309;</span>
                    <h4>Physiotherapy</h4>
                    <p>Rehabilitation services to help you recover mobility, strength, and function after injury or surgery.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section animated-section">
        <div class="container">
            <h2>Need Immediate Medical Attention?</h2>
            <p>Our top-rated doctors are available for appointments. Don't delay your health.</p>
            <a href="includes/appointment.php" class="btn-cta">Book An Appointment</a>
        </div>
    </section>

    <footer class="footer">
        <div class="container animated-section">
            <div class="footer-grid">
                <div>
                    <h5>Contact Info</h5>
                    <p>665/A, Peradeniya Road,
                      Kandy, Sri Lanka</p>
                    <p>+947141492200</p>
                    <p>info@medicareplus.com</p>
                </div>
                <div>
                    <h5>Services</h5>
                    <a href="#">Cardiology</a>
                    <a href="#">Pulmonary</a>
                    <a href="#">Neurology</a>
                    <a href="#">Orthopedics</a>
                    <a href="#">Laboratory</a>
                </div>
                <div>
                    <h5>Quick Links</h5>
                    <a href="about.php">About Us</a>
                    <a href="service.php">Our Services</a>
                    <a href="includes/doctor.php">Find a Doctor</a>
                    <a href="#">Terms & Condition</a>
                    <a href="#">Support</a>
                </div>
                <div>
                    <h5>Newsletter</h5>
                    <p>Stay updated with our latest news and offers.</p>
                    <form class="newsletter-form">
                        <input type="email" placeholder="Your email">
                        <button type="submit">Subscribe</button>
                    </form>
                </div>
            </div>
            <div class="text-center" style="font-size: 0.85rem; padding-top: 15px; border-top: 1px solid #333; margin-top: 20px;">
                &copy; 2025 Medicare Plus, All Rights Reserved.
            </div>
        </div>
    </footer>

</body>
</html>