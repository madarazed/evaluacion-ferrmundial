<?php
// insertar_venta.php
// Inserta cabecera (ventas) + detalle (detalle_ventas) usando PK naturales en vendedores/materiales
try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=ferrmundial;charset=utf8mb4","root","");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Tomar y validar datos básicos
    $doc_v = trim($_POST['documento_vendedor'] ?? '');
    $nom_v = trim($_POST['nombre_vendedor'] ?? '');
    $tel_v = trim($_POST['telefono_vendedor'] ?? '');

    $doc_c = trim($_POST['documento_comprador'] ?? '');
    $nom_c = trim($_POST['nombre_comprador'] ?? '');
    $tel_c = trim($_POST['telefono_comprador'] ?? '');

    $fecha = trim($_POST['fecha_venta'] ?? '');
    $codigo = trim($_POST['codigo_material'] ?? '');
    $nombre_mat = trim($_POST['nombre_material'] ?? '');
    $vu = floatval($_POST['valor_unitario'] ?? 0);
    $cantidad = intval($_POST['cantidad'] ?? 0);

    if (!$doc_v || !$nom_v || !$doc_c || !$nom_c || !$fecha || !$codigo || !$nombre_mat || $cantidad <= 0) {
        echo "Faltan datos obligatorios o cantidad inválida.";
        exit;
    }

    // Asegurar formato de fecha aceptable (ya viene como "YYYY-MM-DD HH:MM:SS" desde frontend)
    // Empezar transacción
    $pdo->beginTransaction();

    // Upsert vendedor (documento es PK)
    $stmt = $pdo->prepare("INSERT INTO vendedores (documento, nombre, telefono) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE nombre = VALUES(nombre), telefono = VALUES(telefono)");
    $stmt->execute([$doc_v, $nom_v, $tel_v]);

    // Upsert comprador
    $stmt = $pdo->prepare("INSERT INTO compradores (documento, nombre, telefono) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE nombre = VALUES(nombre), telefono = VALUES(telefono)");
    $stmt->execute([$doc_c, $nom_c, $tel_c]);

    // Upsert material (codigo_material es PK)
    $stmt = $pdo->prepare("INSERT INTO materiales (codigo_material, nombre, valor_unitario) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE nombre = VALUES(nombre), valor_unitario = VALUES(valor_unitario)");
    $stmt->execute([$codigo, $nombre_mat, $vu]);

    // Insert cabecera venta (valor_total temporal 0)
    $stmt = $pdo->prepare("INSERT INTO ventas (documento_vendedor, documento_comprador, fecha_venta, valor_total) VALUES (?, ?, ?, ?)");
    $stmt->execute([$doc_v, $doc_c, $fecha, 0.00]);
    $id_venta = $pdo->lastInsertId();

    // Insert detalle
    $vt = round($cantidad * $vu, 2);
    $stmt = $pdo->prepare("INSERT INTO detalle_ventas (id_venta, codigo_material, cantidad, valor_unitario, valor_total) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$id_venta, $codigo, $cantidad, $vu, $vt]);

    // Actualizar total en cabecera (si más detalles en el futuro, sumar)
    $stmt = $pdo->prepare("UPDATE ventas SET valor_total = (SELECT SUM(valor_total) FROM detalle_ventas WHERE id_venta = ?) WHERE id_venta = ?");
    $stmt->execute([$id_venta, $id_venta]);

    $pdo->commit();

    echo "Venta registrada correctamente (ID venta: $id_venta).";

} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    echo "Error al guardar la venta: " . $e->getMessage();
}
