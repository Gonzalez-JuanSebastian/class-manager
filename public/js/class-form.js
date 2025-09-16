// public/js/class-form.js
document.addEventListener('DOMContentLoaded', function() {
    const classForm = document.getElementById('classForm');
    const teacherSelect = document.getElementById('teacher_id');
    const studentSelect = document.getElementById('student_ids');
    const classId = document.getElementById('classId') ? document.getElementById('classId').value : null;
    
    
    let teachers = [];
    let students = [];
    let formDataLoaded = false;
    

    async function loadFormData() {
        try {
            console.log('Cargando profesores y estudiantes...');
            
            const [teachersResponse, studentsResponse] = await Promise.all([
                api.getTeachers().catch(error => {
                    console.error('Error loading teachers:', error);
                    return [];
                }),
                api.getStudents().catch(error => {
                    console.error('Error loading students:', error);
                    return [];
                })
            ]);
            
            teachers = teachersResponse || [];
            students = studentsResponse || [];
            
            populateTeacherSelect(teachers);
            populateStudentSelect(students);
            formDataLoaded = true;
            
            if (classId) {
                await loadClassData(classId);
            }
        } catch (error) {
            console.error('Error loading form data:', error);
            showMessage('Error al cargar los datos del formulario: ' + error.message, 'error');
        }
    }
    

    function populateTeacherSelect(teachersData) {
        teacherSelect.innerHTML = '<option value="">Seleccionar profesor</option>';
        teachersData.forEach(teacher => {
            const option = document.createElement('option');
            option.value = teacher.id;
            option.textContent = teacher.name;
            teacherSelect.appendChild(option);
        });
    }
    
    function populateStudentSelect(studentsData) {
        studentSelect.innerHTML = '';
        studentsData.forEach(student => {
            const option = document.createElement('option');
            option.value = student.id;
            option.textContent = student.name;
            studentSelect.appendChild(option);
        });
    }
    
    async function loadClassData(classId) {
        try {
            const classData = await api.getClass(classId);
            
            // Llenar el formulario con los datos existentes
            document.getElementById('title').value = classData.title;
            document.getElementById('description').value = classData.description || '';
            
            // Formatear la fecha correctamente
            const date = new Date(classData.date);
            const formattedDate = date.toISOString().replace(/\.\d{3}Z$/, 'Z');
            document.getElementById('date').value = formattedDate;
            
            document.getElementById('duration_minutes').value = classData.duration_minutes;
            
            // Seleccionar el profesor
            if (classData.teacher && classData.teacher.id) {
                teacherSelect.value = classData.teacher.id;
            }
            
            // Seleccionar los estudiantes
            if (classData.students && classData.students.length > 0) {
                const studentIds = classData.students.map(student => student.id);
                Array.from(studentSelect.options).forEach(option => {
                    option.selected = studentIds.includes(option.value);
                });
            }
        } catch (error) {
            console.error('Error loading class data:', error);
            showMessage('Error al cargar los datos de la clase', 'error');
        }
    }
    
    // Manejar el envío del formulario
    classForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
    if (!formDataLoaded) {
            showMessage('Por favor, espera a que se carguen los datos del formulario', 'error');
            return;
        }
        
        // Validar que los campos existan
        const teacherSelect = document.getElementById('teacher_id');
        const studentSelect = document.getElementById('student_ids');
        
        if (!teacherSelect || !teacherSelect.value) {
            showMessage('Por favor, selecciona un profesor', 'error');
            return;
        }
    
        const formData = {
            title: document.getElementById('title').value,
            description: document.getElementById('description').value,
            date: document.getElementById('date').value,
            duration_minutes: parseInt(document.getElementById('duration_minutes').value),
            teacher_id: teacherSelect.value,
            student_ids: studentSelect ? 
                Array.from(studentSelect.selectedOptions).map(option => option.value) : 
                []
        };
        
        console.log('Enviando datos:', formData);
        
        try {
            const submitButton = classForm.querySelector('button[type="submit"]');
            submitButton.disabled = true;
            submitButton.textContent = 'Guardando...';
            
            if (classId) {
                // Actualizar clase existente
                await api.updateClass(classId, formData);
                showMessage('Clase actualizada correctamente', 'success');
                
                // Redirigir después de un breve delay
                setTimeout(() => {
                    window.location.href = '/classes';
                }, 1000);
            } else {
                // Crear nueva clase
                await api.createClass(formData);
                showMessage('Clase creada correctamente', 'success');
                
                // Limpiar formulario y redirigir
                setTimeout(() => {
                    classForm.reset();
                    window.location.href = '/classes';
                }, 1000);
            }
        } catch (error) {
            console.error('Error saving class:', error);
            showMessage('Error al guardar la clase: ' + error.message, 'error');
            
            // Rehabilitar el botón
            const submitButton = classForm.querySelector('button[type="submit"]');
            submitButton.disabled = false;
            submitButton.textContent = classId ? 'Actualizar Clase' : 'Crear Clase';
        }
    });
    
    function showMessage(message, type) {
        // Eliminar mensajes anteriores
        const existingMessages = document.querySelectorAll('.alert');
        existingMessages.forEach(msg => msg.remove());
        
        // Crear elemento de mensaje
        const messageDiv = document.createElement('div');
        messageDiv.className = `alert alert-${type}`;
        messageDiv.style.padding = '10px';
        messageDiv.style.marginBottom = '15px';
        messageDiv.style.borderRadius = '4px';
        
        if (type === 'error') {
            messageDiv.style.backgroundColor = '#f8d7da';
            messageDiv.style.color = '#721c24';
            messageDiv.style.border = '1px solid #f5c6cb';
        } else {
            messageDiv.style.backgroundColor = '#d4edda';
            messageDiv.style.color = '#155724';
            messageDiv.style.border = '1px solid #c3e6cb';
        }
        
        messageDiv.textContent = message;
        
        // Insertar antes del formulario
        classForm.parentNode.insertBefore(messageDiv, classForm);
        
        // Eliminar después de 5 segundos
        setTimeout(() => {
            messageDiv.remove();
        }, 5000);
    }
    
    // Inicializar el formulario
    loadFormData();
});