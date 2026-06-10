<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CidadeIndexRequest;
use App\Http\Resources\CidadeResource;
use App\Models\Cidade;
use Illuminate\Support\Facades\Cache;

class CidadeController extends Controller
{
    public function index(CidadeIndexRequest $request)
    {
        $cacheKey = 'cidades:'.md5(json_encode($request->only(['search', 'uf_id', 'per_page'])));

        $cidades = Cache::remember($cacheKey, 3600, function () use ($request) {
            $query = Cidade::with('uf');

            if ($request->has('search')) {
                $search = strtolower($request->search);
                $query->whereRaw('LOWER(nome) like ?', ["%{$search}%"]);
            }

            if ($request->has('uf_id')) {
                $query->where('uf_id', $request->uf_id);
            }

            return $query->orderBy('nome')->paginate($request->per_page ?? 15);
        });

        return CidadeResource::collection($cidades);
    }

    public function show(Cidade $cidade)
    {
        return Cache::remember("cidade:{$cidade->id}", 3600, function () use ($cidade) {
            return new CidadeResource($cidade->load('uf'));
        });
    }
}
