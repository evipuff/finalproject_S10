<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --auf-blue: #003366;
            --auf-gold: #FFCC00;
            --auf-light-bg: #f5f7fb; /* fallback color */
        }

        /* Full-page AUF background */
        body {
            background-color: var(--auf-light-bg); /* fallback */
            background-image: url('{{ asset("images/auf_background.png") }}');
            background-size: cover;        /* cover the whole page */
            background-position: center;   /* center the image */
            background-repeat: no-repeat;
            position: relative;
            min-height: 100vh;
        }

        /* Header */
        .header {
            background-color: var(--auf-blue);
            color: white;
            padding: 15px 30px;
            display: flex;
            align-items: center;
            border-bottom: 4px solid var(--auf-gold);
        }
        .header img {
            height: 55px;
            margin-right: 15px;
        }
        .header h3 {
            font-size: 1.7rem;
            font-weight: 600;
            letter-spacing: .5px;
        }

        /* Main content wrapper */
        .page-wrapper {
            min-height: calc(100vh - 70px - 60px); /* header + footer approx */
            padding: 30px 0;
        }

        /* Footer */
        .footer {
            background-color: var(--auf-blue);
            color: #ffffffcc;
            text-align: center;
            padding: 12px 10px;
            font-size: 0.95rem;
            border-top: 3px solid var(--auf-gold);
        }

        .footer a {
            color: var(--auf-gold);
            text-decoration: none;
        }
        .footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <nav class="header">
        <img src="{{ asset('images/auf_logo.png') }}" alt="AUF Logo">
        <h3 class="mb-0">Student Information System</h3>
    </nav>

    <!-- Page content -->
    <div class="container page-wrapper">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="footer">
        Student Information System • AUF © {{ date('Y') }}
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
