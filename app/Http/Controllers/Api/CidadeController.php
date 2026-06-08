<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cidade;
use Illuminate\Http\Request;

class CidadeController extends Controller
{
    public function index(Request $request)
    {
        $query = Cidade::with('uf');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('nome', 'ilike', "%{$search}%");
        }

        if ($request->has('uf_id')) {
            $query->where('uf_id', $request->uf_id);
        }

        $cidades = $query->orderBy('nome')->paginate($request->per_page ?? 15);

        return response()->json($cidades);
    }

    public function show(Cidade $cidade)
    {
        return response()->json($cidade->load('uf'));
    }
}
