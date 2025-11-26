@extends('layout.layout')

@section('title','Crear Producto')

@section('content')

<div class="container mt-4">
    <div class="card shadow-sm">

        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Crear Producto</h5>
        </div>

        <div class="card-body">

            {{-- Mostrar errores de validación --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('products.store') }}" method="POST">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Código</label>
                        <input type="text" name="code" value="{{ old('code') }}" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Cantidad</label>
                        <input type="number" name="ammount" value="{{ old('ammount') }}" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Unidad</label>
                        <input type="text" name="unit" value="{{ old('unit') }}" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Precio</label>
                        <input type="number" name="price" value="{{ old('price') }}" class="form-control" required>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-success">Guardar</button>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancelar</a>
                    <a href="{{ route('products.index') }}" class="btn btn-dark">Regresar</a>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
