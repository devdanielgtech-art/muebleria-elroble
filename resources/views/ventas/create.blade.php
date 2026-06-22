@extends('layouts.pos')

@section('title', 'Punto de Venta - Mueblería El Roble')

@section('content')
<div id="pos-app">
    <div class="row" style="height: calc(100vh - 80px);">
        <!-- Panel de productos -->
        <div class="col-md-8">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <div class="row g-2 mb-3">
                        <div class="col-md-8">
                            <label class="form-label">Buscar Producto</label>
                            <input type="text" id="searchProducto" class="form-control" placeholder="Escriba el nombre o SKU...">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Cliente</label>
                            <select id="clienteSelect" class="form-control">
                                <option value="">Mostrador (sin cliente)</option>
                                @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id_cliente }}">{{ $cliente->nombre_completo }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div id="productosList" class="row g-2 product-list flex-grow-1">
                        @foreach($productos as $producto)
                        <div class="col-md-3 col-6">
                            <div class="card product-item p-2 text-center" 
                                 data-id="{{ $producto->id_producto }}"
                                 data-nombre="{{ $producto->nombre_producto }}"
                                 data-precio="{{ $producto->precio_venta }}"
                                 data-stock="{{ $producto->stock_actual }}"
                                 onclick="agregarProducto(this)">
                                <small class="fw-bold">{{ $producto->nombre_producto }}</small>
                                <small class="text-muted">Stock: {{ $producto->stock_actual }}</small>
                                <h6 class="text-primary">Bs {{ number_format($producto->precio_venta, 2) }}</h6>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel del carrito -->
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="bi bi-cart"></i> Carrito de Compras</h6>
                </div>
                <div class="card-body d-flex flex-column">
                    <div id="carritoItems" class="cart-items flex-grow-1">
                        <p class="text-muted text-center">No hay productos en el carrito</p>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span>Subtotal:</span>
                        <span id="subtotal">Bs 0.00</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Descuento:</span>
                        <input type="number" id="descuento" class="form-control form-control-sm" style="width:80px;" value="0" step="0.01" onchange="actualizarTotales()">
                    </div>
                    <h5 class="d-flex justify-content-between mt-2">
                        <span>Total:</span>
                        <span id="total">Bs 0.00</span>
                    </h5>
                    <hr>
                    <div class="mb-2">
                        <label class="form-label">Tipo de Pago</label>
                        <select id="tipoPago" class="form-control" onchange="togglePago()">
                            <option value="Contado">Contado</option>
                            <option value="Crédito">Crédito</option>
                        </select>
                    </div>
                    <div id="pagoContado">
                        <label class="form-label">Monto Recibido</label>
                        <input type="number" id="montoRecibido" class="form-control" step="0.01" placeholder="0.00" oninput="calcularCambio()">
                        <div id="cambioDisplay" class="mt-2 alert alert-info" style="display:none;">
                            Cambio: <strong id="cambio">Bs 0.00</strong>
                        </div>
                    </div>
                    <button class="btn btn-primary-custom w-100 mt-3" onclick="confirmarVenta()">
                        <i class="bi bi-check-circle"></i> Confirmar Venta
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let carrito = [];

function agregarProducto(element) {
    const id = element.dataset.id;
    const nombre = element.dataset.nombre;
    const precio = parseFloat(element.dataset.precio);
    const stock = parseInt(element.dataset.stock);
    
    const existente = carrito.find(p => p.id == id);
    if (existente) {
        if (existente.cantidad < stock) {
            existente.cantidad++;
        } else {
            alert('Stock insuficiente');
            return;
        }
    } else {
        carrito.push({ id, nombre, precio, cantidad: 1 });
    }
    renderCarrito();
}

function renderCarrito() {
    const container = document.getElementById('carritoItems');
    if (carrito.length === 0) {
        container.innerHTML = '<p class="text-muted text-center">No hay productos en el carrito</p>';
        actualizarTotales();
        return;
    }
    let html = '';
    carrito.forEach((item, index) => {
        html += `
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <small class="fw-bold">${item.nombre}</small>
                    <small class="d-block">Bs ${item.precio.toFixed(2)} x ${item.cantidad}</small>
                </div>
                <div>
                    <span class="fw-bold">Bs ${(item.precio * item.cantidad).toFixed(2)}</span>
                    <button class="btn btn-sm btn-danger ms-2" onclick="eliminarProducto(${index})">X</button>
                </div>
            </div>
        `;
    });
    container.innerHTML = html;
    actualizarTotales();
}

