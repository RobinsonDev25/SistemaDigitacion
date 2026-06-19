@extends('layouts.app')

@section('title', 'Mis Archivos')

@section('css')
<style>
    .search-container {
        position: relative;
        max-width: 400px;
        width: 100%;
    }

    .search-input {
        border-radius: 50px !important;
        padding: 10px 20px 10px 45px !important;
        border: 2px solid #e2e8f0 !important;
        background-color: #f8fafc !important;
        transition: all 0.3s ease;
        font-size: 0.95rem;
        box-shadow: 0 2px 5px rgba(0,0,0,0.02);
    }

    .search-input:focus {
        border-color: #3b82f6 !important;
        background-color: #fff !important;
        box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.1) !important;
        width: 110%;
    }

    .search-icon {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        z-index: 10;
        transition: color 0.3s;
    }

    .search-input:focus + .search-icon {
        color: #3b82f6;
    }

    .search-btn {
        position: absolute;
        right: 5px;
        top: 5px;
        bottom: 5px;
        border-radius: 50px !important;
        padding: 0 15px !important;
        display: none; /* Hidden by default, can be shown on focus if desired */
    }

    .table thead th {
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        font-weight: 700;
        color: #64748b;
        border-top: none;
        padding: 15px;
    }

    .table tbody td {
        padding: 15px;
        color: #334155;
    }

    .badge {
        font-weight: 600;
        padding: 0.5em 0.8em;
    }

    .btn-group .btn {
        border-radius: 8px !important;
        margin: 0 2px;
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
    }
</style>
@endsection

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Mis Archivos Digitalizados</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Listado de Archivos</h6>
            <form action="{{ route('files.index') }}" method="GET" class="search-container">
                <i class="fas fa-magnifying-glass search-icon"></i>
                <input type="text" name="search" class="form-control search-input"
                    placeholder="Buscar por nombre, etiquetas, propietario o identificación..." 
                    value="{{ request('search') }}">
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Nombre</th>
                            <th>Propietario</th>
                            <th>Área</th>
                            <th>Fecha Doc.</th>
                            <th>Ubicación</th>
                            <th>Etiquetas</th>
                            <th>Tamaño</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($files as $file)
                            <tr>
                                <td>
                                    <div class="font-weight-bold">{{ $file->custom_name ?? $file->name }}</div>
                                    <small class="text-muted">{{ $file->name }}</small>
                                </td>
                                <td>
                                    @if($file->owner_name)
                                        <div class="small fw-bold">{{ $file->owner_name }}</div>
                                        <small class="text-muted">{{ $file->owner_identification }}</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td><span class="badge bg-primary">{{ $file->category->name ?? 'Sin área' }}</span></td>
                                <td>{{ $file->document_date ? $file->document_date->format('d/m/Y') : '-' }}</td>
                                <td><small><i class="fa-solid fa-location-dot text-danger me-1"></i>
                                        {{ $file->location ?? '-' }}</small></td>
                                <td>
                                    @if($file->tags)
                                        @foreach(explode(',', $file->tags) as $tag)
                                            <span class="badge bg-light text-secondary border shadow-sm"><i
                                                    class="fa-solid fa-tag fa-xs me-1 text-primary"></i>{{ trim($tag) }}</span>
                                        @endforeach
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $file->formatted_size }}</td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-sm btn-outline-primary btn-preview"
                                            data-url="{{ route('files.preview', $file) }}" 
                                            data-title="{{ $file->custom_name ?? $file->name }}"
                                            title="Vista Previa">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>
                                        <a href="{{ route('files.download', $file) }}" class="btn btn-sm btn-outline-success"
                                            title="Descargar">
                                            <i class="fa-solid fa-download"></i>
                                        </a>
                                        @can('delete_files')
                                            <form action="{{ route('files.destroy', $file) }}" method="POST" class="d-inline"
                                                onsubmit="return confirm('¿Estás seguro de eliminar este archivo?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fa-solid fa-folder-open fa-4x mb-3 d-block opacity-25"></i>
                                        <h5 class="fw-normal">No hay archivos digitalizados aún.</h5>
                                        <p class="small">Empieza subiendo tu primer documento.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal de Vista Previa -->
    <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white border-0">
                    <h5 class="modal-title" id="previewModalLabel">
                        <i class="fa-solid fa-file-lines me-2"></i>Vista Previa: <span id="modalFileTitle"></span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0 bg-dark" style="height: 80vh;">
                    <iframe id="previewIframe" src="" frameborder="0" width="100%" height="100%" allowfullscreen></iframe>
                    <div id="loader" class="position-absolute top-50 start-50 translate-middle text-white text-center">
                        <div class="spinner-border mb-2" role="status"></div>
                        <p class="small">Cargando documento...</p>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cerrar</button>
                    <a id="downloadBtn" href="#" class="btn btn-success px-4" download>
                        <i class="fa-solid fa-download me-2"></i>Descargar
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const previewModal = new bootstrap.Modal(document.getElementById('previewModal'));
        const modalTitle = document.getElementById('modalFileTitle');
        const previewIframe = document.getElementById('previewIframe');
        const downloadBtn = document.getElementById('downloadBtn');
        const loader = document.getElementById('loader');

        // Escuchar clics en botones de vista previa
        document.querySelectorAll('.btn-preview').forEach(button => {
            button.addEventListener('click', function() {
                const url = this.getAttribute('data-url');
                const title = this.getAttribute('data-title');

                modalTitle.textContent = title;
                downloadBtn.href = url.replace('preview', 'download'); // Ajuste opcional para link de descarga
                
                // Mostrar loader y limpiar iframe antes de cargar
                loader.classList.remove('d-none');
                previewIframe.src = '';
                
                // Cargar el nuevo documento
                previewIframe.src = url;
                
                // Abrir modal
                previewModal.show();
            });
        });

        // Ocultar loader cuando el iframe cargue
        previewIframe.onload = function() {
            loader.classList.add('d-none');
        };

        // Limpiar src al cerrar para ahorrar recursos
        document.getElementById('previewModal').addEventListener('hidden.bs.modal', function () {
            previewIframe.src = '';
            loader.classList.remove('d-none');
        });
    });
</script>
@endsection