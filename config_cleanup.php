<?php

$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator('config'));
foreach ($iterator as $file) {
    if ($file->isDir()) continue;
    $path = $file->getPathname();
    
    if (preg_match('/\.(php)$/', $path)) {
        $content = file_get_contents($path);
        $original = $content;

        // Strip multiline comments /* ... */
        $content = preg_replace('/\/\*[\s\S]*?\*\/\s*/', '', $content);
        
        // Strip single line comments // ...
        $content = preg_replace('/\/\/.*?\n/', "\n", $content);
        
        // Clean up excessive blank lines
        $content = preg_replace("/\n\s*\n/", "\n\n", $content);

        if ($original !== $content) {
            file_put_contents($path, $content);
            echo "Cleaned config: $path\n";
        }
    }
}
