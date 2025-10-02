<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Universidad</title>
    <!-- Bootstrap CSS desde CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);
    min-height: 100vh;
    display: flex;
            flex-direction: column;
        }

        .navbar {
            background: linear-gradient(90deg, #a8edea, #fed6e3);
        }

        .navbar .navbar-brand {
            color: #333 !important;
            font-weight: 700;
        }

        .navbar .nav-link {
            color: #444 !important;
            transition: 0.3s;
        }

        .navbar .nav-link:hover {
            color: #000 !important;
            background-color: rgba(255, 255, 255, 0.4);
            border-radius: 10px;
            padding: 5px 10px;
        }

        .btn {
            border-radius: 15px;
            padding: 8px 16px;
            font-weight: 500;
            transition: 0.3s ease-in-out;
        }
            .btn:hover {
            background-color: #ffc1cc;
            color: #222;
        }

        .container {
            flex: 1;}

        .btn-primary {
            background-color: #a5d8ff;
            border: none;
        }
        .btn-primary:hover {
            background-color: #74c0fc;
        }

        .btn-warning {
            background-color: #ffe066;
            border: none;
        }
        .btn-warning:hover {
            background-color: #fcc419;
        }

        .btn-danger {
            background-color: #ff8787;
            border: none;
        }
        .btn-danger:hover {
            background-color: #f03e3e;
        }

        .table thead {
            background-color: #d0ebff;
            color: #333;
        }

        .table-striped tbody tr:nth-child(odd) {
            background-color: #f8f9fa;
        }

        .table-striped tbody tr:nth-child(even) {
            background-color: #f1f3f5;
        }
    footer {
        background: rgba(255, 255, 255, 0.8);
        padding: 15px 0;
        text-align: center;
        margin-top: auto;
        box-shadow: 0 -2px 5px rgba(0,0,0,0.05);
    }
            footer .footer-content {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 5px;
    }

          footer p {
               margin: 0;
        font-size: 13px;
        color: #666;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">Universidad YOS</a>

            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a href="{{ route('estudiantes.index') }}" class="nav-link">👨‍🎓 Estudiantes</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('docentes.index') }}" class="nav-link">👨‍🏫 Docentes</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('asignaturas.index') }}" class="nav-link">📘 Asignaturas</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('horarios.index') }}" class="nav-link">📅 Horarios</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>
        <footer>
        <p>© 2025 Universidad YOS - Todos los derechos reservados</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
