<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\proveedor;
use App\Http\Requests\ProveedorRequest;

class ProveedorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $proveedors = Proveedor::all();
        return view('proveedors.index', compact('proveedors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        // return view('proveedores.create');
    }

    public function store(ProveedorRequest $request)
    {
        //
        // $proveedor = Proveedor::create($request->all());
		// return redirect()->route('proveedores.index')->with('successMsg','El registro se guardó exitosamente');
    }

    
    public function show(Proveedor $proveedore){
        // return view('proveedores.show',compact('proveedore'));
    }

    public function edit(Proveedor $proveedore)
    {
        //        
        // return view('proveedores.edit',compact('proveedore'));
    }

    
    public function update(ProveedorRequest $request, Proveedor $proveedore){
        // $proveedore->update($request->all());
        // return redirect()->route('proveedores.index')->with('successMsg','El registro se actualizó exitosamente');
    }

    // public function destroy(Proveedor $proveedor)
    // {
    //     try {
    //         $proveedor->delete();
    //         return redirect()->route('proveedores.index')->with('successMsg', 'El registro se eliminó exitosamente');
    //     } catch (QueryException $e) {
    //         // Capturar y manejar violaciones de restricción de clave foránea
    //         Log::error('Error al eliminar el proveedor: ' . $e->getMessage());
    //         return redirect()->route('proveedores.index')->withErrors('El registro que desea eliminar tiene información relacionada. Comuníquese con el Administrador');
    //     } catch (Exception $e) {
    //         // Capturar y manejar cualquier otra excepción
    //         Log::error('Error inesperado al eliminar el proveedor: ' . $e->getMessage());
    //         return redirect()->route('proveedores.index')->withErrors('Ocurrió un error inesperado al eliminar el registro. Comuníquese con el Administrador');
    //     }
    // }

    public function destroy($id)
    {
        // $proveedor = Proveedor::findOrFail($id);
        // $proveedor->delete();

        // return redirect()->route('proveedores.index')->with('successMsg', 'El método se eliminó correctamente');
    }

    public function cambioestadoproveedor(Request $request){
        $proveedor = Proveedor::find($request->id);
        $proveedor->estado=$request->estado;
        $proveedor->save();
    }
}
