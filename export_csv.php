<?php
// export_csv.php - exportar mismo query que reportes a CSV
try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=ferrmundial;charset=utf8mb4","root","");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $desde = !empty($_GET['desde']) ? $_GET['desde'] : null;
    $hasta = !empty($_GET['hasta']) ? $_GET['hasta'] : null;
    $where = ""; $params = [];
    if ($desde) { $where .= " AND v.fecha_venta >= ?"; $params[] = $desde . " 00:00:00"; }
    if ($hasta) { $where .= " AND v.fecha_venta <= ?"; $params[] = $hasta . " 23:59:59"; }

    $sql = "SELECT v.id_venta, v.fecha_venta, vd.documento AS doc_vendedor, vd.nombre AS vendedor,
                   c.documento AS doc_comprador, c.nombre AS comprador,
                   d.codigo_material, m.nombre AS material, d.cantidad, d.valor_unitario, d.valor_total, v.valor_total AS total_venta
            FROM ventas v
            JOIN detalle_ventas d ON v.id_venta = d.id_venta
            JOIN vendedores vd ON v.documento_vendedor = vd.documento
            JOIN compradores c ON v.documento_comprador = c.documento
            JOIN materiales m ON d.codigo_material = m.codigo_material
            WHERE 1=1 $where
            ORDER BY v.fecha_venta DESC, v.id_venta DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=reporte_ventas.csv');

    $out = fopen('php://output','w');
    fputcsv($out, ['id_venta','fecha_venta','doc_vendedor','vendedor','doc_comprador','comprador','codigo_material','material','cantidad','valor_unitario','valor_total_detalle','valor_total_venta']);

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($out, $row);
    }
    fclose($out);
    exit;

} catch (Exception $e) {
    die("Error exportando CSV: " . $e->getMessage());
}
