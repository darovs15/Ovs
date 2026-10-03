
<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Демо</title>
    <style>
        h2 {
            text-align: center;
            padding-block: 40px;
        }
        .night {
            background-color: black;
            color: white;
        }
        .evening {
            background-color: black;
            color: white;
        }
        .afternoon {
            background-color: black;
            color: white;
        }
        .morning {
            background-color: black;
            color: white;
        }
        </style>
</head>
<body>
    <?php
    $x = 2;
    $y = 2;
    $z = $x + $y;
    echo "Это работает PHP";
    echo "<h1>$x+$y=$z</h1>";

    date_default_timezone_set('Europe/Moscow');
    //date_default_timezone_set('Asia/Yakutsk');
    //date_default_timezone_set('America/Los_Angeles');
    //date_default_timezone_set('Europe/London');
    $now = date('d.m.Y H:i');
    echo "<h2>Вы зашли на страницу $now </h2>";
    $hour = date('H');
    if($hour <6) {
        echo "<h2 class='night'>Доброй ночи!</h2>";
    }
    if ($hour >=6 && $hour <12) {
        echo "<h2 class='morning'>Доброе утро!</h2>";
    }
    if ($hour >=12 && $hour <18) {
        echo "<h2 class='afternoon'>Добрый день!</h2>";
    }
    if ($hour >=18) {
        echo "<h2 class='evening'>Добрый вечер!</h2>";
    }
    $days = [
        'Воскресенье',
        'Понедельник',
        'Вторник',
        'Среда',
        'Четверг',
        'Пятница',
        'Суббота'
    ];
    $day = date('w');
    echo "<h2> Сегодня: ".$days[$day] . "</h2>";

    if ($day == 0 || $day == 6) {
        echo "<h2> Сегодня выходной! </h2>";
    }

    $phrase = [
            'Вы отлично выглядите!',
            'Сегодня прекрасный день, как и вы',
            'Улыбнитесь, вам идет',
            'Сияйте, как солнечная погода сегодня)'
        ];
    $index = rand(0, count($phrase)-1);
    echo "<h2> Комплимент дня: ". $phrase[$index] . "</h2>";

    for ($i=1; $i <= $hour; $i++) {
        echo "*";
    }
    ?>
</body>
</html>