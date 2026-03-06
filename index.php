<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Casa Famiglia</title>
</head>
<body>
    <h1>Casa Famiglia</h1>
<?php
    // echo "<pre>". file_get_contents("database.json") ."</pre>"
    $file = file_get_contents("database.json");
    $json = json_decode($file);
    // echo "<pre>";
    // var_dump($json);
    // echo "</pre>";
    echo "<ul>";
    foreach($json->casafamiglia as $casa) {
        echo "<li>tutor:<ul>";
        foreach($casa->tutor as $tutor) {
            echo "<li>". $tutor->denominazione ."</li>";
        }
        echo "</ul></il>";
    }
    echo "</ul>";
?>
</body>
</html>