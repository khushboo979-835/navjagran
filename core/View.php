<?php
// core/View.php
class View {
    public static function render($view, $data = []) {
        extract($data);
        ob_start();
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/' . $view . '.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
        return ob_get_clean();
    }

    public static function renderPartial($view, $data = []) {
        extract($data);
        ob_start();
        require_once __DIR__ . '/../views/' . $view . '.php';
        return ob_get_clean();
    }
}
?>