function eliminarProducto(index) {
    carrito.splice(index, 1);
    renderCarrito();
}

function actualizarTotales() {
    const subtotal = carrito.reduce((sum, item) => sum + (item.precio * item.cantidad), 0);
    const descuento = parseFloat(document.getElementById('descuento').value) || 0;
    const total = subtotal - descuento;
    document.getElementById('subtotal').textContent = 'Bs ' + subtotal.toFixed(2);
    document.getElementById('total').textContent = 'Bs ' + total.toFixed(2);
    calcularCambio();
}

function calcularCambio() {
    const total = parseFloat(document.getElementById('total').textContent.replace('Bs ', ''));
    const recibido = parseFloat(document.getElementById('montoRecibido').value) || 0;
    const cambioDiv = document.getElementById('cambioDisplay');
    if (recibido >= total && total > 0) {
        const cambio = recibido - total;
        document.getElementById('cambio').textContent = 'Bs ' + cambio.toFixed(2);
        cambioDiv.style.display = 'block';
    } else {
        cambioDiv.style.display = 'none';
    }
}

function togglePago() {
    const tipo = document.getElementById('tipoPago').value;
    document.getElementById('pagoContado').style.display = tipo === 'Contado' ? 'block' : 'none';
}

function confirmarVenta() {
    if (carrito.length === 0) {
        alert('Agregue productos al carrito');
        return;
    }
    
    const data = {
        id_cliente: document.getElementById('clienteSelect').value || null,
        tipo_pago: document.getElementById('tipoPago').value,
        descuento: parseFloat(document.getElementById('descuento').value) || 0,
        monto_recibido: parseFloat(document.getElementById('montoRecibido').value) || null,
        productos: carrito.map(p => ({
            id_producto: p.id,
            cantidad: p.cantidad
        }))
    };
    
    fetch('{{ route("ventas.store") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            alert('Venta registrada exitosamente!');
            location.reload();
        } else {
            alert('Error: ' + result.message);
        }
    })
    .catch(error => {
        alert('Error al registrar la venta');
    });
}
</script>
@endpush
@endsection

<!-- @extends('layouts.app')

@section('title', 'Punto de Venta - Mueblería El Roble')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-cart-plus"></i> Punto de Venta</h4>
    <a href="{{ route('ventas.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Ver Ventas
    </a>
</div>

<div id="pos-app">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Buscar Producto</label>
                            <input type="text" id="searchProducto" class="form-control" placeholder="Escriba el nombre o SKU...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Cliente</label>
                            <select id="clienteSelect" class="form-control">
                                <option value="">Mostrador (sin cliente)</option>
                                @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id_cliente }}">{{ $cliente->nombre_completo }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div id="productosList" class="row g-2" style="max-height: 300px; overflow-y: auto;">
                        @foreach($productos as $producto)
                        <div class="col-md-3 col-6">
                            <div class="card product-item cursor-pointer" 
                                 data-id="{{ $producto->id_producto }}"
                                 data-nombre="{{ $producto->nombre_producto }}"
                                 data-precio="{{ $producto->precio_venta }}"
                                 data-stock="{{ $producto->stock_actual }}"
                                 onclick="agregarProducto(this)">
                                <div class="card-body text-center p-2">
                                    <small class="d-block fw-bold">{{ $producto->nombre_producto }}</small>
                                    <small class="text-muted">Stock: {{ $producto->stock_actual }}</small>
                                    <h6 class="text-primary">Bs {{ number_format($producto->precio_venta, 2) }}</h6>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="bi bi-cart"></i> Carrito de Compras</h6>
                </div>
                <div class="card-body">
                    <div id="carritoItems" style="max-height: 250px; overflow-y: auto;">
                        <p class="text-muted text-center">No hay productos en el carrito</p>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span>Subtotal:</span>
                        <span id="subtotal">Bs 0.00</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Descuento:</span>
                        <input type="number" id="descuento" class="form-control form-control-sm" style="width:80px;" value="0" step="0.01" onchange="actualizarTotales()">
                    </div>
                    <h5 class="d-flex justify-content-between mt-2">
                        <span>Total:</span>
                        <span id="total">Bs 0.00</span>
                    </h5>
                    <hr>
                    <div class="mb-2">
                        <label class="form-label">Tipo de Pago</label>
                        <select id="tipoPago" class="form-control" onchange="togglePago()">
                            <option value="Contado">Contado</option>
                            <option value="Crédito">Crédito</option>
                        </select>
                    </div>
                    <div id="pagoContado">
                        <label class="form-label">Monto Recibido</label>
                        <input type="number" id="montoRecibido" class="form-control" step="0.01" placeholder="0.00" oninput="calcularCambio()">
                        <div id="cambioDisplay" class="mt-2 alert alert-info" style="display:none;">
                            Cambio: <strong id="cambio">Bs 0.00</strong>
                        </div>
                    </div>
                    <button class="btn btn-primary-custom w-100 mt-3" onclick="confirmarVenta()">
                        <i class="bi bi-check-circle"></i> Confirmar Venta
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let carrito = [];

