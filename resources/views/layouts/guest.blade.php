<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - Iniciar Sesión</title>

        <!-- Google Fonts - Roboto -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
        
        <!-- Material Icons -->
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            * {
                font-family: 'Roboto', sans-serif;
            }
            
            body {
                margin: 0;
                padding: 0;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
            }
            
            .login-container {
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 20px;
            }
            
            .login-card {
                background: white;
                border-radius: 16px;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
                max-width: 450px;
                width: 100%;
                overflow: hidden;
                animation: slideUp 0.5s ease-out;
            }
            
            @keyframes slideUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            .login-header {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 40px 30px;
                text-align: center;
            }
            
            .login-header h1 {
                margin: 0;
                font-size: 28px;
                font-weight: 500;
                letter-spacing: 0.5px;
            }
            
            .login-header p {
                margin: 10px 0 0 0;
                opacity: 0.9;
                font-size: 14px;
            }
            
            .login-body {
                padding: 40px 30px;
            }
            
            .form-group {
                margin-bottom: 24px;
                position: relative;
            }
            
            .mdc-text-field {
                width: 100%;
                position: relative;
            }
            
            .mdc-text-field input {
                width: 100%;
                padding: 16px 12px;
                border: 2px solid #e0e0e0;
                border-radius: 8px;
                font-size: 16px;
                transition: all 0.3s ease;
                background: #f5f5f5;
            }
            
            .mdc-text-field input:focus {
                outline: none;
                border-color: #667eea;
                background: white;
                box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            }
            
            .mdc-text-field label {
                position: absolute;
                left: 12px;
                top: 16px;
                color: #666;
                font-size: 16px;
                pointer-events: none;
                transition: all 0.3s ease;
                background: #f5f5f5;
                padding: 0 4px;
            }
            
            .mdc-text-field input:focus + label,
            .mdc-text-field input:not(:placeholder-shown) + label {
                top: -10px;
                left: 8px;
                font-size: 12px;
                color: #667eea;
                background: white;
            }
            
            .checkbox-container {
                display: flex;
                align-items: center;
                margin: 20px 0;
            }
            
            .checkbox-container input[type="checkbox"] {
                width: 18px;
                height: 18px;
                margin-right: 8px;
                cursor: pointer;
                accent-color: #667eea;
            }
            
            .checkbox-container label {
                font-size: 14px;
                color: #666;
                cursor: pointer;
            }
            
            .mdc-button {
                width: 100%;
                padding: 14px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                border: none;
                border-radius: 8px;
                font-size: 16px;
                font-weight: 500;
                cursor: pointer;
                transition: all 0.3s ease;
                text-transform: uppercase;
                letter-spacing: 1px;
                box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
            }
            
            .mdc-button:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
            }
            
            .mdc-button:active {
                transform: translateY(0);
            }
            
            .forgot-password {
                text-align: center;
                margin-top: 20px;
            }
            
            .forgot-password a {
                color: #667eea;
                text-decoration: none;
                font-size: 14px;
                transition: color 0.3s ease;
            }
            
            .forgot-password a:hover {
                color: #764ba2;
                text-decoration: underline;
            }
            
            .register-link {
                text-align: center;
                margin-top: 30px;
                padding-top: 20px;
                border-top: 1px solid #e0e0e0;
                color: #666;
                font-size: 14px;
            }
            
            .register-link a {
                color: #667eea;
                text-decoration: none;
                font-weight: 500;
            }
            
            .register-link a:hover {
                text-decoration: underline;
            }
            
            .error-message {
                background: #fee;
                color: #c33;
                padding: 10px;
                border-radius: 6px;
                font-size: 14px;
                margin-bottom: 20px;
                border-left: 4px solid #c33;
            }
            
            .success-message {
                background: #efe;
                color: #3c3;
                padding: 10px;
                border-radius: 6px;
                font-size: 14px;
                margin-bottom: 20px;
                border-left: 4px solid #3c3;
            }
            
            .material-icons {
                vertical-align: middle;
                margin-right: 8px;
            }
        </style>
    </head>
    <body>
        <div class="login-container">
            <div class="login-card">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
