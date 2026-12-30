<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Update participant scores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container mt-5">
        <a href="view_participants_edit_delete.php" class="btn btn-link mb-3">
            <i class="fa-solid fa-arrow-left me-1"></i>Back to participants+
        </a>
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card-custom animate-fade-in-up" data-aos="fade-up" data-aos-duration="1000">
                    <div class="card-header-custom" data-aos="fade-down" data-aos-delay="200">
                        <div class="d-flex align-items-center">
                            <i class="fa-solid fa-pen-to-square me-3" style="font-size: 2rem;"></i>
                            <div>
                                <h3 class="mb-1">Update Participant Scores</h3>
                                <p class="mb-0 text-white-50">Edit power output and distance travelled</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body-custom">
                        <form action="edit_participant.php" method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="firstname" class="form-label text-muted">
                                        <i class="fa-solid fa-user me-1"></i>Firstname
                                    </label>
                                    <input type="text" class="form-control form-control-custom" 
                                           id="firstname" name="firstname" disabled value="<?php echo htmlspecialchars($firstname); ?>">
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label for="surname" class="form-label text-muted">
                                        <i class="fa-solid fa-user me-1"></i>Surname
                                    </label>
                                    <input type="text" class="form-control form-control-custom" 
                                           id="surname" name="surname" disabled value="<?php echo htmlspecialchars($surname); ?>">
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="power_output" class="form-label text-mutedfw-bold">
                                    <i class="fa-solid fa-bolt me-1"></i>Power Output (Watts) *
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fa-solid fa-bolt"></i>
                                    </span>
                                    <input type="number" step="0.01" class="form-control form-control-custom" 
                                           id="power_output" name="power_output" value="<?php echo htmlspecialchars($power_output); ?>" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="distance_travelled" class="form-label text-muted fw-bold">
                                    <i class="fa-solid fa-route me-1"></i>Distance Travelled (KM) *
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fa-solid fa-route"></i>
                                    </span>
                                    <input type="number" step="0.01" class="form-control form-control-custom" 
                                           id="distance_travelled" name="distance_travelled" value="<?php echo htmlspecialchars($distance); ?>" required>
                                </div>
                            </div>
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-custom-primary btn-lg">
                                    <i class="fa-solid fa-circle-check me-2"></i>Update Participant
                                </button>
                                <a href="view_participants_edit_delete.php" class="btn btn-outline-secondary">
                                    <i class="fa-solid fa-circle-xmark me-2"></i>Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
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

        // Form validation with shake animation
        const form = document.querySelector('form');
        const inputs = form.querySelectorAll('input[required]');

        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateInput(this);
            });

            input.addEventListener('input', function() {
                this.classList.remove('is-invalid', 'shake-animation');
                this.classList.add('is-valid');
            });
        });

        function validateInput(input) {
            if (!input.value.trim()) {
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
            let isValid = true;
            inputs.forEach(input => {
                if (!validateInput(input)) {
                    isValid = false;
                }
            });

            if (!isValid) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>