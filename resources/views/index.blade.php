@extends('layouts.app')

@section('content')

<h2>Minhas Tarefas</h2>

<p class="text-muted">
    {{ $tarefas->count() }} tarefas cadastradas
</p>

@foreach($tarefas as $tarefa)

<div class="card mb-3">

    <div class="card-body">

        <h5>{{ $tarefa->titulo }}</h5>

        <p>{{ $tarefa->descricao }}</p>

    </div>

</div>

@endforeach

@endsection