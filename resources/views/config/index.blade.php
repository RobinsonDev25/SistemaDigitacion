@extends('layouts.app')

@section('title', 'Configuración')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Panel de Configuración</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- Gestión de Áreas -->
        <div class="col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-tags me-2"></i>Gestión de Áreas</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('config.categories.store') }}" method="POST" class="mb-4">
                        @csrf
                        <div class="input-group">
                            <input type="text" name="name" class="form-control"
                                placeholder="Nueva Área (Ej: Contabilidad, Legal)" required>
                            <button class="btn btn-primary" type="submit">Agregar</button>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered table-sm align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Nombre</th>
                                    <th class="text-center" style="width: 100px;">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categories as $category)
                                    <tr>
                                        <td>{{ $category->name }}</td>
                                        <td class="text-center">
                                            <form action="{{ route('config.categories.delete', $category) }}" method="POST"
                                                class="d-inline" onsubmit="return confirm('¿Eliminar área?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center text-muted">No hay áreas registradas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gestión de Copias de Seguridad -->
        <div class="col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success"><i class="fas fa-database me-2"></i>Copia de Seguridad
                    </h6>
                </div>
                <div class="card-body">
                    <p class="text-muted">Descarga un respaldo completo de la base de datos MySQL en formato .sql.</p>
                    <div class="d-grid mt-4">
                        <a href="{{ route('config.backup') }}" class="btn btn-success py-3 shadow-sm">
                            <i class="fas fa-download me-2"></i> Generar y Descargar Respaldo
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs para Usuarios, Roles y Logs -->
    <div class="row mt-2">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <ul class="nav nav-tabs card-header-tabs" id="configTabs" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active font-weight-bold text-primary" id="users-tab"
                                data-bs-toggle="tab" data-bs-target="#users" type="button" role="tab">
                                <i class="fas fa-users me-1"></i> Usuarios
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link font-weight-bold text-info" id="roles-tab" data-bs-toggle="tab"
                                data-bs-target="#roles" type="button" role="tab">
                                <i class="fas fa-user-shield me-1"></i> Roles y Accesos
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link font-weight-bold text-dark" id="logs-tab" data-bs-toggle="tab"
                                data-bs-target="#logs" type="button" role="tab">
                                <i class="fas fa-list-alt me-1"></i> Registro de Actividades
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="configTabsContent">
                        <!-- Tab Usuarios -->
                        <div class="tab-pane fade show active" id="users" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="font-weight-bold m-0">Usuarios del Sistema</h6>
                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#addUserModal">
                                    <i class="fas fa-user-plus me-1"></i> Nuevo Usuario
                                </button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nombre</th>
                                            <th>Email</th>
                                            <th>Rol Asignado</th>
                                            <th class="text-center">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($users as $user)
                                            <tr>
                                                <td>{{ $user->name }}</td>
                                                <td>{{ $user->email }}</td>
                                                <td>
                                                    <span class="badge bg-info">
                                                        {{ $user->role->name ?? 'Sin Rol' }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    @if($user->id !== Auth::id())
                                                        <form action="{{ route('config.users.delete', $user) }}" method="POST"
                                                            class="d-inline" onsubmit="return confirm('¿Eliminar usuario?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span class="badge bg-secondary">Tú</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Tab Roles -->
                        <div class="tab-pane fade" id="roles" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="font-weight-bold m-0">Matriz de Roles y Permisos</h6>
                                <button class="btn btn-info btn-sm text-white" data-bs-toggle="modal"
                                    data-bs-target="#addRoleModal">
                                    <i class="fas fa-plus-circle me-1"></i> Crear Nuevo Rol
                                </button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Rol</th>
                                            <th>Permisos Habilitados</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($roles as $role)
                                            <tr>
                                                <td class="font-weight-bold" style="width: 200px;">{{ $role->name }}</td>
                                                <td>
                                                    @foreach($role->permissions as $perm)
                                                        <span class="badge bg-light text-primary border me-1 mb-1">
                                                            {{ $perm->name }}
                                                        </span>
                                                    @endforeach
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Tab Logs -->
                        <div class="tab-pane fade" id="logs" role="tabpanel">
                            <h6 class="font-weight-bold mb-3">Historial de Actividad Reciente</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm align-middle small">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Fecha/Hora</th>
                                            <th>Usuario</th>
                                            <th>Acción</th>
                                            <th>Descripción</th>
                                            <th>IP</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($logs as $log)
                                            <tr>
                                                <td>{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                                                <td>{{ $log->user->name ?? 'Sistema' }}</td>
                                                <td><span class="badge bg-secondary">{{ $log->action }}</span></td>
                                                <td>{{ $log->description }}</td>
                                                <td>{{ $log->ip_address }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center">No hay registros de actividad.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Nuevo Usuario -->
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('config.users.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Registrar Nuevo Usuario</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nombre Completo</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Correo Electrónico</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contraseña</label>
                            <input type="password" name="password" class="form-control" required minlength="8">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Rol del Usuario</label>
                            <select name="role_id" class="form-select" required>
                                <option value="">Seleccione un rol...</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar Usuario</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Nuevo Rol -->
    <div class="modal fade" id="addRoleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="{{ route('config.roles.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Crear Nuevo Rol de Usuario</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label font-weight-bold">Nombre del Rol</label>
                            <input type="text" name="name" class="form-control" placeholder="Ej: Auditor, Secretaria"
                                required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label font-weight-bold">Asignar Permisos</label>
                            <div class="row">
                                @foreach($permissions as $perm)
                                    <div class="col-md-6 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="permissions[]"
                                                value="{{ $perm->id }}" id="perm_{{ $perm->id }}">
                                            <label class="form-check-label" for="perm_{{ $perm->id }}">
                                                {{ $perm->name }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-info text-white">Crear Rol</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection