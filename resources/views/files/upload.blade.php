@extends('layouts.app')

@section('title', 'Subir Archivo')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Digitalizar Nuevo Archivo</h1>
        <a href="{{ route('files.index') }}" class="btn btn-secondary btn-sm shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Volver al Listado
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-upload me-2"></i>Formulario de Carga</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('files.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                            <label for="file" class="form-label font-weight-bold">Archivo del Documento</label>
                            <div id="drop-area"
                                class="border border-2 border-dashed rounded-3 p-5 text-center bg-light mb-2"
                                style="cursor: pointer;">
                                <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
                                <p class="mb-0 text-muted">Arrastra y suelta el archivo aquí o haz clic para seleccionar</p>
                                <input type="file" id="file" name="file" class="d-none" required>
                                <div id="file-info" class="mt-3 d-none">
                                    <span class="badge bg-success p-2"><i class="fas fa-check-circle me-1"></i> <span
                                            id="file-name"></span></span>
                                </div>
                            </div>
                            <div class="form-text text-muted small">Formatos permitidos: PDF, JPG, PNG, DOC (Máx. 10MB)
                            </div>
                            @error('file')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="custom_name" class="form-label">Nombre del Documento</label>
                                <input type="text" class="form-control @error('custom_name') is-invalid @enderror"
                                    id="custom_name" name="custom_name" value="{{ old('custom_name') }}"
                                    placeholder="Ej: Factura de Servicios" required>
                                @error('custom_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="category_id" class="form-label">Área / Categoría</label>
                                <select class="form-select @error('category_id') is-invalid @enderror" id="category_id"
                                    name="category_id">
                                    <option value="">Seleccionar Area</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="owner_name" class="form-label">Nombre del Propietario</label>
                                <input type="text" class="form-control @error('owner_name') is-invalid @enderror"
                                    id="owner_name" name="owner_name" value="{{ old('owner_name') }}"
                                    placeholder="Ej: Juan Pérez">
                                @error('owner_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="owner_identification" class="form-label">Identificación</label>
                                <input type="text" class="form-control @error('owner_identification') is-invalid @enderror"
                                    id="owner_identification" name="owner_identification" value="{{ old('owner_identification') }}"
                                    placeholder="Ej: 12345678-9">
                                @error('owner_identification')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="document_date" class="form-label">Fecha del Documento</label>
                                <input type="date" class="form-control @error('document_date') is-invalid @enderror"
                                    id="document_date" name="document_date" value="{{ old('document_date') }}">
                                @error('document_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="location" class="form-label">Ubicación Física</label>
                                <input type="text" class="form-control @error('location') is-invalid @enderror"
                                    id="location" name="location" value="{{ old('location') }}"
                                    placeholder="Ej: Estantería A, Caja 3">
                                @error('location')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="tags" class="form-label">Etiquetas / Palabras Clave</label>
                            <input type="text" class="form-control @error('tags') is-invalid @enderror" id="tags"
                                name="tags" value="{{ old('tags') }}"
                                placeholder="Ej: pagos, servicios, 2024 (separadas por coma)">
                            @error('tags')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label">Descripción o Notas</label>
                            <textarea class="form-control" id="description" name="description" rows="3"
                                placeholder="Añade detalles adicionales sobre el documento...">{{ old('description') }}</textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                                <i class="fas fa-cloud-upload-alt me-2"></i> Procesar y Digitalizar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        const dropArea = document.getElementById('drop-area');
        const fileInput = document.getElementById('file');
        const fileNameDisplay = document.getElementById('file-name');
        const fileInfo = document.getElementById('file-info');

        // Click to select
        dropArea.addEventListener('click', () => fileInput.click());

        // Drag effects
        ['dragenter', 'dragover'].forEach(eventName => {
            dropArea.addEventListener(eventName, (e) => {
                e.preventDefault();
                dropArea.classList.add('bg-secondary', 'text-white');
            }, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, (e) => {
                e.preventDefault();
                dropArea.classList.remove('bg-secondary', 'text-white');
            }, false);
        });

        // Handle dropped files
        dropArea.addEventListener('drop', (e) => {
            const dt = e.dataTransfer;
            const files = dt.files;
            fileInput.files = files;
            updateFileInfo();
        });

        // Handle selected files
        fileInput.addEventListener('change', updateFileInfo);

        function updateFileInfo() {
            if (fileInput.files.length > 0) {
                fileNameDisplay.textContent = fileInput.files[0].name;
                fileInfo.classList.remove('d-none');
                // Suggesting custom name if empty
                const customNameInput = document.getElementById('custom_name');
                if (customNameInput.value === '') {
                    customNameInput.value = fileInput.files[0].name.split('.').slice(0, -1).join('.');
                }
            }
        }
    </script>
@endsection