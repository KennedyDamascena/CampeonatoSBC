<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\time;
use App\Models\partida;

class TimeController extends Controller
{
    public function paginaInicial() 
    { 
        $partidas = partida::all();
        return view('paginas.index', compact('partidas')); 
    } 

    public function cad(){
        return view('paginas.cadastrar');
    }//fim do método que direciona para a página cadastrar
 
    public function inserir(Request $request){
        $nome   = $request->input('nome');//Coletando o nome
        $cidade = $request->input('cidade');//Coletando a cidade
       
        //Chamar a Model = Ela vai inserir os dados no banco = mandar o comando
        $model = new time();
        $model->nome = $nome;
        $model->cidade  = $cidade;
       

        //Efetivar a inserção no banco
        $model->save();
        //Depois de cadastrar permanece na página vazia ouuuuuu vai para outra página
        return redirect('/cadastrar');
    }//fim do método inserir
 
    public function consultar(){
        $ids = time::all();
        return view('paginas.consultar', compact('ids'));
    }//fim do consultar
 
    public function editar($id){
        $dado = time::findOrFail($id);
        return view('paginas.editar', compact('dado'));
    }//fim do editar
 
    public function atualizar(Request $request, $id){
        time ::where('id', $id)->update($request->all());
        return redirect('/consultar');
    }//fim do atualizar
 
    public function excluir(Request $request, $id){
        time::where('id', $id)->delete($request->all());
        return redirect('/consultar');
    }//fim do excluir

}
