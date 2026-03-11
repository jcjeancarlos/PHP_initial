<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>random</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <h1>working a random number</h1>
        <?php 
        $min=0;
        $max=1000;

        $num = mt_rand($min, $max);

        echo "generating a random number between ".$min. " e ".$max."...\n";
        echo "O numero gereado é: <strong>".($num)."</strong>";

        ?>

        <button onclick="javascript:document.location.reload( )">&#x1f504; RELOAD</button>

    </main>
    
</body>
</html>