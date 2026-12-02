<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Courier Management')</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: system-ui, -apple-system, sans-serif;
            margin: 0;
            padding: 2rem 1rem;
            background: #f8fafc;
            color: #0f172a;
            line-height: 1.5;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
        }
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            gap: 1rem;
            flex-wrap: wrap;
        }
        header h1 { margin: 0; font-size: 1.5rem; }
        .card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 1.25rem;
            margin-bottom: 1rem;
        }
        .btn {
            display: inline-block;
            padding: 0.5rem 0.9rem;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #0f172a;
            text-decoration: none;
            font-size: 0.875rem;
            cursor: pointer;
        }
        .btn-primary {
            background: #0f172a;
            border-color: #0f172a;
            color: #fff;
        }
        .btn-danger {
            background: #dc2626;
            border-color: #dc2626;
            color: #fff;
        }
        .btn-sm { padding: 0.3rem 0.6rem; font-size: 0.8rem; }
        .alert {
            padding: 0.75rem 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border-color: #fecaca;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }
        th, td {
            text-align: left;
            padding: 0.65rem 0.75rem;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
        }
        th { background: #f1f5f9; font-weight: 600; }
        .actions { display: flex; gap: 0.4rem; flex-wrap: wrap; }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1rem;
        }
        .field { display: flex; flex-direction: column; gap: 0.3rem; }
        .field.full { grid-column: 1 / -1; }
        label { font-size: 0.85rem; font-weight: 600; }
        input[type="text"],
        input[type="email"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 0.5rem 0.65rem;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font: inherit;
            font-size: 0.9rem;
        }
        .error-text { color: #dc2626; font-size: 0.8rem; }
        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem 1rem;
            align-items: flex-end;
        }
        .level-checks {
            display: flex;
            gap: 0.6rem;
            align-items: center;
            padding: 0.45rem 0;
        }
        .level-checks label {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            font-weight: 400;
        }
        .pagination {
            display: flex;
            list-style: none;
            padding: 0;
            margin: 1rem 0 0;
            gap: 0.35rem;
            flex-wrap: wrap;
        }
        .page-link {
            display: inline-block;
            padding: 0.35rem 0.7rem;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            text-decoration: none;
            color: #0f172a;
            font-size: 0.85rem;
        }
        .page-item.active .page-link {
            background: #0f172a;
            border-color: #0f172a;
            color: #fff;
        }
        .page-item.disabled .page-link {
            color: #94a3b8;
            pointer-events: none;
        }
        dl {
            display: grid;
            grid-template-columns: 180px 1fr;
            gap: 0.5rem 1rem;
            margin: 0;
        }
        dt { font-weight: 600; color: #475569; }
        dd { margin: 0; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>@yield('heading', 'Courier Master')</h1>
            @yield('header-actions')
        </header>

        @if (session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>
