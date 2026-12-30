<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: admin_login.html");
    exit();
}

// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

// Get statistics
include 'dbconnect.php';
try {
    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $conn->query("SELECT COUNT(*) as total FROM participant");
    $totalParticipants = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $conn->query("SELECT COUNT(*) as total FROM club");
    $totalClubs = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $conn->query("SELECT SUM(distance) as total FROM participant");
    $totalDistance = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    
    $stmt = $conn->query("SELECT SUM(power_output) as total FROM participant");
    $totalPower = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    
    // Get interest registration data
    $stmt = $conn->query("SELECT COUNT(*) as total FROM interest");
    $totalInterest = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    
    $stmt = $conn->query("SELECT firstname, surname, email FROM interest ORDER BY id DESC LIMIT 10");
    $recentRegistrations = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $totalParticipants = 0;
    $totalClubs = 0;
    $totalDistance = 0;
    $totalPower = 0;
    $totalInterest = 0;
    $recentRegistrations = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="admin_dashboard.css">
</head>
<body class="dashboard-redesign">
    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-cycling sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="admin_menu.php">
                <i class="fa-solid fa-bicycle me-2"></i>
                <span>Cit-E <span class="text-success">Cycling</span> <span class="badge bg-success ms-2 font-monospace" style="font-size: 0.75rem;">Admin</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="admin_menu.php">
                            <i class="fa-solid fa-gauge-high me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="search_form.php">
                            <i class="fa-solid fa-magnifying-glass me-1"></i>Search
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="view_participants_edit_delete.php">
                            <i class="fa-solid fa-users me-1"></i>Participants
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="view_edit_participant.php">
                            <i class="fa-solid fa-pen-to-square me-1"></i>Edit Participant Score
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="view_delete_participant.php">
                            <i class="fa-solid fa-trash-can me-1"></i>Delete Riders
                        </a>
                    </li>
                </ul>
                <div class="navbar-nav align-items-center">
                    <span class="nav-link text-white me-3">
                        <i class="fa-solid fa-user-circle me-1"></i>
                        <?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?>
                    </span>
                    <a class="nav-link text-white" href="logout.php">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="bicycle-track"></div>
        <i class="fa-solid fa-bicycle bicycle-icon"></i>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid p-4" style="min-height: 100vh; background: var(--background);">
                <!-- Welcome Section -->
                <div class="mb-4" data-aos="fade-down">
                    <h1 class="section-title mb-2">Welcome back, <?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?>!</h1>
                    <p class="text-muted">Here's what's happening with the cycling competition today.</p>
                </div>

                <!-- Statistics Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="stat-widget">
                            <div class="stat-widget-icon primary">
                                <i class="fa-solid fa-users"></i>
                            </div>
                            <div class="stat-widget-value"><?php echo number_format($totalParticipants); ?></div>
                            <div class="stat-widget-label">Total Participants</div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="stat-widget">
                            <div class="stat-widget-icon secondary">
                                <i class="fa-solid fa-building"></i>
                            </div>
                            <div class="stat-widget-value"><?php echo number_format($totalClubs); ?></div>
                            <div class="stat-widget-label">Total Clubs</div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="stat-widget">
                            <div class="stat-widget-icon accent">
                                <i class="fa-solid fa-route"></i>
                            </div>
                            <div class="stat-widget-value"><?php echo number_format($totalDistance, 2); ?></div>
                            <div class="stat-widget-label">Total Distance (KM)</div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                        <div class="stat-widget">
                            <div class="stat-widget-icon primary">
                                <i class="fa-solid fa-bolt"></i>
                            </div>
                            <div class="stat-widget-value"><?php echo number_format($totalPower, 2); ?></div>
                            <div class="stat-widget-label">Total Power (W)</div>
                        </div>
                    </div>
                </div>

                <!-- Interest Registration Card -->
                <div class="row g-4 mb-4">
                    <div class="col-12" data-aos="fade-up" data-aos-delay="450">
                        <div class="card-custom">
                            <div class="card-header-custom">
                                <h5 class="mb-0"><i class="fa-solid fa-user-plus me-2"></i>Interest Registrations</h5>
                            </div>
                            <div class="card-body-custom">
                                <div class="row">
                                    <div class="col-md-3 mb-4 mb-md-0">
                                        <div class="stat-widget h-100">
                                            <div class="stat-widget-icon accent">
                                                <i class="fa-solid fa-envelope-open-text"></i>
                                            </div>
                                            <div class="stat-widget-value"><?php echo number_format($totalInterest); ?></div>
                                            <div class="stat-widget-label">Total Registrations</div>
                                        </div>
                                    </div>
                                    <div class="col-md-9">
                                        <h6 class="mb-3">Recent Registrations</h6>
                                        <?php if (!empty($recentRegistrations)): ?>
                                            <div class="table-responsive">
                                                <table class="table table-custom">
                                                    <thead>
                                                        <tr>
                                                            <th>Name</th>
                                                            <th>Email</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($recentRegistrations as $registration): ?>
                                                            <tr>
                                                                <td><?php echo htmlspecialchars($registration['firstname'] . ' ' . $registration['surname']); ?></td>
                                                                <td><?php echo htmlspecialchars($registration['email']); ?></td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        <?php else: ?>
                                            <p class="text-muted mb-0">No registrations yet.</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Widgets -->
                <div class="row g-4">
                    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="500">
                        <div class="card-custom action-widget h-100">
                            <div class="card-body-custom text-center">
                                <div class="action-widget-icon primary mb-3">
                                    <i class="fa-solid fa-user-magnifying-glass"></i>
                                </div>
                                <h4 class="mb-3">Search Participant</h4>
                                <p class="text-muted mb-4">Find cyclists by name</p>
                                <a href="search_form.php" class="btn btn-custom-primary w-100">
                                    <i class="fa-solid fa-magnifying-glass me-2"></i>Search
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="600">
                        <div class="card-custom action-widget h-100">
                            <div class="card-body-custom text-center">
                                <div class="action-widget-icon secondary mb-3">
                                    <i class="fa-solid fa-building-magnifying-glass"></i>
                                </div>
                                <h4 class="mb-3">Search Club</h4>
                                <p class="text-muted mb-4">Find cycling clubs</p>
                                <a href="search_form.php" class="btn btn-custom-secondary w-100">
                                    <i class="fa-solid fa-magnifying-glass me-2"></i>Search
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="700">
                        <div class="card-custom action-widget h-100">
                            <div class="card-body-custom text-center">
                                <div class="action-widget-icon accent mb-3">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </div>
                                <h4 class="mb-3">Edit Participant Score</h4>
                                <p class="text-muted mb-4">Update participant scores</p>
                                <a href="view_edit_participant.php" class="btn btn-custom-outline w-100">
                                    <i class="fa-solid fa-pen me-2"></i>Edit
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="800">
                        <div class="card-custom action-widget h-100">
                            <div class="card-body-custom text-center">
                                <div class="action-widget-icon danger mb-3">
                                    <i class="fa-solid fa-trash-can"></i>
                                </div>
                                <h4 class="mb-3">Delete Participant</h4>
                                <p class="text-muted mb-4">Remove participants</p>
                                <a href="view_delete_participant.php" class="btn btn-danger w-100">
                                    <i class="fa-solid fa-trash-can me-2"></i>Delete
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <p class="text-white-50 mb-0">&copy; 2026 Cit-E Cycling. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 100
        });
    </script>
</body>
</html>