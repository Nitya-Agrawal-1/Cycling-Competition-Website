<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body class="bg-gradient-dark">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-cycling">
        <div class="container">
            <a class="navbar-brand" href="index.html">
                <i class="fa-solid fa-bicycle me-2"></i>Cit-E Cycling
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="index.html">
                            <i class="fa-solid fa-house me-1"></i>Home
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="bicycle-track"></div>
        <i class="fa-solid fa-bicycle bicycle-icon"></i>
    </nav>

    <!-- Login Section -->
    <section class="section-padding d-flex align-items-center" style="min-height: calc(100vh - 80px);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-7">
                    <div class="glass-card p-5 animate-fade-in-up">
                        <?php
                        include 'dbconnect.php';
                        
                        $errors = [];
                        
                        if ($_SERVER['REQUEST_METHOD'] == 'POST'){
                            // Server-side validation
                            if (empty($_POST['username'])) {
                                $errors[] = "Username is required";
                            }
                            if (empty($_POST['password'])) {
                                $errors[] = "Password is required";
                            }
                            
                            if (empty($errors)) {
                                try {
                                    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                                    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                                    
                                    // Prepared statement to prevent SQL injection
                                    $stmt = $conn->prepare("SELECT * FROM user WHERE username = :username AND password = :password");
                                    $stmt->bindParam(':username', $_POST['username']);
                                    $stmt->bindParam(':password', $_POST['password']);
                                    $stmt->execute();
                                    
                                    $user = $stmt->fetch(PDO::FETCH_ASSOC);
                                    
                                    if ($user) {
                                        // Set session variables
                                        $_SESSION['user_id'] = $user['id'];
                                        $_SESSION['username'] = $user['username'];
                                        $_SESSION['logged_in'] = true;
                                        
                                        // Redirect to admin menu
                                        header("Location: admin_menu.php");
                                        exit();
                                    } else {
                                        $errors[] = "Invalid username or password";
                                    }
                                }
                                catch(PDOException $e) {
                                    $errors[] = "Database error: " . $e->getMessage();
                                }
                            }
                        }
                        else{
                            header("Location: admin_login.html");
                            exit();
                        }
                        ?>
                        
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-custom-danger mb-4">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                <strong>Login Failed</strong>
                                <ul class="mb-0 mt-2">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <hr>
                                <a href="admin_login.html" class="btn btn-outline-danger">Try Again</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>