<x-guest-layout>
    <div class="login-header">
        <span class="material-icons" style="font-size: 48px; margin-bottom: 10px;">school</span>
        <h1>Sistema Universitario</h1>
        <p>Bienvenido, ingresa tus credenciales</p>
    </div>

    <div class="login-body">
        <!-- Session Status -->
        @if (session('status'))
            <div class="success-message">
                <span class="material-icons">check_circle</span>
                {{ session('status') }}
            </div>
        @endif

        <!-- Session Error -->
        @if (session('error'))
            <div class="error-message">
                <span class="material-icons">error</span>
                {{ session('error') }}
            </div>
        @endif

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="error-message">
                <span class="material-icons">error</span>
                @foreach ($errors->all() as $error)
                    {{ $error }}
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div class="form-group">
                <div class="mdc-text-field">
                    <input 
                        id="email" 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required 
                        autofocus 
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
                        autocomplete="current-password"
                        placeholder=" "
                    />
                    <label for="password">
                        <span class="material-icons" style="font-size: 18px;">lock</span>
                        Contraseña
                    </label>
                </div>
            </div>

            <!-- Remember Me -->
            <div class="checkbox-container">
                <input id="remember_me" type="checkbox" name="remember">
                <label for="remember_me">Recordarme</label>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="mdc-button">
                <span class="material-icons">login</span>
                Iniciar Sesión
            </button>

            <!-- Forgot Password -->
            @if (Route::has('password.request'))
                <div class="forgot-password">
                    <a href="{{ route('password.request') }}">
                        ¿Olvidaste tu contraseña?
                    </a>
                </div>
            @endif

            <!-- Register Link -->
            @if (Route::has('register'))
                <div class="register-link">
                    ¿No tienes una cuenta? 
                    <a href="{{ route('register') }}">Regístrate aquí</a>
                </div>
            @endif
        </form>
    </div>
</x-guest-layout>
