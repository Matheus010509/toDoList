@extends('layout')

@section('content')

<h2>Nova Categoria</h2>

    <form action="{{ route('categoria.store') }}" method="POST">
        @csrf

     <div class="mb-3">
            <label for="nome" class="form-label">Nome</label>
            <input type="text" class="form-control" id="nome" name="nome" required>
        </div>
       
        <button type="submit" class="btn btn-primary">Criar categoria</button>
</form>

@endsection