<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Code Quiz</title>
    <link rel="stylesheet" href="css/sanitize.css">
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/index.css">
</head>
<body>
   <header class="header">
            Status Code Quiz
    </header>
    
    <div class="qes">
        Q.以下の内容に当てはまるステータスコードを選んでください<br/>
        Webページが見つからない
    </div>
    <div class="ans">
        <form class="form" action="result.php" method="post" >

        <div >
            <input class="fig" type="button" name="301" value="301">
        </div>
        <div>
            <input class="fig" type="button" name="400" value="400">
        </div>
        <div>
            <input class="fig" type="button" name="404" value="404">
        </div>
        <div>
            <input class="fig" type="button" name="500" value="500">
        </div>

        <input  class="ans__btn" type="submit" name="submit" value="回答">
    </div>
</body>
</html>