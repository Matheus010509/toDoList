  @extends('layout')

@section('content')
  
  <form action="{{ route('categoria.update', ['id' => $categoria->id]) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nome" class="form-label">Nome</label>
            <input type="text" class="form-control" id="nome" name="nome" value="{{ old('nome', $categoria->nome) }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Atualiza categoria</button>
    </form>

    
@endsection