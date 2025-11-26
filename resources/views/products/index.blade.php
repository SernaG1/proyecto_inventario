@extends('layout.layout')

@section('title','Gestión de Inventario')

@section('content')

<div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
    <h5 class="mb-0">
        <i class="fa-solid fa-boxes me-2"></i>Listado de Productos
    </h5>

    <div>
        <!-- BOTÓN EXPORTAR PDF -->
        <a href="{{ route('products.export.pdf') }}" class="btn btn-danger btn-sm me-2">
            <i class="fa-solid fa-file-pdf me-1"></i> Exportar PDF
        </a>

        <!-- BOTÓN CREAR PRODUCTO -->
        <a href="{{ route('products.create') }}" class="btn btn-light btn-sm">
            <i class="fa-solid fa-plus me-1"></i> Nuevo producto
        </a>
    </div>
</div>

<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Productos Registrados</h5>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Cantidad</th>
                        <th>Unidad</th>
                        <th>Precio</th>
                        <th>Creado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->code }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->ammount }}</td>
                        <td>{{ $product->unit }}</td>
                        <td>{{ $product->price }}</td>
                        <td>{{ optional($product->created_at)->format('d-m-Y') }}</td>

                        <td class="text-center">
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning me-1">
                                <i class="fa-solid fa-pen-to-square"></i> Editar
                            </a>

                            <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-danger"
                                        onclick="return confirm('¿Seguro de eliminar este producto?');">
                                    <i class="fa-solid fa-trash"></i> Eliminar
                                </button>
                            </form>

                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>
</div>

@endsection



