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
                            <h3 class="card-title">Productos</h3>
                            <a href="{{ route('productos.create') }}" class="btn btn-primary float-right" title="Nuevo">
                                <i class="fas fa-plus nav-icon"></i>
                            </a>
                        </div>
                        <!-- Tabla -->
                        <div class="card-body table-responsive">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Proveedor</th>
                                        <th>Categoría</th>
                                        <th>Nombre</th>
                                        <th>Descripción</th>
                                        <th>Precio Compra</th>
                                        <th>Precio Venta</th>
                                        <th>Stock</th>
                                        <th>Stock Mínimo</th>
                                        <th>Imagen</th>
                                        <th>Estado</th>
                                        <th>Registrado Por</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($productos as $producto)
                                    <tr>
                                        <td>{{ $producto->id }}</td>
                                        <td>{{ $producto->proveedor->nombre ?? 'Sin proveedor' }}</td>
                                        <td>{{ $producto->categoria->nombre ?? 'Sin categoría' }}</td>
                                        <td>{{ $producto->nombre }}</td>
                                        <td>{{ $producto->descripcion }}</td>
                                        <td>${{ number_format($producto->precioCompra, 2) }}</td>
                                        <td>${{ number_format($producto->precioVenta, 2) }}</td>
                                        <td>{{ $producto->stock }}</td>
                                        <td>{{ $producto->stockMinimo }}</td>
                                        <td>
                                            @if($producto->imagen)
                                                <img src="{{ asset('storage/'.$producto->imagen) }}" alt="Imagen del producto" width="50" height="50">
                                            @else
                                                <span class="text-muted">Sin imagen</span>
                                            @endif
                                        </td>
                                        

                                        <td>
											<input data-type="producto" data-id="{{$producto->id}}" class="toggle-class" type="checkbox" data-onstyle="success" data-offstyle="danger" 
											data-toggle="toggle" data-on="Activo" data-off="Inactivo" {{ $producto->estado ? 'checked' : '' }}>
										</td>

                                        <td>{{ $producto->registradoPor }}</td>
                                        <td>
                                            <a href="{{ route('productos.edit', $producto->id) }}" class="btn btn-info btn-sm" title="Editar">
                                                <i class="fas fa-pencil-alt"></i>
                                            </a>
                                            <form class="d-inline delete-form" action="{{ route('productos.destroy', $producto) }}" method="POST">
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
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
