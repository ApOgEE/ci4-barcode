<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contoh Barcode</title>
</head>
<body>
    <p>Ini adalah contoh barcode menggunakan tcpdf dan helper</p>
    <img src="data:image/png;base64,<?= esc($barcode_b64) ?>" alt="Barcode">
</body>
</html>