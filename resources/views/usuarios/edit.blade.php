<h1>Editar Usuário</h1>

<form action="{{ route('usuarios.update', $usuario->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nome:</label>
    <input type="text" name="nome" value="{{ $usuario->nome }}"><br><br>

    <label>Email:</label>
    <input type="email" name="email" value="{{ $usuario->email }}"><br><br>

    <label>Senha:</label>
    <input type="password" name="senha" placeholder="Digite nova senha (opcional)"><br><br>

    <label>Status:</label>
    <input type="text" name="status" value="{{ $usuario->status }}"><br><br>

    <button type="submit">Atualizar</button>
</form>

<br>

<a href="{{ route('usuarios.index') }}">Voltar</a>
<a href="{{ url('/') }}" class="btn btn-dark mt-3">
    🏠 Voltar para Home
</a>
