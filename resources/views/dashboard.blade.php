<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Class Manager</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <div class="logo">Class Manager</div>
                <ul class="nav-links">
                    <li><a href="/dashboard">Dashboard</a></li>
                    <li><a href="/classes">Clases</a></li>
                    <li><a href="#" id="logout">Cerrar Sesión</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container dashboard">
        <div class="dashboard-header">
            <h1>Bienvenido, <span id="userName"></span></h1>
            <div>
                <a href="/classes" class="btn btn-primary">Ver todas las clases</a>
                <a href="#" id="createClassBtn" class="btn btn-success">Crear nueva clase</a>
            </div>
        </div>

        <div id="messageContainer"></div>

        <h2>Mis Clases</h2>
        <div id="classesContainer" class="cards-container">
            <!-- Las clases se cargarán aquí -->
        </div>

        <h2>Próximas Clases en el Calendario</h2>
        <div id="calendarsContainer" class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Clase</th>
                        <th>Inicio</th>
                        <th>Fin</th>
                        <th>Notas</th>
                    </tr>
                </thead>
                <tbody id="calendarsTableBody">
                    <!-- Los calendarios se cargarán aquí -->
                </tbody>
            </table>
        </div>
    </main>

    <!-- Modal para crear clase -->
    <div id="createClassModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Crear Nueva Clase</h2>
                <span class="close">&times;</span>
            </div>
            <form id="createClassForm">
                <div class="form-group">
                    <label for="classTitle">Título</label>
                    <input type="text" id="classTitle" name="title" required>
                </div>
                <div class="form-group">
                    <label for="classDescription">Descripción</label>
                    <textarea id="classDescription" name="description" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label for="classDate">Fecha</label>
                    <input type="datetime-local" id="classDate" name="date" required>
                </div>
                <div class="form-group">
                    <label for="classDuration">Duración (minutos)</label>
                    <input type="number" id="classDuration" name="duration_minutes" min="1" required>
                </div>
                
                <div class="form-group">
                    <label for="classTeacher">Profesor</label>
                    <select id="classTeacher" name="teacher_id" required>
                        <option value="">Seleccionar profesor</option>
                    </select>
                </div>
    
                <div class="form-group">
                    <label for="classStudents">Estudiantes</label>
                    <select id="classStudents" name="student_ids[]" multiple>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Crear Clase</button>
            </form>
        </div>
    </div>

    <script src="{{ asset('js/api.js') }}"></script>
    <script src="{{ asset('js/auth.js') }}"></script>
    <script src="{{ asset('js/dashboard.js') }}"></script>
</body>
</html>