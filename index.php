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
      <h2>Búsqueda avanzada (Sistema experto)</h2>
      <form id="search-form">
        <input name="minPrice" type="number" step="0.01" placeholder="Precio mínimo">
        <input name="maxPrice" type="number" step="0.01" placeholder="Precio máximo">
        <select name="condition">
          <option value="">Cualquier condición</option>
          <option value="new">Nuevo</option>
          <option value="used">Usado</option>
        </select>
        <button type="submit">Buscar</button>
        <button type="button" onclick="clearSearch()">Limpiar</button>
      </form>
      <div id="search-results" style="margin-top: 15px;"></div>
    </section>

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
          <select name="condition">
            <option value="new">Nuevo</option>
            <option value="used">Usado</option>
          </select>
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

    // Expert System Search functionality
    const searchForm = document.getElementById('search-form');
    const searchResults = document.getElementById('search-results');

    searchForm.addEventListener('submit', async e => {
      e.preventDefault();
      const formData = new FormData(searchForm);

      const params = new URLSearchParams();
      params.set('search', '1');

      if (formData.get('minPrice')) params.set('minPrice', formData.get('minPrice'));
      if (formData.get('maxPrice')) params.set('maxPrice', formData.get('maxPrice'));
      if (formData.get('condition')) params.set('condition', formData.get('condition'));

      try {
        const response = await fetch(`api/products.php?${params}`);
        const products = await response.json();

        searchResults.innerHTML = '';

        if (products.length === 0) {
          searchResults.innerHTML = '<p>No se encontraron productos con los criterios especificados</p>';
          return;
        }

        const resultsTitle = document.createElement('h3');
        resultsTitle.textContent = `Resultados (${products.length} productos):`;
        searchResults.appendChild(resultsTitle);

        products.forEach(p => {
          const item = document.createElement('div');
          item.style.cssText = 'border: 1px solid #ddd; padding: 10px; margin: 5px 0; border-radius: 5px;';
          item.innerHTML = `
            <strong>${p.name}</strong><br>
            Precio: $${p.price}<br>
            Estado: ${p.condition}<br>
            Proveedor ID: ${p.supplierId}
          `;
          searchResults.appendChild(item);
        });

      } catch (error) {
        console.error('Error en búsqueda:', error);
        searchResults.innerHTML = '<p>Error al realizar la búsqueda</p>';
      }
    });

    function clearSearch() {
      searchForm.reset();
      searchResults.innerHTML = '';
    }
  </script>
</body>

</html>