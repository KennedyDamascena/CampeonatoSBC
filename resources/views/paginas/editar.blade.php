<x-layout titulo="Editar Time">
    <div class="pagina-centro">
        <form class="form-control" action="../atualizar/{{$dado->id}}" method="GET">
            

            <label>Time: </label>
            <input type="text" id="nome" name="nome" value="{{$dado->nome}}" required/><br><br>

            <label>Cidade: </label>
            <input type="text" id="cidade" name="cidade" value="{{$dado->cidade}}" required/><br><br>

            

            <button class="btn btn-secondary" type="submit">Atualizar</button>
            <a class="btn btn-secondary" href="../consultar">Voltar</a>

            <!-- Button trigger modal -->
            <button type="submit" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#exampleModal">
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
                        <button type="submit" class="btn btn-secondary" data-bs-dismiss="modal">Não</button>
                        <a type="submit" class="btn btn-secondary" href="/excluir/{{$dado->id}}">Sim</a>
                    </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-layout>