<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">
    <title>404 - Page Not Found | {{ config('app.name', 'Laravel') }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: "Open Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #f4f6f9;
            color: #1e293b;
        }

        .error-card {
            width: 100%;
            max-width: 500px;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            padding: 40px 32px;
            text-align: center;
        }

        .error-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 999px;
            background-color: #eef2ff;
            color: #4f46e5;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.04em;
            margin-bottom: 14px;
        }

        .error-code {
            font-size: 76px;
            font-weight: 800;
            line-height: 1;
            margin: 0 0 12px;
            color: #0f172a;
        }

        .error-title {
            font-size: 22px;
            font-weight: 700;
            margin: 0 0 10px;
            color: #0f172a;
        }

        .error-description {
            font-size: 15px;
            line-height: 1.6;
            color: #64748b;
            margin: 0 0 28px;
        }

        .error-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
        }

        .btn-primary-link,
        .btn-secondary-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        .btn-primary-link {
            background-color: #4f46e5;
            color: #ffffff;
            border: 1px solid #4f46e5;
        }

        .btn-primary-link:hover {
            background-color: #4338ca;
            border-color: #4338ca;
        }

        .btn-secondary-link {
            background-color: #ffffff;
            color: #334155;
            border: 1px solid #cbd5e1;
        }

        .btn-secondary-link:hover {
            background-color: #f8fafc;
            color: #0f172a;
            border-color: #94a3b8;
        }
    </style>
</head>

<body>
    <main class="error-card">
        <div class="error-badge">ERROR 404</div>
        <h1 class="error-code">404</h1>
        <h2 class="error-title">Page Not Found</h2>
        <p class="error-description">
            Sorry, the page you are looking for does not exist or you do not have permission to access it.
        </p>
        <div class="error-actions">
            <a href="{{ url('/') }}" class="btn-primary-link">Back to Dashboard</a>
            <button type="button" class="btn-secondary-link" onclick="window.history.back();">Go Back</button>
        </div>
    </main>
</body>

</html>
