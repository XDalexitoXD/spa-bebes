@extends('admin.dashboard')

@section('admin')
{{-- Page Title --}}
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Gestión de Clientes</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Clientes</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card" id="customersList">

            {{-- Card Header --}}
            <div class="card-header border-0 py-3">
                <div class="row g-3 align-items-center">
                    <div class="col-sm-7">
                        <h5 class="card-title mb-0">
                            <i class="ri-user-3-line me-2 text-primary"></i>
                            Listado de Clientes
                            <span class="badge bg-soft-primary text-primary ms-2">{{ $clientes->total() }}</span>
                        </h5>
                    </div>
                    <div class="col-sm-5">
                        <div class="text-sm-end">
                            <a href="{{ route('admin.clientes.create') }}" class="btn btn-success btn-label waves-effect waves-light">
                                <i class="ri-add-line label-icon align-middle fs-16"></i>
                                Nuevo Cliente
                            </a>
                            <button type="button" class="btn btn-soft-primary btn-label waves-effect waves-light ms-1" data-bs-toggle="modal" data-bs-target="#showModal">
                                <i class="ri-filter-line label-icon align-middle fs-16"></i>
                                Filtros
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card Body --}}
            <div class="card-body pt-0">

                {{-- Alertas --}}
                @if(session('success'))
                    <div class="alert alert-success alert-border-left alert-dismissible fade show py-2" role="alert">
                        <i class="ri-check-line align-middle me-2"></i>
                        <strong>¡Éxito!</strong> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Barra de Herramientas --}}
                <div class="row g-4 mb-4">
                    {{-- Búsqueda --}}
                    <div class="col-sm-auto">
                        <div class="search-box">
                            <input type="text" id="searchInput" class="form-control bg-light border-light"
                                   placeholder="Buscar por nombre, carnet, correo..." autocomplete="off">
                            <i class="ri-search-line search-icon"></i>
                        </div>
                    </div>

                    {{-- Acciones Masivas --}}
                    <div class="col-sm">
                        <div class="d-flex justify-content-sm-end gap-2">
                            <button type="button" class="btn btn-soft-danger d-none" id="bulkDeleteBtn" disabled>
                                <i class="ri-delete-bin-line me-1"></i> Eliminar Seleccionados
                            </button>
                            <div class="dropdown">
                                <button class="btn btn-soft-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="ri-download-line me-1"></i> Exportar
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="{{ route('admin.clientes.export', ['format' => 'excel']) }}"><i class="ri-file-excel-2-line text-success me-2"></i>Excel</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.clientes.export', ['format' => 'pdf']) }}"><i class="ri-file-pdf-2-line text-danger me-2"></i>PDF</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="ri-printer-line text-primary me-2"></i>Imprimir</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tabla --}}
                <div class="table-responsive table-card mb-0">
                    <table class="table table-centered table-nowrap align-middle" id="customerTable">
                        <thead class="table-light text-muted">
                            <tr>
                                <th style="width: 40px;" class="sort" data-sort="id">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="checkAll" value="">
                                    </div>
                                </th>
                                <th class="sort" data-sort="cliente">Cliente</th>
                                <th class="sort" data-sort="contacto">Contacto</th>
                                <th class="sort" data-sort="fecha_nacimiento">Fecha Nac.</th>
                                <th class="sort" data-sort="hijos">Hijos</th>
                                <th class="sort" data-sort="estado">Estado</th>
                                <th style="width: 120px;" class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="list form-check-all" id="tableBody">
                            @forelse($clientes as $cliente)
                            <tr data-id="{{ $cliente->id }}">
                                {{-- Checkbox Selección --}}
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input customer-checkbox" type="checkbox" name="ids[]" value="{{ $cliente->id }}">
                                    </div>
                                </td>

                                {{-- Cliente (Avatar + Datos) --}}
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="avatar-sm">
                                                <div class="avatar-title bg-soft-primary text-primary rounded-circle fs-14">
                                                    {{ strtoupper(substr($cliente->persona->nombres, 0, 1) . substr($cliente->persona->apellidos, 0, 1)) }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="ms-3">
                                            <h6 class="mb-0 fw-semibold">{{ $cliente->persona->apellidos }}, {{ $cliente->persona->nombres }}</h6>
                                            <span class="text-muted fs-13">
                                                <i class="ri-id-card-line me-1"></i> {{ $cliente->persona->carnet }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                {{-- Contacto --}}
                                <td>
                                    <div class="d-flex flex-column gap-1">
                                        @if($cliente->persona->celular)
                                            <span class="text-muted fs-13">
                                                <i class="ri-phone-line align-middle me-1 text-success"></i>
                                                <a href="tel:{{ $cliente->persona->celular }}" class="text-reset">{{ $cliente->persona->celular }}</a>
                                            </span>
                                        @endif
                                        @if($cliente->persona->correo)
                                            <span class="text-muted fs-13">
                                                <i class="ri-mail-line align-middle me-1 text-info"></i>
                                                <a href="mailto:{{ $cliente->persona->correo }}" class="text-reset text-decoration-underline">{{ $cliente->persona->correo }}</a>
                                            </span>
                                        @else
                                            <span class="text-muted fs-13 fst-italic">Sin correo</span>
                                        @endif
                                    </div>
                                </td>

                                {{-- Fecha Nacimiento --}}
                                <td>
                                    <span class="text-muted fs-13" data-date="{{ $cliente->persona->fecha_nacimiento->format('Y-m-d') }}">
                                        {{ $cliente->persona->fecha_nacimiento->format('d/m/Y') }}
                                    </span>
                                    <span class="badge bg-soft-info text-info ms-1">
                                        {{ $cliente->persona->fecha_nacimiento->age }} años
                                    </span>
                                </td>

                                {{-- Hijos Asociados --}}
                                <td>
                                    @php
                                        $hijosCount = $cliente->hijos()->count();
                                    @endphp
                                    @if($hijosCount > 0)
                                        <span class="badge bg-soft-warning text-warning">
                                            <i class="ri-team-line me-1"></i> {{ $hijosCount }}
                                        </span>
                                    @else
                                        <span class="text-muted fs-13">—</span>
                                    @endif
                                </td>

                                {{-- Estado --}}
                                <td>
                                    <span class="badge bg-soft-success text-success text-uppercase fs-11">
                                        <i class="ri-checkbox-circle-line me-1"></i> Activo
                                    </span>
                                </td>

                                {{-- Acciones --}}
                                <td>
                                    <ul class="list-inline hstack gap-2 mb-0 justify-content-center">
                                        <li class="list-inline-item" data-bs-toggle="tooltip" title="Ver detalles">
                                            <a href="{{ route('admin.clientes.show', $cliente) }}" class="btn btn-soft-info btn-sm btn-icon">
                                                <i class="ri-eye-line"></i>
                                            </a>
                                        </li>
                                        <li class="list-inline-item" data-bs-toggle="tooltip" title="Editar">
                                            <a href="{{ route('admin.clientes.edit', $cliente) }}" class="btn btn-soft-primary btn-sm btn-icon">
                                                <i class="ri-pencil-line"></i>
                                            </a>
                                        </li>
                                        <li class="list-inline-item" data-bs-toggle="tooltip" title="Eliminar">
                                            <button type="button" class="btn btn-soft-danger btn-sm btn-icon"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteModal"
                                                    data-url="{{ route('admin.clientes.destroy', $cliente) }}"
                                                    data-name="{{ $cliente->persona->nombres }} {{ $cliente->persona->apellidos }}">
                                                <i class="ri-delete-bin-line"></i>
                                            </button>
                                        </li>
                                    </ul>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="py-5">
                                        <lord-icon src="https://cdn.lordicon.com/msoeawqm.json"
                                                   trigger="loop"
                                                   colors="primary:#405189,secondary:#0ab39c"
                                                   style="width:75px;height:75px">
                                        </lord-icon>
                                        <div class="mt-3">
                                            <h5 class="text-muted mb-1">Sin clientes registrados</h5>
                                            <p class="text-muted mb-4">Comienza agregando un nuevo cliente a tu sistema.</p>
                                            <a href="{{ route('admin.clientes.create') }}" class="btn btn-primary btn-label">
                                                <i class="ri-add-line label-icon"></i> Agregar Cliente
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Paginación --}}
                @if($clientes->hasPages())
                <div class="row align-items-center py-3">
                    <div class="col-md-6">
                        <div class="text-muted">
                            Mostrando
                            <span class="fw-semibold">{{ $clientes->firstItem() }}</span>
                            a
                            <span class="fw-semibold">{{ $clientes->lastItem() }}</span>
                            de
                            <span class="fw-semibold">{{ $clientes->total() }}</span>
                            resultados
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-md-end">
                            <div class="pagination-wrap hstack gap-2">
                                {{ $clientes->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>
                @endif

            </div>
        </div>
    </div>
</div>

{{-- Modal de Eliminación --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-bottom-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center pb-4">
                <div class="mt-2">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json"
                               trigger="loop"
                               colors="primary:#f7b84b,secondary:#f06548"
                               style="width:100px;height:100px">
                    </lord-icon>
                    <div class="mt-4 pt-2 fs-15">
                        <h4>¿Estás seguro?</h4>
                        <p class="text-muted mx-w-xxl m-auto mb-0">
                            Estás a punto de eliminar al cliente <strong id="deleteClientName"></strong>.
                            Esta acción no se puede deshacer.
                        </p>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-center gap-2">
                <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">
                    <i class="ri-close-line me-1"></i> Cancelar
                </button>
                <form id="deleteForm" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="ri-delete-bin-line me-1"></i> Sí, Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Modal de Filtros --}}
<div class="modal fade" id="showModal" tabindex="-1" aria-labelledby="showModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="showModalLabel">
                    <i class="ri-filter-3-line me-2"></i>Filtrar Clientes
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.clientes.index') }}" method="GET">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Buscar por Carnet</label>
                            <input type="text" name="carnet" class="form-control" placeholder="Ej: 12345678" value="{{ request('carnet') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fecha Nacimiento Desde</label>
                            <input type="date" name="fecha_desde" class="form-control" value="{{ request('fecha_desde') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fecha Nacimiento Hasta</label>
                            <input type="date" name="fecha_hasta" class="form-control" value="{{ request('fecha_hasta') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Estado</label>
                            <select name="estado" class="form-select">
                                <option value="">Todos</option>
                                <option value="activo" {{ request('estado') == 'activo' ? 'selected' : '' }}>Activos</option>
                                <option value="inactivo" {{ request('estado') == 'inactivo' ? 'selected' : '' }}>Inactivos</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">
                        <i class="ri-close-line me-1"></i> Cerrar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="ri-search-line me-1"></i> Aplicar Filtros
                    </button>
                    @if(request()->anyFilled(['carnet', 'fecha_desde', 'fecha_hasta', 'estado']))
                        <a href="{{ route('admin.clientes.index') }}" class="btn btn-soft-danger">
                            <i class="ri-refresh-line me-1"></i> Limpiar
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

{{-- Scripts Adicionales --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar tooltips de Bootstrap
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.forEach(function(tooltipTriggerEl) {
        new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Checkbox "Seleccionar Todo"
    const checkAll = document.getElementById('checkAll');
    const checkboxes = document.querySelectorAll('.customer-checkbox');
    const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');

    if (checkAll) {
        checkAll.addEventListener('change', function() {
            checkboxes.forEach(cb => cb.checked = this.checked);
            toggleBulkButton();
        });
    }

    checkboxes.forEach(cb => {
        cb.addEventListener('change', toggleBulkButton);
    });

    function toggleBulkButton() {
        const checked = document.querySelectorAll('.customer-checkbox:checked');
        if (bulkDeleteBtn) {
            bulkDeleteBtn.classList.toggle('d-none', checked.length === 0);
            bulkDeleteBtn.disabled = checked.length === 0;
        }
    }

    // Modal de Eliminación Dinámico
    const deleteModal = document.getElementById('deleteModal');
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const url = button.getAttribute('data-url');
            const name = button.getAttribute('data-name');

            document.getElementById('deleteForm').action = url;
            document.getElementById('deleteClientName').textContent = name;
        });
    }

    // Búsqueda en tiempo real (List.js)
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        let timeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(timeout);
            const query = this.value.toLowerCase();
            timeout = setTimeout(() => {
                document.querySelectorAll('#tableBody tr').forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(query) ? '' : 'none';
                });
            }, 300);
        });
    }

    // Eliminación Masiva (requiere ruta adicional en controller)
    if (bulkDeleteBtn) {
        bulkDeleteBtn.addEventListener('click', function() {
            const selected = Array.from(document.querySelectorAll('.customer-checkbox:checked'))
                                .map(cb => cb.value);
            if (selected.length > 0 && confirm('¿Eliminar ' + selected.length + ' clientes seleccionados?')) {
                // Implementar lógica de eliminación masiva aquí
                console.log('IDs a eliminar:', selected);
            }
        });
    }
});
</script>
@endpush
