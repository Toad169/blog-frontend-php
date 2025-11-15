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
        
        // Start output buffering
        ob_start();
        
        // Include the view file
        include $viewPath;
        
        // Get the contents and clean buffer
        $content = ob_get_clean();
        
        // Include layout
        $layoutPath = __DIR__ . '/../../views/layouts/app.php';
        if (file_exists($layoutPath)) {
            include $layoutPath;
        } else {
            echo $content;
        }
    }
    
    public static function component($component, $data = []) {
        $componentPath = __DIR__ . '/../../views/components/' . $component . '.php';
        
        if (!file_exists($componentPath)) {
            throw new \Exception("Component file not found: {$componentPath}");
        }
        
        extract($data);
        include $componentPath;
    }
}
?>