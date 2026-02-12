<h1>Editar Aluguel</h1>

<form action="{{ route('alugueis.update', $aluguel->id) }}" method="POST">
    @csrf
    @method('PUT')

    Usuário:
    <select name="usuario_id">
        @foreach($usuarios as $usuario)
            <option value="{{ $usuario->id }}"
                {{ $aluguel->usuario_id == $usuario->id ? 'selected' : '' }}>
                {{ $usuario->nome }}
            </option>
        @endforeach
    </select>
    <br><br>

    Carro:
    <select name="carro_id">
        @foreach($carros as $carro)
            <option value="{{ $carro->id }}"
                {{ $aluguel->carro_id == $carro->id ? 'selected' : '' }}>
                {{ $carro->modelo }}
            </option>
        @endforeach
    </select>
    <br><br>

    Data Início:
    <input type="date" name="data_inicio" value="{{ $aluguel->data_inicio }}">
    <br><br>

    Data Fim:
    <input type="date" name="data_fim" value="{{ $aluguel->data_fim }}">
    <br><br>

    <button type="submit">Atualizar</button>
</form>
<a href="{{ url('/') }}" class="btn btn-dark mt-3">
    🏠 Voltar para Home
</a>
