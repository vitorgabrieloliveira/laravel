<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Aluno extends Controller
{
    function show(){
        $alunos = [
            (Object) ['nome'=> 'Diogo', 'telefone'=>'123', 'email'=>'diogo@hotmail.com'],
            (Object) ['nome'=> 'Seleide', 'telefone'=>'321', 'email'=>'seleide@hotmail.com'],
            (Object) ['nome'=> 'Filoxina', 'telefone'=>'999', 'email'=>'filo@hotmail.com'],
            // ctrl + k = excluir a linha inteira 
        ];

        return view('aluno', compact('alunos'));

    }
}
