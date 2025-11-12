<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Professional conversion application">
    <meta name="author" content="Konversi App Team">
    <link rel="icon" type="image/png" href="{{ asset('image/bintang.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Managemen Konversi</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" 
          crossorigin="anonymous">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --white-primary: #ffffff;
            --white-secondary: #f8f9fa;
            --light-gray: #f1f3f5;
            --medium-gray: #e9ecef;
            --dark-gray: #6c757d;
            --text-primary: #495057;
            --text-secondary: #6c757d;
            --brown-light: #d7ccc8;
            --brown-medium: #a1887f;
            --brown-dark: #8d6e63;
            --brown-accent: #5d4037;
            --border-color: #dee2e6;
        }
        
        body {
            background-color: var(--white-secondary);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-primary);
        }
        
        .navbar-professional {
            background-color: var(--white-primary) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 15px 0;
            border-bottom: 1px solid var(--border-color);
        }
        
        .navbar-professional .navbar-brand {
            color: var(--text-primary) !important;
            font-weight: 600;
            font-size: 1.5rem;
            letter-spacing: 0.5px;
        }
        
        .navbar-professional .nav-link {
            color: var(--text-secondary) !important;
            font-weight: 500;
            margin: 0 10px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        
        .navbar-professional .nav-link:hover,
        .navbar-professional .nav-link.active {
            color: var(--white-primary) !important;
            background-color: var(--brown-medium);
        }
        
        .navbar-professional .navbar-toggler {
            border-color: var(--medium-gray);
        }
        
        .navbar-professional .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28108, 117, 125, 0.8%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }
        
          /* Footer */
        .footer-professional {
            background-color: var(--white-primary);
            color: var(--text-secondary);
            padding: 30px 0;
            margin-top: 50px;
            border-top: 1px solid var(--border-color);
        }
        
        .footer-professional a {
            color: var(--text-secondary);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer-professional a:hover {
            color: var(--brown-medium);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .navbar-cream .nav-link {
                margin: 5px 0;
            }
            
            .table-container {
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-professional">
        <div class="container">
            <a class="navbar-brand" href="#">
                 Manajemen Konversi
            </a>
        </div>
    </nav>

    <main class="main-content">
        @yield('conversions')
    </main>

    <footer class="footer-professional">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div>© 2025 Manajemen Konversi. All rights reserved.</div>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" 
            crossorigin="anonymous">
    </script>

    @stack('scripts')
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
</body>
</html>