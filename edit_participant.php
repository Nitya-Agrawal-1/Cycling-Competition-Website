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
    <title>Update participants score</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container mt-5">
<a href="view_participants_edit_delete.php" class="btn btn-link mb-3">
    <i class="bi bi-arrow-left me-1"></i>Back to participants
</a>
    <?php
        
        //including connection variables   
        include 'dbconnect.php';

        $errors = [];
        $success = false;

        try {
            if($_SERVER['REQUEST_METHOD'] == 'POST') //has the user submitted the form and edited the participant
            {
                // UPDATE section
                // Server-side validation
                if (empty($_POST['id'])) {
                    $errors[] = "Participant ID is missing";
                }
                if (!isset($_POST['power_output']) || $_POST['power_output'] === '') {
                    $errors[] = "Power output is required";
                } elseif (!is_numeric($_POST['power_output'])) {
                    $errors[] = "Power output must be a number";
                }
                if (!isset($_POST['distance_travelled']) || $_POST['distance_travelled'] === '') {
                    $errors[] = "Distance travelled is required";
                } elseif (!is_numeric($_POST['distance_travelled'])) {
                    $errors[] = "Distance travelled must be a number";
                }

                if (empty($errors)) {
                    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    
                    // Prepared statement to prevent SQL injection
                    $stmt = $conn->prepare("UPDATE participant SET power_output = :power_output, distance = :distance WHERE id = :id");
                    $stmt->bindParam(':power_output', $_POST['power_output']);
                    $stmt->bindParam(':distance', $_POST['distance_travelled']);
                    $stmt->bindParam(':id', $_POST['id']);
                    $stmt->execute();
                    
                    $success = true;
                }
                
                if ($success) {
                    echo '<div class="card-custom animate-fade-in-up">';
                    echo '<div class="card-body-custom text-center p-5">';
                    echo '<div class="mb-4">';
                    echo '<i class="bi bi-check-circle-fill" style="font-size: 4rem; color: var(--success);"></i>';
                    echo '</div>';
                    echo '<h3 class="mb-3">Update Successful!</h3>';
                    echo '<p class="text-muted mb-4">Participant scores have been updated successfully.</p>';
                    echo '<a href="view_participants_edit_delete.php" class="btn btn-custom-primary btn-lg">';
                    echo '<i class="bi bi-arrow-right me-2"></i>Return to Participants';
                    echo '</a>';
                    echo '</div>';
                    echo '</div>';
                } else {
                    echo '<div class="card-custom animate-fade-in-up">';
                    echo '<div class="card-body-custom p-5">';
                    echo '<div class="mb-4">';
                    echo '<i class="bi bi-exclamation-triangle-fill" style="font-size: 4rem; color: var(--danger);"></i>';
                    echo '</div>';
                    echo '<h3 class="mb-3">Update Failed</h3>';
                    echo '<ul class="text-danger mb-4">';
                    foreach ($errors as $error) {
                        echo '<li>' . htmlspecialchars($error) . '</li>';
                    }
                    echo '</ul>';
                    echo '<a href="view_participants_edit_delete.php" class="btn btn-outline-danger btn-lg">';
                    echo '<i class="bi bi-arrow-right me-2"></i>Return to Participants';
                    echo '</a>';
                    echo '</div>';
                    echo '</div>';
                }
            }
            else{
                // SELECT section
                if (!isset($_GET['id']) || empty($_GET['id'])) {
                    echo '<div class="alert alert-custom-danger animate-fade-in-up">';
                    echo '<i class="bi bi-exclamation-triangle me-2"></i>';
                    echo 'Participant ID is required.';
                    echo '</div>';
                    echo '<a href="view_participants_edit_delete.php" class="btn btn-custom-primary">Return to participants</a>';
                } else {
                    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                    $stmt = $conn->prepare("SELECT * FROM participant WHERE id = :id");
                    $stmt->bindParam(':id', $_GET['id']);
                    $stmt->execute();
                    $participant = $stmt->fetch(PDO::FETCH_ASSOC);

                    if ($participant) {
                        $id = $participant['id'];
                        $firstname = $participant['firstname'];
                        $surname = $participant['surname'];
                        $power_output = $participant['power_output'];
                        $distance = $participant['distance'];
                        include "edit_participant_form.php";
                    } else {
                        echo '<div class="card-custom p-5 text-center animate-fade-in-up">';
                        echo '<i class="bi bi-person-x" style="font-size: 4rem; color: var(--gray-400);"></i>';
                        echo '<h4 class="mt-3 text-muted">Participant Not Found</h4>';
                        echo '<p class="text-muted">The participant you are looking for does not exist.</p>';
                        echo '<a href="view_participants_edit_delete.php" class="btn btn-custom-primary mt-3">Return to participants</a>';
                        echo '</div>';
                    }
                }
            }
        }
        catch(PDOException $e)
            {
                echo '<div class="alert alert-custom-danger animate-fade-in-up">';
                echo '<i class="bi bi-exclamation-triangle me-2"></i>';
                echo 'Error: ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }
        ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
            /**
            * For the brave souls who get this far: You are the chosen ones,
            * the valiant knights of programming who toil away, without rest,
            * fixing our most awful code. To you, true saviors, kings of men,
            * I say this: never gonna give you up, never gonna let you down,
            * never gonna run around and desert you. Never gonna make you cry,
            * never gonna say goodbye. Never gonna tell a lie and hurt you.
            */
        ?>


</body>
</html>