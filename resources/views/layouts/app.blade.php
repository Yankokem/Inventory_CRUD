<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; padding-top: 40px; }
        .container { max-width: 1000px; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); }
        .card-header { background-color: #fff; border-bottom: 1px solid #e5e7eb; border-top-left-radius: 12px !important; border-top-right-radius: 12px !important; padding: 20px 24px; }
        .btn-primary { background-color: #4f46e5; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 500; }
        .btn-primary:hover { background-color: #4338ca; }
        .table th { font-weight: 600; color: #6b7280; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em; }
        .table td { vertical-align: middle; color: #111827; }
        h1, h2, h3, h4, h5, h6 { color: #111827; }
        .form-label { font-weight: 500; color: #374151; }
        .form-control { border-radius: 8px; border-color: #d1d5db; padding: 10px 12px; }
        .form-control:focus { border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }
    </style>
</head>
<body>
    <div class="container mb-5">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
