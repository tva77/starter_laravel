<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Uf;
use Illuminate\Http\Request;

class UfController extends Controller
{
    public function index(Request $request)
    {
        $query = Uf::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nome', 'ilike', "%{$search}%")
                  ->orWhere('sigla', 'ilike', "%{$search}%");
            });
        }

        $ufs = $query->orderBy('nome')->paginate($request->per_page ?? 15);

        return response()->json($ufs);
    }

    public function show(Uf $uf)
    {
        return response()->json($uf);
    }

    public function cidades(Uf $uf, Request $request)
    {
        $query = $uf->cidades();

        if ($request->has('search')) {
            $query->where('nome', 'ilike', "%{$request->search}%");
        }

        $cidades = $query->orderBy('nome')->paginate($request->per_page ?? 15);

        return response()->json($cidades);
    }
}
