<?php
// index.php - Formulario para registrar una venta (una cabecera + 1 detalle por envío)
// Si deseas múltiples líneas por venta, te puedo ajustar el frontend.
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>FerrMundial - Registrar Venta</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background:#f6f8fb; }
    .card { border-radius:10px; box-shadow:0 8px 20px rgba(20,30,60,0.06); }
  </style>
</head>
<body>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Registrar Venta - FerrMundial</h3>
    <a href="reportes.php" class="btn btn-outline-primary btn-sm">Ir a reportes</a>
  </div>

  <div class="card p-4 mb-4">
    <form id="ventaForm" novalidate>
      <h5>Datos Vendedor</h5>
      <div class="row g-2 mb-3">
        <div class="col-md-4">
          <label class="form-label">Documento (PK)</label>
          <input name="documento_vendedor" id="documento_vendedor" class="form-control" required>
        </div>
        <div class="col-md-5">
          <label class="form-label">Nombre</label>
          <input name="nombre_vendedor" id="nombre_vendedor" class="form-control" required>
        </div>
        <div class="col-md-3">
          <label class="form-label">Teléfono</label>
          <input name="telefono_vendedor" id="telefono_vendedor" class="form-control">
        </div>
      </div>

      <h5>Datos Comprador</h5>
      <div class="row g-2 mb-3">
        <div class="col-md-4">
          <label class="form-label">Documento (PK)</label>
          <input name="documento_comprador" id="documento_comprador" class="form-control" required>
        </div>
        <div class="col-md-5">
          <label class="form-label">Nombre</label>
          <input name="nombre_comprador" id="nombre_comprador" class="form-control" required>
        </div>
        <div class="col-md-3">
          <label class="form-label">Teléfono</label>
          <input name="telefono_comprador" id="telefono_comprador" class="form-control">
        </div>
      </div>

      <h5>Cabecera Venta</h5>
      <div class="row g-2 mb-3">
        <div class="col-md-4">
          <label class="form-label">Fecha Venta</label>
          <input name="fecha_venta" id="fecha_venta" type="datetime-local" class="form-control" required>
        </div>
      </div>

      <h5>Detalle (un producto por formulario)</h5>
      <div class="row g-2 mb-3">
        <div class="col-md-3">
          <label class="form-label">Código Material (PK)</label>
          <input name="codigo_material" id="codigo_material" class="form-control" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Nombre Material</label>
          <input name="nombre_material" id="nombre_material" class="form-control" required>
        </div>
        <div class="col-md-2">
          <label class="form-label">Valor Unitario</label>
          <input name="valor_unitario" id="valor_unitario" type="number" step="0.01" class="form-control" required>
        </div>
        <div class="col-md-2">
          <label class="form-label">Cantidad</label>
          <input name="cantidad" id="cantidad" type="number" step="1" class="form-control" required>
        </div>
        <div class="col-md-1 d-flex align-items-end">
          <button id="submitBtn" type="button" class="btn btn-primary w-100">Guardar</button>
        </div>
      </div>
      <div id="alertArea"></div>
    </form>
  </div>

  <div class="card p-4">
    <h5>Importar registros (CSV)</h5>
    <form action="importar_csv.php" method="post" enctype="multipart/form-data">
      <div class="row g-2 align-items-center">
        <div class="col-md-6">
          <input name="csvfile" type="file" accept=".csv,text/csv" class="form-control" required>
        </div>
        <div class="col-auto">
          <button class="btn btn-secondary" type="submit">Importar CSV</button>
        </div>
      </div>
      <small class="form-text text-muted mt-2">Formato CSV: doc_vendedor,nom_vendedor,tel_vendedor,doc_comprador,nom_comprador,tel_comprador,fecha_venta,codigo_material,nombre_material,valor_unitario,cantidad</small>
    </form>
  </div>
</div>

<script src="script.js"></script>
</body>
</html>
