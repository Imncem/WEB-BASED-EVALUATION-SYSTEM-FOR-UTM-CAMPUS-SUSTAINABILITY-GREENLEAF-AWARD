<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'UTMCS Faculty Evaluation') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar-logo {
            width: auto;
            height: 64px;
            max-width: 180px;
            object-fit: contain;
        }

        .navbar-utmcs {
            background: linear-gradient(90deg, #0b6f3a 0%, #2fa84f 58%, #8bc540 100%);
            box-shadow: 0 10px 24px rgba(11, 111, 58, 0.18);
        }

        .navbar-utmcs .navbar-brand {
            font-size: 1.45rem;
            text-shadow: 0 1px 8px rgba(0, 70, 35, 0.22);
        }

        .navbar-utmcs .navbar-logo {
            background: #fff;
            border-radius: 6px;
            padding: 4px;
            box-shadow: 0 8px 18px rgba(0, 70, 35, 0.18);
        }

        .section-card { border-left: 4px solid #2fa84f; }
        .bg-soft { background: #f8fafc; }
        .indicator-evidence { font-size: 0.9rem; }
    </style>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark navbar-utmcs mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
            @if(file_exists(public_path('images/utmcs-logo.jpeg')))
                <img class="navbar-logo" src="{{ asset('images/utmcs-logo.jpeg') }}" alt="UTMCS logo">
            @endif
            <span>UTMCS Faculty</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                @auth
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('results.summary') }}">Results Summary</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('reports.generate') }}">Generate Report</a></li>
                    @if(auth()->user()->hasRole('admin'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.home') }}">Admin</a></li>
                    @endif
                    @if(auth()->user()->hasRole('evaluator') || auth()->user()->hasRole('admin'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('evaluate.home') }}">Evaluate</a></li>
                    @endif
                    @if(auth()->user()->hasRole('ptj'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('submissions.create') }}">New Submission</a></li>
                    @endif
                    <li class="nav-item"><a class="nav-link" href="{{ route('submissions.index') }}">Submissions</a></li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-link nav-link p-0">Logout ({{ auth()->user()->roleValue() }})</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">Login</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="container mb-5">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <div class="fw-bold mb-1">Please fix the following:</div>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
