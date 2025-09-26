<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Vehicle Parking Management System || Home Page</title>
        
        <!-- Font Awesome icons (free version) -->
        <script src="https://use.fontawesome.com/releases/v6.1.0/js/all.js" crossorigin="anonymous"></script>
        <!-- Google fonts -->
        <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
        <link href="https://fonts.googleapis.com/css?family=Lato:400,700,400italic,700italic" rel="stylesheet" type="text/css" />
        <!-- Core theme CSS (includes Bootstrap) -->
        <link href="css/styles.css" rel="stylesheet" />

        <style>
            body {
                background: linear-gradient(135deg, #0a1931, #512b81);
                color: white;
            }

            .navbar {
                background-color: #0a1931 !important;
            }

            .navbar-brand {
                color: #f4a261 !important;
                font-weight: bold;
            }

            .nav-link {
                color: white !important;
                transition: all 0.3s ease-in-out;
            }

            .nav-link:hover {
                color: #f4a261 !important;
                transform: scale(1.1);
            }

            .masthead {
                background: linear-gradient(135deg, #1b3a4b, #512b81);
            }

            .masthead-heading {
                color: #f4a261;
            }

            .divider-custom-icon {
                color: #f4a261;
            }

            .navbar-toggler {
                background-color: #f4a261;
                border: none;
            }

            .navbar-toggler:hover {
                background-color: #e76f51;
            }

            .copyright {
                background-color: #0a1931;
            }
        </style>
    </head>
    <body id="page-top">
        <nav class="navbar navbar-expand-lg text-uppercase fixed-top" id="mainNav">
            <div class="container">
                <a class="navbar-brand" href="index.php">SMAP Parking Group</a>
                <button class="navbar-toggler text-uppercase font-weight-bold text-white rounded" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                    Menu
                    <i class="fas fa-bars"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarResponsive">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded" href="admin/index.php">Admin</a></li>
                        <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded" href="users/login.php">Users</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <header class="masthead text-white text-center">
            <div class="container d-flex align-items-center flex-column">
                <i class="fas fa-car fa-10x mb-5 text-warning"></i>
                <h1 class="masthead-heading text-uppercase mb-0">Vehicle Parking Management System</h1>
                <div class="divider-custom divider-light">
                    <div class="divider-custom-line"></div>
                    <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                    <div class="divider-custom-line"></div>
                </div>
            </div>
        </header>

        <div class="copyright py-4 text-center text-white">
            <div class="container"><small>Vehicle Parking Management System @ 2025</small></div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="js/scripts.js"></script>
        <script>
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener("click", function (e) {
                    e.preventDefault();
                    document.querySelector(this.getAttribute("href")).scrollIntoView({
                        behavior: "smooth"
                    });
                });
            });
        </script>
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                let navbarBrand = document.querySelector(".navbar-brand");
                if (navbarBrand) {
                    navbarBrand.innerHTML = '<i class="fas fa-car"></i> ' + navbarBrand.innerHTML;
                }
            });
        </script>
        <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>
    </body>
</html>