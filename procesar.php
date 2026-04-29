<?php
require_once 'conexion.php';
$productor = $_POST['productor'] ?? 'Anonimo';
$variedad = $_POST['variedad'] ?? 'No especificada';
$peso = $_POST['peso']?? 0;

if ($peso <5) {
    echo "<h3>Error: El lote de $productor es muy pequeño </h3>";

} else {
    try {
        // 4. Preparar la sentencia SQL (Seguridad ante todo)
        $sql = "INSERT INTO lotes_cafe (productor, variedad, peso) VALUES (:prod, :var, :peso)";
        $stmt = $conexion->prepare($sql);
        
        // 5. Ejecutar pasando los datos
        $stmt->execute([
            ':prod' => $productor,
            ':var'  => $variedad,
            ':peso' => $peso
        ]);
    echo "<h2>Registro exitoso</h2>";
    echo "El lote de <strong>$variedad</strong> entregado por <strong>$productor</strong> pesa <strong>$peso kilogramos</strong>";
    } catch (PDOException $e) {
         echo "Error al guardar: " . $e->getMessage();
    }
}
?>
<br>
<a href="index.php">Volver</a>

