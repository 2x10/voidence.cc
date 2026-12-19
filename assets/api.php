<?php
function render(string $file, array $data = []): string
{
    extract($data);

    ob_start();
    include __DIR__ . "/../$file.php";
    return ob_get_clean();
}