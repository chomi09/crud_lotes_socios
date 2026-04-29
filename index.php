<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de cafe</title>
</head>
<body>
    <h2>Digitalización Cooperativa</h2>
    <form action="procesar.php" method="post">
        <label>Productor:</label><br>
        <input type="text" name="productor"><br><br>

        <label>Variedad:</Label><br>
        <select name="variedad"><br>
            <option value="catuai">CATUAI</option>
            <option value="catimor">CATIMOR</option>
            <option value="geisha">GEISHA</option>
        </select><br>

        <label>Peso (kg):</label><br>
        <input type="number" step="0.01" name="peso" required><br>
        <button type="summit">Registrar socio</button>

    </form>
</body>
</html>