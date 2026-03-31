<?php
// 2 cursos
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Curso extends Controller
{
    function show(){
        $cursos = [
            (Object)['nome_curso'=>'PW3', 'horario'=>'17:40'],
            (Object)['nome_curso'=>'BD', 'hirario'=>'18:50'],
        ];
        
            return view('curso', compact('cursos'));
    }
}
