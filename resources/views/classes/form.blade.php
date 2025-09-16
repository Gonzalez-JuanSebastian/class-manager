<!-- resources/views/classes/form.blade.php -->
<div class="form-container">
    <h2>{{ isset($class) ? 'Editar Clase' : 'Crear Nueva Clase' }}</h2>

    <div id="messageContainer"></div>

    <form id="classForm"> 
        @if(isset($class))
            <input type="hidden" id="classId" value="{{ $class->id }}">
        @endif
        
        <div class="form-group">
            <label for="title">Título de la Clase</label>
            <input type="text" id="title" name="title" value="{{ $class->title ?? '' }}" required>
        </div>
        
        <div class="form-group">
            <label for="description">Descripción</label>
            <textarea id="description" name="description">{{ $class->description ?? '' }}</textarea>
        </div>
        
        <div class="form-group">
            <label for="date">Fecha y Hora</label>
            <input type="datetime-local" id="date" name="date" 
                   value="{{ isset($class) ? $class->date->format('Y-m-d\TH:i') : '' }}" required>
        </div>
        
        <div class="form-group">
            <label for="duration_minutes">Duración (minutos)</label>
            <input type="number" id="duration_minutes" name="duration_minutes" 
                   value="{{ $class->duration_minutes ?? '' }}" min="1" required>
        </div>
        
        <div class="form-group">
            <label for="teacher_id">Profesor</label>
            <select id="teacher_id" name="teacher_id" class="form-control" required>
                <option value="">Seleccionar profesor</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="student_ids">Estudiantes</label>
            <select id="student_ids" name="student_ids" class="form-control" multiple>
            </select>
        </div>


        
        <button type="submit" class="btn btn-primary">
            {{ isset($class) ? 'Actualizar Clase' : 'Crear Clase' }}
        </button>
    </form>
</div>

<script src="{{ asset('js/api.js') }}"></script>
<script src="{{ asset('js/class-form.js') }}"></script>