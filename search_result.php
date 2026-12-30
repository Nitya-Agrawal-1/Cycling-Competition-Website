<?php
session_start();
// Public search results page - no authentication required
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Search results</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-cycling sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="index.html">
                <i class="fa-solid fa-bicycle me-2"></i>
                <span>Cit-E <span class="text-success">Cycling</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.html">
                            <i class="fa-solid fa-house me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="search_form.php">
                            <i class="fa-solid fa-magnifying-glass me-1"></i>Search
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="bicycle-track"></div>
        <i class="fa-solid fa-bicycle bicycle-icon"></i>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid p-4" style="min-height: 100vh; background: var(--light-gray);">
        <div class="mb-4">
            <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
                <a href="admin_menu.php" class="text-decoration-none text-muted">
                    <i class="fa-solid fa-arrow-left-long me-2"></i>Back to Dashboard
                </a>
            <?php else: ?>
                <a href="search_form.php" class="text-decoration-none text-muted">
                    <i class="fa-solid fa-arrow-left-long me-2"></i>Back to Search
                </a>
            <?php endif; ?>
        </div>
                <?php
                include 'dbconnect.php';
                
                $errors = [];
                
                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                    try {
                        $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                        
                        //checking which form has been posted
                        if (isset($_POST['participant']) && $_POST['participant'] == "1") {
                            // Participant search
                            if (empty($_POST['firstname'])) {
                                $errors[] = "Search term is required";
                            } else {
                                $searchValue = trim($_POST['firstname']);
                                $searchTerm = '%' . $searchValue . '%';
                                $stmt = $conn->prepare("SELECT p.*, c.name as club_name FROM participant p LEFT JOIN club c ON p.club_id = c.id WHERE p.firstname LIKE :search OR p.surname LIKE :search OR CONCAT(p.firstname, ' ', p.surname) LIKE :search OR CONCAT(p.surname, ' ', p.firstname) LIKE :search ORDER BY p.surname ASC");
                                $stmt->bindParam(':search', $searchTerm);
                                $stmt->execute();
                                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                
                                echo '<div class="mb-4">';
                                echo '<h2 class="section-title mb-2">Participant Search Results</h2>';
                                echo '<p class="text-muted">Found ' . count($results) . ' participant(s)</p>';
                                echo '</div>';
                                
                                if (count($results) > 0) {
                                    echo '<div class="card-custom animate-fade-in-up" data-aos="fade-up" data-aos-duration="1000">';
                                    echo '<div class="card-body-custom p-0">';
                                    echo '<div class="table-responsive">';
                                    echo '<table class="table table-custom mb-0">';
                                    echo '<thead>';
                                    echo '<tr>';
                                    echo '<th>ID</th>';
                                    echo '<th>Name</th>';
                                    echo '<th>Email</th>';
                                    echo '<th>Power Output</th>';
                                    echo '<th>Distance</th>';
                                    echo '<th>Club</th>';
                                    echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                    
                                    foreach ($results as $row) {
                                        echo '<tr>';
                                        echo '<td><span class="badge bg-secondary">#' . htmlspecialchars($row['id']) . '</span></td>';
                                        echo '<td>';
                                        echo '<div class="d-flex align-items-center">';
                                        echo '<div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px;">';
                                        echo '<i class="fa-solid fa-user text-primary"></i>';
                                        echo '</div>';
                                        echo '<div class="fw-bold">' . htmlspecialchars($row['firstname']) . ' ' . htmlspecialchars($row['surname']) . '</div>';
                                        echo '</div>';
                                        echo '</td>';
                                        echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                                        echo '<td><span class="badge bg-info">' . htmlspecialchars($row['power_output']) . ' W</span></td>';
                                        echo '<td><span class="badge bg-success">' . htmlspecialchars($row['distance']) . ' KM</span></td>';
                                        echo '<td>' . htmlspecialchars($row['club_name'] ?? '<span class="text-muted">N/A</span>') . '</td>';
                                        echo '</tr>';
                                    }
                                    
                                    echo '</tbody>';
                                    echo '</table>';
                                    echo '</div>';
                                    echo '</div>';
                                    echo '</div>';
                                } else {
                                    echo '<div class="card-custom p-5 text-center animate-fade-in-up" data-aos="fade-up" data-aos-duration="1000">';
                                    echo '<i class="fa-solid fa-magnifying-glass" style="font-size: 4rem; color: var(--gray-400);"></i>';
                                    echo '<h4 class="mt-3 text-muted">No Participants Found</h4>';
                                    echo '<p class="text-muted">No participants match your search criteria.</p>';
                                    echo '<a href="search_form.php" class="btn btn-custom-primary mt-3">Try Another Search</a>';
                                    echo '</div>';
                                }
                            }
                        }
                        else if (isset($_POST['club'])) {
                            // Club search
                            if (empty($_POST['club'])) {
                                $errors[] = "Club name is required";
                            } else {
                                $searchTerm = '%' . $_POST['club'] . '%';
                                $stmt = $conn->prepare("SELECT * FROM club WHERE name LIKE :search");
                                $stmt->bindParam(':search', $searchTerm);
                                $stmt->execute();
                                $clubs = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                
                                echo '<div class="mb-4">';
                                echo '<h2 class="section-title mb-2">Club Search Results</h2>';
                                echo '<p class="text-muted">Found ' . count($clubs) . ' club(s)</p>';
                                echo '</div>';
                                
                                if (count($clubs) > 0) {
                                    foreach ($clubs as $club) {
                                        echo '<div class="card-custom mb-4 animate-fade-in-up" data-aos="fade-up" data-aos-duration="1000">';
                                        echo '<div class="card-header-custom">';
                                        echo '<div class="d-flex align-items-center justify-content-between">';
                                        echo '<div>';
                                        echo '<h3 class="mb-1">' . htmlspecialchars($club['name']) . '</h3>';
                                        echo '<p class="mb-0"><i class="fa-solid fa-location-dot me-1"></i>' . htmlspecialchars($club['location']) . '</p>';
                                        echo '</div>';
                                        echo '<i class="fa-solid fa-building" style="font-size: 3rem; opacity: 0.3;"></i>';
                                        echo '</div>';
                                        echo '</div>';
                                        echo '<div class="card-body-custom">';
                                        
                                        // Get club members and calculate statistics
                                        $stmt = $conn->prepare("SELECT * FROM participant WHERE club_id = :club_id");
                                        $stmt->bindParam(':club_id', $club['id']);
                                        $stmt->execute();
                                        $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                        
                                        if (count($members) > 0) {
                                            // Calculate SUM and AVG using SQL
                                            $stmt = $conn->prepare("SELECT SUM(power_output) as total_power, SUM(distance) as total_distance, AVG(power_output) as avg_power, AVG(distance) as avg_distance FROM participant WHERE club_id = :club_id");
                                            $stmt->bindParam(':club_id', $club['id']);
                                            $stmt->execute();
                                            $stats = $stmt->fetch(PDO::FETCH_ASSOC);
                                            
                                            echo '<h4 class="mb-4"><i class="fa-solid fa-chart-line me-2" style="color: var(--electric-blue);"></i>Club Statistics</h4>';
                                            echo '<div class="row g-3 mb-4">';
                                            echo '<div class="col-md-6 col-lg-3">';
                                            echo '<div class="stat-widget">';
                                            echo '<div class="stat-widget-icon secondary">';
                                            echo '<i class="fa-solid fa-route"></i>';
                                            echo '</div>';
                                            echo '<div class="stat-widget-value">' . htmlspecialchars(number_format($stats['total_distance'], 2)) . '</div>';
                                            echo '<div class="stat-widget-label">Total Distance (KM)</div>';
                                            echo '</div>';
                                            echo '</div>';
                                            echo '<div class="col-md-6 col-lg-3">';
                                            echo '<div class="stat-widget">';
                                            echo '<div class="stat-widget-icon primary">';
                                            echo '<i class="fa-solid fa-bolt"></i>';
                                            echo '</div>';
                                            echo '<div class="stat-widget-value">' . htmlspecialchars(number_format($stats['total_power'], 2)) . '</div>';
                                            echo '<div class="stat-widget-label">Total Power (W)</div>';
                                            echo '</div>';
                                            echo '</div>';
                                            echo '<div class="col-md-6 col-lg-3">';
                                            echo '<div class="stat-widget">';
                                            echo '<div class="stat-widget-icon accent">';
                                            echo '<i class="fa-solid fa-gauge"></i>';
                                            echo '</div>';
                                            echo '<div class="stat-widget-value">' . htmlspecialchars(number_format($stats['avg_distance'], 2)) . '</div>';
                                            echo '<div class="stat-widget-label">Avg Distance (KM)</div>';
                                            echo '</div>';
                                            echo '</div>';
                                            echo '<div class="col-md-6 col-lg-3">';
                                            echo '<div class="stat-widget">';
                                            echo '<div class="stat-widget-icon primary">';
                                            echo '<i class="fa-solid fa-bolt"></i>';
                                            echo '</div>';
                                            echo '<div class="stat-widget-value">' . htmlspecialchars(number_format($stats['avg_power'], 2)) . '</div>';
                                            echo '<div class="stat-widget-label">Avg Power (W)</div>';
                                            echo '</div>';
                                            echo '</div>';
                                            echo '</div>';
                                            
                                            echo '<h4 class="mb-3"><i class="fa-solid fa-users me-2" style="color: var(--lime-green);"></i>Club Members (' . count($members) . ')</h4>';
                                            echo '<div class="table-responsive">';
                                            echo '<table class="table table-custom mb-0">';
                                            echo '<thead>';
                                            echo '<tr>';
                                            echo '<th>Name</th>';
                                            echo '<th>Email</th>';
                                            echo '<th>Power Output</th>';
                                            echo '<th>Distance</th>';
                                            echo '</tr>';
                                            echo '</thead>';
                                            echo '<tbody>';
                                            
                                            foreach ($members as $member) {
                                                echo '<tr>';
                                                echo '<td>';
                                                echo '<div class="d-flex align-items-center">';
                                                echo '<div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">';
                                                echo '<i class="fa-solid fa-user text-primary"></i>';
                                                echo '</div>';
                                                echo '<div class="fw-bold">' . htmlspecialchars($member['firstname']) . ' ' . htmlspecialchars($member['surname']) . '</div>';
                                                echo '</div>';
                                                echo '</td>';
                                                echo '<td>' . htmlspecialchars($member['email']) . '</td>';
                                                echo '<td><span class="badge bg-info">' . htmlspecialchars($member['power_output']) . ' W</span></td>';
                                                echo '<td><span class="badge bg-success">' . htmlspecialchars($member['distance']) . ' KM</span></td>';
                                                echo '</tr>';
                                            }
                                            
                                            echo '</tbody>';
                                            echo '</table>';
                                            echo '</div>';
                                        } else {
                                            echo '<div class="alert alert-custom-warning">';
                                            echo '<i class="fa-solid fa-circle-exclamation me-2"></i>';
                                            echo 'No members found for this club.';
                                            echo '</div>';
                                        }
                                        
                                        echo '</div>';
                                        echo '</div>';
                                    }
                                } else {
                                    echo '<div class="card-custom p-5 text-center animate-fade-in-up" data-aos="fade-up" data-aos-duration="1000">';
                                    echo '<i class="fa-solid fa-building" style="font-size: 4rem; color: var(--gray-400);"></i>';
                                    echo '<h4 class="mt-3 text-muted">No Clubs Found</h4>';
                                    echo '<p class="text-muted">No clubs match your search criteria.</p>';
                                    echo '<a href="search_form.php" class="btn btn-custom-primary mt-3">Try Another Search</a>';
                                    echo '</div>';
                                }
                            }
                        }
                        else {
                            $errors[] = "Invalid search type";
                        }
                    }
                    catch(PDOException $e)
                        {
                            $errors[] = "Database error: " . $e->getMessage();
                        }
                } else {
                    $errors[] = "Please submit a search form";
                }
                
                if (!empty($errors)) {
                    echo '<div class="alert alert-custom-danger animate-fade-in-up" data-aos="fade-up" data-aos-duration="1000">';
                    echo '<i class="fa-solid fa-triangle-exclamation me-2"></i>';
                    echo '<strong>Search Error</strong>';
                    echo '<ul class="mb-0 mt-2">';
                    foreach ($errors as $error) {
                        echo '<li>' . htmlspecialchars($error) . '</li>';
                    }
                    echo '</ul>';
                    echo '</div>';
                }
                ?>
            </div>
    </div>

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