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
    <title>Delete participant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container mt-5">
<a href="view_participants_edit_delete.php" class="btn btn-link mb-3">
    <i class="fa-solid fa-arrow-left me-1"></i>Back to participants
</a>
    <?php
    include 'dbconnect.php';

    $errors = [];
    $success = false;
    $participant = null;

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Process deletion after confirmation
        if (!isset($_POST['id']) || empty($_POST['id'])) {
            $errors[] = "Participant ID is required";
        }

        // Validate the "yes" confirmation
        if (!isset($_POST['confirm']) || strtolower(trim($_POST['confirm'])) !== 'yes') {
            $errors[] = "You must type 'yes' to confirm the deletion.";
        }

        if (empty($errors)) {
            try {
                $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                // Get participant info for display
                $stmt = $conn->prepare("SELECT * FROM participant WHERE id = :id");
                $stmt->bindParam(':id', $_POST['id']);
                $stmt->execute();
                $participant = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($participant) {
                    // DELETE the participant
                    $stmt = $conn->prepare("DELETE FROM participant WHERE id = :id");
                    $stmt->bindParam(':id', $_POST['id']);
                    $stmt->execute();
                    $success = true;
                } else {
                    $errors[] = "Participant not found";
                }
            }
            catch(PDOException $e)
                {
                    $errors[] = "Database error: " . $e->getMessage();
                }
        }
    } else {
        // Show confirmation form
        if (!isset($_GET['id']) || empty($_GET['id'])) {
            $errors[] = "Participant ID is required";
        } else {
            try {
                $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                // Get participant info for display
                $stmt = $conn->prepare("SELECT * FROM participant WHERE id = :id");
                $stmt->bindParam(':id', $_GET['id']);
                $stmt->execute();
                $participant = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (!$participant) {
                    $errors[] = "Participant not found";
                }
            }
            catch(PDOException $e)
                {
                    $errors[] = "Database error: " . $e->getMessage();
                }
        }
    }

    if ($success) {
        echo '<div class="card-custom animate-fade-in-up" data-aos="fade-up" data-aos-duration="1000">';
        echo '<div class="card-body-custom text-center p-5">';
        echo '<div class="mb-4">';
        echo '<i class="fa-solid fa-trash-can-check" style="font-size: 4rem; color: var(--lime-green);"></i>';
        echo '</div>';
        echo '<h3 class="mb-3">Deletion Successful!</h3>';
        echo '<p class="text-muted mb-2">Participant <strong>' . htmlspecialchars($participant['firstname'] . ' ' . $participant['surname']) . '</strong> has been deleted successfully.</p>';
        echo '<hr class="my-4">';
        echo '<a href="view_participants_edit_delete.php" class="btn btn-custom-primary btn-lg">';
        echo '<i class="fa-solid fa-arrow-right me-2"></i>Return to Participants';
        echo '</a>';
        echo '</div>';
        echo '</div>';
    } elseif (!empty($errors)) {
        echo '<div class="card-custom animate-fade-in-up" data-aos="fade-up" data-aos-duration="1000">';
        echo '<div class="card-body-custom p-5">';
        echo '<div class="mb-4">';
        echo '<i class="fa-solid fa-triangle-exclamation" style="font-size: 4rem; color: var(--electric-blue);"></i>';
        echo '</div>';
        echo '<h3 class="mb-3">Error</h3>';
        echo '<ul class="text-danger mb-4">';
        foreach ($errors as $error) {
            echo '<li>' . htmlspecialchars($error) . '</li>';
        }
        echo '</ul>';
        echo '<hr class="my-4">';
        echo '<a href="view_participants_edit_delete.php" class="btn btn-outline-danger btn-lg">';
        echo '<i class="fa-solid fa-arrow-right me-2"></i>Return to Participants';
        echo '</a>';
        echo '</div>';
        echo '</div>';
    } else {
        // Show confirmation form
        ?>
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card-custom animate-fade-in-up" data-aos="fade-up" data-aos-duration="1000">
                    <div class="card-header-custom bg-danger" data-aos="fade-down" data-aos-delay="200">
                        <div class="d-flex align-items-center">
                            <i class="fa-solid fa-triangle-exclamation me-3" style="font-size: 2rem;"></i>
                            <div>
                                <h3 class="mb-1">Delete Participant</h3>
                                <p class="mb-0 text-white-50">This action cannot be undone</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body-custom">
                        <div class="alert alert-custom-danger mb-4">
                            <i class="fa-solid fa-circle-exclamation me-2"></i>
                            <strong>Warning:</strong> You are about to delete this participant permanently.
                        </div>
                        
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h5 class="mb-3">Participant Details</h5>
                                <p><strong>Name:</strong> <?php echo htmlspecialchars($participant['firstname'] . ' ' . $participant['surname']); ?></p>
                                <p><strong>Email:</strong> <?php echo htmlspecialchars($participant['email']); ?></p>
                                <p><strong>Power Output:</strong> <?php echo htmlspecialchars($participant['power_output']); ?> W</p>
                                <p><strong>Distance:</strong> <?php echo htmlspecialchars($participant['distance']); ?> KM</p>
                            </div>
                        </div>
                        
                                        <form method="POST" novalidate>
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($participant['id']); ?>">
                            <div class="mb-4">
                                <label for="confirm" class="form-label fw-bold">
                                    Type <span class="text-danger">"yes"</span> to confirm deletion:
                                </label>
                                <input type="text" class="form-control form-control-custom" 
                                       id="confirm" name="confirm" placeholder="Type 'yes' to confirm" required autocomplete="off">
                                <div class="form-text text-muted">
                                    This is a required step to prevent accidental deletions.
                                </div>
                                <div class="invalid-feedback mt-2">
                                    Please type <strong>yes</strong> exactly to continue.
                                </div>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-danger btn-lg">
                                    <i class="fa-solid fa-trash me-2"></i>Confirm Delete
                                </button>
                                <a href="view_participants_edit_delete.php" class="btn btn-outline-secondary btn-lg">
                                    <i class="fa-solid fa-circle-xmark me-2"></i>Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
    ?>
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

    // Form validation with shake animation
    const form = document.querySelector('form');
    if (form) {
        const confirmInput = document.getElementById('confirm');
        
        confirmInput.addEventListener('blur', function() {
            validateConfirm(this);
        });

        confirmInput.addEventListener('input', function() {
            this.classList.remove('is-invalid', 'shake-animation');
            if (this.value.toLowerCase() === 'yes') {
                this.classList.add('is-valid');
            }
        });

        function validateConfirm(input) {
            if (!input.value.trim()) {
                input.classList.add('is-invalid', 'shake-animation');
                input.classList.remove('is-valid');
                setTimeout(() => {
                    input.classList.remove('shake-animation');
                }, 500);
                return false;
            }

            if (input.value.toLowerCase() !== 'yes') {
                input.classList.add('is-invalid', 'shake-animation');
                input.classList.remove('is-valid');
                setTimeout(() => {
                    input.classList.remove('shake-animation');
                }, 500);
                return false;
            }

            input.classList.remove('is-invalid');
            input.classList.add('is-valid');
            return true;
        }

        form.addEventListener('submit', function(e) {
            if (!validateConfirm(confirmInput)) {
                e.preventDefault();
            }
        });
    }
</script>
</body>
</html>