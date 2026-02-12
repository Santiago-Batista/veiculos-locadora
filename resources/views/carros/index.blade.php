<!DOCTYPE html>
<html>
<head>
    <title>Carros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <h2 class="mb-4">🚗 Lista de Carros</h2>

    <a href="{{ route('carros.create') }}" class="btn btn-primary mb-3">+ Novo Carro</a>
    <a href="{{ url('/') }}" class="btn btn-dark mb-3">🏠 Home</a>

    <table class="table table-bordered table-striped shadow">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Modelo</th>
                <th>Marca</th>
                <th>Ano</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($carros as $carro)
            <tr>
                <td>{{ $carro->id }}</td>
                <td>{{ $carro->modelo }}</td>
                <td>{{ $carro->marca }}</td>
                <td>{{ $carro->ano }}</td>
                <td>
                    <a href="{{ route('carros.edit', $carro->id) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('carros.destroy', $carro->id) }}" method="POST" style="display:inline;">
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
