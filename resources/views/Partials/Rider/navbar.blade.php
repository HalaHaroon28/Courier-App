<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>courier | Landing, Responsive &amp; Business Templatee</title>
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('User/assets/img/favicons/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('User/assets/img/favicons/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('User/assets/img/favicons/favicon-16x16.png') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('User/assets/img/favicons/favicon.ico') }}">
    <link rel="manifest" href="{{ asset('User/assets/img/favicons/manifest.json') }}">
    <meta name="msapplication-TileImage" content="{{ asset('User/assets/img/favicons/mstile-150x150.png') }}">
    <meta name="theme-color" content="#ffffff">

    <!-- Sirf Bootstrap CSS (JavaScript nahi) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('User/assets/css/theme.css') }}" rel="stylesheet" />

    <style>
        /* Dropdown z-index fix */
        .dropdown-menu {
            z-index: 9999;
            display: none;
        }

        .dropdown-menu.show {
            display: block;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light fixed-top py-3 d-block bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('User/assets/img/gallery/logo.png') }}" height="45" alt="logo" />
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('rider.couriers.index') }}">Courier Orders</a></li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button  type="submit" class="nav-link">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Sirf Font Awesome (Bootstrap JS hata diya) -->
    <script src="{{ asset('User/vendors/fontawesome/all.min.js') }}"></script>

    <!-- PURE INLINE JAVASCRIPT - SIRF YAHI DROPDOWN KE LIYE -->
    <script>
        (function () {
            'use strict';

            // Wait for DOM to be ready
            document.addEventListener('DOMContentLoaded', function () {

                // Get all dropdown toggles
                var dropdownToggles = document.querySelectorAll('.dropdown-toggle');

                // Add click event to each dropdown toggle
                dropdownToggles.forEach(function (toggle) {
                    toggle.addEventListener('click', function (event) {
                        event.preventDefault();
                        event.stopPropagation();

                        // Find the dropdown menu (next element)
                        var dropdown = this.closest('.dropdown');
                        var menu = dropdown.querySelector('.dropdown-menu');

                        if (!menu) return;

                        // Check if this dropdown is already open
                        var isOpen = menu.classList.contains('show');

                        // Close all other dropdowns first
                        document.querySelectorAll('.dropdown-menu.show').forEach(function (openMenu) {
                            if (openMenu !== menu) {
                                openMenu.classList.remove('show');
                            }
                        });

                        // Toggle current dropdown
                        if (!isOpen) {
                            menu.classList.add('show');
                        } else {
                            menu.classList.remove('show');
                        }
                    });
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', function (event) {
                    if (!event.target.closest('.dropdown')) {
                        document.querySelectorAll('.dropdown-menu.show').forEach(function (menu) {
                            menu.classList.remove('show');
                        });
                    }
                });

                // Close dropdown on escape key
                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') {
                        document.querySelectorAll('.dropdown-menu.show').forEach(function (menu) {
                            menu.classList.remove('show');
                        });
                    }
                });

                console.log('Dropdown initialized successfully');
            });
        })();
    </script>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@200;300;400;500;600;700;800&amp;display=swap"
        rel="stylesheet">

</body>

</html>