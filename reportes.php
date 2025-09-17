<?php
// reportes.php - Muestra el reporte con JOIN entre ventas, detalle_ventas, vendedores, compradores y materiales
try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=ferrmundial;charset=utf8mb4","root","");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Filtros simples (opcional): desde / hasta por fecha
    $desde = !empty($_GET['desde']) ? $_GET['desde'] : null;
    $hasta = !empty($_GET['hasta']) ? $_GET['hasta'] : null;

    $where = "";
    $params = [];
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
            ORDER BY v.fecha_venta DESC, v.id_venta DESC
            LIMIT 5000";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    die("Error cargando reporte: " . $e->getMessage());
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Reporte - FerrMundial</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Reporte de Ventas</h3>
    <a href="index.php" class="btn btn-outline-secondary btn-sm">Volver</a>
  </div>

  <div class="card p-3 mb-3">
    <form class="row g-2" method="get">
      <div class="col-auto"><input type="date" name="desde" class="form-control form-control-sm" value="<?= htmlspecialchars($desde ?? '') ?>"></div>
      <div class="col-auto"><input type="date" name="hasta" class="form-control form-control-sm" value="<?= htmlspecialchars($hasta ?? '') ?>"></div>
      <div class="col-auto"><button class="btn btn-primary btn-sm">Filtrar</button></div>
      <div class="col-auto"><a href="export_csv.php?<?= http_build_query(['desde'=>$desde,'hasta'=>$hasta]) ?>" class="btn btn-success btn-sm">Exportar CSV</a></div>
    </form>
  </div>

  <div class="card p-3">
    <div class="table-responsive">
      <table class="table table-striped table-sm">
        <thead class="table-dark">
          <tr>
            <th>ID Venta</th><th>Fecha</th><th>Doc Vendedor</th><th>Vendedor</th><th>Doc Comprador</th><th>Comprador</th>
            <th>Código</th><th>Material</th><th class="text-end">Cant.</th><th class="text-end">Val. Unit.</th><th class="text-end">Val. Detalle</th><th class="text-end">Val. Venta</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($rows)): ?>
            <tr><td colspan="12" class="text-center small text-muted">No hay resultados</td></tr>
          <?php else: foreach($rows as $r): ?>
            <tr>
              <td><?= htmlspecialchars($r['id_venta']) ?></td>
              <td><?= htmlspecialchars($r['fecha_venta']) ?></td>
              <td><?= htmlspecialchars($r['doc_vendedor']) ?></td>
              <td><?= htmlspecialchars($r['vendedor']) ?></td>
              <td><?= htmlspecialchars($r['doc_comprador']) ?></td>
              <td><?= htmlspecialchars($r['comprador']) ?></td>
              <td><?= htmlspecialchars($r['codigo_material']) ?></td>
              <td><?= htmlspecialchars($r['material']) ?></td>
              <td class="text-end"><?= number_format($r['cantidad'],0) ?></td>
              <td class="text-end"><?= number_format($r['valor_unitario'],2) ?></td>
              <td class="text-end"><?= number_format($r['valor_total'],2) ?></td>
              <td class="text-end"><?= number_format($r['total_venta'],2) ?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>
