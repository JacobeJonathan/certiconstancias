<?php
class Router {
    private $routes = [];

    public function add($method, $path, $ctrl, $action) {
        $this->routes[] = compact('method','path','ctrl','action');
    }

    public function dispatch($uri, $method) {
        $uri = strtok($uri, '?');
        foreach ($this->routes as $r) {
            $pat = '#^'.preg_replace('/\{[^}]+\}/', '([^/]+)', $r['path']).'$#';
            if ($r['method'] === $method && preg_match($pat, $uri, $m)) {
                array_shift($m);
                $file = BASE_PATH.'/app/Controllers/'.$r['ctrl'].'.php';
                if (!file_exists($file)) { http_response_code(500); die("Controller not found: ".$r['ctrl']); }
                require_once $file;
                $obj = new $r['ctrl']();
                return call_user_func_array([$obj, $r['action']], $m);
            }
        }
        http_response_code(404);
        include BASE_PATH.'/app/Views/404.php';
    }
}
