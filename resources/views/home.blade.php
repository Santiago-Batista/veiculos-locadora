<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Locadora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <h1 class="text-center mb-4">🚗 Sistema Locadora</h1>

    <div class="row text-center">

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5>Carros</h5>
                    <p>Total: {{ $carros->count() }}</p>
                    <a href="{{ route('carros.index') }}" class="btn btn-primary">Ver Carros</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5>Usuários</h5>
                    <p>Total: {{ $usuarios->count() }}</p>
                    <a href="{{ route('usuarios.index') }}" class="btn btn-success">Ver Usuários</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5>Aluguéis</h5>
                    <p>Total: {{ $alugueis->count() }}</p>
                    <a href="{{ route('alugueis.index') }}" class="btn btn-warning">Ver Aluguéis</a>
                </div>
            </div>
        </div>

    </div>

</div>

</body>
</html>
