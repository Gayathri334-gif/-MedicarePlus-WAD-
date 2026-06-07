<?php
// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if the user is logged in
$isLoggedIn = isset($_SESSION['username']);
?>
<style>
    :root {
        --primary: #007bff;
        --primary-dark: #0056b3;
        --secondary: #6c757d;
        --dark: #343a40;
        --light: #f8f9fa;
        --white: #ffffff;
        --spacing: 25px;
        --font-open-sans: 'Open Sans', sans-serif;
        --font-roboto: 'Roboto', sans-serif;
    }

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: var(--font-open-sans);
        line-height: 1.6;
        color: var(--dark);
        background-color: var(--light);
    }

    h1, h2, h3, h4, h5, h6 {
        font-family: var(--font-roboto);
        font-weight: 700;
    }

    .unified-header {
        background-color: var(--white);
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        position: sticky;
        top: 0;
        z-index: 100;
        padding: 15px 5%;
    }

    .header-top-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 10px;
        border-bottom: 1px solid #e9ecef;
        margin-bottom: 10px;
        font-size: 0.85rem;
    }

    .header-contact span {
        margin-right: 15px;
        color: var(--secondary);
    }

    .header-main-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
    }

    .navbar-brand {
        display: flex;
        align-items: center;
        text-decoration: none;
    }

    .navbar-brand h1 {
        color: var(--primary);
        font-size: 1.5rem;
        margin: 0;
        display: flex;
        align-items: center;
    }

    .navbar-brand img {
        height: 35px;
        width: auto;
        margin-right: 10px;
    }

    .header-center {
        display: flex;
        align-items: center;
        gap: 20px;
        flex: 1;
        justify-content: center;
    }

    .nav-links {
        list-style: none;
        display: flex;
        align-items: center;
        gap: 5px;
        margin: 0;
        padding: 0;
    }

    .nav-links a {
        padding: 8px 12px;
        text-decoration: none;
        color: var(--dark);
        font-weight: 500;
        transition: color 0.3s;
        font-size: 0.9rem;
    }

    .nav-links a:hover,
    .nav-links a.active {
        color: var(--primary);
        font-weight: 700;
    }

    .header-right {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .search-form {
        display: flex;
        margin: 0;
        position: relative;
    }

    .search-form input[type="text"] {
        padding: 6px 12px;
        border: 1px solid #ddd;
        border-radius: 20px 0 0 20px;
        font-size: 0.85rem;
        width: 200px;
        outline: none;
    }

    .search-form input[type="text"]:focus {
        border-color: var(--primary);
    }

    .search-form button {
        padding: 6px 15px;
        background-color: var(--primary);
        color: var(--white);
        border: none;
        border-radius: 0 20px 20px 0;
        cursor: pointer;
        font-size: 0.85rem;
        transition: background 0.3s;
    }

    .search-form button:hover {
        background-color: var(--primary-dark);
    }

    .search-feedback {
        color: #dc3545;
        margin-top: 5px;
        font-size: 0.85rem;
    }

    /* Search Dropdown */
    .search-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        right: 50px;
        background: white;
        border: 1px solid #ddd;
        border-radius: 8px;
        margin-top: 5px;
        max-height: 300px;
        overflow-y: auto;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        display: none;
        z-index: 1000;
    }

    .search-dropdown.show {
        display: block;
    }

    .search-item {
        padding: 10px 15px;
        cursor: pointer;
        border-bottom: 1px solid #f0f0f0;
        transition: background 0.2s;
    }

    .search-item:hover {
        background-color: #f8f9fa;
    }

    .search-item:last-child {
        border-bottom: none;
    }

    .search-item-name {
        font-weight: 600;
        color: var(--dark);
    }

    .search-item-specialty {
        font-size: 0.8em;
        color: var(--secondary);
    }

    .btn-appointment {
        background-color: var(--primary);
        color: var(--white);
        padding: 8px 20px;
        border: none;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 600;
        transition: background 0.3s;
        animation: pulse 2s infinite;
    }

    .btn-appointment:hover {
        background-color: var(--primary-dark);
    }

    .text-primary { color: var(--primary); }

    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(0, 123, 255, 0.7); }
        70% { box-shadow: 0 0 0 10px rgba(0, 123, 255, 0); }
        100% { box-shadow: 0 0 0 0 rgba(0, 123, 255, 0); }
    }
</style>

