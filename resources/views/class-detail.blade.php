<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de Clase - Class Manager</title>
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
            <h1>Detalle de Clase</h1>
            <a href="/classes" class="btn btn-primary">Volver a clases</a>
        </div>

        <div id="messageContainer"></div>

        <div id="classDetailContainer">
            <!-- Los detalles de la clase se cargarán aquí -->
        </div>

        <h2>Calendarios de esta Clase</h2>
        <div class="dashboard-header">
            <button id="createCalendarBtn" class="btn btn-success">Agregar al calendario</button>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Inicio</th>
                        <th>Fin</th>
                        <th>Notas</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="calendarsTableBody">
                    <!-- Los calendarios se cargarán aquí -->
                </tbody>
            </table>
        </div>
    </main>

    <!-- Modal para crear/editar calendario -->
    <div id="calendarModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="calendarModalTitle">Agregar al Calendario</h2>
                <span class="close">&times;</span>
            </div>
            <form id="calendarForm">
                <input type="hidden" id="calendarId" name="id">
                <input type="hidden" id="classId" name="class_id">
                <div class="form-group">
                    <label for="calendarStart">Inicio</label>
                    <input type="datetime-local" id="calendarStart" name="start_at" required>
                </div>
                <div class="form-group">
                    <label for="calendarEnd">Fin</label>
                    <input type="datetime-local" id="calendarEnd" name="end_at" required>
                </div>
                <div class="form-group">
                    <label for="calendarNotes">Notas</label>
                    <textarea id="calendarNotes" name="notes" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-primary" id="calendarModalSubmit">Agregar</button>
            </form>
        </div>
    </div>

    <script src="{{ asset('js/api.js') }}"></script>
    <script src="{{ asset('js/auth.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Verificar autenticación
            if (!auth.isAuthenticated()) {
                window.location.href = '/login';
                return;
            }

            // Obtener ID de la clase desde la URL
            const urlParams = new URLSearchParams(window.location.search);
            const classId = urlParams.get('id');

            if (!classId) {
                showMessage('No se especificó ninguna clase', 'error');
                return;
            }

            // Configurar logout
            document.getElementById('logout').addEventListener('click', function(e) {
                e.preventDefault();
                auth.logout();
            });

            // Configurar modal de calendario
            const modal = document.getElementById('calendarModal');
            const createCalendarBtn = document.getElementById('createCalendarBtn');
            const closeBtn = document.querySelector('.close');
            const calendarForm = document.getElementById('calendarForm');
            const calendarModalTitle = document.getElementById('calendarModalTitle');
            const calendarModalSubmit = document.getElementById('calendarModalSubmit');

            createCalendarBtn.addEventListener('click', function() {
                openCalendarModal();
            });

            closeBtn.addEventListener('click', function() {
                closeCalendarModal();
            });

            window.addEventListener('click', function(event) {
                if (event.target === modal) {
                    closeCalendarModal();
                }
            });

            calendarForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const formData = new FormData(calendarForm);
                const calendarId = formData.get('id');
                const calendarData = {
                    class_id: formData.get('class_id'),
                    start_at: new Date(formData.get('start_at')).toISOString(),
                    end_at: new Date(formData.get('end_at')).toISOString(),
                    notes: formData.get('notes')
                };

                try {
                    const button = calendarForm.querySelector('button');
                    button.disabled = true;

                    if (calendarId) {
                        await api.updateCalendar(calendarId, calendarData);
                        showMessage('Calendario actualizado exitosamente', 'success');
                    } else {
                        await api.createCalendar(calendarData);
                        showMessage('Calendario creado exitosamente', 'success');
                    }

                    closeCalendarModal();
                    loadCalendars(classId);
                } catch (error) {
                    showMessage(error.message, 'error');
                } finally {
                    button.disabled = false;
                }
            });

            // Cargar detalles de la clase y calendarios
            loadClassDetail(classId);
            loadCalendars(classId);
        });

        async function loadClassDetail(classId) {
            try {
                const query = `
                    query GetClass($id: ID!) {
                        class(id: $id) {
                            id
                            title
                            description
                            date
                            duration_minutes
                            user {
                                id
                                name
                                email
                            }
                        }
                    }
                `;

                const variables = { id: classId };
                const data = await api.request(query, variables);
                const classItem = data.class;

                const container = document.getElementById('classDetailContainer');
                container.innerHTML = `
                    <div class="card">
                        <h2>${classItem.title}</h2>
                        <p>${classItem.description || 'Sin descripción'}</p>
                        <p><strong>Fecha:</strong> ${new Date(classItem.date).toLocaleString()}</p>
                        <p><strong>Duración:</strong> ${classItem.duration_minutes} minutos</p>
                        <p><strong>Profesor:</strong> ${classItem.user.name} (${classItem.user.email})</p>
                    </div>
                `;

                // Establecer el class_id en el formulario de calendario
                document.getElementById('classId').value = classId;
            } catch (error) {
                console.error('Error loading class detail:', error);
                showMessage('Error al cargar los detalles de la clase', 'error');
            }
        }

        async function loadCalendars(classId) {
            try {
                const calendars = await api.getCalendars(classId);
                const tableBody = document.getElementById('calendarsTableBody');
                
                if (calendars.length === 0) {
                    tableBody.innerHTML = '<tr><td colspan="4">No hay calendarios para esta clase.</td></tr>';
                    return;
                }

                tableBody.innerHTML = calendars.map(calendar => `
                    <tr>
                        <td>${new Date(calendar.start_at).toLocaleString()}</td>
                        <td>${new Date(calendar.end_at).toLocaleString()}</td>
                        <td>${calendar.notes || '-'}</td>
                        <td>
                            ${auth.canEditClass({ user: { id: calendar.class.user.id } }) ? `
                                <button class="btn btn-success edit-calendar" data-id="${calendar.id}">Editar</button>
                                <button class="btn btn-danger delete-calendar" data-id="${calendar.id}">Eliminar</button>
                            ` : ''}
                        </td>
                    </tr>
                `).join('');

                // Agregar event listeners para los botones de editar y eliminar
                document.querySelectorAll('.edit-calendar').forEach(button => {
                    button.addEventListener('click', function() {
                        const calendarId = this.getAttribute('data-id');
                        const calendar = calendars.find(c => c.id === calendarId);
                        openCalendarModal(calendar);
                    });
                });

                document.querySelectorAll('.delete-calendar').forEach(button => {
                    button.addEventListener('click', function() {
                        const calendarId = this.getAttribute('data-id');
                        deleteCalendar(calendarId);
                    });
                });
            } catch (error) {
                console.error('Error loading calendars:', error);
                showMessage('Error al cargar los calendarios', 'error');
            }
        }

        function openCalendarModal(calendarData = null) {
            const modal = document.getElementById('calendarModal');
            const form = document.getElementById('calendarForm');
            const modalTitle = document.getElementById('calendarModalTitle');
            const modalSubmit = document.getElementById('calendarModalSubmit');

            form.reset();
            document.getElementById('calendarId').value = '';

            if (calendarData) {
                modalTitle.textContent = 'Editar Calendario';
                modalSubmit.textContent = 'Actualizar';
                document.getElementById('calendarId').value = calendarData.id;
                document.getElementById('calendarStart').value = formatDateTimeLocal(new Date(calendarData.start_at));
                document.getElementById('calendarEnd').value = formatDateTimeLocal(new Date(calendarData.end_at));
                document.getElementById('calendarNotes').value = calendarData.notes || '';
            } else {
                modalTitle.textContent = 'Agregar al Calendario';
                modalSubmit.textContent = 'Agregar';
            }

            modal.style.display = 'flex';
        }

        function closeCalendarModal() {
            const modal = document.getElementById('calendarModal');
            modal.style.display = 'none';
        }

        function formatDateTimeLocal(date) {
            return date.toISOString().slice(0, 16);
        }

        async function deleteCalendar(calendarId) {
            if (!confirm('¿Estás seguro de que quieres eliminar este calendario?')) {
                return;
            }
            
            try {
                await api.deleteCalendar(calendarId);
                showMessage('Calendario eliminado exitosamente', 'success');
                
                // Recargar calendarios
                const urlParams = new URLSearchParams(window.location.search);
                const classId = urlParams.get('id');
                loadCalendars(classId);
            } catch (error) {
                showMessage(error.message, 'error');
            }
        }

        function showMessage(message, type) {
            const messageContainer = document.getElementById('messageContainer');
            messageContainer.innerHTML = `
                <div class="alert alert-${type}">
                    ${message}
                </div>
            `;
            
            setTimeout(() => {
                messageContainer.innerHTML = '';
            }, 5000);
        }
    </script>
</body>
</html>