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
        // Verificar autenticación de manera más robusta
        const checkAuth = async () => {
            try {
                const token = localStorage.getItem('token');
                if (!token) return false;
                
                // Verificar con el servidor si el token es válido
                const response = await fetch('/check-token', {
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json',
                    }
                });
                
                if (response.ok) {
                    const data = await response.json();
                    if (data.valid) {
                        window.location.href = '/dashboard';
                        return true;
                    }
                }
            } catch (error) {
                console.error('Auth check failed:', error);
            }
            
            // Limpiar token inválido
            localStorage.removeItem('token');
            localStorage.removeItem('user');
            return false;
        };
        
        // Ejecutar verificación al cargar
        checkAuth();
    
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
                
                await auth.login(email, password);
                
                // Redirigir después de login exitoso
                window.location.href = '/dashboard';
                
            } catch (error) {
                messageContainer.innerHTML = `
                    <div class="alert alert-error">
                        ${error.message}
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