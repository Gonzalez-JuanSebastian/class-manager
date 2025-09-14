async function checkAuth() {
    try {
        const query = `
            query {
                me {
                    id
                    name
                    email
                }
            }
        `;
        
        const data = await api.request(query);
        console.log('User authenticated:', data.me);
        return true;
    } catch (error) {
        console.error('Authentication check failed:', error);
        return false;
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

async function loadUserClasses() {
    try {
        const classes = await api.getClasses();
        const classesContainer = document.getElementById('classesContainer');
        
        // Filtrar clases del usuario si es profesor
        let userClasses = classes;
        if (auth.isTeacher()) {
            userClasses = classes.filter(c => c.user.id === auth.currentUser.id);
        }
        
        if (userClasses.length === 0) {
            classesContainer.innerHTML = '<p>No tienes clases asignadas.</p>';
            return;
        }

        classesContainer.innerHTML = userClasses.map(classItem => `
            <div class="card">
                <h3>${classItem.title}</h3>
                <p>${classItem.description || 'Sin descripción'}</p>
                <p><strong>Fecha:</strong> ${new Date(classItem.date).toLocaleString()}</p>
                <p><strong>Duración:</strong> ${classItem.duration_minutes} minutos</p>
                <p><strong>Profesor:</strong> ${classItem.user.name}</p>
                <div>
                    <a href="/class-detail?id=${classItem.id}" class="btn btn-primary">Ver detalles</a>
                    ${auth.canEditClass(classItem) ? `
                        <button class="btn btn-success edit-class" data-id="${classItem.id}">Editar</button>
                        <button class="btn btn-danger delete-class" data-id="${classItem.id}">Eliminar</button>
                    ` : ''}
                </div>
            </div>
        `).join('');

        // Agregar event listeners para los botones de editar y eliminar
        document.querySelectorAll('.edit-class').forEach(button => {
            button.addEventListener('click', function() {
                const classId = this.getAttribute('data-id');
                editClass(classId);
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

async function loadUpcomingCalendars() {
    try {
        const calendars = await api.getCalendars();
        const tableBody = document.getElementById('calendarsTableBody');
        
        // Filtrar calendarios futuros
        const now = new Date();
        const upcomingCalendars = calendars.filter(c => new Date(c.start_at) > now)
                                          .sort((a, b) => new Date(a.start_at) - new Date(b.start_at))
                                          .slice(0, 5); // Mostrar solo los próximos 5
        
        if (upcomingCalendars.length === 0) {
            tableBody.innerHTML = '<tr><td colspan="4">No hay clases programadas</td></tr>';
            return;
        }

        tableBody.innerHTML = upcomingCalendars.map(calendar => `
            <tr>
                <td>${calendar.class.title}</td>
                <td>${new Date(calendar.start_at).toLocaleString()}</td>
                <td>${new Date(calendar.end_at).toLocaleString()}</td>
                <td>${calendar.notes || '-'}</td>
            </tr>
        `).join('');
    } catch (error) {
        console.error('Error loading calendars:', error);
    }
}

async function deleteClass(classId) {
    if (!confirm('¿Estás seguro de que quieres eliminar esta clase?')) {
        return;
    }
    
    try {
        await api.deleteClass(classId);
        showMessage('Clase eliminada exitosamente', 'success');
        loadUserClasses();
    } catch (error) {
        showMessage(error.message, 'error');
    }
}

function editClass(classId) {
    // Redirigir a la página de edición o mostrar un modal
    window.location.href = `/class-detail?id=${classId}&edit=true`;
}

document.addEventListener('DOMContentLoaded', async function() {
    // Verificar autenticación
    const isAuthenticated = await checkAuth();
    if (!isAuthenticated) {
        window.location.href = '/login';
        return;
    }

    // Mostrar nombre de usuario
    document.getElementById('userName').textContent = auth.currentUser.name;

    // Configurar logout
    document.getElementById('logout').addEventListener('click', function(e) {
        e.preventDefault();
        auth.logout();
    });

    // Configurar modal de creación de clase
    const modal = document.getElementById('createClassModal');
    const createClassBtn = document.getElementById('createClassBtn');
    const closeBtn = document.querySelector('.close');
    const createClassForm = document.getElementById('createClassForm');

    createClassBtn.addEventListener('click', function() {
        modal.style.display = 'flex';
    });

    closeBtn.addEventListener('click', function() {
        modal.style.display = 'none';
    });

    window.addEventListener('click', function(event) {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    });

    createClassForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const title = document.getElementById('classTitle').value;
        const description = document.getElementById('classDescription').value;
        const date = document.getElementById('classDate').value;
        const duration_minutes = document.getElementById('classDuration').value;
    
        // Convertir la fecha a formato ISO sin milisegundos
        const dateObj = new Date(date);
        // Formatear a ISO string sin milisegundos (formato correcto)
        const isoDate = dateObj.toISOString().replace(/\.\d{3}Z$/, 'Z');
    
        // Definir button para usarlo en el finally
        const button = createClassForm.querySelector('button');
        
        try {
            button.disabled = true;
            button.textContent = 'Creando...';
        
            await api.createClass({
                title,
                description,
                date: isoDate, // Usar la fecha formateada correctamente
                duration_minutes: parseInt(duration_minutes)
            });
        
            modal.style.display = 'none';
            createClassForm.reset();
            
            // Recargar las clases
            loadUserClasses();
            showMessage('Clase creada exitosamente', 'success');
        } catch (error) {
            showMessage(error.message, 'error');
        } finally {
            button.disabled = false;
            button.textText = 'Crear Clase';
        }
    });

    // Cargar datos iniciales
    loadUserClasses();
    loadUpcomingCalendars();
});