<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProdutoRequest;
use App\Models\Categoria;
use App\Models\Compra_item;
use App\Models\Produto;
use App\Models\Venda_item;
use Illuminate\Support\Facades\Storage;

class ProdutoController extends Controller
{
    function listar()
    {
        $produtos = Produto::orderBy('descricao')->with('categoria')->paginate(10);
        return view('listagem_produto', compact('produtos'));
    }

    function novo()
    {
        $produto = new Produto();
        $produto->id = 0;
        $produto->descricao = '';
        $produto->valor_compra = 0;
        $produto->valor_venda = 0;
        $produto->categoria_id = 0;
        $produto->quantidade_estoque = 0;
        $produto->arquivo = '';

        $categorias = Categoria::orderBy('descricao')->get();
        return view('formulario_produto', compact('produto', 'categorias'));
    }

    function salvar(ProdutoRequest $request)
    {
        if ($request->id == 0) {
            $produto = new Produto();
            $produto->arquivo = '';
        } else {
            $produto = Produto::find($request->id);
        }

        $categoria = Categoria::find($request->categoria_id);

        $produto->descricao = $request->descricao;
        $produto->valor_compra = $request->valor_compra;
        $produto->valor_venda = round($produto->valor_compra * (1 + $categoria->margem_lucro / 100), 2);
        $produto->categoria_id = $request->categoria_id;
        $produto->quantidade_estoque = $request->quantidade_estoque;

        if ($request->hasFile('arquivo')) {
            $path = $request->arquivo->store('fotos');
            $nomeArquivo = basename($path);

            if ($produto->arquivo != '') {
                Storage::delete('fotos/'.$produto->arquivo);
            }
            $produto->arquivo = $nomeArquivo;
        }

        $produto->save();
        return redirect('produto/listar');
    }

    function editar($id)
    {
        $produto = Produto::find($id);
        $categorias = Categoria::orderBy('descricao')->get();
        return view('formulario_produto', compact('produto', 'categorias'));
    }

    function excluir($id)
    {
        if (Compra_item::where('produto_id', $id)->count() > 0 || Venda_item::where('produto_id', $id)->count() > 0) {
            return redirect('produto/listar')->with('erro', 'Produto já foi usado em compra ou venda.');
        }

        $produto = Produto::find($id);
        if ($produto->arquivo != '') {
            Storage::delete('fotos/'.$produto->arquivo);
        }
        $produto->delete();
        return redirect('produto/listar');
    }
}
