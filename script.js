// script.js - Envío AJAX (fetch) para insertar venta (cabecera + detalle)
document.getElementById('submitBtn').addEventListener('click', async function(){
  const form = document.getElementById('ventaForm');
  // Construir FormData manualmente para garantizar arrays / campos bien formateados
  const fd = new FormData();
  fd.append('documento_vendedor', document.getElementById('documento_vendedor').value.trim());
  fd.append('nombre_vendedor', document.getElementById('nombre_vendedor').value.trim());
  fd.append('telefono_vendedor', document.getElementById('telefono_vendedor').value.trim());

  fd.append('documento_comprador', document.getElementById('documento_comprador').value.trim());
  fd.append('nombre_comprador', document.getElementById('nombre_comprador').value.trim());
  fd.append('telefono_comprador', document.getElementById('telefono_comprador').value.trim());

  // datetime-local -> convert to "YYYY-MM-DD HH:MM:SS"
  let fecha = document.getElementById('fecha_venta').value;
  if (fecha.includes('T')) fecha = fecha.replace('T',' ') + ':00';
  fd.append('fecha_venta', fecha);

  fd.append('codigo_material', document.getElementById('codigo_material').value.trim());
  fd.append('nombre_material', document.getElementById('nombre_material').value.trim());
  fd.append('valor_unitario', document.getElementById('valor_unitario').value.trim());
  fd.append('cantidad', document.getElementById('cantidad').value.trim());

  try {
    const resp = await fetch('insertar_venta.php', { method: 'POST', body: fd });
    const text = await resp.text();
    document.getElementById('alertArea').innerHTML = '<div class="alert alert-info mt-2">'+ text +'</div>';
    form.reset();
  } catch (err) {
    document.getElementById('alertArea').innerHTML = '<div class="alert alert-danger mt-2">Error: '+ err.message +'</div>';
  }
});
