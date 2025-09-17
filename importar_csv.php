<?php
// importar_csv.php - importador sencillo (una fila por venta+detalle)
try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=ferrmundial;charset=utf8mb4","root","");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (!isset($_FILES['csvfile'])) {
        echo "No se subió archivo.";
        exit;
    }
    if ($_FILES['csvfile']['error'] !== UPLOAD_ERR_OK) {
        echo "Error en la subida del archivo.";
        exit;
    }

    $tmp = $_FILES['csvfile']['tmp_name'];
    if (($handle = fopen($tmp, 'r')) === false) {
        echo "No se pudo abrir el archivo.";
        exit;
    }

    // Leer fila por fila. Se espera CSV con 11 columnas:
    // doc_vendedor,nom_vendedor,tel_vendedor,doc_comprador,nom_comprador,tel_comprador,fecha_venta,codigo_material,nombre_material,valor_unitario,cantidad
    $row = 0;
    // Iniciamos transacción global (básico). Para muchos registros se recomienda batching.
    $pdo->beginTransaction();
    while (($data = fgetcsv($handle, 0, ',')) !== false) {
        $row++;
        if (count($data) < 11) continue; // saltar filas incompletas

        list($doc_v, $nom_v, $tel_v,
             $doc_c, $nom_c, $tel_c,
             $fecha, $codigo, $nombre_mat, $vu, $cantidad) = array_map('trim', $data);

        if (!$doc_v || !$doc_c || !$fecha || !$codigo) continue;

        // Upserts con ON DUPLICATE KEY
        $stmt = $pdo->prepare("INSERT INTO vendedores (documento, nombre, telefono) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE nombre = VALUES(nombre), telefono = VALUES(telefono)");
        $stmt->execute([$doc_v, $nom_v, $tel_v]);

        $stmt = $pdo->prepare("INSERT INTO compradores (documento, nombre, telefono) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE nombre = VALUES(nombre), telefono = VALUES(telefono)");
        $stmt->execute([$doc_c, $nom_c, $tel_c]);

        $stmt = $pdo->prepare("INSERT INTO materiales (codigo_material, nombre, valor_unitario) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE nombre = VALUES(nombre), valor_unitario = VALUES(valor_unitario)");
        $stmt->execute([$codigo, $nombre_mat, floatval($vu)]);

        // Insert cabecera
        $stmt = $pdo->prepare("INSERT INTO ventas (documento_vendedor, documento_comprador, fecha_venta, valor_total) VALUES (?, ?, ?, 0)");
        $stmt->execute([$doc_v, $doc_c, $fecha]);
        $id_venta = $pdo->lastInsertId();

        // Insert detalle
        $vt = round(floatval($cantidad) * floatval($vu), 2);
        $stmt = $pdo->prepare("INSERT INTO detalle_ventas (id_venta, codigo_material, cantidad, valor_unitario, valor_total) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$id_venta, $codigo, intval($cantidad), floatval($vu), $vt]);

        // Actualizar total cabecera
        $stmt = $pdo->prepare("UPDATE ventas SET valor_total = (SELECT SUM(valor_total) FROM detalle_ventas WHERE id_venta = ?) WHERE id_venta = ?");
        $stmt->execute([$id_venta, $id_venta]);
    }

    $pdo->commit();
    fclose($handle);
    echo "Importación completada (filas procesadas: $row).";

} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    echo "Error importando CSV: " . $e->getMessage();
}
