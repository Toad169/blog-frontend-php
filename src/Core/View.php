<?php
namespace BlogFrontend\Core;

class View {
    public static function render($view, $data = []) {
        $viewPath = __DIR__ . '/../../views/' . str_replace('.', '/', $view) . '.php';
        
        if (!file_exists($viewPath)) {
            // Instead of throwing exception, render error page
            self::renderError(404, "View file not found: {$view}");
            return false;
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
    
    public static function renderError($code = 500, $message = '') {
        http_response_code($code);
        
        $errorViewPath = __DIR__ . '/../../views/errors/' . $code . '.php';
        
        if (file_exists($errorViewPath)) {
            // Render the specific error page
            extract(['message' => $message]);
            include $errorViewPath;
        } else {
            // Fallback to simple error message
            echo "<h1>{$code} Error</h1>";
            if ($message) {
                echo "<p>{$message}</p>";
            }
        }
        
        return true;
    }
}
?>