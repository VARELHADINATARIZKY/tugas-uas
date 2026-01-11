<?php
class View {

    /**
     * Render view
     * 
     * @param string $view Nama file view, contoh: 'kegiatan/index'
     * @param array $data Data yang dikirim ke view
     */
    public static function render($view, $data = []) {
        // Ekstrak data menjadi variable
        extract($data);

        // Lokasi file view
        $viewFile = __DIR__ . "/../Views/$view.php";

        // Header dan footer layout
        $headerFile = __DIR__ . "/../Views/layouts/header.php";
        $footerFile = __DIR__ . "/../Views/layouts/footer.php";

        if(file_exists($viewFile)){
            if(file_exists($headerFile)) require $headerFile;
            require $viewFile;
            if(file_exists($footerFile)) require $footerFile;
        } else {
            echo "View '$view' tidak ditemukan!";
        }
    }
}
