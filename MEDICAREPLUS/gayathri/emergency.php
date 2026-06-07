<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emergency Care - Medicare Plus</title>
    <style>
        /* Reusing variables from index.php for consistency */
        :root {
            --primary: #007bff;
            --primary-dark: #0056b3;
            --secondary: #6c757d;
            --dark: #343a40;
            --light: #f8f9fa;
            --white: #ffffff;
            --danger: #dc3545;
            --spacing: 25px;
            --font-open-sans: 'Open Sans', sans-serif;
            --font-roboto: 'Roboto', sans-serif;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: var(--font-open-sans); line-height: 1.6; color: var(--dark); background-color: var(--light); }
        h1, h2, h3 { font-family: var(--font-roboto); font-weight: 700; }
        
        .container { max-width: 1000px; margin: 0 auto; padding: 0 var(--spacing); }
        .text-center { text-align: center; }
        .text-danger { color: var(--danger); }
        
        /* Navbar */
        .navbar { background-color: #ffffff; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .navbar-brand h1 { color: var(--primary); font-size: 1.8rem; display: flex; align-items: center; }
        .navbar-brand img { height: 30px; margin-right: 10px; }
        .nav-links { list-style: none; display: flex; }
        .nav-links a { padding: 10px 15px; text-decoration: none; color: var(--dark); font-weight: 500; }
        .nav-links a:hover { color: var(--primary); font-weight: 700; }

        /* Emergency Content */
        .emergency-hero { background-color: var(--danger); color: var(--white); padding: 80px 0; text-align: center; }
        .emergency-hero h1 { font-size: 3rem; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 2px; }
        .emergency-hero p { font-size: 1.2rem; margin-bottom: 30px; }
        
        .emergency-contact { background: var(--white); padding: 40px; border-radius: 8px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); margin-top: -50px; position: relative; text-align: center; max-width: 600px; margin-left: auto; margin-right: auto; }
        .phone-number { font-size: 2.5rem; font-weight: bold; color: var(--danger); display: block; margin: 20px 0; }
        .btn-call { display: inline-block; background-color: var(--danger); color: var(--white); padding: 15px 40px; text-decoration: none; border-radius: 50px; font-weight: bold; font-size: 1.2rem; transition: background 0.3s; animation: pulse 2s infinite; }
        .btn-call:hover { background-color: #bd2130; }

        .info-section { padding: 60px 0; }
        .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-top: 40px; }
        .info-card { background: var(--white); padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .info-card h3 { color: var(--primary); margin-bottom: 15px; }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); }
            70% { box-shadow: 0 0 0 15px rgba(220, 53, 69, 0); }
            100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
        }
    </style>
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <div class="emergency-hero">
        <div class="container">
            <h1>Emergency Care</h1>
            <p>24/7 Rapid Response for Critical Medical Situations</p>
        </div>
    </div>

    <div class="container">
        <div class="emergency-contact">
            <h2>In Case of Emergency</h2>
            <p>Call our dedicated emergency hotline immediately.</p>
            <span class="phone-number">1990</span>
            <a href="tel:1990" class="btn-call">Call Ambulance</a>
            <p style="margin-top: 20px; font-size: 0.9em; color: #666;">Or visit our Emergency Department entrance on Main Street.</p>
        </div>

        <div class="info-section">
            <h2 class="text-center">When to Seek Emergency Care?</h2>
            <div class="info-grid">
                <div class="info-card">
                    <h3>Chest Pain & Heart Issues</h3>
                    <p>Severe chest pain, difficulty breathing, or signs of a stroke (facial drooping, arm weakness, speech difficulty) require immediate attention.</p>
                </div>
                <div class="info-card">
                    <h3>Severe Trauma</h3>
                    <p>Deep wounds, heavy bleeding, broken bones, or head injuries from accidents or falls.</p>
                </div>
                <div class="info-card">
                    <h3>Acute Pain</h3>
                    <p>Sudden and severe abdominal pain, severe allergic reactions, or high fever with convulsions.</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
