@extends('admin.dashboard')
@section('admin')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0">Detalle del Cliente</h4>
            <div class="page-title-right">
                <a href="{{ route('admin.clientes.edit', $cliente) }}" class="btn btn-warning btn-sm">
                    <i class="ri-pencil-line"></i> Editar
                </a>
                <a href="{{ route('admin.clientes.index') }}" class="btn btn-secondary btn-sm">
                    <i class="ri-arrow-go-back-line"></i> Volver
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-3">Carnet:</dt>
                    <dd class="col-sm-9">{{ $cliente->persona->carnet }}</dd>

                    <dt class="col-sm-3">Nombres:</dt>
                    <dd class="col-sm-9">{{ $cliente->persona->nombres }}</dd>

                    <dt class="col-sm-3">Apellidos:</dt>
                    <dd class="col-sm-9">{{ $cliente->persona->apellidos }}</dd>

                    <dt class="col-sm-3">Celular:</dt>
                    <dd class="col-sm-9">{{ $cliente->persona->celular ?? '—' }}</dd>

                    <dt class="col-sm-3">Correo:</dt>
                    <dd class="col-sm-9">{{ $cliente->persona->correo ?? '—' }}</dd>

                    <dt class="col-sm-3">Fecha Nacimiento:</dt>
                    <dd class="col-sm-9">{{ $cliente->persona->fecha_nacimiento->format('d/m/Y') }}</dd>

                    <dt class="col-sm-3">Hijos asociados:</dt>
                    <dd class="col-sm-9">
                        @if($cliente->hijos->count())
                            <ul>
                                @foreach($cliente->hijos as $hijo)
                                    <li>{{ $hijo->persona->apellidos }}, {{ $hijo->persona->nombres }} ({{ $hijo->persona->fecha_nacimiento->format('d/m/Y') }})</li>
                                @endforeach
                            </ul>
                        @else
                            Ninguno
                        @endif
                    </dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
