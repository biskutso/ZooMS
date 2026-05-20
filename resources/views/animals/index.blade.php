<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zoo Animal Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DM Sans', Arial, sans-serif;
            background: #f4f6f4;
            color: #1a1a1a;
        }

        /* ── HEADER ── */
        .site-header {
            background: #fff;
            border-bottom: 1px solid #e4e8e4;
            padding: 0 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 60px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-mark {
            width: 32px;
            height: 32px;
            background: #1b4332;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-mark svg {
            width: 17px;
            height: 17px;
            fill: #d8f3dc;
        }

        .logo-text {
            font-size: 15px;
            font-weight: 600;
            color: #1b4332;
            letter-spacing: -0.01em;
        }

        .logo-text span {
            font-weight: 400;
            color: #7a9a7a;
        }

        /* ── NAV ── */
        .site-nav {
            display: flex;
            align-items: center;
            gap: 2px;
        }

        .site-nav a {
            font-size: 13px;
            font-weight: 500;
            color: #4a5e4a;
            text-decoration: none;
            padding: 7px 14px;
            border-radius: 7px;
            transition: background 0.12s, color 0.12s;
        }

        .site-nav a:hover {
            background: #edf4ee;
            color: #1b4332;
        }

        .site-nav a.nav-active,
        .site-nav a:focus {
            background: #1b4332;
            color: #d8f3dc;
        }

        .nav-divider {
            width: 1px;
            height: 18px;
            background: #e4e8e4;
            margin: 0 6px;
        }

        /* ── LAYOUT ── */
        .container {
            margin: 36px auto;
            background: white;
            padding: 28px 36px;
            border-radius: 12px;
            border: 1px solid #e4e8e4;
        }

        .container-wide {
            max-width: 1300px;
        }

        .container-small {
            max-width: 560px;
        }

        h2 {
            color: #1b4332;
            margin-bottom: 24px;
            text-align: center;
            font-size: 18px;
            font-weight: 600;
        }

        form label {
            display: block;
            margin-top: 16px;
            margin-bottom: 6px;
            font-weight: 500;
            font-size: 12px;
            color: #5a725a;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        form input {
            width: 100%;
            padding: 10px 13px;
            border: 1px solid #d4dcd4;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            color: #1a1a1a;
            background: #fff;
            box-sizing: border-box;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        form input:focus {
            outline: none;
            border-color: #52b788;
            box-shadow: 0 0 0 3px rgba(82, 183, 136, 0.15);
        }

        .details-box {
            max-width: 420px;
            margin: 0 auto;
            line-height: 1.9;
            font-size: 16px;
        }

        .details-box p {
            margin: 8px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 14px;
        }

        table th,
        table td {
            border: 1px solid #e4e8e4;
            padding: 12px 16px;
            text-align: center;
        }

        table th {
            background: #f4f6f4;
            color: #5a725a;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        table tr:nth-child(even) {
            background: #fafbfa;
        }

        table tr:hover td {
            background: #f0f5f0;
        }

        .btn {
            display: inline-block;
            padding: 8px 16px;
            background: #1b4332;
            color: #d8f3dc;
            text-decoration: none;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            margin: 4px 4px 0 0;
            font-size: 13px;
            font-family: inherit;
            font-weight: 500;
            transition: background 0.12s;
        }

        .btn:hover {
            background: #0f2d1e;
        }

        .btn-edit {
            background: #fff7ed;
            color: #92400e;
            border: 1px solid #fcd08a;
        }

        .btn-edit:hover {
            background: #fef3c7;
        }

        .btn-delete {
            background: #fff1f1;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .btn-delete:hover {
            background: #fee2e2;
        }

        .message {
            padding: 12px 40px 12px 15px;
            background: #d8f3dc;
            color: #1b4332;
            border: 1px solid #95d5b2;
            border-radius: 8px;
            margin-bottom: 20px;
            position: relative;
            font-size: 14px;
        }

        .close-btn {
            position: absolute;
            top: 8px;
            right: 12px;
            background: transparent;
            border: none;
            font-size: 18px;
            font-weight: bold;
            color: #1b4332;
            cursor: pointer;
        }

        .close-btn:hover {
            color: #000;
        }

        .inline-form {
            display: inline;
        }

        .button-group {
            margin-top: 24px;
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .table-wrapper {
            overflow-x: auto;
        }
    </style>
</head>
<body>

    <header class="site-header">
        <div class="logo">
            <div class="logo-mark">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#000000" viewBox="0 0 256 256">
                    <path d="M240,108a28,28,0,1,1-28-28A28,28,0,0,1,240,108ZM72,108a28,28,0,1,0-28,28A28,28,0,0,0,72,108ZM92,88A28,28,0,1,0,64,60,28,28,0,0,0,92,88Zm72,0a28,28,0,1,0-28-28A28,28,0,0,0,164,88Zm23.12,60.86a35.3,35.3,0,0,1-16.87-21.14,44,44,0,0,0-84.5,0A35.25,35.25,0,0,1,69,148.82,40,40,0,0,0,88,224a39.48,39.48,0,0,0,15.52-3.13,64.09,64.09,0,0,1,48.87,0,40,40,0,0,0,34.73-72Z"></path>
                </svg>
            </div>
            <div class="logo-text">ZooAnimalManager <span>/ Animals</span></div>
        </div>

        <nav class="site-nav">
            <a href="{{ route('home') }}">Animals List</a>
            <div class="nav-divider"></div>
            <a href="{{ route('home') }}?page=add">Add Animal</a>
        </nav>
    </header>

    <div class="container @hasSection('containerClass')@yield('containerClass')@else container-small @endif">
        @yield('content')
    </div>

    <script>
        function closeMessage() {
            document.getElementById("successMessage").style.display = "none";
        }

        setTimeout(function() {
            let msg = document.getElementById("successMessage");
            if (msg) {
                msg.style.display = "none";
            }
        }, 3000);

        // Auto-highlight active nav link
        const links = document.querySelectorAll('.site-nav a');
        const isAddPage = window.location.search.includes('page=add');

        links.forEach(function(link) {
            const href = link.getAttribute('href');
            if (isAddPage && href.includes('page=add')) {
                link.classList.add('nav-active');
            } else if (!isAddPage && !href.includes('page=add')) {
                link.classList.add('nav-active');
            }
        });
    </script>

</body>
</html>