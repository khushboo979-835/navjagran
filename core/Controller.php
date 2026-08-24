<?php
// core/Controller.php
class Controller {
    protected function render($view, $data = []) {
        extract($data);
        ob_start();
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/' . $view . '.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
        echo ob_get_clean();
    }
}