@extends('layout')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-4">
        <h2>Minhas Tarefas</h2>

        <a href="{{ route('tarefa.create') }}"
           class="btn btn-primary">
            Nova Tarefa
        </a>
    </div>

    @foreach($tarefas as $tarefa)

        <div class="card mb-3 shadow-sm">

            <div class="card-body">

                <div class="d-flex justify-content-between">

                    <div>

                        <h5>{{ $tarefa->titulo }}</h5>

                        <p>
                            {{ $tarefa->descricao }}
                        </p>

                        <span class="badge bg-secondary">
                            {{ $tarefa->categoria->nome }}
                        </span>

                    </div>

                    <div>

                        <a
                            href="{{ route('tarefa.view', $tarefa->id) }}"
                            class="btn btn-sm btn-info">
                            Editar
                        </a>


<a href="{{ route('tarefa.destroy', $tarefa->id) }}"
   class="btn btn-danger">
    Excluir
</a>

                    </div>

                </div>

            </div>

        </div>

    @endforeach

</div>

@endsection