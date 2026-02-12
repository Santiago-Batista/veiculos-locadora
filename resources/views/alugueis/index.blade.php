<!DOCTYPE html>
<html>
<head>
    <title>Aluguéis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <h2 class="mb-4">📋 Lista de Aluguéis</h2>

    <a href="{{ route('alugueis.create') }}" class="btn btn-warning mb-3">+ Novo Aluguel</a>
    <a href="{{ url('/') }}" class="btn btn-dark mb-3">🏠 Home</a>

    <table class="table table-bordered table-striped shadow">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Usuário</th>
                <th>Carro</th>
                <th>Data Início</th>
                <th>Data Fim</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($alugueis as $aluguel)
            <tr>
                <td>{{ $aluguel->id }}</td>
                <td>{{ $aluguel->usuario->nome }}</td>
                <td>{{ $aluguel->carro->modelo }}</td>
                <td>{{ $aluguel->data_inicio }}</td>
                <td>{{ $aluguel->data_fim }}</td>
                <td>
                    <a href="{{ route('alugueis.edit', $aluguel->id) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('alugueis.destroy', $aluguel->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Excluir</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
</body>
</html>
