@extends('layout')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-4">
        <h2>Categorias criadas</h2>

        <a href="{{ route('categoria.create') }}"
           class="btn btn-primary">
            Nova Categoria
        </a>
    </div>

    @foreach($categorias as $categoria)

        <div class="card mb-3 shadow-sm">

            <div class="card-body">

                <div class="d-flex justify-content-between">

                    <div>

                        <h5>{{ $categoria->nome }}</h5>

                    </div>

                    <div>

                        <a
                            href="{{ route('categoria.view', $categoria->id) }}"
                            class="btn btn-sm btn-info">
                            Editar
                        </a>


<a href="{{ route('categoria.destroy', $categoria->id) }}"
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