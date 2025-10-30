async function jfetch(url, opts){
  const r = await fetch(url, opts);
  if (!r.ok) throw new Error(await r.text());
  return r.json();
}

// Suppliers
const sForm = document.getElementById('supplier-form'), sList = document.getElementById('suppliers-list');
sForm.addEventListener('submit', async e=>{
  e.preventDefault();
  const f = new FormData(sForm);
  const body = { name: f.get('name'), category: f.get('category') };
  await jfetch('api/suppliers.php', { method:'POST', headers:{'content-type':'application/json'}, body:JSON.stringify(body)});
  sForm.reset(); loadSuppliers();
});
async function loadSuppliers(){
  const items = await jfetch('api/suppliers.php');
  console.log('Suppliers data:', items);
sList.innerHTML = items.map(i=>`<li>${i.supplierId} - <strong>${i.name}</strong> (${i.category||'-'}) <button onclick="delSupplier(${i.supplierId})" class='smallbtn'>Eliminar</button></li>`).join('');}
window.delSupplier = async id=>{ if(!confirm('Eliminar?')) return; await jfetch('api/suppliers.php?id='+id, {method:'DELETE'}); loadSuppliers(); }
loadSuppliers().catch(()=>{});

// Products - Updated to include condition
const pForm = document.getElementById('product-form'), pList = document.getElementById('products-list');
pForm.addEventListener('submit', async e=>{
  e.preventDefault();
  const f = new FormData(pForm);
  const body = { 
    name: f.get('name'), 
    price: f.get('price'), 
    supplierId: f.get('supplierId'),
    condition: f.get('condition')
  };
  
  // DEBUG: Check what we're sending
  console.log('Sending to server:', body);
  
  await jfetch('api/products.php', { method: 'POST', headers: { 'content-type': 'application/json' }, body: JSON.stringify(body) });
  pForm.reset(); loadProducts();
});

async function loadProducts(){
  const items = await jfetch('api/products.php');
  pList.innerHTML = items.map(i=>`<li>${i._id ? i._id.$oid : ''} - ${i.name} | $${i.price} | ${i.condition === 'new' ? 'Nuevo' : (i.condition === 'used' ? 'Usado' : i.condition)} <button onclick="delProduct('${i._id ? i._id.$oid : ''}')">Eliminar</button></li>`).join('');
}

window.delProduct = async id => { if(!id || !confirm('Eliminar?')) return; await fetch('api/products.php?id='+id, { method:'DELETE' }); loadProducts(); }
loadProducts().catch(()=>{});

// Buscar productos por proveedor
async function buscarProductosPorProveedor() {
    const supplierId = document.getElementById('supplierIdInput').value;
    if (!supplierId || isNaN(supplierId)) { alert("Por favor, ingresa un ID válido"); return; }
    try {
        const response = await fetch(`api/products.php?supplierId=${supplierId}`);
        const productos = await response.json();
        const resultsDiv = document.getElementById('productosResult');
        resultsDiv.innerHTML = '';
        if (productos.length === 0) {
            resultsDiv.innerHTML = `<p>No hay productos para el proveedor ID ${supplierId}</p>`;
            return;
        }
        productos.forEach(p => {
            const item = document.createElement('div');
            item.classList.add('producto-item');
            item.innerHTML = `
                <strong>${p.name}</strong><br>
                Precio: $${p.price}<br>
                Estado: ${p.condition === 'new' ? 'Nuevo' : (p.condition === 'used' ? 'Usado' : p.condition)}<br>
                ID Proveedor: ${p.supplierId}
            `;
            resultsDiv.appendChild(item);
        });
    } catch (error) {
        console.error("Error al buscar productos:", error);
    }
}
