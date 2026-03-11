<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor EURxUSD</title>
</head>
<body>
    <main>
        <h1>Currency Coverter</h1>
        <?php
        $price = 1.25;
        $euro = $_REQUEST["money"] ?? 0;
        $dolar = $euro * $price;

        $standard = numfmt_create("en" , NumberFormatter::CURRENCY);

        echo "The " . numfmt_format_currency($standard, $euro, "EUR") . " are equivalent to " . numfmt_format_currency($standard, $dolar, "USD");
        ?>

        <button onclick="javascript:window.location.href='index.html'">&#x2b05; RETURN</button>
    </main>
</body>
</html>