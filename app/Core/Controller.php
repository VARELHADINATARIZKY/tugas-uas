<?php

class Controller
{
    protected function view($view, $data = [], $useLayout = true)
    {
        extract($data);

        if ($useLayout) {
            require __DIR__ . '/../Views/layouts/header.php';
        }

        require __DIR__ . '/../Views/' . $view . '.php';

        if ($useLayout) {
            require __DIR__ . '/../Views/layouts/footer.php';
        }
    }
}