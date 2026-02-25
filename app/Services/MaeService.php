<?php

namespace App\Services;

use App\Models\Mae;
use Illuminate\Support\Facades\Storage;

class MaeService
{
    public function store($request): Mae
    {
        $data = $request->validated();

        // Upload da foto
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')
                                    ->store('fotos_maes', 'public');
        }

        // Cria a mãe
        $mae = Mae::create($data);

        // Cria endereço se existir
        if ($request->filled('endereco')) {
            $mae->endereco()->create($request->input('endereco'));
        }

        return $mae;
    }
}