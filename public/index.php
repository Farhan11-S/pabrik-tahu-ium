<?php
// public/index.php
require __DIR__ . '/../app/functions.php';
$config = require __DIR__ . '/../app/config.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// simple routing
switch ($uri) {
    case '/':
    case '/home':
        view('home.php', ['config' => $config]);
        break;

    case '/about':
        view('about.php', ['config' => $config]);
        break;

    case '/products':
        // fetch products from DB
        $stmt = db()->query("SELECT * FROM wadah ORDER BY id ASC");
        $wadahs = $stmt->fetchAll();
        view('products.php', ['config' => $config, 'wadahs' => $wadahs]);
        break;

    case '/contact':
        view('contact.php', ['config' => $config]);
        break;

    case '/order':
        // order form (GET) or forwarded after POST
        // load wadah for select
        $stmt = db()->query("SELECT id, jenis_wadah, harga_satuan FROM wadah ORDER BY id ASC");
        $wadahs = $stmt->fetchAll();
        view('order-form.php', ['config' => $config, 'wadahs' => $wadahs]);
        break;

    case '/submit-order':
        // form submits to app/order-handler.php (POST) - route to it
        require __DIR__ . '/../app/order-handler.php';
        break;

    case '/admin':
        // VERY simple auth: check basic HTTP auth or cookie - here we use very simple _auth_ gate for demo
        // NOTE: Replace with actual auth before production
        if (!isset($_SERVER['PHP_AUTH_USER'])) {
            header('WWW-Authenticate: Basic realm="Admin Area"');
            header('HTTP/1.0 401 Unauthorized');
            echo 'Authentication required';
            exit;
        } else {
            // In production, verify credentials against users table (hashed)
            view('admin.php', ['config' => $config]);
        }
        break;

    default:
        header("HTTP/1.0 404 Not Found");
        echo '404';
        break;
}
