<?php
// class App {
//     protected $controller = "PostController";
//     protected $method = "index";
//     protected $params = [];

//     public function __construct() {
//         $url = $this->parseUrl();

//         // Controller
//         if(isset($url[0]) && file_exists("app/Controllers/" . ucfirst($url[0]) . "Controller.php")) {
//             $this->controller = ucfirst($url[0]) . "Controller";
//             unset($url[0]);
//         }
//         require_once "app/Controllers/" . $this->controller . ".php";
//         $this->controller = new $this->controller;

//         // Method
//         if(isset($url[1]) && method_exists($this->controller, $url[1])) {
//             $this->method = $url[1];
//             unset($url[1]);
//         }

//         // Params
//         $this->params = $url ? array_values($url) : [];

//         call_user_func_array([$this->controller, $this->method], $this->params);
//     }

//     private function parseUrl() {
//         if(isset($_GET['url'])) {
//             return explode("/", filter_var(rtrim($_GET['url'], "/"), FILTER_SANITIZE_URL));
//         }
//         return [];
//     }
// }

class App {
    protected $controller = "PostController";
    protected $method = "index";
    protected $params = [];

    public function __construct() {
        $url = $this->parseUrl();

        // Controller
        if (isset($url[0]) && file_exists("app/Controllers/" . ucfirst($url[0]) . "Controller.php")) {
            $this->controller = ucfirst($url[0]) . "Controller";
            unset($url[0]);
        }
        require_once "app/Controllers/" . $this->controller . ".php";
        $this->controller = new $this->controller;

        // Method
        if (isset($url[1]) && method_exists($this->controller, $url[1])) {
            $this->method = $url[1];
            unset($url[1]);
        }

        // Params
        $this->params = $url ? array_values($url) : [];

        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    private function parseUrl() {
        if (isset($_GET['url'])) {
            // case 1: index.php?url=post/show/1
            $url = $_GET['url'];
        } else {
            // case 2: /post/show/1 (requires .htaccess)
            $uri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
            // remove project folder (mvc-curd) if inside htdocs
            $folder = basename(dirname(__DIR__, 2)); // "mvc-curd"
            if (str_starts_with($uri, $folder)) {
                $uri = substr($uri, strlen($folder));
            }
            $url = $uri;
        }

        return $url ? explode("/", filter_var(rtrim($url, "/"), FILTER_SANITIZE_URL)) : [];
    }
}
