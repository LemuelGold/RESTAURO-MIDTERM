<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard - RESTAURO' ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #FFD700;
            --secondary-color: #FFA500;
            --accent-color: #FF6B6B;
            --success-color: #32CD32;
            --warning-color: #FFD700;
            --info-color: #87CEEB;
            --dark-color: #1a1a1a;
            --light-color: #f8f8f8;
            --gradient-primary: linear-gradient(135deg, #000000 0%, #1a1a1a 50%, #000000 100%);
            --gradient-secondary: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
            --gradient-gold: linear-gradient(135deg, #FFD700 0%, #FFA500 50%, #FFD700 100%);
            --shadow-soft: 0 10px 30px rgba(0, 0, 0, 0.3);
            --shadow-hover: 0 15px 40px rgba(0, 0, 0, 0.4);
            --shadow-gold: 0 4px 20px rgba(255, 215, 0, 0.3);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--gradient-primary);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
            color: #ffffff;
        }
        
        /* Animated Background */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(255, 215, 0, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 165, 0, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(255, 215, 0, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 60% 60%, rgba(0, 0, 0, 0.8) 0%, transparent 70%);
            animation: backgroundShift 20s ease-in-out infinite;
            z-index: 0;
        }
        
        @keyframes backgroundShift {
            0%, 100% { transform: translateX(0) translateY(0) rotate(0deg); }
            33% { transform: translateX(30px) translateY(-30px) rotate(1deg); }
            66% { transform: translateX(-20px) translateY(20px) rotate(-1deg); }
        }

        /* Navigation */
        .navbar {
            background: rgba(0, 0, 0, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 2px solid var(--primary-color);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--shadow-soft);
        }
        
        .navbar-brand {
            color: var(--primary-color);
            font-size: 2rem;
            font-weight: 800;
            text-decoration: none;
            letter-spacing: -0.5px;
            transition: all 0.3s ease;
            text-shadow: 0 0 10px rgba(255, 215, 0, 0.3);
        }
        
        .navbar-brand:hover {
            color: var(--secondary-color);
            transform: scale(1.05);
            text-shadow: 0 0 15px rgba(255, 165, 0, 0.5);
        }
        
        .navbar-user {
            color: var(--primary-color);
            font-weight: 600;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--gradient-gold);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #000;
            font-weight: bold;
            font-size: 1.2rem;
            box-shadow: var(--shadow-gold);
            border: 2px solid var(--primary-color);
        }
        
        /* Main Content */
        .container {
            position: relative;
            z-index: 1;
        }

        .dashboard-header {
            margin-bottom: 2rem;
        }

        .dashboard-title {
            color: white;
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }

        .dashboard-subtitle {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.2rem;
            font-weight: 400;
        }
        
        /* Alert Messages */
        .alert {
            border-radius: 15px;
            margin-bottom: 2rem;
            font-size: 0.95rem;
            font-weight: 500;
            border: none;
            box-shadow: var(--shadow-soft);
        }
        
        .alert-success {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
            border-left: 4px solid var(--success-color);
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        
        /* Cards */
        .dashboard-card {
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            border: 2px solid var(--primary-color);
            padding: 2rem;
            box-shadow: var(--shadow-soft), var(--shadow-gold);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            color: #ffffff;
        }

        .dashboard-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-gold);
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover), 0 0 30px rgba(255, 215, 0, 0.2);
            border-color: var(--secondary-color);
        }
        
        .welcome-card {
            text-align: center;
            margin-bottom: 2rem;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.9), rgba(26, 26, 26, 0.8));
            border: 3px solid var(--primary-color);
        }
        
        .welcome-card h2 {
            color: var(--primary-color);
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            letter-spacing: -1px;
            text-shadow: 0 0 20px rgba(255, 215, 0, 0.5);
        }

        .welcome-card .welcome-icon {
            font-size: 4rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
            animation: bounce 2s infinite;
            text-shadow: 0 0 20px rgba(255, 215, 0, 0.5);
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            60% { transform: translateY(-5px); }
        }
        
        /* User Info Card */
        .user-info-card h5 {
            color: var(--primary-color);
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-shadow: 0 0 10px rgba(255, 215, 0, 0.3);
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(255, 215, 0, 0.3);
            transition: all 0.3s ease;
        }
        
        .info-item:hover {
            background: rgba(255, 215, 0, 0.1);
            border-radius: 10px;
            padding-left: 1rem;
            padding-right: 1rem;
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .info-label {
            color: var(--primary-color);
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .info-value {
            color: #ffffff;
            font-weight: 600;
            font-size: 1rem;
        }
        
        .role-badge {
            background: var(--gradient-gold);
            color: #000;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: var(--shadow-gold);
            border: 1px solid var(--primary-color);
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            text-align: center;
            padding: 1.5rem;
        }

        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--primary-color);
            text-shadow: 0 0 15px rgba(255, 215, 0, 0.5);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
            text-shadow: 0 0 10px rgba(255, 215, 0, 0.3);
        }

        .stat-label {
            color: var(--primary-color);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.9rem;
        }
        
        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .btn-custom {
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary-custom {
            background: var(--gradient-gold);
            color: #000;
            box-shadow: var(--shadow-gold);
            border: 2px solid var(--primary-color);
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 215, 0, 0.4);
            color: #000;
            background: var(--gradient-secondary);
        }

        .btn-danger-custom {
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white;
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
            border: 2px solid #dc3545;
        }

        .btn-danger-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.4);
            color: white;
            background: linear-gradient(135deg, #c82333, #a71e2a);
        }
        
        /* Grid Layout */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
        }
        
        @media (min-width: 768px) {
            .dashboard-grid {
                grid-template-columns: 2fr 1fr;
            }
            
            .welcome-card {
                grid-column: 1 / -1;
            }
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .dashboard-title {
                font-size: 2rem;
            }

            .dashboard-subtitle {
                font-size: 1rem;
            }
            
            .navbar-brand {
                font-size: 1.5rem;
            }
            
            .welcome-card h2 {
                font-size: 2rem;
            }
            
            .dashboard-card {
                padding: 1.5rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }

            .btn-custom {
                justify-content: center;
            }
            
            .info-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <a class="navbar-brand" href="<?= base_url('dashboard') ?>">
                    <i class="fas fa-utensils me-2"></i>RESTAURO
                </a>
                <div class="navbar-user">
                    <div class="user-avatar">
                        <?= strtoupper(substr($user['name'], 0, 1)) ?>
                    </div>
                    <span>Welcome, <?= esc($user['name']) ?></span>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content test -->
    <div class="container py-5">
        <!-- Dashboard Header -->
        <div class="dashboard-header">
            <h1 class="dashboard-title">Dashboard</h1>
            <p class="dashboard-subtitle">Welcome back! Here's what's happening with your account.</p>
        </div>

        <?php if (isset($user['role']) && strtolower((string) $user['role']) === 'student'): ?>
            <!-- Student Announcements (Hardcoded) -->
            <div class="alert alert-info" role="alert" style="border-left: 4px solid var(--info-color);">
                <div class="d-flex align-items-start gap-3">
                    <i class="fas fa-bullhorn mt-1"></i>
                    <div>
                        <strong>Announcements</strong>
                        <ul class="mb-0 mt-2">
                            <li>Midterm Examinations schedule has been posted. Check Registrar.</li>
                            <li>Portal maintenance on Oct 20, 2025, 10:00 PM - 12:00 AM.</li>
                        </ul>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <div class="dashboard-grid">
            <!-- Welcome Card -->
            <div class="dashboard-card welcome-card">
                <div class="welcome-icon">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h2>Welcome back, <?= esc($user['name']) ?>!</h2>
                <p class="text-muted">You're all set up and ready to go. Enjoy your experience with us!</p>
            </div>

            <!-- Announcements (Hardcoded) -->
            <div class="dashboard-card">
                <h5>
                    <i class="fas fa-bullhorn"></i>
                    Announcements
                </h5>
                <div class="alert alert-warning mb-3">
                    <i class="fas fa-info-circle me-2"></i>
                    Please review the latest updates below. Stay informed and check back regularly.
                </div>
                <div class="mb-2 d-flex justify-content-between align-items-start">
                    <div>
                        <strong>Midterm Examinations Schedule Released</strong>
                        <div class="text-muted small">Posted on Oct 10, 2025</div>
                    </div>
                    <span class="badge role-badge">Important</span>
                </div>
                <p class="mb-4">Visit the Registrar section to download the full exam timetable and room assignments.</p>

                <div class="mb-2 d-flex justify-content-between align-items-start">
                    <div>
                        <strong>Portal Maintenance</strong>
                        <div class="text-muted small">Scheduled on Oct 20, 2025, 10:00 PM - 12:00 AM</div>
                    </div>
                    <span class="badge role-badge">Notice</span>
                </div>
                <p class="mb-0">The portal may be unavailable during maintenance. Please plan submissions accordingly.</p>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="dashboard-card stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-number">12</div>
                    <div class="stat-label">Active Orders</div>
                </div>
                <div class="dashboard-card stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-number">4.8</div>
                    <div class="stat-label">Rating</div>
                </div>
                <div class="dashboard-card stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <div class="stat-number">24</div>
                    <div class="stat-label">Favorites</div>
                </div>
            </div>

            <!-- User Info Card -->
            <div class="dashboard-card user-info-card">
                <h5>
                    <i class="fas fa-user-cog"></i>
                    Account Information
                </h5>
                <div class="info-item">
                    <span class="info-label">
                        <i class="fas fa-user"></i>
                        Full Name
                    </span>
                    <span class="info-value"><?= esc($user['name']) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">
                        <i class="fas fa-envelope"></i>
                        Email Address
                    </span>
                    <span class="info-value"><?= esc($user['email']) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">
                        <i class="fas fa-shield-alt"></i>
                        Account Role
                    </span>
                    <span class="role-badge"><?= ucfirst(esc($user['role'])) ?></span>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <a href="<?= base_url('/') ?>" class="btn-custom btn-primary-custom">
                        <i class="fas fa-home"></i>
                        Go to Home
                    </a>
                    <a href="<?= base_url('logout') ?>" class="btn-custom btn-danger-custom" 
                       onclick="return confirm('Are you sure you want to logout?')">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
