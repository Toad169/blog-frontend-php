<?php
namespace BlogFrontend\Core;

class View {
    public static function render($view, $data = []) {
        $viewPath = __DIR__ . '/../../views/' . str_replace('.', '/', $view) . '.php';
        
        if (!file_exists($viewPath)) {
            throw new \Exception("View file not found: {$viewPath}");
        }
        
        // Extract data to variables
        extract($data);
        
        // Start output buffering to capture the view content
        ob_start();
        include $viewPath;
        $content = ob_get_clean();
        
        // Now include the layout with the captured content
        $layoutPath = __DIR__ . '/../../views/layouts/app.php';
        if (file_exists($layoutPath)) {
            // Extract data again for layout access
            extract($data);
            include $layoutPath;
        } else {
            // If no layout, just output the content
            echo $content;
        }
        
        return true;
    }
}
?>