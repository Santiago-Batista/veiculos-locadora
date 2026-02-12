<h1>Novo Carro</h1>


<form action="{{ route('carros.store') }}" method="POST">
    @csrf


    <input name="modelo" placeholder="Modelo"><br>
    <input name="placa" placeholder="Placa"><br>
    <input name="marca" placeholder="Marca"><br>
    <input name="ano" placeholder="Ano"><br>
    <input name="preco_diaria" placeholder="Preço diária"><br>


    <button>Salvar</button>
</form>


<a href="{{ route('carros.index') }}">Voltar</a>

<a href="{{ url('/') }}" class="btn btn-dark mt-3">
    🏠 Voltar para Home
</a>
