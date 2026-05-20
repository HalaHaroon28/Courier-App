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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('User/assets/css/theme.css') }}" rel="stylesheet" />
    
    <style>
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
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                
                @if(Auth::check())
                    <li class="nav-item dropdown" id="userDropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdownToggle">
                            <i class="fas fa-user"></i> {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" id="userDropdownMenu">
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a href="{{ route('login') }}" class="btn btn-outline-primary ms-2">
                            <i class="fas fa-user"></i> Login
                        </a>
                    </li>
                @endif
                
                <li class="nav-item">
                    <a class="btn btn-primary ms-2" href="#!">Contact Us</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script src="{{ asset('User/vendors/fontawesome/all.min.js') }}"></script>

<script>
(function() {
    'use strict';
    document.addEventListener('DOMContentLoaded', function() {
        var dropdownToggles = document.querySelectorAll('.dropdown-toggle');

        dropdownToggles.forEach(function(toggle) {
            toggle.addEventListener('click', function(event) {
                event.preventDefault();
                event.stopPropagation();
                var dropdown = this.closest('.dropdown');
                var menu = dropdown.querySelector('.dropdown-menu');
                
                if (!menu) return;
                var isOpen = menu.classList.contains('show');
                
                document.querySelectorAll('.dropdown-menu.show').forEach(function(openMenu) {
                    if (openMenu !== menu) {
                        openMenu.classList.remove('show');
                    }
                });
                
                
                if (!isOpen) {
                    menu.classList.add('show');
                } else {
                    menu.classList.remove('show');
                }
            });
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown-menu.show').forEach(function(menu) {
                    menu.classList.remove('show');
                });
            }
        });
        
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                document.querySelectorAll('.dropdown-menu.show').forEach(function(menu) {
                    menu.classList.remove('show');
                });
            }
        });
        
        console.log('Dropdown initialized successfully');
    });
})();
</script>

<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Raleway:wght@200;300;400;500;600;700;800&amp;display=swap" rel="stylesheet">

</body>
</html>