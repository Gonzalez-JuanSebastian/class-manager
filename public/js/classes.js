document.addEventListener('DOMContentLoaded', function() {
    const classForm = document.getElementById('classForm');
    
    if (classForm) {
        classForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const button = this.querySelector('button[type="submit"]');
            
            try {
                button.disabled = true;
                button.textContent = 'Creando...';
                
                // Recoger los datos del formulario
                const formData = {
                    title: document.getElementById('title').value,
                    description: document.getElementById('description').value,
                    date: document.getElementById('date').value,
                    duration_minutes: parseInt(document.getElementById('duration_minutes').value),
                    teacher_id: document.getElementById('teacher_id').value,
                    student_ids: Array.from(document.getElementById('student_ids').selectedOptions).map(option => option.value)
                };
                
                // Enviar los datos a la API
                const newClass = await api.createClass(formData);
                
                // Redirigir o mostrar mensaje de éxito
                alert('Clase creada con éxito!');
                window.location.href = '/classes'; // Redirigir a la lista de clases
                
            } catch (error) {
                console.error('Error creating class:', error);
                alert('Error al crear la clase: ' + error.message);
            } finally {
                button.disabled = false;
                button.textContent = 'Crear Clase';
            }
        });
    }
    
    // Cargar profesores y estudiantes al cargar la página
    loadTeachersAndStudents();
});

async function loadTeachersAndStudents() {
    try {
        const teachers = await api.getTeachers();
        const students = await api.getStudents();
        
        // Llenar select de profesores
        const teacherSelect = document.getElementById('teacher_id');
        teacherSelect.innerHTML = '<option value="">Seleccionar profesor</option>';
        teachers.forEach(teacher => {
            const option = document.createElement('option');
            option.value = teacher.id;
            option.textContent = teacher.name;
            teacherSelect.appendChild(option);
        });
        
        // Llenar select de estudiantes
        const studentSelect = document.getElementById('student_ids');
        studentSelect.innerHTML = '';
        students.forEach(student => {
            const option = document.createElement('option');
            option.value = student.id;
            option.textContent = student.name;
            studentSelect.appendChild(option);
        });
    } catch (error) {
        console.error('Error loading teachers and students:', error);
        alert('Error al cargar profesores y estudiantes');
    }
}