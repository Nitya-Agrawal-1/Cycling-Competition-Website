<?php
session_start();
// Public search page - no authentication required
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Search for participants or clubs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <style>
        .autocomplete-suggestions {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid var(--gray-300);
            border-radius: 0 0 12px 12px;
            max-height: 200px;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            display: none;
        }
        
        .autocomplete-suggestions.show {
            display: block;
        }
        
        .autocomplete-suggestions .suggestion-item {
            padding: 10px 15px;
            cursor: pointer;
            transition: background 0.2s ease;
        }
        
        .autocomplete-suggestions .suggestion-item:hover,
        .autocomplete-suggestions .suggestion-item.active {
            background: var(--gray-100);
        }
        
        .input-group {
            position: relative;
        }

        .loading-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--dark-navy) 0%, var(--gray-900) 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        .loading-screen.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loading-icon i {
            font-size: 4rem;
            color: var(--lime-green);
            animation: spin 1.5s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .loading-text {
            color: var(--white);
            font-size: 1.5rem;
            font-weight: 600;
            margin-top: 2rem;
            letter-spacing: 2px;
        }

        .shake {
            animation: shake 0.5s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-10px); }
            20%, 40%, 60%, 80% { transform: translateX(10px); }
        }
    </style>
</head>
<body>
    <!-- Loading Screen -->
    <div class="loading-screen" id="loadingScreen">
        <div class="loading-icon">
            <i class="fa-solid fa-bicycle"></i>
        </div>
        <div class="loading-text">Cit-E Cycling</div>
    </div>
    <!-- Top Navigation Bar -->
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
    <main class="container my-5 py-3">
        <div class="mb-4" data-aos="fade-up">
            <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
                <a href="admin_menu.php" class="text-decoration-none text-muted">
                    <i class="fa-solid fa-arrow-left-long me-2"></i>Back to Dashboard
                </a>
            <?php else: ?>
                <a href="index.html" class="text-decoration-none text-muted">
                    <i class="fa-solid fa-arrow-left-long me-2"></i>Back to Home
                </a>
            <?php endif; ?>
            <h1 class="section-title fw-bold mt-2">Database Search</h1>
            <p class="text-muted">Search for participants or query a club's statistics below.</p>
        </div>

        <div class="row g-4 justify-content-center">
            <!-- Form 1: Search Participant -->
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="0">
                <div class="card-custom p-4">
                    <div class="text-center mb-4">
                        <div class="mb-3">
                            <i class="fa-solid fa-user-tag" style="font-size: 3rem; color: var(--electric-blue);"></i>
                        </div>
                        <h3>Search Rider</h3>
                        <p class="text-muted">Search for an individual participant by first name or surname. Shows full participant details including performance records.</p>
                    </div>
                    
                    <form action="search_result.php" method="POST" class="needs-validation" novalidate id="riderSearchForm">
                        <input type="hidden" name="participant" value="1">
                        <div class="mb-3 position-relative">
                            <label for="firstname" class="form-label fw-semibold">Rider Name</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark text-white"><i class="fa-solid fa-magnifying-glass"></i></span>
                                <input type="text" class="form-control form-control-custom bg-dark text-white" id="firstname" name="firstname" placeholder="Enter first name or surname" required autocomplete="off">
                                <div class="invalid-feedback">Please enter a name to search.</div>
                            </div>
                            <div id="firstnameSuggestions" class="autocomplete-suggestions"></div>
                        </div>
                        <button type="submit" class="btn btn-custom-primary w-100 py-2">
                            <i class="fa-solid fa-user-check me-2"></i>Search Rider
                        </button>
                    </form>
                </div>
            </div>

            <!-- Form 2: Search Club -->
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card-custom p-4">
                    <div class="text-center mb-4">
                        <div class="mb-3">
                            <i class="fa-solid fa-people-group" style="font-size: 3rem; color: var(--lime-green);"></i>
                        </div>
                        <h3>Search Club Statistics</h3>
                        <p class="text-muted">Search for a cycling club by its name. Lists all member riders and calculates distance and power outputs for the entire group.</p>
                    </div>
                    
                    <form action="search_result.php" method="POST" class="needs-validation" novalidate id="clubSearchForm">
                        <div class="mb-3 position-relative">
                            <label for="club" class="form-label fw-semibold">Club Name</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark text-white"><i class="fa-solid fa-house-chimney"></i></span>
                                <input type="text" class="form-control form-control-custom bg-dark text-white" id="club" name="club" placeholder="Enter club name" required autocomplete="off">
                                <div class="invalid-feedback">Please enter a club name to search.</div>
                            </div>
                            <div id="clubSuggestions" class="autocomplete-suggestions"></div>
                        </div>
                        <button type="submit" class="btn btn-custom-secondary w-100 py-2">
                            <i class="fa-solid fa-calculator me-2"></i>Calculate Statistics
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer-section">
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
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 100
        });

        // Loading Screen
        window.addEventListener('load', function() {
            setTimeout(function() {
                document.getElementById('loadingScreen').classList.add('hidden');
            }, 1000);
        });

        // Bootstrap client-side validation logic with enhanced feedback
        (function () {
            'use strict'
            var forms = document.querySelectorAll('.needs-validation')
            Array.prototype.slice.call(forms)
                .forEach(function (form) {
                    form.addEventListener('submit', function (event) {
                        if (!form.checkValidity()) {
                            event.preventDefault()
                            event.stopPropagation()
                            
                            // Add shake animation to invalid form
                            form.classList.add('shake');
                            setTimeout(() => form.classList.remove('shake'), 500);
                        }
                        form.classList.add('was-validated')
                    }, false)
                })
        })();

        // Real-time validation feedback
        const forms = document.querySelectorAll('.needs-validation');
        forms.forEach(form => {
            const inputs = form.querySelectorAll('input[required]');
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    if (this.value) {
                        this.classList.add('is-valid');
                    } else {
                        this.classList.remove('is-valid');
                    }
                });

                input.addEventListener('input', function() {
                    if (this.checkValidity()) {
                        this.classList.add('is-valid');
                        this.classList.remove('is-invalid');
                    } else {
                        this.classList.remove('is-valid');
                    }
                });
            });
        });

        // Autocomplete functionality with keyboard navigation
        const firstnameInput = document.getElementById('firstname');
        const firstnameSuggestions = document.getElementById('firstnameSuggestions');
        const clubInput = document.getElementById('club');
        const clubSuggestions = document.getElementById('clubSuggestions');
        let currentFocus = -1;

        // Participant autocomplete
        firstnameInput.addEventListener('input', function() {
            const query = this.value.trim();
            if (query.length < 2) {
                firstnameSuggestions.innerHTML = '';
                firstnameSuggestions.classList.remove('show');
                return;
            }

            fetch('autocomplete.php?type=participant&q=' + encodeURIComponent(query))
                .then(response => response.json())
                .then(data => {
                    showSuggestions(data, firstnameSuggestions, firstnameInput);
                })
                .catch(error => console.error('Error:', error));
        });

        // Club autocomplete
        clubInput.addEventListener('input', function() {
            const query = this.value.trim();
            if (query.length < 2) {
                clubSuggestions.innerHTML = '';
                clubSuggestions.classList.remove('show');
                return;
            }

            fetch('autocomplete.php?type=club&q=' + encodeURIComponent(query))
                .then(response => response.json())
                .then(data => {
                    showSuggestions(data, clubSuggestions, clubInput);
                })
                .catch(error => console.error('Error:', error));
        });

        function showSuggestions(suggestions, container, input) {
            container.innerHTML = '';
            if (suggestions.length === 0) {
                container.classList.remove('show');
                return;
            }

            suggestions.forEach((suggestion, index) => {
                const item = document.createElement('div');
                item.className = 'suggestion-item';
                item.textContent = suggestion.label;
                item.addEventListener('click', function() {
                    input.value = suggestion.value;
                    container.innerHTML = '';
                    container.classList.remove('show');
                    input.classList.add('is-valid');
                });
                container.appendChild(item);
            });

            container.classList.add('show');
        }

        // Close suggestions when clicking outside
        document.addEventListener('click', function(e) {
            if (!firstnameInput.contains(e.target) && !firstnameSuggestions.contains(e.target)) {
                firstnameSuggestions.classList.remove('show');
            }
            if (!clubInput.contains(e.target) && !clubSuggestions.contains(e.target)) {
                clubSuggestions.classList.remove('show');
            }
        });

        // Keyboard navigation for suggestions
        [firstnameInput, clubInput].forEach(input => {
            const container = input === firstnameInput ? firstnameSuggestions : clubSuggestions;
            
            input.addEventListener('keydown', function(e) {
                const items = container.querySelectorAll('.suggestion-item');
                if (items.length === 0) return;

                if (e.key === 'ArrowDown') {
                    currentFocus++;
                    if (currentFocus >= items.length) currentFocus = 0;
                    setActive(items);
                    e.preventDefault();
                } else if (e.key === 'ArrowUp') {
                    currentFocus--;
                    if (currentFocus < 0) currentFocus = items.length - 1;
                    setActive(items);
                    e.preventDefault();
                } else if (e.key === 'Enter') {
                    if (currentFocus > -1) {
                        items[currentFocus].click();
                        e.preventDefault();
                    }
                } else if (e.key === 'Escape') {
                    container.classList.remove('show');
                    currentFocus = -1;
                }
            });
        });

        function setActive(items) {
            items.forEach(item => item.classList.remove('active'));
            if (currentFocus >= 0 && currentFocus < items.length) {
                items[currentFocus].classList.add('active');
                items[currentFocus].scrollIntoView({ block: 'nearest' });
            }
        }
    </script>
</body>
</html>