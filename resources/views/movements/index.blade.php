@extends('layout.layout')
@section('title','Gestion de Inventario')
@section('content')
<a href="{{ route('movements.create') }}" class="btn btn-primary mb-3">
    <i class="fa-solid fa-plus me-1"></i> Nuevo Movimiento
</a>
  
@endsection