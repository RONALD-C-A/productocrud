<!DOCTYPE html>
<html>
<head>
    <title>Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h1>🛒 Mis Productos</h1>
    <a href="/productos/create" class="btn btn-success mb-3">+ Nuevo Producto</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-striped">
        <thead class="table-dark">
            <tr>
                
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($productos as $p)
            <tr>
                
                <td>{{ $p->nombre }}</td>
                <td>S/ {{ number_format($p->precio, 2) }}</td>
                <td>{{ $p->stock }}</td>
                <td>
                    <a href="/productos/{{$p->id}}/edit" class="btn btn-warning btn-sm">Editar</a>
                    <form action="/productos/{{$p->id}}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('¿Borrar?')">🗑</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center">No hay productos 😢</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
