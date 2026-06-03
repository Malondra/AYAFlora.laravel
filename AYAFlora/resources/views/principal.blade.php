<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Principal - AYAFlora</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    min-height:100vh;
    background-image:url("https://images.unsplash.com/photo-1604400247036-e0b38afce25c");
    background-size:cover;
    background-position:center;
}

.fondo{
    min-height:100vh;
    background:rgba(255,255,255,0.78);
}

.navbar{
    background:#7b2d5b !important;
}

.card-flor{
    background:white;
    border-radius:18px;
    box-shadow:0 4px 15px rgba(0,0,0,0.15);
    border:none;
}

.btn-flor{
    background:#7b2d5b;
    color:white;
    border:none;
}

.btn-flor:hover{
    background:#5f2146;
    color:white;
}

.dashboard-card{
    border-radius:18px;
    background:white;
    padding:25px;
    box-shadow:0 4px 15px rgba(0,0,0,0.15);
    border-left:8px solid #7b2d5b !important;
    cursor:pointer;
}

.dashboard-card:hover{
    transform:scale(1.02);
    transition:.3s;
}

.dashboard-card h3{
    font-size:35px;
    font-weight:800;
    color:#7b2d5b;
}

.dashboard-card p{
    margin:0;
    color:#555;
    font-weight:600;
}

.table-box{
    background:white;
    border-radius:18px;
    padding:25px;
    box-shadow:0 4px 15px rgba(0,0,0,0.15);
    margin-top:30px;
}

.table thead{
    background:#7b2d5b;
    color:white;
}

.producto-img{
    height:180px;
    object-fit:cover;
    border-radius:15px 15px 0 0;
}
</style>
</head>

<body>

<div class="fondo">

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="/principal">🌸 AYAFlora</a>

        <div class="navbar-nav ms-auto">

           @if( strtolower(session('rol')) == 'admin' ||
                strtolower(session('rol')) == 'administrador'
            )
                <a class="nav-link" href="/crud/insumo">Insumo</a>
                <a class="nav-link" href="/crud/proveedor">Proveedor</a>
                <a class="nav-link" href="/crud/cliente">Cliente</a>
                <a class="nav-link" href="/crud/trabajador">Trabajador</a>
            @endif

            @if(session('rol') == 'vendedor')
                <a class="nav-link" href="/venta">Vender</a>
            @endif

            @if(session('rol') == 'cajero')
                <a class="nav-link" href="/cobro">Cobrar</a>
            @endif

            @if(session('rol') == 'cliente')
                <a class="nav-link" href="/principal">Catálogo</a>
            @endif

            <a class="nav-link text-warning" href="/logout">Cerrar sesión</a>
        </div>
    </div>
</nav>

