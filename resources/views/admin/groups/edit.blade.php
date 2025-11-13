@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-warning d-flex align-items-center">
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-dark me-3" title="Regresar al Dashboard">
                        <i class="fas fa-home"></i>
                    </a>
                    <h4 class="mb-0">
                        <i class="fas fa-edit me-2"></i>Editar Grupo
                    </h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.groups.update', $group) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="codigo" class="form-label">Código del Grupo *</label>
                                <input type="text" 
                                       class="form-control @error('codigo') is-invalid @enderror" 
                                       id="codigo" 
                                       name="codigo" 
                                       value="{{ old('codigo', $group->codigo) }}" 
                                       placeholder="Ej: ING-2024-A"
                                       required>
                                @error('codigo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Código único que identifica al grupo</div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="nombre" class="form-label">Nombre del Grupo *</label>
                                <input type="text" 
                                       class="form-control @error('nombre') is-invalid @enderror" 
                                       id="nombre" 
                                       name="nombre" 
                                       value="{{ old('nombre', $group->nombre) }}" 
                                       placeholder="Ej: Ingeniería de Sistemas - Grupo A"
                                       required>
                                @error('nombre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="semestre" class="form-label">Semestre *</label>
                                <select class="form-select @error('semestre') is-invalid @enderror" 
                                        id="semestre" 
                                        name="semestre" 
                                        required>
                                    <option value="">Seleccione un semestre</option>
                                    @for($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ old('semestre', $group->semestre) == $i ? 'selected' : '' }}>
                                            {{ $i }}° Semestre
                                        </option>
                                    @endfor
                                </select>
                                @error('semestre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="activo" class="form-label">Estado</label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           id="activo" 
                                           name="activo" 
                                           value="1" 
                                           {{ old('activo', $group->activo) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="activo">
                                        Grupo Activo
                                    </label>
                                </div>
                                <div class="form-text">Los grupos inactivos no aparecerán en los formularios</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                      id="descripcion" 
                                      name="descripcion" 
                                      rows="3" 
                                      placeholder="Descripción opcional del grupo">{{ old('descripcion', $group->descripcion) }}</textarea>
                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Estudiantes</label>
                            @error('estudiantes')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                            
                            <!-- Controles de selección -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-search"></i>
                                        </span>
                                        <input type="text" class="form-control" id="student-search" placeholder="Buscar estudiantes...">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-outline-primary" id="select-all-btn">
                                            <i class="fas fa-check-square"></i> Seleccionar Todos
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary" id="clear-all-btn">
                                            <i class="fas fa-square"></i> Limpiar Selección
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Lista de estudiantes con checkboxes -->
                            <div class="card">
                                <div class="card-header bg-light">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <small class="text-muted">Estudiantes disponibles</small>
                                        </div>
                                        <div class="col-md-4 text-end">
                                            <span class="badge bg-info" id="selected-count">0 seleccionados</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                                    <div class="row" id="students-container">
                                        @php
                                            $groupStudentIds = $group->estudiantes->pluck('id')->toArray();
                                        @endphp
                                        @foreach($estudiantes as $estudiante)
                                            <div class="col-md-6 mb-2 student-item" data-name="{{ strtolower($estudiante->name) }}" data-email="{{ strtolower($estudiante->email) }}">
                                                <div class="form-check">
                                                    <input class="form-check-input student-checkbox" 
                                                           type="checkbox" 
                                                           name="estudiantes[]" 
                                                           value="{{ $estudiante->id }}" 
                                                           id="student_{{ $estudiante->id }}"
                                                           {{ in_array($estudiante->id, old('estudiantes', $groupStudentIds)) ? 'checked' : '' }}>
                                                    <label class="form-check-label w-100" for="student_{{ $estudiante->id }}">
                                                        <div class="d-flex align-items-center">
                                                            <div class="me-2">
                                                                <i class="fas fa-user-circle text-muted"></i>
                                                            </div>
                                                            <div>
                                                                <div class="fw-bold">{{ $estudiante->name }}</div>
                                                                <small class="text-muted">{{ $estudiante->email }}</small>
                                                            </div>
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    
                                    <!-- Mensaje cuando no hay resultados en la búsqueda -->
                                    <div id="no-results" class="text-center text-muted py-3" style="display: none;">
                                        <i class="fas fa-search fa-2x mb-2"></i>
                                        <p>No se encontraron estudiantes con ese criterio de búsqueda.</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-text">
                                <i class="fas fa-info-circle"></i> 
                                Marca las casillas de los estudiantes que deseas agregar al grupo. 
                                Puedes usar la búsqueda para encontrar estudiantes específicos.
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <div class="btn-group">
                                <a href="{{ route('admin.groups.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Regresar a Grupos
                                </a>
                                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-home"></i> Dashboard
                                </a>
                            </div>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Actualizar Grupo
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Referencias a elementos
        const searchInput = document.getElementById('student-search');
        const selectAllBtn = document.getElementById('select-all-btn');
        const clearAllBtn = document.getElementById('clear-all-btn');
        const selectedCountBadge = document.getElementById('selected-count');
        const studentsContainer = document.getElementById('students-container');
        const noResultsDiv = document.getElementById('no-results');
        const studentCheckboxes = document.querySelectorAll('.student-checkbox');
        const studentItems = document.querySelectorAll('.student-item');

        // Función para actualizar el contador de seleccionados
        function updateSelectedCount() {
            const checkedBoxes = document.querySelectorAll('.student-checkbox:checked');
            const count = checkedBoxes.length;
            selectedCountBadge.textContent = `${count} seleccionado${count !== 1 ? 's' : ''}`;
            
            // Cambiar color del badge según la cantidad
            selectedCountBadge.className = count > 0 ? 'badge bg-success' : 'badge bg-info';
        }

        // Función para filtrar estudiantes según la búsqueda
        function filterStudents(searchTerm) {
            searchTerm = searchTerm.toLowerCase().trim();
            let visibleCount = 0;

            studentItems.forEach(item => {
                const name = item.getAttribute('data-name');
                const email = item.getAttribute('data-email');
                
                if (searchTerm === '' || name.includes(searchTerm) || email.includes(searchTerm)) {
                    item.style.display = 'block';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            // Mostrar/ocultar mensaje de "no hay resultados"
            if (visibleCount === 0 && searchTerm !== '') {
                noResultsDiv.style.display = 'block';
                studentsContainer.style.display = 'none';
            } else {
                noResultsDiv.style.display = 'none';
                studentsContainer.style.display = 'block';
            }
        }

        // Función para seleccionar todos los estudiantes visibles
        function selectAllVisible() {
            studentItems.forEach(item => {
                if (item.style.display !== 'none') {
                    const checkbox = item.querySelector('.student-checkbox');
                    if (checkbox) {
                        checkbox.checked = true;
                    }
                }
            });
            updateSelectedCount();
        }

        // Función para limpiar todas las selecciones
        function clearAllSelections() {
            studentCheckboxes.forEach(checkbox => {
                checkbox.checked = false;
            });
            updateSelectedCount();
        }

        // Event Listeners
        
        // Búsqueda en tiempo real
        searchInput.addEventListener('input', function(e) {
            filterStudents(e.target.value);
        });

        // Botón seleccionar todos
        selectAllBtn.addEventListener('click', selectAllVisible);

        // Botón limpiar selección
        clearAllBtn.addEventListener('click', clearAllSelections);

        // Actualizar contador cuando cambia algún checkbox
        studentCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', updateSelectedCount);
        });

        // Mejorar la experiencia visual de los labels
        document.querySelectorAll('.form-check-label').forEach(label => {
            label.addEventListener('mouseover', function() {
                this.style.backgroundColor = '#f8f9fa';
                this.style.borderRadius = '0.25rem';
                this.style.padding = '0.25rem';
            });
            
            label.addEventListener('mouseout', function() {
                this.style.backgroundColor = 'transparent';
                this.style.padding = '0';
            });
        });

        // Efecto visual al hacer clic en un checkbox
        studentCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const label = this.parentElement.querySelector('.form-check-label');
                if (this.checked) {
                    label.style.backgroundColor = '#e7f3ff';
                    label.style.borderLeft = '3px solid #0d6efd';
                    label.style.paddingLeft = '0.5rem';
                } else {
                    label.style.backgroundColor = 'transparent';
                    label.style.borderLeft = 'none';
                    label.style.paddingLeft = '0';
                }
            });
            
            // Aplicar estilo inicial si está marcado
            if (checkbox.checked) {
                const label = checkbox.parentElement.querySelector('.form-check-label');
                label.style.backgroundColor = '#e7f3ff';
                label.style.borderLeft = '3px solid #0d6efd';
                label.style.paddingLeft = '0.5rem';
            }
        });

        // Inicializar contador y estilos
        updateSelectedCount();

        // Aplicar estilos iniciales a checkboxes marcados
        studentCheckboxes.forEach(checkbox => {
            if (checkbox.checked) {
                const label = checkbox.parentElement.querySelector('.form-check-label');
                label.style.backgroundColor = '#e7f3ff';
                label.style.borderLeft = '3px solid #0d6efd';
                label.style.paddingLeft = '0.5rem';
            }
        });

        // Enfoque automático en el campo de búsqueda
        searchInput.focus();

        // Atajo de teclado para la búsqueda (Ctrl + F)
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'f') {
                e.preventDefault();
                searchInput.focus();
                searchInput.select();
            }
        });
    });
</script>
@endpush