<header class="unified-header">
    <div class="header-top-row">
        <div class="header-contact">
            <span><span class="text-primary">&#9993;</span> info@medicareplus.com</span>
            <span><span class="text-primary">&#9742;</span> +012 345 6789</span>
        </div>
        <div class="header-contact">
            <span><span class="text-primary">&#9200;</span> Mon - Fri: 09.00 AM - 09.00 PM</span>
        </div>
    </div>
    
    <div class="header-main-row">
        <a href="<?php echo ($_SERVER['PHP_SELF'] == '/index.php' || basename($_SERVER['PHP_SELF']) == 'index.php') ? 'index.php' : '../index.php'; ?>" class="navbar-brand">
            <h1>
                <img src="<?php echo (strpos($_SERVER['PHP_SELF'], '/includes/') !== false) ? '../includes/image/logo.jpg' : 'includes/image/logo.jpg'; ?>" alt="Medicare Plus Logo">
                Medicare Plus
            </h1>
        </a>
        
        <div class="header-center">
            <ul class="nav-links">
                <li><a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/includes/') !== false) ? '../index.php' : 'index.php'; ?>">Home</a></li>
                <li><a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/includes/') !== false) ? '../about.php' : 'about.php'; ?>">About</a></li>
                <li><a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/includes/') !== false) ? '../service.php' : 'service.php'; ?>">Service</a></li>
                <li><a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/includes/') !== false) ? 'doctor.php' : 'includes/doctor.php'; ?>">Our Doctors</a></li>
                
                <?php if ($isLoggedIn): ?>
                    <li><a href="#" style="color: var(--primary); font-weight: bold;">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</a></li>
                    <li><a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/includes/') !== false) ? 'logout.php' : 'includes/logout.php'; ?>" style="color: #dc3545;">Logout</a></li>
                <?php else: ?>
                    <li><a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/includes/') !== false) ? 'login.php' : 'includes/login.php'; ?>">Login</a></li>
                    <li><a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/includes/') !== false) ? 'register.php' : 'includes/register.php'; ?>">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
        
        <div class="header-right">
            <div class="search-form">
                <input type="text" id="searchInput" placeholder="Search doctors..." autocomplete="off">
                <button type="button" onclick="performSearch()"><i class="fas fa-search"></i></button>
                <div class="search-dropdown" id="searchDropdown"></div>
            </div>
            
            <script>
            let searchTimeout;
            const searchInput = document.getElementById('searchInput');
            const searchDropdown = document.getElementById('searchDropdown');
            const basePath = '<?php echo (strpos($_SERVER['PHP_SELF'], '/includes/') !== false) ? '' : 'includes/'; ?>';
            const searchPagePath = '<?php echo (strpos($_SERVER['PHP_SELF'], '/includes/') !== false) ? '../search.php' : 'search.php'; ?>';
            
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const query = this.value.trim();
                
                if (query.length < 2) {
                    searchDropdown.classList.remove('show');
                    return;
                }
                
                searchTimeout = setTimeout(() => {
                    fetch(basePath + 'search_autocomplete.php?term=' + encodeURIComponent(query))
                        .then(response => response.json())
                        .then(data => {
                            if (data.length > 0) {
                                searchDropdown.innerHTML = data.map(item => `
                                    <div class="search-item" onclick="selectDoctor(${item.id}, '${item.name.replace(/'/g, "\\'")}')">
                                        <div class="search-item-name">${item.name}</div>
                                        <div class="search-item-specialty">${item.specialty}</div>
                                    </div>
                                `).join('');
                                searchDropdown.classList.add('show');
                            } else {
                                searchDropdown.innerHTML = '<div class="search-item">No results found</div>';
                                searchDropdown.classList.add('show');
                            }
                        })
                        .catch(error => console.error('Search error:', error));
                }, 300);
            });
            
            function selectDoctor(id, name) {
                searchInput.value = name;
                searchDropdown.classList.remove('show');
                window.location.href = searchPagePath + '?q=' + encodeURIComponent(name);
            }
            
            function performSearch() {
                const query = searchInput.value.trim();
                if (query) {
                    window.location.href = searchPagePath + '?q=' + encodeURIComponent(query);
                }
            }
            
            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !searchDropdown.contains(e.target)) {
                    searchDropdown.classList.remove('show');
                }
            });
            </script>
            
            <?php if ($isLoggedIn): ?>
                <a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/includes/') !== false) ? 'appointment.php' : 'includes/appointment.php'; ?>" class="btn-appointment">Book Appointment</a>
            <?php else: ?>
                <a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/includes/') !== false) ? 'appointment.php' : 'includes/appointment.php'; ?>" class="btn-appointment">Appointment</a>
            <?php endif; ?>
        </div>
    </div>
</header>
