<x-layout titulo="CadastrarPartida">
    <form class="container" action="cadastrar/salvar" method="GET">
        @csrf 
        <div class="mb3">
        
        <div class="mb3">
            <select name="primeiroTime" class="form-select">
                <option selected>Selecione o Primeiro Time</option>

                @foreach($times as $time)
                    <option value="{{ $time->nome }}">{{ $time->nome }}</option>
                @endforeach

            </select>
        </div>

        <br><br>

        <div class="mb3">
            <select class="form-select" name="segundoTime">
                <option selected>Selecione o Segundo Time</option>

                @foreach($times as $time)
                    <option value="{{ $time->nome }}">{{ $time->nome }}</option>
                @endforeach

            </select>
        </div>

        <br><br>     
        <div class="mb3">
        <label class="form-label">Pontuação A</label>
        <input type="text" name="pontuacaoA" class="form-control" id="pontuacaoA"/>
        </div>
        <br><br>
        <div class="mb3">
        <label class="form-label">Pontuação B</label>
        <input type="text" name="pontuacaoB" class="form-control" id="pontuacaoB"/>        
        </div>
        <br><br>
        <div class="mb3">
        <label class="form-label">Data do Jogo</label>
        <input type="date" name="dataJogo" class="form-control" id="dataJogo"/>        
        </div>
        <br><br>
         
        <div class="botoes-centro">
            <button type="submit" class="btn btn-secondary">Salvar</button>
            <a class="btn btn-secondary" href="consultarPartida">Voltar</a> 
        </div>    
    </form>
</x-layout>

