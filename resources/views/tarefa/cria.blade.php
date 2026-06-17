@extends('layout')

@section('content')

<h2>Nova Tarefa</h2>

    <form action="{{ route('tarefa.store') }}" method="POST">
        @csrf

     <div class="mb-3">
            <label for="titulo" class="form-label">Titulo</label>
            <input type="text" class="form-control" id="titulo" name="titulo" required>
        </div>
        <div class="mb-3">
            <label for="descricao" class="form-label">Descrição</label>
            <input type="text" class="form-control" id="descricao" name="descricao" required>
        </div>
        <div class="mb-3">
    <label for="categoria_id" class="form-label">
        Categoria
    </label>

    <select
        name="categoria_id"
        id="categoria_id"
        class="form-control">

        @foreach($categorias as $categoria)

            <option value="{{ $categoria->id }}">
                {{ $categoria->nome }}
            </option>

        @endforeach

    </select>
</div>
        <div class="mb-3">
            <label for="realizada" class="form-label">Realizada</label>
            <input type="checkbox" class="form-check-input" id="realizada" name="realizada">
        </div>
        <button type="submit" class="btn btn-primary">Criar tarefa</button>
</form>

@endsection