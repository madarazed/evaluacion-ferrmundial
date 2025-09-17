Proyecto FerrMundial - Completo y Corregido
=============================

Estructura de base de datos:
- vendedores: documento (PK)
- compradores: documento (PK)
- materiales: codigo_material (PK)
- ventas: relaciona vendedor, comprador y material con sus ventas

Archivos:
- index.php -> formulario principal con Bootstrap
- script.js -> AJAX para insertar ventas
- insertar_venta.php -> guarda ventas en BD
- importar_csv.php -> carga masiva desde CSV
- reportes.php -> muestra reporte con Bootstrap
- export_csv.php -> exporta reporte a CSV
- database.sql -> script SQL para crear BD
- diagram.txt -> MER en texto

Formato CSV esperado (11 columnas):
doc_vendedor, nom_vendedor, tel_vendedor, doc_comprador, nom_comprador, tel_comprador, codigo_material, nombre_material, valor_unitario, cantidad, fecha

Ejemplo:
1234,Juan Perez,3101112233,5678,Ana Gomez,3105558877,CLV01,Clavos,200,10,2025-09-01