<div class="container py-5">

    <div class="card card-flor p-4 mb-4">
        <h1>Bienvenido a AYAFlora 🌸</h1>
        <p class="mb-0">
            Has iniciado sesión como:
            <strong>{{ session('rol') }}</strong>
        </p>
    </div>

    @if( strtolower(session('rol')) == 'admin' ||
                strtolower(session('rol')) == 'administrador'
            )

        <h2 class="mb-4 fw-bold">Panel de administración</h2>

        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <button class="dashboard-card w-100 text-start border-0" onclick="mostrarTabla('insumos')">
                    <h3>{{ $totalInsumos ?? 0 }}</h3>
                    <p>Insumos registrados</p>
                    <span class="btn btn-flor mt-3 w-100">Administrar insumos</span>
                </button>
            </div>

            <div class="col-md-3">
                <button class="dashboard-card w-100 text-start border-0" onclick="mostrarTabla('proveedores')">
                    <h3>{{ $totalProveedores ?? 0 }}</h3>
                    <p>Proveedores registrados</p>
                    <span class="btn btn-flor mt-3 w-100">Administrar proveedores</span>
                </button>
            </div>

            <div class="col-md-3">
                <button class="dashboard-card w-100 text-start border-0" onclick="mostrarTabla('clientes')">
                    <h3>{{ $totalClientes ?? 0 }}</h3>
                    <p>Clientes registrados</p>
                    <span class="btn btn-flor mt-3 w-100">Administrar clientes</span>
                </button>
            </div>

            <div class="col-md-3">
                <button class="dashboard-card w-100 text-start border-0" onclick="mostrarTabla('trabajadores')">
                    <h3>{{ $totalTrabajadores ?? 0 }}</h3>
                    <p>Trabajadores registrados</p>
                    <span class="btn btn-flor mt-3 w-100">Administrar trabajadores</span>
                </button>
            </div>
        </div>

        <div id="insumos" class="table-box modulo-tabla">
            <h3>Insumos registrados</h3>
            <a href="/crud/insumo" class="btn btn-flor mb-3">Abrir CRUD de insumos</a>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Categoría</th>
                            <th>Unidad</th>
                            <th>Stock</th>
                            <th>Stock mínimo</th>
                            <th>Precio compra</th>
                            <th>Precio venta</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($insumos ?? [] as $insumo)
                            <tr>
                                <td>{{ $insumo->id_insumo ?? '' }}</td>
                                <td>{{ $insumo->nombre ?? '' }}</td>
                                <td>{{ $insumo->descripcion ?? 'Sin descripción' }}</td>
                                <td>{{ $insumo->categoria ?? 'Sin categoría' }}</td>
                                <td>{{ $insumo->unidad_medida ?? 'Sin unidad' }}</td>
                                <td>{{ $insumo->stock ?? 0 }}</td>
                                <td>{{ $insumo->stock_minimo ?? 0 }}</td>
                                <td>${{ $insumo->precio_compra ?? '0.00' }}</td>
                                <td>${{ $insumo->precio_venta ?? '0.00' }}</td>
                                <td>{{ $insumo->estado ?? 'activo' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">No hay insumos registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div id="proveedores" class="table-box modulo-tabla" style="display:none;">
            <h3>Proveedores registrados</h3>
            <a href="/crud/proveedor" class="btn btn-flor mb-3">Abrir CRUD de proveedores</a>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>RFC</th>
                            <th>Teléfono</th>
                            <th>Correo</th>
                            <th>Dirección</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($proveedores ?? [] as $proveedor)
                            <tr>
                                <td>{{ $proveedor->id_proveedor ?? '' }}</td>
                                <td>{{ $proveedor->nombre ?? '' }}</td>
                                <td>{{ $proveedor->rfc ?? 'Sin RFC' }}</td>
                                <td>{{ $proveedor->telefono ?? 'Sin teléfono' }}</td>
                                <td>{{ $proveedor->correo ?? 'Sin correo' }}</td>
                                <td>{{ $proveedor->direccion ?? 'Sin dirección' }}</td>
                                <td>{{ $proveedor->estado ?? 'activo' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No hay proveedores registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div id="clientes" class="table-box modulo-tabla" style="display:none;">
            <h3>Clientes registrados</h3>
            <a href="/crud/cliente" class="btn btn-flor mb-3">Abrir CRUD de clientes</a>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Teléfono</th>
                            <th>Correo</th>
                            <th>CURP</th>
                            <th>Dirección</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($clientes ?? [] as $cliente)
                            <tr>
                                <td>{{ $cliente->id_cliente ?? '' }}</td>
                                <td>{{ $cliente->nombre ?? '' }}</td>
                                <td>{{ $cliente->apellido ?? '' }}</td>
                                <td>{{ $cliente->telefono ?? 'Sin teléfono' }}</td>
                                <td>{{ $cliente->correo ?? 'Sin correo' }}</td>
                                <td>{{ $cliente->curp ?? 'Sin CURP' }}</td>
                                <td>{{ $cliente->direccion ?? 'Sin dirección' }}</td>
                                <td>{{ $cliente->estado ?? 'activo' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">No hay clientes registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div id="trabajadores" class="table-box modulo-tabla" style="display:none;">
            <h3>Trabajadores registrados</h3>
            <a href="/crud/trabajador" class="btn btn-flor mb-3">Abrir CRUD de trabajadores</a>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>CURP</th>
                            <th>RFC</th>
                            <th>Teléfono</th>
                            <th>Correo</th>
                            <th>Puesto</th>
                            <th>Salario</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($trabajadores ?? [] as $trabajador)
                            <tr>
                                <td>{{ $trabajador->id_trabajador ?? '' }}</td>
                                <td>{{ $trabajador->nombre ?? '' }}</td>
                                <td>{{ $trabajador->apellido ?? '' }}</td>
                                <td>{{ $trabajador->curp ?? 'Sin CURP' }}</td>
                                <td>{{ $trabajador->rfc ?? 'Sin RFC' }}</td>
                                <td>{{ $trabajador->telefono ?? 'Sin teléfono' }}</td>
                                <td>{{ $trabajador->correo ?? 'Sin correo' }}</td>
                                <td>{{ $trabajador->puesto ?? 'Sin puesto' }}</td>
                                <td>${{ $trabajador->salario ?? '0.00' }}</td>
                                <td>{{ $trabajador->estado ?? 'activo' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">No hay trabajadores registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @elseif(session('rol') == 'cliente')

        <h2 class="mb-4">Catálogo de productos</h2>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card card-flor">
                    <img src="https://images.unsplash.com/photo-1561181286-d3fee7d55364" class="producto-img">
                    <div class="card-body">
                        <h5>Ramo de Rosas</h5>
                        <p>$450.00</p>
                        <button class="btn btn-flor w-100">Agregar al carrito</button>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-flor">
                    <img src="https://images.unsplash.com/photo-1525310072745-f49212b5ac6d" class="producto-img">
                    <div class="card-body">
                        <h5>Arreglo Floral</h5>
                        <p>$650.00</p>
                        <button class="btn btn-flor w-100">Agregar al carrito</button>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-flor">
                    <img src="https://images.unsplash.com/photo-1518895949257-7621c3c786d7" class="producto-img">
                    <div class="card-body">
                        <h5>Detalle Especial</h5>
                        <p>$300.00</p>
                        <button class="btn btn-flor w-100">Agregar al carrito</button>
                    </div>
                </div>
            </div>
        </div>

    @elseif(session('rol') == 'vendedor')

        <div class="card card-flor p-4">
            <h2>Panel de vendedor</h2>
            <p>Aquí puedes registrar ventas y consultar productos disponibles.</p>
            <a href="/venta" class="btn btn-flor">Realizar venta</a>
        </div>

    @elseif(session('rol') == 'cajero')

        <div class="card card-flor p-4">
            <h2>Panel de cajero</h2>
            <p>Aquí puedes cobrar pedidos y confirmar pagos.</p>
            <a href="/cobro" class="btn btn-flor">Cobrar pedido</a>
        </div>

    @else

        <div class="card card-flor p-4">
            <h2>Rol no reconocido</h2>
            <p>Tu usuario no tiene un rol válido asignado.</p>
        </div>

    @endif

</div>

</div>

<script>
function mostrarTabla(id) {
    let tablas = document.querySelectorAll('.modulo-tabla');

    tablas.forEach(tabla => {
        tabla.style.display = 'none';
    });

    document.getElementById(id).style.display = 'block';
}
</script>

</body>
</html>