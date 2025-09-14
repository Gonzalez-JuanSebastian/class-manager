<!-- resources/views/register.blade.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Class Manager</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
    <div class="auth-container">
        <div class="auth-form">
            <h2>Crear Cuenta</h2>
            <div id="messageContainer"></div>
            <form id="registerForm">
                <div class="form-group">
                    <label for="name">Nombre completo</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="role">Rol</label>
                    <select id="role" name="role">
                        <option value="student">Estudiante</option>
                        <option value="teacher">Profesor</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Registrarse</button>
            </form>
            <p style="text-align: center; margin-top: 1rem;">
                ¿Ya tienes cuenta? <a href="/login">Inicia sesión aquí</a>
            </p>
        </div>
    </div>

    <script src="{{ asset('js/api.js') }}"></script>
    <script src="{{ asset('js/auth.js') }}"></script>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const registerForm = document.getElementById('registerForm');
        const messageContainer = document.getElementById('messageContainer');

        registerForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const role = document.getElementById('role').value;

            try {
                const registerButton = registerForm.querySelector('button');
                registerButton.disabled = true;
                registerButton.textContent = 'Registrando...';

                await auth.register(name, email, password, role);

                // Redirigir después de registro exitoso
                window.location.href = '/dashboard';

            } catch (error) {
                messageContainer.innerHTML = `
                    <div class="alert alert-error">
                        ${error.message || 'Error en el registro'}
                    </div>
                `;
                registerForm.querySelector('button').disabled = false;
                registerForm.querySelector('button').textContent = 'Registrarse';
            }
        });
    });
    </script>
</body>
</html>