@extends('layouts.app')

@section('content')
<div class="content-wrapper">
    <section class="content-header" style="text-align: right;">
        <div class="container-fluid">
        </div>
    </section>

    @include('layouts.partial.msg')

    <section class="content">
        <div class="container-fluid">
            <!-- Encabezado -->
            <div class="row">
                <div class="col-12">
                    <div class="card mt-2">
                        <div class="card-header">
                            <h3 class="card-title">Proveedores</h3>
                            <a href="{{ route('proveedores.create') }}" class="btn btn-primary float-right" title="Nuevo">
                                <i class="fas fa-plus nav-icon"></i>
                            </a>
                        </div>

                        <!-- Tabla -->
                        <div class="card-body table-responsive">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Teléfono</th>
                                        <th>Dirección</th>
                                        <th>Email</th>
                                        <th>Estado</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($proveedors as $proveedor)
                                    <tr>
                                        <td>{{ $proveedor->id }}</td>
                                        <td>{{ $proveedor->nombre }}</td>
                                        <td>{{ $proveedor->telefono ?? '—' }}</td>
                                        <td>{{ $proveedor->direccion ?? '—' }}</td>
                                        <td>{{ $proveedor->email ?? '—' }}</td>
                                        <td>
											<input data-type="proveedor" data-id="{{$proveedor->id}}" class="toggle-class" type="checkbox" data-onstyle="success" data-offstyle="danger" 
											data-toggle="toggle" data-on="Activo" data-off="Inactivo" {{ $proveedor->estado ? 'checked' : '' }}>
										</td>
                                        <td>
                                            <a href="{{ route('proveedores.edit', $proveedor->id) }}" class="btn btn-info btn-sm" title="Editar">
                                                <i class="fas fa-pencil-alt"></i>
                                            </a>
                                            <form class="d-inline delete-form" action="{{ route('proveedores.destroy', $proveedor) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" title="Eliminar">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div> <!-- /.card-body -->
                    </div> <!-- /.card -->
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
