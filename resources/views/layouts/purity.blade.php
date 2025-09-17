<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Unish') }}</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Nucleo Icons -->
    <link href="https://nucleoapp.com/api/v2/package/8SZFqgEwqh/fonts/v2.0.0/nucleo-icons.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Roboto Font -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,500,700&display=swap" rel="stylesheet">

    <!-- Custom Paper Dashboard Styles -->
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f3ef;
        }

        .card {
            border: 0;
            border-radius: 0.375rem;
            box-shadow: 0 1px 20px 0px rgba(0, 0, 0, 0.1);
            background-color: #ffffff;
        }

        .card-header {
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            background-color: transparent;
        }

        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            width: 260px;
            background: linear-gradient(180deg, #1e1e2f 0%, #2a2a3c 100%);
            color: #ffffff;
            z-index: 1000;
            overflow-y: auto;
        }

        .sidebar .sidebar-wrapper {
            padding: 20px;
        }

        .sidebar .logo {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar .nav {
            margin-top: 20px;
        }

        .sidebar .nav li {
            margin-bottom: 5px;
        }

        .sidebar .nav li a {
            color: #ffffff;
            padding: 10px 15px;
            display: block;
            border-radius: 0.375rem;
            transition: all 0.3s;
        }

        .sidebar .nav li a:hover,
        .sidebar .nav li a.active {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .main-panel {
            margin-left: 260px;
            min-height: 100vh;
        }

        .navbar {
            background-color: #ffffff;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            box-shadow: 0 1px 20px 0px rgba(0, 0, 0, 0.1);
        }

        .btn-info {
            background-color: #51cbce;
            border-color: #51cbce;
        }

        .btn-info:hover {
            background-color: #40a9aa;
            border-color: #40a9aa;
        }

        .btn-warning {
            background-color: #fbc658;
            border-color: #fbc658;
        }

        .btn-warning:hover {
            background-color: #fab526;
            border-color: #fab526;
        }

        .btn-danger {
            background-color: #ef8157;
            border-color: #ef8157;
        }

        .btn-danger:hover {
            background-color: #e8683e;
            border-color: #e8683e;
        }

        .btn-success {
            background-color: #6bd098;
            border-color: #6bd098;
        }

        .btn-success:hover {
            background-color: #4caf50;
            border-color: #4caf50;
        }

        .text-info {
            color: #51cbce !important;
        }

        .text-warning {
            color: #fbc658 !important;
        }

        .text-danger {
            color: #ef8157 !important;
        }

        .text-success {
            color: #6bd098 !important;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0, 0, 0, 0.05);
        }

        .form-group label {
            font-weight: 500;
            color: #9a9a9a;
        }

        .form-control {
            border: 1px solid #ddd;
            border-radius: 0.375rem;
            padding: 0.5rem 0.75rem;
        }

        .form-control:focus {
            border-color: #51cbce;
            box-shadow: 0 0 0 0.2rem rgba(81, 203, 206, 0.25);
        }

        .card-stats {
            position: relative;
        }

        .card-stats .card-body {
            padding: 15px 15px 0;
        }

        .card-stats .icon-big {
            font-size: 3rem;
            line-height: 1;
            margin: 0;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-stats .numbers {
            text-align: right;
        }

        .card-stats .numbers p {
            margin: 0;
        }

        .card-stats .card-category {
            color: #9a9a9a;
            font-size: 0.75rem;
            font-weight: 400;
            margin-bottom: 0.25rem;
        }

        .card-stats .card-title {
            color: #252422;
            font-size: 1.125rem;
            font-weight: 600;
            margin: 0;
        }

        .card-stats .card-footer {
            padding: 0 15px 15px;
        }

        .card-stats .card-footer hr {
            margin: 10px 0;
        }

        .card-stats .card-footer .stats {
            color: #9a9a9a;
            font-size: 0.75rem;
            line-height: 22px;
        }

        .content {
            padding: 30px 15px;
            min-height: calc(100vh - 123px);
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                margin-bottom: 20px;
            }
            .main-panel {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-wrapper">
                <div class="logo">
                    <div class="w-8 h-8 bg-info rounded flex items-center justify-center mx-auto">
                        <i class="fas fa-graduation-cap text-white"></i>
                    </div>
                    <span class="text-white font-weight-bold mt-2 d-block">Unish</span>
                </div>
                <ul class="nav">
                    <li>
                        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="nc-icon nc-chart-pie-35"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    @if(auth()->user()->role === 'admin')
                        <li>
                            <a href="{{ route('admin.users.index') }}">
                                <i class="nc-icon nc-single-02"></i>
                                <p>Users</p>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.classes.index') }}">
                                <i class="nc-icon nc-building"></i>
                                <p>Classes</p>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.analytics') }}">
                                <i class="nc-icon nc-chart-bar-32"></i>
                                <p>Analytics</p>
                            </a>
                        </li>
                    @elseif(auth()->user()->role === 'teacher')
                        <li>
                            <a href="{{ route('teacher.assignments.index') }}">
                                <i class="nc-icon nc-paper"></i>
                                <p>Assignments</p>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('teacher.exams.index') }}">
                                <i class="nc-icon nc-book-bookmark"></i>
                                <p>Exams</p>
                            </a>
                        </li>
                    @elseif(auth()->user()->role === 'student')
                        <li>
                            <a href="{{ route('student.assignments.index') }}">
                                <i class="nc-icon nc-paper"></i>
                                <p>My Assignments</p>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('student.grades.index') }}">
                                <i class="nc-icon nc-chart-line"></i>
                                <p>My Grades</p>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('student.courses.index') }}">
                                <i class="nc-icon nc-book-bookmark"></i>
                                <p>My Courses</p>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>

        <!-- Main Panel -->
        <div class="main-panel">
            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg navbar-absolute">
                <div class="container-fluid">
                    <div class="navbar-wrapper">
                        <div class="navbar-toggle">
                            <button type="button" class="navbar-toggler">
                                <span class="navbar-toggler-bar bar1"></span>
                                <span class="navbar-toggler-bar bar2"></span>
                                <span class="navbar-toggler-bar bar3"></span>
                            </button>
                        </div>
                        <a class="navbar-brand" href="#">{{ $title ?? 'Dashboard' }}</a>
                    </div>
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navigation" aria-controls="navigation-index" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-bar navbar-kebab"></span>
                        <span class="navbar-toggler-bar navbar-kebab"></span>
                        <span class="navbar-toggler-bar navbar-kebab"></span>
                    </button>
                    <div class="collapse navbar-collapse justify-content-end" id="navigation">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <span class="nav-link">{{ auth()->user()->name }}</span>
                            </li>
                            <li class="nav-item">
                                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-link nav-link">
                                        <i class="nc-icon nc-button-power"></i>
                                        <p>Logout</p>
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            <!-- Main Content -->
            <div class="content">
                <div class="container-fluid">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>