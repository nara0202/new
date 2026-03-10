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
    <div class="main">日本と世界にの時間を比較</div>
    <div class="main__form">
        <form  action="result.php" method="get">
            <select name="city">
                <option value="シドニー">シドニー</option>
                <option value="上海">上海</option>
                <option value="モスクワ">モスクワ</option>
                <option value="ロンドン">ロンドン</option>
                <option value="ヨハネスブルグ">ヨハネスブルグ</option>
                <option value="ニューヨーク">ニューヨーク</option>
            </select>
            <input class="main__btn" type="submit" value="検索">
        </form>
    </div>
</body>
</html>