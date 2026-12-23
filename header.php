<?php
$title = 'Горячев Владислав Алексеевич, 251-361, лабораторная работа № 3';

$menu = [
    'index.php' => 'Земля',
    'moon.php' => 'Луна',
    'apollo.php' => 'Аполлон',
];

date_default_timezone_set('Europe/Moscow');
$now = time();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav>
            <?php foreach ($menu as $address => $name) { ?>
                <a href="<?php echo $address; ?>"<?php
                if ($address === $page) {
                    echo ' class="selected_menu" aria-current="page"';
                }
                echo '>' . $name;
                ?></a>
            <?php } ?>
        </nav>
    </header>
