<x-layout titulo="BEM VINDO AO CAMPEONATO SBC">
     @csrf
    
     <div class="pagina-centro">
     
        <table class="table tabela-partidas">
            <thead>
                <tr>
                    <th>Primeiro time</th>
                    <th>Segundo Time</th>                     
                    <th>Data do Jogo</th>
                                                 
                </tr>
            </thead>
            
            <tbody>
                @foreach($partidas as $partida) 
                <tr>
                    <td> {{$partida->primeiroTime}}</td>
                    <td> {{$partida->segundoTime}}</td>                    
                    <td> {{$partida->dataJogo}}</td>                    
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="botoes-centro">
            <a class="btn btn-secondary" href="cadastrar">Cadastrar Meu Time</a>
            <a class="btn btn-secondary" href="consultar">Consultar Times</a>
            <a class="btn btn-secondary" href="cadastrarPartida">Cadastrar Partida</a>
            <a class="btn btn-secondary" href="consultarPartida">Consultar Partida</a>
        </div>
    </div>
</x-layout>