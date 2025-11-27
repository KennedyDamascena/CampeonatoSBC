<x-layout titulo="BEM VINDO AO CAMPEONATO SBC">
     @csrf
     <div id="menuGeral">
       <div class="btn-group" role="group">
            <button type="button" class="btn btn-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
             Times
            </button>
                <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="cadastrar">Cadastrar Meu Time</a></li>
                <li><a class="dropdown-item" href="consultar">Consultar Times</a></li>
                </ul>
        </div>

        <div class="btn-group" role="group">
            <button type="button" class="btn btn-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
            Partidas
            </button>
                <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="cadastrarPartida">Cadastrar Partida</a></li>
                <li><a class="dropdown-item" href="consultarPartida">Consultar Partida</a></li>
                </ul>
        </div>
    </div> 
    
     <div class="pagina-centro">
        <video autoplay muted loop id="video-fundo">
        <source src="/videos/video.mp4" type="video/mp4">
        </video>
        
     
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
                    <td>{{ \Carbon\Carbon::parse($partida->dataJogo)->format('d-m-Y') }}</td>                   
                </tr>
                @endforeach
            </tbody>
        </table>
        
            
    </div>
</x-layout>