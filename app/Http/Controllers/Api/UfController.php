<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CidadeResource;
use App\Http\Resources\UfResource;
use App\Models\Uf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class UfController extends Controller
{
    public function index(Request $request)
    {
        $cacheKey = 'ufs:'.md5(json_encode($request->only(['search', 'per_page'])));

        $ufs = Cache::remember($cacheKey, 3600, function () use ($request) {
            $query = Uf::query();

            if ($request->has('search')) {
                $search = strtolower($request->search);
                $query->where(function ($q) use ($search) {
                    $q->whereRaw('LOWER(nome) like ?', ["%{$search}%"])
                        ->orWhereRaw('LOWER(sigla) like ?', ["%{$search}%"]);
                });
            }

            return $query->orderBy('nome')->paginate($request->per_page ?? 15);
        });

        return UfResource::collection($ufs);
    }

    public function show(Uf $uf)
    {
        return Cache::remember("uf:{$uf->id}", 3600, function () use ($uf) {
            return new UfResource($uf);
        });
    }

    public function cidades(Uf $uf, Request $request)
    {
        $cacheKey = "uf:{$uf->id}:cidades:".md5(json_encode($request->only(['search', 'per_page'])));

        $cidades = Cache::remember($cacheKey, 3600, function () use ($uf, $request) {
            $query = $uf->cidades();

            if ($request->has('search')) {
                $search = strtolower($request->search);
                $query->whereRaw('LOWER(nome) like ?', ["%{$search}%"]);
            }

            return $query->orderBy('nome')->paginate($request->per_page ?? 15);
        });

        return CidadeResource::collection($cidades);
    }
}
