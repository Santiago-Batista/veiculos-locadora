<h1>Novo Aluguel</h1>

<form action="{{ route('alugueis.store') }}" method="POST">
    @csrf

    Usuário:
    <select name="usuario_id">
        @foreach($usuarios as $usuario)
            <option value="{{ $usuario->id }}">
                {{ $usuario->nome }}
            </option>
        @endforeach
    </select>
    <br><br>

    Carro:
    <select name="carro_id">
        @foreach($carros as $carro)
            <option value="{{ $carro->id }}">
                {{ $carro->modelo }}
            </option>
        @endforeach
    </select>
    <br><br>

    Data Início:
    <input type="date" name="data_inicio">
    <br><br>

    Data Fim:
    <input type="date" name="data_fim">
    <br><br>

    <button type="submit">Salvar</button>
</form>
<a href="{{ url('/') }}" class="btn btn-dark mt-3">
    🏠 Voltar para Home
</a>
