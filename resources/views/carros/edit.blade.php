<h1>Editar Carro</h1>


<form action="{{ route('carros.update', $carro) }}" method="POST">
    @csrf
    @method('PUT')


    <input name="modelo" value="{{ $carro->modelo }}"><br>
    <input name="placa" value="{{ $carro->placa }}"><br>
    <input name="marca" value="{{ $carro->marca }}"><br>
    <input name="ano" value="{{ $carro->ano }}"><br>
    <input name="preco_diaria" value="{{ $carro->preco_diaria }}"><br>


    <button>Atualizar</button>
</form>


<a href="{{ route('carros.index') }}">Voltar</a>

<a href="{{ url('/') }}" class="btn btn-dark mt-3">
    🏠 Voltar para Home
</a>
