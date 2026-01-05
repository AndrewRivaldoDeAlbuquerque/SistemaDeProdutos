<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProdutoRequest;
use App\Http\Requests\StoreProdutoRequest;
use App\Http\Requests\UpdateProdutoRequest;
use App\Models\Produto;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use PgSql\Lob;

class ProdutoController extends Controller
{
    /**
     * busca os produtos
     */
    public function index(Request $request)
    {
        /*  $currentPage = $request->get('current_page') ?? 1;
        $regsPerPage = 3;

        $skip = ($currentPage - 1) * $regsPerPage; */

        /*  $produto = Produto::skip($skip)->take($regsPerPage)->orderByDesc('id')->get();
       return response()->json($produto, 200); */
       $produtos = Produto::paginate(10); // 10 itens por página
        return view('produto.index',compact('produtos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('produto.create');
    }

    /**
     * Criar produto
     */

       public function store(StoreProdutoRequest $request)
{
        $data = $request->validated();
    try {
        $produto = new Produto();
        $produto->fill($data);
        $produto->save();
        return redirect()->route('produto.index')
            ->with('success', 'Produto cadastrado com sucesso!');

    } catch (\Exception $ex) {
        Log::error('Erro ao cadastrar produto: ' . $ex->getMessage(), [
            'exception' => $ex,
            'data' => $data,
        ]);
        return redirect()->back()
            ->with('error', 'Erro ao cadastrar produto: ' . $ex->getMessage());
            /* ->withInput(); */
    }
}

    /**
     * Busca por id.
     */

  /*      public function show(string $id)
{
    $produto = Produto::findOrFail($id);
    return view('produto.show', compact('produto'));
 }*/


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produto $produto)
    {
        return view('produto.edit', ['produto' => $produto]);
    }

    /**
     * Atualizar produtoq
     */
    public function update(UpdateProdutoRequest $request, Produto $produto)
    {
        $data = $request->validated();

        try {
            $produto->fill($data);
            $produto->save();

            return redirect()->route('produto.index')
                ->with('success', 'Produto editado com sucesso!');
        } catch (\Exception $ex) {
            Log::error('Erro ao editar produto: ' . $ex->getMessage(), [
                'exception' => $ex,
                'data' => $data,
            ]);

            return redirect()->back()
                ->with('error', 'Erro ao editar produto: ' . $ex->getMessage());
        }
    }

        /*    try {

             $produto->update([
                 'name' => $request['name'],
                 'description' => $request['description'],
                 'price' => $request['price'],
                 'stock' => $request['stock'],
                 'category' => $request['category']


                ]);
                return response()->json($produto->fresh(), 200);
            } catch (\Exception $ex) {
                return response()->json(
                    ['error' => 'Falha ao atualizar produto!']
                    ,404 );
                }

 */


    /**
     *Deletar produto
     */
    public function destroy(Produto $produto)
    {
      /*   try {
            $removed = Produto::destroy($id);
            if (!$removed) {
                throw new Exception();
            }
            return response()->json(['Success' => 'Produto excluido com sucesso!'], 200);
        } catch (\Exception $ex) {
            return response()->json(
                ['error' => 'Falha ao excluir produto!'],
                400
            );
        } */
        $deletou = $produto->delete();

         if ($deletou) {
                return redirect()->route('produto.index')->with('success', 'Produto deletado com sucesso!!');
            } else {
                return redirect()->route('produto.index')->with('error', 'Não foi possivel deletar o produto!!');
            }

    }
}
