  @extends('layout')

@section('content')
  
  <form action="{{ route('tarefa.update', ['id' => $tarefa->id]) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="titulo" class="form-label">Titulo</label>
            <input type="text" class="form-control" id="titulo" name="titulo" value="{{ old('titulo', $tarefa->titulo) }}" required>
        </div>
        <div class="mb-3">
            <label for="descricao" class="form-label">Descrição</label>
            <input type="text" class="form-control" id="descricao" name="descricao" value="{{ old('descricao', $tarefa->descricao) }}" required>
        </div>
        <div class="mb-3">
            <label for="categoria_id" class="form-label">Categoria</label>
            <select class="form-control" id="categoria_id" name="categoria_id" required>
        @foreach($categorias as $categoria)
    <option value="{{ $categoria->id }}"
        {{ $tarefa->categoria_id == $categoria->id ? 'selected' : '' }}>
        {{ $categoria->nome }}
    </option>
@endforeach
    </select>
</div>
        <div class="mb-3">
            <label for="realizada" class="form-label">Realizada</label>
            <input type="checkbox" class="form-check-input" id="realizada" name="realizada" {{ old('realizada', $tarefa->realizada) ? 'checked' : '' }}>
        </div>
        <button type="submit" class="btn btn-primary">Atualiza tarefa</button>
    </form>

    
@endsection