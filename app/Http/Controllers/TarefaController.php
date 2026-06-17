<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Tarefa;
use Illuminate\Http\Request;

class TarefaController extends Controller
{

    public function index()
    {
        $tarefas = Tarefa::all();
        return view('tarefa.lista', ['tarefas' => $tarefas, 'filtro' => '']);
    }

    public function create(){
  $categorias = Categoria::all(); //estou passando para a minha lista as categorias
        return view('tarefa.cria', ['categorias' => $categorias]);
    }

    public function store(Request $request) {
        try {
            $tarefa = new Tarefa();
            $tarefa->titulo = $request->input('titulo');
            $tarefa->descricao = $request->input('descricao');
           $tarefa->realizada = $request->has('realizada');
             $tarefa->categoria_id = $request->input('categoria_id');
            $tarefa->save();

            session()->flash('msg', 'Armazenado com sucesso!');
            return redirect()->route('tarefa.index');

        } catch (\Exception $e) {
    dd($e->getMessage());
}
        
    }

    public function view($id) {
        try {
              $tarefa = Tarefa::find($id);
        $categorias = Categoria::all();

        return view('tarefa.visualizar', [
            'tarefa' => $tarefa,
            'categorias' => $categorias
        ]);
          
        } catch (\Exception $e) {
            session()->flash('erro', 'Erro ao carregar: ' . $e->getMessage());
            return redirect()->route('tarefa.index');
        }
    }

    public function update(Request $request, $id) {
        try {
            $tarefa = Tarefa::find($id);
            $tarefa->titulo = $request->input('titulo');
            $tarefa->descricao = $request->input('descricao');
            $tarefa->realizada = $request->input('realizada');
            $tarefa->categoria_id = $request->input('categoria_id');
            $tarefa->save();

            session()->flash('msg', 'Atualizado com sucesso!');
            return redirect()->route('tarefa.index');

        } catch (\Exception $e) {
            session()->flash('erro', 'Erro ao atualizar: ' . $e->getMessage());
            return redirect()->route('tarefa.edit', ['id' => $id]);
        }   
    }

    public function destroy($id) {
        try {
            $tarefa = Tarefa::find($id);
            $tarefa->delete();

            session()->flash('msg', 'Registro excluído com sucesso!');
            return redirect()->route('tarefa.index');

        } catch (\Exception $e) {
            session()->flash('erro', 'Erro ao excluir: ' . $e->getMessage());
            return redirect()->route('tarefa.index');
        }
    }

    public function search(Request $request)
    {
        $filtro = trim((string) $request->input('filtro', ''));

        $tarefas = Tarefa::where('titulo', 'like', "%{$filtro}%")                  
                       ->orderBy('id')
                       ->get();

        return view('tarefa.lista', ['tarefas' => $tarefas, 'filtro' => $filtro]);
    }
}