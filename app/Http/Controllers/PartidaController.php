<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\partida;
use App\Models\Time;  

class PartidaController extends Controller
{
    public function cadastrarPartida(){
        $times = Time::all();
       return view('paginas.cadastrarPartida', compact('times'));
        
    }//fim do método que direciona para a página cadastrar
 
    public function inserirPartida(Request $request){
        $primeiroTime   = $request->input('primeiroTime');
        $segundoTime = $request->input('segundoTime');        
        $pontuacaoA = $request->input('pontuacaoA');
        $pontuacaoB = $request->input('pontuacaoB');
        $dataJogo = $request->input('dataJogo');
        //Chamar a Model = Ela vai inserir os dados no banco = mandar o comando
        $model = new partida();
        $model->primeiroTime = $primeiroTime;
        $model->segundoTime  = $segundoTime;
        $model->pontuacaoA = $pontuacaoA;
        $model->pontuacaoB  = $pontuacaoB;
        $model->dataJogo = $dataJogo;
       
        //Efetivar a inserção no banco
        $model->save();
        //Depois de cadastrar permanece na página vazia ouuuuuu vai para outra página
        return redirect('/cadastrarPartida');
    }//fim do método inserir
    public function consultarPartida(){
        $ids = partida::all();
        return view('paginas.consultarPartida', compact('ids'));
    }//fim do consultar
 
    public function editarPartida($id){
        $dado = partida::findOrFail($id);
        return view('paginas.editarPartida', compact('dado'));
    }//fim do editar
 
    public function atualizarPartida(Request $request, $id){
        partida ::where('id', $id)->update($request->all());
        return redirect('/consultarPartida');
    }//fim do atualizar
 
    public function excluirPartida(Request $request, $id){
        partida::where('id', $id)->delete($request->all());
        return redirect('/consultarPartida');
    }//fim do excluir
}
