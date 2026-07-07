<?php

namespace App\Http\Controllers\Admin\Configuracion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PeriodoInformeController extends Controller
{
    public function index()
    {
        $periodos = [
            [
                'periodo' => 'ENERO 01 AL 15 DE 2026',
                'inicio' => '2026-01-16',
                'fin' => '2026-01-18',
                'estatus' => 'Inactivo'
            ],
            [
                'periodo' => 'ENERO 16 AL 31 DE 2026',
                'inicio' => '2026-02-01',
                'fin' => '2026-02-03',
                'estatus' => 'Inactivo'
            ],
            [
                'periodo' => 'FEBRERO 01 AL 15 DE 2026',
                'inicio' => '2026-02-16',
                'fin' => '2026-02-18',
                'estatus' => 'Activo'
            ]
        ];

        return view('admin.configuracion.periodoInforme.index', compact('periodos'));
    }


    public function actualizar(Request $request) //debe recibir otro parametro, ID recurso a actualizar
    {

        $errores = [];

        if(!$request->periodo)
            $errores[] = "Descripción del periodo";

        if(!$request->inicio_reportes)
            $errores[] = "Inicio reportes";

        if(!$request->fin_reportes)
            $errores[] = "Fin reportes";

        if(count($errores) > 0){
            return back()
                ->withInput()
                ->with('error_campos', $errores);
        }

        return redirect()
            ->route('configuracion.periodo-informe')
            ->with('success', 'Periodo actualizado correctamente');
    }
}