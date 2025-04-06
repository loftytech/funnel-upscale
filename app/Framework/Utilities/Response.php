<?php
namespace App\Framework\Utilities;

use App\Framework\View\View;

class Response {
    public static function send(array $data, int $statusCode = 200) {
        header('Content-Type: application/json');
        http_response_code($statusCode);
        echo json_encode($data);
        exit;
    }

    public static function view(string $viewName, array $data = [], string $layout = "default", int $statusCode = 200) {
		// View::make($viewName, $data);

		View::useLayout($viewName, $data, $layout);
        exit;
    }
    


    public static function rawView(string $viewName, array $data = [], int $statusCode = 200) {
		View::rawView($viewName, $data);
        exit;
    }


    public static function redirect(string $route) {
        header("Location: $route");
        exit;
    }
}

?>