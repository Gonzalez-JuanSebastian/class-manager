<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Class Manager</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
    <div class="auth-container">
        <div class="auth-form">
            <h2>Iniciar Sesión</h2>
            <div id="messageContainer"></div>
            <form id="loginForm">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Iniciar Sesión</button>
            </form>
            <p style="text-align: center; margin-top: 1rem;">
                ¿No tienes cuenta? <a href="/register">Regístrate aquí</a>
            </p>
        </div>
    </div>

    <script src="{{ asset('js/api.js') }}"></script>
    <script src="{{ asset('js/auth.js') }}"></script>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Verificar autenticación
        const token = localStorage.getItem('token');
        if (token) {
            window.location.href = '/dashboard';
            return;
        }

        // Manejar el formulario de login
        const loginForm = document.getElementById('loginForm');
        const messageContainer = document.getElementById('messageContainer');

        loginForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            try {
                const loginButton = loginForm.querySelector('button');
                loginButton.disabled = true;
                loginButton.textContent = 'Iniciando sesión...';

                // Usar auth para login
                await auth.login(email, password);

                // Redirigir después de login exitoso
                window.location.href = '/dashboard';

            } catch (error) {
                messageContainer.innerHTML = `
                    <div class="alert alert-error">
                        ${error.message || 'Error en el login'}
                    </div>
                `;
                loginForm.querySelector('button').disabled = false;
                loginForm.querySelector('button').textContent = 'Iniciar Sesión';
            }
        });
    });
    </script>
</body>
</html>