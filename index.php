<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Tienda básica (PHP) - Local MongoDB</title>
  <link rel="stylesheet" href="public/style.css">
</head>

<body>
  <main class="container">
    <h1>Tienda básica (PHP)</h1>

    <section class="card">
      <h2>Proveedores (MySQL/MAMP)</h2>
      <form id="supplier-form">
        <input name="name" placeholder="Nombre" required>
        <input name="category" placeholder="Rubro (opcional)">
        <button type="submit">Crear</button>
      </form>
      <ul id="suppliers-list"></ul>
    </section>

    <section class="card">
      <h2>Productos (MongoDB Local)</h2>
      <div class="form-actions">
        <form id="product-form">
          <input name="name" placeholder="Nombre producto" required>
          <input name="price" placeholder="Precio" type="number" step="0.01">
          <input name="supplierId" placeholder="supplierId (número)">
          <button type="submit">Crear</button>
        </form>
        <div class="export-section">
          <button id="export-btn" type="button" onclick="exportProducts()">📥 Descargar JSON</button>
        </div>
      </div>
      <ul id="products-list"></ul>
    </section>

    <section id="consulta-productos" style="margin-top: 20px;">
      <h2>Consultar productos por proveedor</h2>
      <input type="number" id="supplierIdInput" placeholder="Ingrese ID del proveedor">
      <button onclick="buscarProductosPorProveedor()">Buscar</button>
      <div id="productosResult" style="margin-top: 15px;"></div>
    </section>

  </main>

  <script src="public/app.js"></script>
  <script>
    // Add export functionality
    function exportProducts() {
      const exportBtn = document.getElementById('export-btn');
      exportBtn.disabled = true;
      exportBtn.textContent = 'Descargando...';

      // Create hidden link to trigger download
      const link = document.createElement('a');
      link.href = 'api/export.php';
      link.download = 'productos_' + new Date().toISOString().slice(0, 19).replace(/:/g, '-') + '.json';
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);

      // Reset button
      setTimeout(() => {
        exportBtn.disabled = false;
        exportBtn.textContent = '📥 Descargar JSON';
      }, 2000);
    }
  </script>
</body>

</html>