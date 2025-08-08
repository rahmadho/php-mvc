<?php
if (!function_exists('view')) {
    function view($view_path, $data = [])
    {
        // Check if template file exists
        if (!file_exists($file_path = view_root($view_path))) {
            throw new Exception("View template '$file_path' not found");
        }

        // Extract variables from data array
        extract($data);

        // Capture output buffer
        // ob_start();

        // Include the view template file
        include $file_path;

        // Get captured output
        // $output = ob_get_contents();

        // Clean output buffer
        // ob_end_clean();

        // Return the rendered view content
        // return $output;
    }
}
if (!function_exists('template')) {
    function template($file, $data = []) {
        $path = __DIR__."/../views/template/".$file.".php";
        if (!file_exists($path)) {
            throw new Exception("Component template '$path' not found");
        }
        // Extract variables from data array
        extract($data);
        include $path;
    }
}
if (!function_exists('view_root')) {
    function view_root($path) {
        return __DIR__."/../views/pages/$path.php";
    }
}
if (!function_exists('redirect')) {
    function redirect($url, $statusCode = 302) {
        // Check if the URL is valid
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            throw new Exception("Invalid redirect URL: $url");
        }
    
        // Set the appropriate HTTP status code
        header("HTTP/1.1 " . $statusCode . " Moved Permanently");
    
        // Add the Location header with the redirect URL
        header("Location: $url");
    
        // Exit immediately to prevent further output
        exit;
    }
    
}
if (!function_exists('url')) {
    function url($path = '') {
        // $isHTTPS = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';
        // $protocol = $isHTTPS ? 'https://' : 'http://';
        $host = env('APP_HOST', $_SERVER['HTTP_HOST']);
        return $host.'/'.ltrim($path, '/');
    }
}
if (!function_exists('asset')) {
    function asset($path = '') {
        $host = env('APP_HOST', $_SERVER['HTTP_HOST']);
        return $host.'/public/'.ltrim($path, '/');
    }
}
if (!function_exists('loadCss')) {
    function loadCss($path) {
        $url = asset($path);
        return "<link rel=\"stylesheet\" href=\"{$url}\">";
    }
}
if (!function_exists('env')) {
    function env($key, $default = null) {
        return (isset($_ENV[$key])) ? $_ENV[$key] : $default;
    }
}

// SESSION
if (!function_exists('session')) {
    function session($key, $value = null) {
        if ($value) $_SESSION[$key] = $value;
        return (isset($_SESSION[$key])) ? $_SESSION[$key] : $value;
    }
}
if (!function_exists('session_set')) {
    function session_set($key, $value = null) {
        return $_SESSION[$key] = $value;
    }
}
if (!function_exists('session_remove')) {
    function session_remove($key) {
        if (isset($_SESSION[$key])) unset($_SESSION[$key]);
        return true;
    }
}
if (!function_exists('destroy')) {
    function destroy($key) {
        if (isset($_SESSION[$key])) unset($_SESSION[$key]);
        // jika diperlukan menghapus seluruh sesi
        // session_destroy();
        return true;
    }
}
if (!function_exists('auth')) {
    function auth() {
        return session('auth');
    }
}
if (!function_exists('flash')) {
    function flash($key, $message = null) {
        if ($message) $_SESSION[$key] = $message;
        if (isset($_SESSION[$key]) && !$message) {
            $message = $_SESSION[$key];
            unset($_SESSION[$key]);
        }
        return $message;
    }
}

// Collection
if (!function_exists('collect')) {
    function collect($data) {
        return new Rahmadho\Projects\Utils\Collection($data);
    }
}

// Request
if (!function_exists('post')) {
    function post($key = null) {
        if ($key) return ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST[$key])) ? $_POST[$key] : null;
        return $_POST;
    }
}
if (!function_exists('get')) {
    function get($key = null) {
        if ($key) return ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET[$key])) ? $_GET[$key] : null;
        return $_GET;
    }
}