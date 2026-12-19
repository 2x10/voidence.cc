<?php 
require __DIR__ . '/assets/api.php';
require __DIR__ . '/assets/config.php';

$head = render("components/head");
$home = render('pages/home');
$header = render('components/header');
$footer = render("components/footer");
?>

<!DOCTYPE html>
<html lang="de">

<head>
    <?= $head; ?>
</head>

<body>
    <div class="snowflakes">
        <div class="snowflake">☆</div> 
        <div class="snowflake">⛤</div> 
        <div class="snowflake">✧</div> 
        <div class="snowflake">☆</div> 
        <div class="snowflake">⛤</div> 
        <div class="snowflake">✧</div> 
        <div class="snowflake">☆</div> 
        <div class="snowflake">✧</div> 
        <div class="snowflake">☆</div> 
        <div class="snowflake">✧</div> 
        <div class="snowflake">☆</div> 
    </div>

    <header>
        <?= $header; ?>
    </header>
    
    <main>
        <?= $home; ?>
    </main>

    <footer>
        <?= $footer; ?>
    </footer>
</body>

</html>
