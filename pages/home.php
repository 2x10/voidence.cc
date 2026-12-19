<?php


$test = "test";
$stuff = 
[

    [
        "title" => "voidence.cc", 
        "alt_title" => "main page", 
        "demo_href" => "https://voidence.cc", 
        "src_href" => "https://github.com/2x10/voidence.cc",
        "status" => "default"
    ],
    [
        "title" => "borzoi.voidence.cc", 
        "alt_title" => "Lots of borzois", 
        "demo_href" => "https://borzoi.voidence.cc", 
        "src_href" => "https://github.com/2x10/borzoi",
        "status" => "default"
    ],
    [
        "title" => "dinosaur.voidence.cc", 
        "alt_title" => "main page", 
        "demo_href" => "https://voidence.cc", 
        "src_href" => "https://github.com/2x10/voidence.cc",
        "status" => "default"
    ],
    [
        "title" => "nervosa.space", 
        "alt_title" => "nervosa's home page", 
        "demo_href" => "https://nervosa.space", 
        "src_href" => "https://github.com/cherrynervosa/",
        "status" => "default"
    ],
    [
        "title" => "dev.voidence.cc", 
        "alt_title" => "Personal website, coming soon.", 
        "demo_href" => "https://dev.voidence.cc", 
        "src_href" => "https://github.com/2x10/",
        "status" => "indev"
    ],
    [
        "title" => "death.pm", 
        "alt_title" => "matrix server & IRC. Website coming soon", 
        "demo_href" => "https://voidence.cc", 
        "src_href" => "https://github.com/2x10",
        "status" => "indev"
    ],
    [
        "title" => "morae.voidence.cc", 
        "alt_title" => "Music project with nervosa (website coming soon)", 
        "demo_href" => "https://morae.voidence.cc", 
        "src_href" => "https://github.com/2x10/",
        "status" => "indev"
    ],
    [
        "title" => "mail.voidence.cc", 
        "alt_title" => "Personal email server & client", 
        "demo_href" => "https://mail.voidence.cc", 
        "src_href" => "https://github.com/mailcow/mailcow-dockerized",
        "status" => "service"
    ],
    [
        "title" => "pterodactyl.voidence.cc", 
        "alt_title" => "Personal hosting solution for game servers.", 
        "demo_href" => "https://pterodactyl.voidence.cc", 
        "src_href" => "https://github.com/pterodactyl",
        "status" => "service"
    ],
    [
        "title" => "convert.voidence.cc", 
        "alt_title" => "Personal image & video converter (ConvertX)", 
        "demo_href" => "https://convert.voidence.cc", 
        "src_href" => "https://github.com/c4illin/ConvertX",
        "status" => "service"
    ],
]

?>

<section>
<nav>

    <?php foreach ($stuff as $page): ?>

    <div class=" <?= htmlspecialchars($page["status"])?> ">

        <a href="<?= htmlspecialchars($page["demo_href"]) ?>" target="blank" class="left">
        <p>
            <?= htmlspecialchars($page["title"]) ?>
        </p>
        </a>
        <a href="<?= htmlspecialchars($page["src_href"]) ?>" target="blank">
            <img src="assets//image/github.png" alt="source code on github"/>
        </a>
    </div>

    <?php endforeach; ?>

</nav>
<img class="pfp" src="assets/image/2x10.png">


</section>
