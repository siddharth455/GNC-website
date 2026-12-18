<?php
// Served through: ErrorDocument 404 /404.php  (see .htaccess)

// Generic mixed-case cleanup: a URL that only differs from a real page by
// letter case is permanently redirected to its lowercase form, e.g.
//   /Best-BMLT-College-in-Dehradun  ->  301  /best-bmlt-college-in-dehradun
// The redirect is issued only when the lowercase target actually exists, so
// genuine 404s are left untouched and there is no redirect loop. cert-admin is
// excluded, matching the rules in .htaccess.
$uri  = $_SERVER['REQUEST_URI'] ?? '';
$path = parse_url($uri, PHP_URL_PATH);
if (is_string($path) && $path !== '' && $path !== '/' && preg_match('/[A-Z]/', $path)) {
    $lower  = strtolower($path);
    $target = rtrim($lower, '/');
    $onDisk = __DIR__ . $target;
    if ($target !== ''
        && !preg_match('#^/cert-admin(/|$)#i', $lower)
        && (is_file($onDisk . '.php') || is_dir($onDisk))) {
        $query = parse_url($uri, PHP_URL_QUERY);
        header('Location: ' . $target . ($query ? '?' . $query : ''), true, 301);
        exit;
    }
}

http_response_code(404);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page Not Found | Guru Nanak College, Dehradun</title>
    <meta name="robots" content="noindex, follow">
    <link rel="icon" type="image/webp" href="/images/logog.webp">
    <style>
        body {
            font-family: 'Poppins', Arial, sans-serif;
            text-align: center;
            color: #222;
            margin: 0;
            padding: 40px 16px;
        }

        img {
            max-width: 100%;
            width: 50%;
            margin: 24px auto;
            display: block;
            height: auto;
        }

        a {
            color: #0f9af1;
        }
    </style>
</head>

<body>
    <h1>404 &ndash; Page not found</h1>
    <p>The page you are looking for does not exist or has moved.</p>
    <a href="/">
        <img src="/images/404-background.webp" alt="Page not found at Guru Nanak College, Dehradun">
    </a>
    <p><a href="/">Go to the homepage</a> &middot; <a href="/admissions">Admissions</a> &middot; <a href="/contact">Contact us</a></p>
</body>

</html>
