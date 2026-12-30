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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Delete Participants</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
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
                        <a class="nav-link" href="admin_menu.php">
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
                        <a class="nav-link active" href="view_delete_participant.php">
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
                <div class="mb-4 d-flex justify-content-between align-items-center" data-aos="fade-up">
                    <div>
                        <a href="admin_menu.php" class="text-decoration-none text-muted">
                            <i class="fa-solid fa-arrow-left-long me-2"></i>Back to Dashboard
                        </a>
                        <h1 class="section-title mb-2 mt-2">Delete Participants</h1>
                        <p class="text-muted">Remove participants from the competition</p>
                    </div>
                </div>

                <?php
                // Success or error alerts from CRUD operations
                if (isset($_GET['status'])) {
                    if ($_GET['status'] === 'deleted') {
                        echo '<div class="alert alert-success alert-dismissible fade show" role="alert" data-aos="fade-down">';
                        echo '<i class="fa-solid fa-circle-check me-2"></i>Participant has been successfully deleted from the database.';
                        echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                        echo '</div>';
                    }
                }
                ?>

                <!-- Delete Participants Section -->
                <div class="mb-5">
                    <div class="card-custom animate-fade-in-up" data-aos="fade-up" data-aos-duration="1000">
                        <div class="card-header-custom bg-danger" data-aos="fade-down" data-aos-delay="300">
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-trash-can me-3" style="font-size: 1.5rem;"></i>
                                <div>
                                    <h3 class="mb-1">Delete Participants</h3>
                                    <p class="mb-0 text-white-50">Remove participants from the competition</p>
                                </div>
                            </div>
                        </div>
                        <div class="card-body-custom">
                            <div class="alert alert-custom-warning mb-4">
                                <i class="fa-solid fa-triangle-exclamation me-2"></i>
                                <strong>Warning:</strong> Deleting a participant is permanent and cannot be undone.
                            </div>
                            <?php
                            include 'dbconnect.php';
                            try {
                                $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                                
                                // SELECT - view the participants with links to delete them
                                $stmt = $conn->prepare("SELECT p.*, c.name as club_name FROM participant p LEFT JOIN club c ON p.club_id = c.id ORDER BY p.surname ASC");
                                $stmt->execute();
                                $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                
                                if (count($participants) > 0) {
                                    echo '<div class="table-responsive">';
                                    echo '<table class="table table-hover table-striped align-middle">';
                                    echo '<thead class="table-dark">';
                                    echo '<tr>';
                                    echo '<th>ID</th>';
                                    echo '<th>Name</th>';
                                    echo '<th>Email</th>';
                                    echo '<th>Club</th>';
                                    echo '<th>Power Output (W)</th>';
                                    echo '<th>Distance (KM)</th>';
                                    echo '<th class="text-center">Actions</th>';
                                    echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                    
                                    foreach ($participants as $participant) {
                                        echo '<tr>';
                                        echo '<td><span class="badge bg-secondary">#' . htmlspecialchars($participant['id']) . '</span></td>';
                                        echo '<td>';
                                        echo '<div class="d-flex align-items-center">';
                                        echo '<div class="bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px;">';
                                        echo '<i class="fa-solid fa-user text-danger"></i>';
                                        echo '</div>';
                                        echo '<div class="fw-bold">' . htmlspecialchars($participant['firstname']) . ' ' . htmlspecialchars($participant['surname']) . '</div>';
                                        echo '</div>';
                                        echo '</td>';
                                        echo '<td>' . htmlspecialchars($participant['email']) . '</td>';
                                        echo '<td>' . htmlspecialchars($participant['club_name'] ?? '<span class="text-muted">N/A</span>') . '</td>';
                                        echo '<td><span class="badge bg-info">' . htmlspecialchars($participant['power_output']) . ' W</span></td>';
                                        echo '<td><span class="badge bg-success">' . htmlspecialchars($participant['distance']) . ' KM</span></td>';
                                        echo '<td class="text-center">';
                                        echo '<button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal' . htmlspecialchars($participant['id']) . '">';
                                        echo '<i class="fa-solid fa-trash-can me-1"></i>Delete';
                                        echo '</button>';
                                        echo '</td>';
                                        echo '</tr>';
                                    }
                                    
                                    echo '</tbody>';
                                    echo '</table>';
                                    echo '</div>';
                                } else {
                                    echo '<div class="p-5 text-center">';
                                    echo '<i class="fa-solid fa-users" style="font-size: 4rem; color: var(--gray-400);"></i>';
                                    echo '<h4 class="mt-3 text-muted">No Participants Found</h4>';
                                    echo '<p class="text-muted">There are currently no participants in the system.</p>';
                                    echo '</div>';
                                }
                                }
                            catch(PDOException $e)
                                {
                                echo '<div class="alert alert-custom-danger">';
                                echo '<i class="fa-solid fa-triangle-exclamation me-2"></i>';
                                echo 'Error: ' . htmlspecialchars($e->getMessage());
                                echo '</div>';
                                }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modals -->
    <?php
    include 'dbconnect.php';
    try {
        $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $query = "SELECT p.id, p.firstname, p.surname FROM participant p ORDER BY p.surname ASC";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($participants as $row) {
            $fullName = $row['firstname'] . ' ' . $row['surname'];
            echo '<div class="modal fade" id="deleteModal' . htmlspecialchars($row['id']) . '" tabindex="-1" aria-labelledby="deleteModalLabel' . htmlspecialchars($row['id']) . '" aria-hidden="true">';
            echo '<div class="modal-dialog modal-dialog-centered">';
            echo '<div class="modal-content">';
            echo '<div class="modal-header">';
            echo '<h5 class="modal-title" id="deleteModalLabel' . htmlspecialchars($row['id']) . '"><i class="fa-solid fa-triangle-exclamation text-danger me-2"></i>Confirm Deletion</h5>';
            echo '<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>';
            echo '</div>';
            echo '<div class="modal-body">';
            echo '<p>Are you sure you want to permanently delete participant <strong>' . htmlspecialchars($fullName) . '</strong>?</p>';
            echo '<p class="text-muted small">This action cannot be undone.</p>';
            echo '<div class="mb-3">';
            echo '<label for="confirmDelete' . htmlspecialchars($row['id']) . '" class="form-label">Type <strong>yes</strong> to confirm deletion:</label>';
            echo '<input type="text" class="form-control" id="confirmDelete' . htmlspecialchars($row['id']) . '" placeholder="Type yes" oninput="checkDeleteConfirmation(this, ' . htmlspecialchars($row['id']) . ')">';
            echo '</div>';
            echo '</div>';
            echo '<div class="modal-footer">';
            echo '<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>';
            echo '<a href="delete.php?id=' . htmlspecialchars($row['id']) . '" class="btn btn-danger" id="deleteBtn' . htmlspecialchars($row['id']) . '" style="pointer-events: none; opacity: 0.5;"><i class="fa-solid fa-trash-can me-1"></i>Delete</a>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
        }
    } catch(PDOException $e) {
        // Handle error silently for modals
    }
    ?>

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

        function checkDeleteConfirmation(input, id) {
            const deleteBtn = document.getElementById('deleteBtn' + id);
            if (input.value.toLowerCase() === 'yes') {
                deleteBtn.style.pointerEvents = 'auto';
                deleteBtn.style.opacity = '1';
            } else {
                deleteBtn.style.pointerEvents = 'none';
                deleteBtn.style.opacity = '0.5';
            }
        }
    </script>
</body>
</html>
