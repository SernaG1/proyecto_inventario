@extends('layout.layout')

@section('title','Crear Producto')

@section('content')

<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Crear Producto</h5>
        </div>

        <div class="card-body">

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
                        <label>Código:</label>
                        <input type="text" name="code" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label>Nombre:</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label>Cantidad:</label>
                        <input type="number" name="ammount" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label>Unidad:</label>
                        <input type="text" name="unit" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label>Precio:</label>
                        <input type="number" name="price" class="form-control" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-success">Guardar</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancelar</a>
                <a href="{{ route('products.index') }}" class="btn btn-dark">Regresar</a>

            </form>

        </div>
    </div>
</div>

@endsection
