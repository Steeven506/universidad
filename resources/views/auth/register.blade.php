<x-guest-layout>
    <div class="login-header">
        <span class="material-icons" style="font-size: 48px; margin-bottom: 10px;">person_add</span>
        <h1>Crear Cuenta</h1>
        <p>Regístrate como estudiante</p>
    </div>

    <div class="login-body">
        <!-- Error Messages -->
        @if ($errors->any())
            <div class="error-message">
                <span class="material-icons">error</span>
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="form-group">
                <div class="mdc-text-field">
                    <input 
                        id="name" 
                        type="text" 
                        name="name" 
                        value="{{ old('name') }}" 
                        required 
                        autofocus 
                        autocomplete="name"
                        placeholder=" "
                    />
                    <label for="name">
                        <span class="material-icons" style="font-size: 18px;">person</span>
                        Nombre Completo
                    </label>
                </div>
            </div>

            <!-- Email Address -->
            <div class="form-group">
                <div class="mdc-text-field">
                    <input 
                        id="email" 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required 
                        autocomplete="username"
                        placeholder=" "
                    />
                    <label for="email">
                        <span class="material-icons" style="font-size: 18px;">email</span>
                        Correo Electrónico
                    </label>
                </div>
            </div>

            <!-- Password -->
            <div class="form-group">
                <div class="mdc-text-field">
                    <input 
                        id="password" 
                        type="password" 
                        name="password" 
                        required 
                        autocomplete="new-password"
                        placeholder=" "
                    />
                    <label for="password">
                        <span class="material-icons" style="font-size: 18px;">lock</span>
                        Contraseña
                    </label>
                </div>
            </div>

            <!-- Confirm Password -->
            <div class="form-group">
                <div class="mdc-text-field">
                    <input 
                        id="password_confirmation" 
                        type="password" 
                        name="password_confirmation" 
                        required 
                        autocomplete="new-password"
                        placeholder=" "
                    />
                    <label for="password_confirmation">
                        <span class="material-icons" style="font-size: 18px;">lock_outline</span>
                        Confirmar Contraseña
                    </label>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="mdc-button">
                <span class="material-icons">how_to_reg</span>
                Registrarse
            </button>

            <!-- Login Link -->
            <div class="register-link">
                ¿Ya tienes una cuenta? 
                <a href="{{ route('login') }}">Inicia sesión aquí</a>
            </div>
        </form>
    </div>

</x-guest-layout>
