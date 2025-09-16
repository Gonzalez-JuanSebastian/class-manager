<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clases - Class Manager</title>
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
            <h1>Gestión de Clases</h1>
            <a href="#" id="createClassBtn" class="btn btn-success">Crear nueva clase</a>
        </div>

        <div id="messageContainer"></div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Descripción</th>
                        <th>Fecha</th>
                        <th>Duración</th>
                        <th>Profesor</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="classesTableBody">
                    <!-- Las clases se cargarán aquí -->
                </tbody>
            </table>
        </div>
    </main>

    <!-- Modal para crear/editar clase -->
    <div id="classModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Crear Nueva Clase</h2>
                <span class="close">&times;</span>
            </div>
            <form id="classForm">
                <input type="hidden" id="classId" name="id">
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

                <button type="submit" class="btn btn-primary" id="modalSubmit">Crear Clase</button>
            </form>
        </div>
    </div>

    <!-- Modal para editar clase -->
    <div class="modal fade" id="editClassModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <form id="editClassForm">
            <div class="modal-header">
              <h5 class="modal-title">Editar Clase</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <input type="hidden" id="edit_class_id">
    
              <div class="mb-3">
                <label for="edit_title" class="form-label">Título</label>
                <input type="text" class="form-control" id="edit_title" required>
              </div>
    
              <div class="mb-3">
                <label for="edit_description" class="form-label">Descripción</label>
                <textarea class="form-control" id="edit_description"></textarea>
              </div>
    
              <div class="mb-3">
                <label for="edit_date" class="form-label">Fecha</label>
                <input type="datetime-local" class="form-control" id="edit_date" required>
              </div>
    
              <div class="mb-3">
                <label for="edit_duration_minutes" class="form-label">Duración (minutos)</label>
                <input type="number" class="form-control" id="edit_duration_minutes" required>
              </div>
    
              <div class="mb-3">
                <label for="edit_teacher_id" class="form-label">Profesor</label>
                <select class="form-control" id="edit_teacher_id"></select>
              </div>
    
              <div class="mb-3">
                <label for="edit_student_ids" class="form-label">Estudiantes</label>
                <select multiple class="form-control" id="edit_student_ids"></select>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-primary">Guardar cambios</button>
            </div>
          </form>
        </div>
      </div>
    </div>


    <script src="{{ asset('js/api.js') }}"></script>
    <script src="{{ asset('js/auth.js') }}"></script>
    <script>
        let teachers = [];
        let students = [];
        
        async function loadTeachersAndStudents() {
            try {
                teachers = await api.getTeachers();
                students = await api.getStudents();
                
                // Llenar select de profesores
                const teacherSelect = document.getElementById('classTeacher');
                teacherSelect.innerHTML = '<option value="">Seleccionar profesor</option>';
                teachers.forEach(teacher => {
                    const option = document.createElement('option');
                    option.value = teacher.id;
                    option.textContent = teacher.name;
                    teacherSelect.appendChild(option);
                });
                
                // Llenar select de estudiantes
                const studentSelect = document.getElementById('classStudents');
                studentSelect.innerHTML = '';
                students.forEach(student => {
                    const option = document.createElement('option');
                    option.value = student.id;
                    option.textContent = student.name;
                    studentSelect.appendChild(option);
                });
            } catch (error) {
                console.error('Error loading teachers and students:', error);
                showMessage('Error al cargar profesores y estudiantes', 'error');
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Verificar autenticación
            if (!auth.isAuthenticated()) {
                window.location.href = '/login';
                return;
            }

            // Configurar logout
            document.getElementById('logout').addEventListener('click', function(e) {
                e.preventDefault();
                auth.logout();
            });

            // Configurar modal
            const modal = document.getElementById('classModal');
            const createClassBtn = document.getElementById('createClassBtn');
            const closeBtn = document.querySelector('.close');
            const classForm = document.getElementById('classForm');
            const modalTitle = document.getElementById('modalTitle');
            const modalSubmit = document.getElementById('modalSubmit');

            createClassBtn.addEventListener('click', function() {
                openModal();
                loadTeachersAndStudents(); // Cargar profesores y estudiantes
            });

            closeBtn.addEventListener('click', function() {
                closeModal();
            });

            window.addEventListener('click', function(event) {
                if (event.target === modal) {
                    closeModal();
                }
            });

            classForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                // Obtener los valores de los nuevos campos
                const teacherId = document.getElementById('classTeacher').value;
                const studentOptions = document.getElementById('classStudents').selectedOptions;
                const studentIds = Array.from(studentOptions).map(option => option.value);
                
                // Validar que se haya seleccionado un profesor
                if (!teacherId) {
                    showMessage('Por favor, selecciona un profesor', 'error');
                    return;
                }
                
                const formData = new FormData(classForm);
                const classId = formData.get('id');
                const classData = {
                    title: formData.get('title'),
                    description: formData.get('description'),
                    date: new Date(formData.get('date')).toISOString(),
                    duration_minutes: parseInt(formData.get('duration_minutes')),
                    teacher_id: teacherId,
                    student_ids: studentIds
                };

                try {
                    const button = classForm.querySelector('button');
                    button.disabled = true;

                    if (classId) {
                        await api.updateClass(classId, classData);
                        showMessage('Clase actualizada exitosamente', 'success');
                    } else {
                        await api.createClass(classData);
                        showMessage('Clase creada exitosamente', 'success');
                    }

                    closeModal();
                    loadClasses();
                } catch (error) {
                    showMessage(error.message, 'error');
                } finally {
                    button.disabled = false;
                }
            });

            // Cargar clases
            loadClasses();
        });

        function openModal(classData = null) {
            const modal = document.getElementById('classModal');
            const form = document.getElementById('classForm');
            const modalTitle = document.getElementById('modalTitle');
            const modalSubmit = document.getElementById('modalSubmit');

            form.reset();
            document.getElementById('classId').value = '';

            if (classData) {
                modalTitle.textContent = 'Editar Clase';
                modalSubmit.textContent = 'Actualizar Clase';
                document.getElementById('classId').value = classData.id;
                document.getElementById('classTitle').value = classData.title;
                document.getElementById('classDescription').value = classData.description || '';
                document.getElementById('classDate').value = formatDateTimeLocal(new Date(classData.date));
                document.getElementById('classDuration').value = classData.duration_minutes;
            } else {
                modalTitle.textContent = 'Crear Nueva Clase';
                modalSubmit.textContent = 'Crear Clase';
            }

            modal.style.display = 'flex';
        }

        function closeModal() {
            const modal = document.getElementById('classModal');
            modal.style.display = 'none';
        }

        function formatDateTimeLocal(date) {
            return date.toISOString().slice(0, 16);
        }

    async function loadClasses() {
        try {
            const classes = await api.getClasses();
            const tableBody = document.getElementById('classesTableBody');

            if (classes.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="6">No hay clases disponibles.</td></tr>';
                return;
            }

            tableBody.innerHTML = classes.map(classItem => `
                <tr>
                    <td>${classItem.title}</td>
                    <td>${classItem.description || '-'}</td>
                    <td>${new Date(classItem.date).toLocaleString()}</td>
                    <td>${classItem.duration_minutes} minutos</td>
                    <td>${classItem.teacher?.name || 'Profesor no asignado'}</td>
                    <td>
                        <a href="/class-detail?id=${classItem.id}" class="btn btn-primary">Ver</a>
                        ${auth.canEditClass(classItem) ? `
                            <button class="btn btn-success edit-class" data-id="${classItem.id}">Editar</button>
                            <button class="btn btn-danger delete-class" data-id="${classItem.id}">Eliminar</button>
                        ` : ''}
                    </td>
                </tr>
            `).join('');

            // Agregar event listeners para los botones de editar y eliminar
            document.querySelectorAll('.edit-class').forEach(button => {
                button.addEventListener('click', function() {
                    const classId = this.getAttribute('data-id');
                    const classItem = classes.find(c => c.id === classId);
                    openModal(classItem);
                });
            });

            document.querySelectorAll('.delete-class').forEach(button => {
                button.addEventListener('click', function() {
                    const classId = this.getAttribute('data-id');
                    deleteClass(classId);
                });
            });
        } catch (error) {
            console.error('Error loading classes:', error);
            showMessage('Error al cargar las clases', 'error');
        }
    }


        async function deleteClass(classId) {
            if (!confirm('¿Estás seguro de que quieres eliminar esta clase?')) {
                return;
            }
            
            try {
                await api.deleteClass(classId);
                showMessage('Clase eliminada exitosamente', 'success');
                loadClasses();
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