<?php
// 2 professores
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Professor extends Controller
{
    function show(){
        $professores = [
            (Object)['nome'=> 'Vitor', 'telefone'=> '159'],
            (Object)['nome'=> 'Gabriel', 'telefone'=> '852'],
        ];

        return view('professor', compact('professores'));
        }
}
