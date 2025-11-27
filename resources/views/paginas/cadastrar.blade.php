<x-layout titulo="Cadastrar">
    <form class="container" action="cad/salvar" method="GET">
        @csrf 
        <div class="mb3">
        <label class="form-label">Nome do time</label>
        <input type="text" name="nome" class="form-control" id="nome"/>
        </div>
        <br><br>
        <div class="mb3">
        <label class="form-label">Cidade</label>
        <input type="text" name="cidade" class="form-control" id="cidade"/>        
        </div>
        <br><br>
            
        <div class="botoes-centro">
            <button type="submit" class="btn btn-secondary">Salvar</button>
            <a class="btn btn-secondary" href="consultar">Voltar</a>  
        </div>   
    </form>
</x-layout>

