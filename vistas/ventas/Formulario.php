<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Venta</h1>
                <input type="text" id="buscar" class="form-control" placeholder="Digite el nombre o marca del producto">
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Venta</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="container-fluid">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Marca</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="productos"></tbody>
            </table>
        </div>

        <div class="container-fluid mt-4">
            <h2 class="fs-4">Carrito</h2>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Marca</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="carrito"></tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Total:</th>
                        <th id="totalCarrito">0</th>
                        <th><button class="btn btn-outline-danger btn-sm" id="vaciarCarrito">Vaciar</button>
                      
                        <button class="btn btn-success btn-sm" id="registrarVenta">Registrar Venta</button>
                      
                      </th>

                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<script>
    const productos = <?= json_encode($productos, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    const buscar = document.getElementById("buscar");
    const tbodyProductos = document.getElementById("productos");
    const tbodyCarrito = document.getElementById("carrito");
    const totalCarrito = document.getElementById("totalCarrito");

    let carrito = JSON.parse(localStorage.getItem("carritoVenta")) ?? [];

    function escapar(valor) {
        const div = document.createElement("div");
        div.textContent = valor ?? "";
        return div.innerHTML;
    }

    function formatearPrecio(valor) {
        return Number(valor).toLocaleString("es-CO", {
            style: "currency",
            currency: "COP",
            maximumFractionDigits: 0
        });
    }

    function guardarCarrito() {
        localStorage.setItem("carritoVenta", JSON.stringify(carrito));
    }

    function pintarProductos(losProductos) {
        if (losProductos.length === 0) {
            tbodyProductos.innerHTML = `<tr><td colspan="6" class="text-center">No se encontraron productos</td></tr>`;
            return;
        }

        tbodyProductos.innerHTML = losProductos.map(p => `
            <tr>
                <td>${escapar(p.id)}</td>
                <td>${escapar(p.nombre)}</td>
                <td>${escapar(p.marca)}</td>
                <td>${escapar(p.precio)}</td>
                <td>${escapar(p.cantidad)}</td>
                <td><button class="btn btn-success" data-id="${escapar(p.id)}">+</button></td>
            </tr>
        `).join("");
    }

    function agregarProducto(producto) {
        const index = carrito.findIndex(item => item.id == producto.id);
        if (index >= 0) {
            carrito[index].cantidad++;
        } else {
            carrito.push({ ...producto, cantidad: 1 });
        }
        guardarCarrito();
        pintarCarrito();
    }

    function pintarCarrito() {
        if (carrito.length === 0) {
            tbodyCarrito.innerHTML = `<tr><td colspan="6" class="text-center">El carrito está vacío</td></tr>`;
            totalCarrito.textContent = formatearPrecio(0);
            return;
        }

        let total = 0;

        tbodyCarrito.innerHTML = carrito.map(item => {
            const subtotal = item.precio * item.cantidad;
            total += subtotal;
            return `
                <tr>
                    <td>${escapar(item.nombre)}</td>
                    <td>${escapar(item.marca)}</td>
                    <td>${formatearPrecio(item.precio)}</td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-secondary" data-accion="restar" data-id="${escapar(item.id)}">−</button>
                            <span class="btn disabled">${item.cantidad}</span>
                            <button class="btn btn-outline-secondary" data-accion="sumar" data-id="${escapar(item.id)}">+</button>
                        </div>
                    </td>
                    <td>${formatearPrecio(subtotal)}</td>
                    <td><button class="btn btn-danger btn-sm" data-accion="quitar" data-id="${escapar(item.id)}">Eliminar</button></td>
                </tr>
            `;
        }).join("");

        totalCarrito.textContent = formatearPrecio(total);
    }

    // Agregar desde la tabla de productos
    tbodyProductos.addEventListener("click", function (e) {
        const boton = e.target.closest("button[data-id]");
        if (!boton) return;
        const producto = productos.find(p => p.id == boton.dataset.id);
        if (producto) agregarProducto(producto);
    });

    // Sumar, restar y quitar en el carrito
    tbodyCarrito.addEventListener("click", function (e) {
        const boton = e.target.closest("button[data-accion]");
        if (!boton) return;

        const index = carrito.findIndex(item => item.id == boton.dataset.id);
        if (index < 0) return;

        switch (boton.dataset.accion) {
            case "sumar":
                carrito[index].cantidad++;
                break;
            case "restar":
                carrito[index].cantidad--;
                if (carrito[index].cantidad <= 0) carrito.splice(index, 1);
                break;
            case "quitar":
                carrito.splice(index, 1);
                break;
        }

        guardarCarrito();
        pintarCarrito();
    });

    document.getElementById("vaciarCarrito").addEventListener("click", function () {
        if (confirm("¿Vaciar el carrito?")) {
            carrito = [];
            guardarCarrito();
            pintarCarrito();
        }
    });

    buscar.addEventListener("input", function () {
        const busqueda = this.value.trim().toLowerCase();

        if (busqueda.length > 1) {
            pintarProductos(productos.filter(p =>
                p.nombre.toLowerCase().includes(busqueda) ||
                p.marca.toLowerCase().includes(busqueda)
            ));
        } else {
            pintarProductos(productos);
        }
    });

    pintarProductos(productos);
    pintarCarrito();

    let btnRegistrarVenta = document.getElementById("registrarVenta");
    btnRegistrarVenta.addEventListener("click", function(){
      if(carrito.length ===0){
        return alert("Carrito vacio")
      } 
      registrar()
    })

    async function registrar(){
      try {
          const result = await fetch('?c=venta&a=registrarventa',{
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
              productos: carrito.map(p =>({id: p.id, cantidad: p.cantidad}))
            })
          })
          const data = await result.json()
          //pendiente por terminar
      } catch (error) {
        alert(error.message)
      }
    }





</script>