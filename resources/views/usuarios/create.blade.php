<h1>Cadastrar Usuário</h1>

<form action="{{ route('usuarios.store') }}" method="POST">
    @csrf

    Nome: <input type="text" name="nome"><br>
    Email: <input type="email" name="email"><br>
    Senha: <input type="password" name="senha"><br>
    Status: <input type="text" name="status"><br>

    <button type="submit">Salvar</button>
</form>
<a href="{{ url('/') }}" class="btn btn-dark mt-3">
    🏠 Voltar para Home
</a>
