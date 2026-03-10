<?php
require_once('functions/search_city_time.php');
$tokyo = searchCityTime('東京');
$city = htmlspecialchars($_GET['city'], ENT_QUOTES);
$comparison = searchCityTime($city);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>World Clock</title>
    <link rel="stylesheet" href="css/sanitize.css">
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/index.css">
</head>

<body>
    <header class="header">
        <div class="header__ttl">
            World Clock   
        </div>
    </header>

    <div class="main">
        <div>
        <div>
            <img class="flag__ja" src="img/<?php echo $tokyo['img']?>"alt="国旗">
        </div>
        <div class="wrap__ja">
            <span class="flag__ja__name"><?php echo $tokyo['name']?></span>
            <span class="flag__ja__time"><?php echo $tokyo['time']?></span> 
        </div>
        </div>
        <div > 
        <div>  
            <img class="flag__cun" src="img/<?php echo $comparison['img']?>"alt="国旗">
        </div>
        <div class="wrap__cun">      
            <span class="flag__cun__name"><?php echo $comparison['name']?></span>
            <span class="flag__cun__time"><?php echo $comparison['time']?></span>
        </div>
    </div>
    </div>
</body>