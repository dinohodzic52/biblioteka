<!DOCTYPE html>
<html>
<head>
    <title>Biblioteka</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #eef2ff, #f8fafc);
            margin: 0;
            color: #1f2937;
        }

        nav {
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        }

        .page-header {
            max-width: 1100px;
            margin: 25px auto 0;
        }

        .page-header h2 {
            margin: 0;
            font-size: 26px;
            font-weight: bold;
            color: #111827;
        }

        header {
            background: transparent !important;
            padding: 20px !important;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            max-width: 1100px;
            margin: 25px auto 40px;
        }

        .form-card {
            max-width: 600px;
        }

        .top-actions {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 18px;
        }

        .btn {
            padding: 9px 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            display: inline-block;
            transition: 0.2s;
        }

        .btn:hover {
            transform: translateY(-1px);
            opacity: 0.9;
        }

        .btn-primary { background: #2563eb; color: white; }
        .btn-success { background: #16a34a; color: white; }
        .btn-warning { background: #f59e0b; color: white; }
        .btn-danger { background: #dc2626; color: white; }
        .btn-secondary { background: #64748b; color: white; }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            border-radius: 12px;
            overflow: hidden;
        }

        .table th {
            background: #111827;
            color: white;
            padding: 14px;
            text-align: left;
        }

        .table td {
            padding: 14px;
            border-bottom: 1px solid #e5e7eb;
        }

        .table tr:hover {
            background: #f8fafc;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 6px;
        }

        input {
            width: 100%;
            padding: 11px;
            margin-bottom: 15px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            box-sizing: border-box;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
        }

        .search-form {
            margin-top: 15px;
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }

        .search-form input {
            margin-bottom: 0;
            flex: 1;
        }

        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty {
            text-align: center;
            color: #64748b;
            padding: 25px;
        }

        .pagination {
            margin-top: 20px;
        }

        nav svg {
            width: 20px;
            height: 20px;
        }
        select {
    width: 100%;
    padding: 11px;
    margin-bottom: 15px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    box-sizing: border-box;
    background: white;
}

select:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
}
    </style>
</head>

<body>
    <div>
        @include('layouts.navigation')

        @isset($header)
            <header>
                <div class="page-header">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main>
            {{ $slot }}
        </main>
    </div>
</body>
</html>