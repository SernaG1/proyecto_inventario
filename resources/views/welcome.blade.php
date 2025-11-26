@extends('layout.layout')

@section('title', 'Inicio de Sesión')

@section('content')

<style>
    :root {
        --negro: #0B0C0C;
        --gris-oscuro: #1A1A1A;
        --gris-medio: #2E2E2E;
        --gris-claro: #D9D9D9;
        --verde: #00A878;
    }

    .card-login {
        background-color: var(--gris-oscuro);
        border: 1px solid var(--gris-medio);
        border-left: 5px solid var(--verde);
        border-radius: 12px;
        color: var(--gris-claro);
    }

    .form-control {
        background-color: var(--gris-medio);
        border: 1px solid #444;
        color: var(--gris-claro);
    }

    .form-control:focus {
        background-color: var(--gris-medio);
        border-color: var(--verde);
        box-shadow: 0 0 10px rgba(0, 168, 120, 0.4);
        color: var(--gris-claro);
    }

    .text-primary {
        color: var(--verde) !important;
    }

    .btn-primary {
        background-color: var(--verde);
        border-color: var(--verde);
    }

    .btn-primary:hover {
        background-color: #009065;
        border-color: #009065;
    }

    .btn-secondary {
        background-color: var(--gris-medio);
        border-color: #555;
        color: var(--gris-claro);
    }

    .btn-secondary:hover {
        background-color: #3a3a3a;
    }
</style>

<div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card card-login shadow-lg p-4" style="max-width: 420px; width: 100%;">

        <div class="text-center mb-3">
            <img src="https://cdn-icons-png.flaticon.com/512/891/891462.png"
                 alt="Inventario"
                 width="90"
                 style="filter: grayscale(100%) brightness(0.8);">
            
            <h4 class="mt-3 text-primary">Sistema de Inventario</h4>
            <p class="text-muted" style="color: #BBB !important;">Inicia sesión para continuar</p>
        </div>

        <form>
            <div class="mb-3">
                <label for="email" class="form-label">
                    <i class="fa-solid fa-envelope me-1 text-primary"></i>Correo electrónico
                </label>
                <input type="email" id="email" class="form-control" placeholder="ejemplo@correo.com" required>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">
                    <i class="fa-solid fa-lock me-1 text-primary"></i>Contraseña
                </label>
                <input type="password" id="password" class="form-control" placeholder="********" required>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-right-to-bracket me-1"></i> Ingresar
                </button>

                <button type="reset" class="btn btn-secondary">
                    <i class="fa-solid fa-ban me-1"></i> Cancelar
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