function agregarProducto(element) {
    const id = element.dataset.id;
    const nombre = element.dataset.nombre;
    const precio = parseFloat(element.dataset.precio);
    const stock = parseInt(element.dataset.stock);
    
    const existente = carrito.find(p => p.id == id);
    if (existente) {
        if (existente.cantidad < stock) {
            existente.cantidad++;
        } else {
            alert('Stock insuficiente');
            return;
        }
    } else {
        carrito.push({ id, nombre, precio, cantidad: 1 });
    }
    renderCarrito();
}

function renderCarrito() {
    const container = document.getElementById('carritoItems');
    if (carrito.length === 0) {
        container.innerHTML = '<p class="text-muted text-center">No hay productos en el carrito</p>';
        actualizarTotales();
        return;
    }
    let html = '';
    carrito.forEach((item, index) => {
        html += `
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <small class="fw-bold">${item.nombre}</small>
                    <small class="d-block">Bs ${item.precio.toFixed(2)} x ${item.cantidad}</small>
                </div>
                <div>
                    <span class="fw-bold">Bs ${(item.precio * item.cantidad).toFixed(2)}</span>
                    <button class="btn btn-sm btn-danger ms-2" onclick="eliminarProducto(${index})">X</button>
                </div>
            </div>
        `;
    });
    container.innerHTML = html;
    actualizarTotales();
}

function eliminarProducto(index) {
    carrito.splice(index, 1);
    renderCarrito();
}

function actualizarTotales() {
    const subtotal = carrito.reduce((sum, item) => sum + (item.precio * item.cantidad), 0);
    const descuento = parseFloat(document.getElementById('descuento').value) || 0;
    const total = subtotal - descuento;
    document.getElementById('subtotal').textContent = 'Bs ' + subtotal.toFixed(2);
    document.getElementById('total').textContent = 'Bs ' + total.toFixed(2);
    calcularCambio();
}

function calcularCambio() {
    const total = parseFloat(document.getElementById('total').textContent.replace('Bs ', ''));
    const recibido = parseFloat(document.getElementById('montoRecibido').value) || 0;
    const cambioDiv = document.getElementById('cambioDisplay');
    if (recibido >= total && total > 0) {
        const cambio = recibido - total;
        document.getElementById('cambio').textContent = 'Bs ' + cambio.toFixed(2);
        cambioDiv.style.display = 'block';
    } else {
        cambioDiv.style.display = 'none';
    }
}

function togglePago() {
    const tipo = document.getElementById('tipoPago').value;
    document.getElementById('pagoContado').style.display = tipo === 'Contado' ? 'block' : 'none';
}

function confirmarVenta() {
    if (carrito.length === 0) {
        alert('Agregue productos al carrito');
        return;
    }
    
    const data = {
        id_cliente: document.getElementById('clienteSelect').value || null,
        tipo_pago: document.getElementById('tipoPago').value,
        descuento: parseFloat(document.getElementById('descuento').value) || 0,
        monto_recibido: parseFloat(document.getElementById('montoRecibido').value) || null,
        productos: carrito.map(p => ({
            id_producto: p.id,
            cantidad: p.cantidad
        }))
    };
    
    fetch('{{ route("ventas.store") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            alert('Venta registrada exitosamente!');
            location.reload();
        } else {
            alert('Error: ' + result.message);
        }
    })
    .catch(error => {
        alert('Error al registrar la venta');
    });
}
</script>
@endpush

@push('styles')
<style>
.product-item { cursor: pointer; transition: transform 0.2s; }
.product-item:hover { transform: scale(1.03); }
</style>
@endpush -->