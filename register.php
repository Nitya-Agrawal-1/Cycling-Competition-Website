<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register your interest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body class="bg-gradient-primary">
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

    <!-- Registration Section -->
    <section class="section-padding d-flex align-items-center" style="min-height: calc(100vh - 80px);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8">
                    <div class="glass-card p-5 animate-fade-in-up">
                        <?php
                        //including connection variables  
                        include 'dbconnect.php';

                        $errors = [];
                        $success = false;

                        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                            // Server-side validation
                            if (empty($_POST['firstname'])) {
                                $errors[] = "Firstname is required";
                            }
                            if (empty($_POST['surname'])) {
                                $errors[] = "Surname is required";
                            }
                            if (empty($_POST['email'])) {
                                $errors[] = "Email is required";
                            } elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
                                $errors[] = "Invalid email format";
                            }
                            if (empty($_POST['terms'])) {
                                $errors[] = "You must accept the terms and conditions";
                            }

                            if (empty($errors)) {
                                try {
                                    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                                    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                                    
                                    // Check if email already exists
                                    $stmt = $conn->prepare("SELECT id FROM interest WHERE email = :email");
                                    $stmt->bindParam(':email', $_POST['email']);
                                    $stmt->execute();
                                    
                                    if ($stmt->fetch()) {
                                        $errors[] = "This email is already registered. Please use a different email.";
                                    } else {
                                        // Prepared statement to prevent SQL injection
                                        $stmt = $conn->prepare("INSERT INTO interest (firstname, surname, email, terms) VALUES (:firstname, :surname, :email, :terms)");
                                        
                                        $terms = 1;
                                        $stmt->bindParam(':firstname', $_POST['firstname']);
                                        $stmt->bindParam(':surname', $_POST['surname']);
                                        $stmt->bindParam(':email', $_POST['email']);
                                        $stmt->bindParam(':terms', $terms);
                                        
                                        $stmt->execute();
                                        $success = true;
                                    }
                                }
                                catch(PDOException $e) {
                                    $errors[] = "Database error: " . $e->getMessage();
                                }
                            }
                        }
                        ?>

                        <?php if ($success): ?>
                            <div class="text-center">
                                <div class="mb-4">
                                    <i class="fa-solid fa-circle-check" style="font-size: 4rem; color: var(--success);"></i>
                                </div>
                                <h2 class="text-white mb-2">Registration Successful!</h2>
                                <p class="text-white-50 mb-4">Your interest has been registered successfully.</p>
                                <a href="index.html" class="btn btn-custom-secondary btn-lg">
                                    <i class="fa-solid fa-house me-2"></i>Return to Home
                                </a>
                            </div>
                        <?php else: ?>
                            <?php if (!empty($errors)): ?>
                                <div class="alert alert-custom-danger mb-4">
                                    <i class="fa-solid fa-triangle-exclamation me-2"></i>
                                    <strong>Registration Failed</strong>
                                    <ul class="mb-0 mt-2">
                                        <?php foreach ($errors as $error): ?>
                                            <li><?php echo htmlspecialchars($error); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <hr>
                                    <a href="register_form.html" class="btn btn-outline-danger">Try Again</a>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-custom-warning mb-4">
                                    <i class="fa-solid fa-circle-info me-2"></i>
                                    <strong>Please submit the registration form.</strong>
                                    <div class="mt-3">
                                        <a href="register_form.html" class="btn btn-outline-warning">Go to Registration Form</a>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
