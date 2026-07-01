@extends('admin.dashboard')
@section('admin')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0">Editar Cliente</h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.clientes.update', $cliente) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="carnet" class="form-label">Carnet <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('carnet') is-invalid @enderror" id="carnet" name="carnet" value="{{ old('carnet', $cliente->persona->carnet) }}" required>
                            @error('carnet') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="correo" class="form-label">Correo</label>
                            <input type="email" class="form-control @error('correo') is-invalid @enderror" id="correo" name="correo" value="{{ old('correo', $cliente->persona->correo) }}">
                            @error('correo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="nombres" class="form-label">Nombres <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nombres') is-invalid @enderror" id="nombres" name="nombres" value="{{ old('nombres', $cliente->persona->nombres) }}" required>
                            @error('nombres') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="apellidos" class="form-label">Apellidos <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('apellidos') is-invalid @enderror" id="apellidos" name="apellidos" value="{{ old('apellidos', $cliente->persona->apellidos) }}" required>
                            @error('apellidos') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="celular" class="form-label">Celular</label>
                            <input type="text" class="form-control @error('celular') is-invalid @enderror" id="celular" name="celular" value="{{ old('celular', $cliente->persona->celular) }}">
                            @error('celular') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('fecha_nacimiento') is-invalid @enderror" id="fecha_nacimiento" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', $cliente->persona->fecha_nacimiento->format('Y-m-d')) }}" required>
                            @error('fecha_nacimiento') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Asignación de hijos -->
                        <div class="col-12 mb-3">
                            <label for="hijos" class="form-label">Hijos asociados</label>
                            <select class="form-select @error('hijos') is-invalid @enderror" id="hijos" name="hijos[]" multiple size="5">
                                @foreach($hijos as $hijo)
                                    @php
                                        $selected = $cliente->hijos->contains($hijo->id) ? 'selected' : '';
                                    @endphp
                                    <option value="{{ $hijo->id }}" {{ $selected }}>
                                        {{ $hijo->persona->apellidos }}, {{ $hijo->persona->nombres }} ({{ $hijo->persona->fecha_nacimiento->format('d/m/Y') }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Mantén presionada la tecla Ctrl para seleccionar múltiples hijos.</small>
                            @error('hijos') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="text-end">
                        <a href="{{ route('admin.clientes.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
