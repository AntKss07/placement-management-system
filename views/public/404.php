<?php
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #0F172A; color: #fff; text-align: center; padding-top: 100px; display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        h1 { font-size: 6rem; font-weight: 800; color: #3B82F6; margin: 0; }
        h2 { font-size: 2rem; margin: 10px 0; }
        p { color: #94A3B8; max-width: 500px; line-height: 1.6; }
        a { display: inline-block; margin-top: 20px; padding: 10px 20px; color: #fff; background: #2563EB; text-decoration: none; border-radius: 6px; font-weight: 600; }
        a:hover { background: #1D4ED8; }
    </style>
</head>
<body>
    <h1>404</h1>
    <h2>Page Not Found</h2>
    <p>We couldn't find the page you were looking for. The link may be broken, or the page may have been removed.</p>
    <a href="/placement/login">Return to Login</a>
</body>
</html>
