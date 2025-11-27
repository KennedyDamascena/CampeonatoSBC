<x-layout titulo="Consultar Partida">
    @csrf
    <div class="pagina-centro">
        <div class="mb-3">
            <table class="table tabela-partidas">
                <thead>
                    <tr>
                        <th scope="col">Código</th>
                        <th scope="col">Primeiro time</th>
                        <th scope="col">Segundo Time</th>
                        <th scope="col">Pontuação A</th>  
                        <th scope="col">Pontuação B</th>  
                        <th scope="col">Data do Jogo</th>
                        <th scope="col">Modificar</th>                               
                    </tr>
                </thead>
                <tbody>
                    @foreach($ids as $id)
                    <tr>
                        <td scope="row">{{$id->id}}</td>
                        <td scope="row">{{$id->primeiroTime}}</td>
                        <td scope="row">{{$id->segundoTime}}</td>
                        <td scope="row">{{$id->pontuacaoA}}</td>
                        <td scope="row">{{$id->pontuacaoB}}</td>                       
                        <td scope="row">{{ \Carbon\Carbon::parse($id->dataJogo)->format('d-m-Y') }}</td>
                        <td>
                            <a class="btn btn-secondary" href="/editarPartida/{{$id->id}}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-fill" viewBox="0 0 16 16">
                                <path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.5.5 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11z"/>
                                </svg>
                            </a>
                        </td>
                    <tr>
                    @endforeach
                </tbody>
            </table>
        <a class="btn btn-secondary" href="../">Voltar</a>
        </div>
    </div>  
</x-layout>