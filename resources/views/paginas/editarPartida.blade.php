<x-layout titulo="Editar Partida">
    <div class="pagina-centro">
        <form class="form-control" action="../atualizarPartida/{{$dado->id}}" method="GET">
            <label>id: </label>
            <input type="number" id="id" name="id" value="{{$dado->id}}" disabled required/><br><br>

            <label>Primeiro Time: </label>
            <input type="text" id="primeiroTime" name="primeiroTime" value="{{$dado->primeiroTime}}" required/><br><br>

            <label>Segundo Time: </label>
            <input type="text" id="segundoTime" name="segundoTime" value="{{$dado->segundoTime}}" required/><br><br>

            <label>Pontuação A: </label>
            <input type="text" id="pontuacaoA" name="pontuacaoA" value="{{$dado->pontuacaoA}}" required/><br><br>

            <label>Pontuação B: </label>
            <input type="text" id="pontuacaoB" name="pontuacaoB" value="{{$dado->pontuacaoB}}" required/><br><br>

            <label>Data do Jogo</Data>: </label>
            <input type="date" id="datajogo" name="dataJogo" value="{{$dado->dataJogo}}" required/><br><br>

            <button class="btn btn-primary" type="submit">Atualizar</button>
            <a class="btn btn-primary" href="../consultarPartida">Voltar</a>

            <!-- Button trigger modal -->
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
            Excluir
            </button>

            <!-- Modal -->
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Excluir</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                    <div class="modal-body">
                        Tem certeza que deseja excluir: {{$dado->id}}?
                    </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Não</button>
                            <a type="button" class="btn btn-secondary" href="/excluirPartida/{{$dado->id}}">Sim</a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>    
</x-layout>