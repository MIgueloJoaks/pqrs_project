<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PqrsController extends Controller
{
    public function index()
    {
        return view('inicio', ['res' => null]);
    }

    public function create(Request $request)
    {
        $data = $request->validate([
            'documento_de_identidad' => ['required', 'integer'],
            'dependencia' => ['nullable', 'string', 'max:255'],
            'tipo' => ['required', 'in:peticion,queja,reclamo,sugerencia'],
            'descripcion' => ['required', 'string'],
        ]);

        $data['dependencia'] = $request->input('dependencia', 'Sin definir');
        $data['estado'] = 'pendiente';
        $data['fecha_de_radicado'] = now()->toDateString();
        $data['user_id'] = Auth::id();

        DB::table('pqrs_table')->insert($data);

        return redirect('/inicio')->with('success', 'PQRS enviado correctamente.');
    }

    public function index_admin(){
        $pqrs = DB::table('pqrs_table')
            ->leftJoin('users', 'pqrs_table.user_id', '=', 'users.id')
            ->select('pqrs_table.*', 'users.name as user_name', 'users.email as user_email')
            ->get();

        return view('admin', compact('pqrs'));
    }

    public function buscar_documento(Request $request)  
    {
        $documento = trim((string) $request->input('documento', ''));

        if ($documento === '') {
            $pqrs = DB::table('pqrs_table')
                ->leftJoin('users', 'pqrs_table.user_id', '=', 'users.id')
                ->select('pqrs_table.*', 'users.name as user_name', 'users.email as user_email')
                ->get();
        } else {
            $pqrs = DB::table('pqrs_table')
                ->leftJoin('users', 'pqrs_table.user_id', '=', 'users.id')
                ->select('pqrs_table.*', 'users.name as user_name', 'users.email as user_email')
                ->where('documento_de_identidad', $documento)
                ->get();
        }

        return view('admin', compact('pqrs', 'documento'));
    }

    /*
        // Ordenar por fecha, más recientes primero
        $pqrs = Pqrs::orderBy('created_at', 'desc')->get();

        // Con paginación (recomendado si hay muchos registros)
        $pqrs = Pqrs::orderBy('created_at', 'desc')->paginate(10);

        // Filtrar por estado, por ejemplo
        $pqrs = Pqrs::where('estado', 'pendiente')->get();

        // Mostrar solo uno por id
        public function show($id)
        {
            $pqrs = Pqrs::findOrFail($id);
            return view('pqrs.show', compact('pqrs'));
        }
    */

    public function update_state(Request $request, $id)
    {
        $request->validate([
            'estado' => ['required', 'in:pendiente,en_proceso,resuelto,cerrado'],
        ]);

        DB::table('pqrs_table')->where('id', $id)->update(['estado' => $request->estado]);

        return redirect('/admin')->with('success', 'Estado actualizado correctamente.');
    }
    public function destroy($id)
    {
        DB::table('pqrs_table')->where('id', $id)->delete();
        return redirect('/admin')->with('success', 'PQRS eliminado correctamente.');
    }       
}
