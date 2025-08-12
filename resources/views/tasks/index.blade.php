<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <title>Lista de Tarefas</title>

    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #fff0f5; /* rosa bem claro */
            min-height: 100vh;
        }

        h1 {
            color: #d6336c; /* rosa escuro */
            margin-bottom: 30px;
            font-weight: 700;
            text-align: center;
        }

        .completed {
            text-decoration: line-through;
            color: #fd7e14; /* laranja suave */
        }

        .task-list {
            max-width: 600px;
            margin: auto;
        }

        .task-item {
            background: #fff8f0; /* tom suave */
            border: none;
            border-radius: 12px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(214, 51, 108, 0.1);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .task-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(214, 51, 108, 0.2);
        }


        .btn-toggle {
            background: transparent;
            border: none;
            padding: 0;
            color: inherit;
            font-size: 1rem;
            text-align: left;
            flex-grow: 1;
        }

        .btn-toggle:hover {
            color: #fd7e14;
            cursor: pointer;
        }

        .btn-delete {
            color: #d6336c;
            border: none;
            background: transparent;
            font-weight: bold;
            font-size: 1.3rem;
            cursor: pointer;
            line-height: 1;
        }

        .btn-delete:hover {
            color: #a3264e;
            transform: scale(1.2);
        }

        .card {
            background: #ffe5ec; /* rosa claro */
            border: none;
            border-radius: 15px;
            padding: 25px 30px;
            box-shadow: 0 4px 10px rgba(214, 51, 108, 0.2);
        }

        .form-control:focus {
            border-color: #fd7e14;
            box-shadow: 0 0 8px #fd7e14aa;
        }

        .btn-add {
            background: #fd7e14;
            border: none;
        }

        .btn-add:hover {
            background: #d65a00;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <h1>Lista de Tarefas</h1>
        
        <div class="card task-list">
        <!-- Formulário para adicionar nova tarefa -->
        <form action="{{ route('tasks.store') }}" method="POST" class="d-flex gap-2 mb-4">
            @csrf
            <input type="text" name="title" class="form-control" placeholder="Nova tarefa" required maxlength="255" autofocus/>
            <button type="submit" class="btn btn-add text-white px-4">Adicionar</button>
        </form>

        <!-- Exibe erros de validação -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Lista de tarefas -->
        <ul class="list-group">
            @forelse ($tasks as $task)
                <li class="list-group-item d-flex justify-content-between align-items-center bg-white rounded mb-2 shadow-sm">
                    <!-- Botão para alternar status concluído -->
                    <form action="{{ route('tasks.toggle', $task) }}" method="POST" class="mb-0 flex-grow-1">
                        @csrf
                        @method('PATCH')
                        <button type="submit">
                            <span class="btn-toggle w-100 text-start {{ $task->completed ? 'completed' : '' }}">{{ $task->title }}</span>
                        </button>
                    </form>

                    <!-- Botão para apagar tarefa -->
                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="mb-0 ms-3">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete" title="Apagar tarefa">&times;</button>
                    </form>
                </li>
            @empty
                <li class="list-group-item text-center text-muted">Nenhuma tarefa cadastrada.</li>
            @endforelse
        </ul>
        </div>
    </div>
</body>
</html>
