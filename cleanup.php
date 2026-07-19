<?php

function processFile($filePath) {
    $content = file_get_contents($filePath);
    $original = $content;

    // Controllers boilerplate
    $patterns = [
        '/\/\*\*[\s\*]*Display a listing of the resource\.[\s\*]*\*\/\s*/',
        '/\/\*\*[\s\*]*Show the form for creating a new resource\.[\s\*]*\*\/\s*/',
        '/\/\*\*[\s\*]*Store a newly created resource in storage\.[\s\*]*\*\/\s*/',
        '/\/\*\*[\s\*]*Display the specified resource\.[\s\*]*\*\/\s*/',
        '/\/\*\*[\s\*]*Show the form for editing the specified resource\.[\s\*]*\*\/\s*/',
        '/\/\*\*[\s\*]*Update the specified resource in storage\.[\s\*]*\*\/\s*/',
        '/\/\*\*[\s\*]*Remove the specified resource from storage\.[\s\*]*\*\/\s*/',
        '/\/\*\*[\s\*]*Run the migrations\.[\s\*]*\*\/\s*/',
        '/\/\*\*[\s\*]*Reverse the migrations\.[\s\*]*\*\/\s*/',
        '/\/\*\*[\s\*]*Determine if the user is authorized to make this request\.[\s\*]*\*\/\s*/',
        '/\/\*\*[\s\*]*Get the validation rules that apply to the request\..*?\*\/\s*/s',
        '/<!-- ========================================== -->\s*<!-- \d+\..*?-->\s*<!-- ========================================== -->\s*/s',
        '/\s*/',
        '/\s*/',
        '/\s*/',
        '/\s*/',
        '/\s*/',
        '/\s*/',
        '/\s*/',
        '/\s*/',
        '/\s*/',
        '/\s*/',
        '/\s*/',
        '/\s*/',
        '/\/\/\s*1\. Key Metrics \(Today vs Total\)\s*/',
        '/\/\/\s*2\. Recent Transactions \(Latest 5\)\s*/',
        '/\/\/\s*3\. Payment Methods Breakdown \(All Time\)\s*/',
        '/\/\/\s*4\. Order Type Breakdown \(All Time\)\s*/',
        '/\/\/\s*5\. Top 5 Best Selling Products\s*/',
        '/\/\/\s*6\. Products that are low on stock \(<= 5\)\s*/',
        '/\/\/\s*Calculate total first\s*/',
        '/\/\/\s*1\. Create Transaction\s*/',
        '/\/\/\s*2\. Create Transaction Items & Deduct Stock\s*/',
        '/\/\/\s*Deduct stock\s*/',
        '/\/\/\s*Create Item\s*/',
        '/\/\/\s*Usually the user is retrieved via auth\(\)->id\(\), but for this demo\/template we will hardcode 1 if no user is logged in\s*/'
    ];

    foreach ($patterns as $pattern) {
        $content = preg_replace($pattern, '', $content);
    }

    if ($original !== $content) {
        file_put_contents($filePath, $content);
        echo "Cleaned: $filePath\n";
    }
}

$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator('.'));
foreach ($iterator as $file) {
    if ($file->isDir()) continue;
    $path = $file->getPathname();
    
    // Skip vendor, node_modules, storage
    if (strpos($path, 'vendor') !== false || strpos($path, 'node_modules') !== false || strpos($path, 'storage') !== false) {
        continue;
    }

    if (preg_match('/\.(php)$/', $path)) {
        processFile($path);
    }
}
