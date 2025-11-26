<x-guest-layout>

    <style>
        /* PALETA SOBRIA */
        :root {
            --negro: #0B0C0C;
            --gris-oscuro: #1A1A1A;
            --gris-medio: #2E2E2E;
            --gris-claro: #D9D9D9;
            --verde: #00A878;
        }

        /* Fondo general */
        body {
            background: linear-gradient(135deg, var(--gris-oscuro), var(--negro));
        }

        /* Contenedor central */
        .login-card {
            background-color: var(--gris-oscuro);
            border: 1px solid var(--gris-medio);
            border-left: 5px solid var(--verde);
            border-radius: 12px;
            padding: 2rem;
            color: var(--gris-claro);
            max-width: 430px;
            width: 100%;
            margin: auto;
            margin-top: 5vh;
            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
        }

        .text-primary-custom {
            color: var(--verde);
        }

        /* Inputs */
        .dark-input {
            background-color: var(--gris-medio) !important;
            color: var(--gris-claro) !important;
            border-color: #444 !important;
        }

        .dark-input:focus {
            border-color: var(--verde) !important;
            box-shadow: 0 0 10px rgba(0,168,120,0.4) !important;
        }

        /* Botón verde */
        .btn-primary-custom {
            background-color: var(--verde) !important;
            border-color: var(--verde) !important;
            color: #fff !important;
        }

        .btn-primary-custom:hover {
            background-color: #009065 !important;
        }

        /* Links */
        .link-custom {
            color: #A8A8A8 !important;
        }

        .link-custom:hover {
            color: var(--verde) !important;
        }
    </style>


    <div class="login-card">

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <h2 class="text-center text-primary-custom text-xl font-bold mb-4">
            Inicio de Sesión
        </h2>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Correo electrónico')" class="text-gray-300" />
                <x-text-input 
                    id="email" 
                    class="block mt-1 w-full dark-input" 
                    type="email" 
                    name="email" 
                    :value="old('email')" 
                    required 
                    autofocus 
                    autocomplete="username" 
                />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-300" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Contraseña')" class="text-gray-300" />

                <x-text-input 
                    id="password" 
                    class="block mt-1 w-full dark-input"
                    type="password"
                    name="password"
                    required 
                    autocomplete="current-password" 
                />

                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-300" />
            </div>

            <!-- Remember Me -->
            <div class="block mt-4">
                <label for="remember_me" class="inline-flex items-center text-gray-400">
                    <input 
                        id="remember_me" 
                        type="checkbox" 
                        class="rounded border-gray-600 bg-gray-800 text-green-600 focus:ring-green-400" 
                        name="remember"
                    >
                    <span class="ms-2 text-sm">{{ __('Recordarme') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-between mt-5">
                @if (Route::has('password.request'))
                    <a class="underline text-sm link-custom" 
                       href="{{ route('password.request') }}">
                        {{ __('¿Olvidaste tu contraseña?') }}
                    </a>
                @endif

                <button class="btn-primary-custom px-4 py-2 rounded-md font-semibold text-sm">
                    {{ __('Ingresar') }}
                </button>
            </div>

        </form>
    </div>

</x-guest-layout>
