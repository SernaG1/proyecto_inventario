@extends('layout.layout')

@section('title', 'Editar Producto')

@section('content')
<div class="container mt-4">

    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">
                <i class="fa-solid fa-pen-to-square me-2"></i> Editar Producto
            </h5>
        </div>

        <div class="card-body">

            <form action="{{ route('products.update', $product) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Código</label>
                    <input type="text" name="code" class="form-control" 
                           value="{{ old('code', $product->code) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="name" class="form-control" 
                           value="{{ old('name', $product->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Cantidad</label>
                    <input type="number" name="ammount" class="form-control" 
                           value="{{ old('ammount', $product->ammount) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Unidad</label>
                    <input type="text" name="unit" class="form-control" 
                           value="{{ old('unit', $product->unit) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Precio</label>
                    <input type="number" name="price" class="form-control" 
                           value="{{ old('price', $product->price) }}" required>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">
                        <i class="fa-solid fa-arrow-left"></i> Volver
                    </a>

                    <button type="submit" class="btn btn-warning">
                        <i class="fa-solid fa-floppy-disk"></i> Guardar Cambios
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection

