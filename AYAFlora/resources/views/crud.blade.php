<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>CRUD {{ ucfirst($tipo) }}</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f7f7f7;
}

.navbar{
    background:#7b2d5b !important;
}

.card-flor{
    border:none;
    border-radius:15px;
    box-shadow:0 4px 12px rgba(0,0,0,.12);
}

.btn-flor{
    background:#7b2d5b;
    color:white;
}

.btn-flor:hover{
    background:#5e2145;
    color:white;
}
</style>
</head>
<body>

<nav class="navbar navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="/principal">
            🌸 AYAFlora
        </a>

        <div>
            <a href="/crud/insumo" class="btn btn-light btn-sm">Insumos</a>
            <a href="/crud/proveedor" class="btn btn-light btn-sm">Proveedores</a>
            <a href="/crud/cliente" class="btn btn-light btn-sm">Clientes</a>
            <a href="/crud/trabajador" class="btn btn-light btn-sm">Trabajadores</a>
        </div>
    </div>
</nav>

<div class="container py-4">

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="card card-flor p-4 mb-4">

<h3>
{{ isset($registro)
    ? 'Editar '.ucfirst($tipo)
    : 'Agregar '.ucfirst($tipo) }}
</h3>

<form method="POST"
action="{{ isset($registro)
    ? url('/crud/'.$tipo.'/actualizar/'.current((array)$registro))
    : url('/crud/'.$tipo.'/guardar') }}">

@csrf

@if($tipo=='insumo')

<div class="row">

<div class="col-md-6 mb-3">
<label>Nombre</label>
<input type="text" name="nombre" class="form-control"
value="{{ $registro->nombre ?? '' }}" required>
</div>

<div class="col-md-6 mb-3">
<label>Descripción</label>
<input type="text" name="descripcion" class="form-control"
value="{{ $registro->descripcion ?? '' }}">
</div>

<div class="col-md-6 mb-3">
<label>Categoría</label>
<input type="text" name="categoria" class="form-control"
value="{{ $registro->categoria ?? '' }}">
</div>

<div class="col-md-6 mb-3">
<label>Unidad medida</label>
<input type="text" name="unidad_medida" class="form-control"
value="{{ $registro->unidad_medida ?? '' }}">
</div>

<div class="col-md-4 mb-3">
<label>Stock</label>
<input type="number" name="stock" class="form-control"
value="{{ $registro->stock ?? 0 }}">
</div>

<div class="col-md-4 mb-3">
<label>Stock mínimo</label>
<input type="number" name="stock_minimo" class="form-control"
value="{{ $registro->stock_minimo ?? 0 }}">
</div>

<div class="col-md-4 mb-3">
<label>ID proveedor</label>
<input type="number" name="id_proveedor" class="form-control"
value="{{ $registro->id_proveedor ?? '' }}">
</div>

<div class="col-md-4 mb-3">
<label>Precio compra</label>
<input type="number" step="0.01" name="precio_compra" class="form-control"
value="{{ $registro->precio_compra ?? 0 }}">
</div>

<div class="col-md-4 mb-3">
<label>Precio venta</label>
<input type="number" step="0.01" name="precio_venta" class="form-control"
value="{{ $registro->precio_venta ?? 0 }}">
</div>

<div class="col-md-4 mb-3">
<label>Estado</label>
<input type="text" name="estado" class="form-control"
value="{{ $registro->estado ?? 'Activo' }}">
</div>

</div>

@endif

@if($tipo=='proveedor')

<div class="row">

@foreach([
'id_usuario',
'nombre_empresa',
'nombre_contacto',
'rfc',
'telefono',
'direccion',
'municipio',
'estado',
'tipo_proveedor'
] as $campo)

<div class="col-md-6 mb-3">
<label>{{ ucfirst(str_replace('_',' ',$campo)) }}</label>
<input type="text"
name="{{ $campo }}"
class="form-control"
value="{{ $registro->$campo ?? '' }}">
</div>

@endforeach

</div>

@endif

@if($tipo=='cliente')

<div class="row">

@foreach([
'id_usuario',
'nombre',
'apellido_paterno',
'apellido_materno',
'telefono',
'direccion',
'colonia',
'municipio',
'estado'
] as $campo)

<div class="col-md-6 mb-3">
<label>{{ ucfirst(str_replace('_',' ',$campo)) }}</label>
<input type="text"
name="{{ $campo }}"
class="form-control"
value="{{ $registro->$campo ?? '' }}">
</div>

@endforeach

</div>

@endif

@if($tipo=='trabajador')

<div class="row">

@foreach([
'id_usuario',
'nombre',
'apellido_paterno',
'apellido_materno',
'curp',
'rfc',
'telefono',
'direccion',
'fecha_contratacion'
] as $campo)

<div class="col-md-6 mb-3">
<label>{{ ucfirst(str_replace('_',' ',$campo)) }}</label>
<input type="text"
name="{{ $campo }}"
class="form-control"
value="{{ $registro->$campo ?? '' }}">
</div>

@endforeach

</div>

@endif

<button class="btn btn-flor">
{{ isset($registro) ? 'Actualizar' : 'Guardar' }}
</button>

</form>

</div>

<div class="card card-flor p-4">

<h3>Registros</h3>

<div class="table-responsive">

<table class="table table-bordered">

@if(count($datos))

<thead>
<tr>

@foreach(array_keys((array)$datos->first()) as $campo)
<th>{{ $campo }}</th>
@endforeach

<th>Acciones</th>

</tr>
</thead>

@endif

<tbody>

@foreach($datos as $fila)

<tr>

@foreach((array)$fila as $valor)
<td>{{ $valor }}</td>
@endforeach

<td>

<a href="/crud/{{ $tipo }}/editar/{{ current((array)$fila) }}"
class="btn btn-warning btn-sm">
Editar
</a>

<a href="/crud/{{ $tipo }}/eliminar/{{ current((array)$fila) }}"
class="btn btn-danger btn-sm"
onclick="return confirm('¿Eliminar registro?')">
Eliminar
</a>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

</div>

</body>
</html>