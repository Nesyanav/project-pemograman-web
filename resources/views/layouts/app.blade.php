<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        
        body {
            background: #f4f6f9;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #212529;
            color: white;
            flex-shrink: 0;
        }

        .sidebar .nav-link {
            color: white;
            padding: 12px 20px;
        }

        .sidebar .nav-link:hover {
            background: #7c1081;
        }

        .main-content {
            flex: 1;
            min-width: 0;
        }
    </style>
</head>

<body>
    <div class="d-flex"> @include('layouts.sidebar') <div class="main-content d-flex flex-column"> @include('layouts.header') <main class="p-4 flex-grow-1"> @yield('content') </main> @include('layouts.footer') </div>
    </div>
</body>

</html>