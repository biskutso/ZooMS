<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zoo Animal Management System</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eef2f1;
            color: #333;
        }

        header {
            background: #2d6a4f;
            color: white;
            text-align: center;
            padding: 15px 20px;
        }

        header h1 {
            margin: 0;
            font-size: 28px;
        }

        nav {
            background: #40916c;
            padding: 12px 12px;
            text-align: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 0 18px;
            font-weight: bold;
            font-size: 14px;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .container {
            margin: 40px auto;
            background: white;
            padding: 20px 35px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .container-wide {
            max-width: 1300px;
        }

        .container-small {
            max-width: 600px;
        }

        h2 {
            color: #1b4332;
            margin-bottom: 25px;
            text-align: center;
        }

        form label {
            display: block;
            margin-top: 14px;
            margin-bottom: 6px;
            font-weight: bold;
            font-size: 18px;
        }

        form input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cfcfcf;
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
        }

        .details-box {
            max-width: 420px;
            margin: 0 auto;
            line-height: 1.9;
            font-size: 20px;
        }

        .details-box p {
            margin: 8px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 16px;
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        table th {
            background: #95d5b2;
            color: #1b4332;
        }

        table tr:nth-child(even) {
            background: #f9f9f9;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            background: #2d6a4f;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin: 6px 4px 0 0;
            font-size: 15px;
        }

        .btn:hover {
            background: #1b4332;
        }

        .btn-edit {
            background: #f4a261;
        }

        .btn-edit:hover {
            background: #e76f51;
        }

        .btn-delete {
            background: #d62828;
        }

        .btn-delete:hover {
            background: #a4161a;
        }

        .message {
            padding: 12px;
            background: #d8f3dc;
            color: #1b4332;
            border: 1px solid #95d5b2;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .inline-form {
            display: inline;
        }

        .button-group {
            margin-top: 20px;
            text-align: center;
        }

        .table-wrapper {
            overflow-x: auto;
        }
    </style>
</head>
<body>

    <header>
        <h1>Zoo Animal Management System</h1>
    </header>

    <nav>
        <a href="{{ route('home') }}">Animal List</a>
        <a href="{{ route('home') }}?page=add">Add Animal</a>
    </nav>

    <div class="container @hasSection('containerClass')@yield('containerClass')@else container-small @endif">
        @yield('content')
    </div>

</body>
</html>