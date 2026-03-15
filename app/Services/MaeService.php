<?php

namespace App\Services;

use App\Models\Mae;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class MaeService
{
    /**
     * Cria um mãe
     */
    public function store($request): Mae
    {
        $data = $request->validated();

        // Upload da foto
        if ($request->hasFile('foto')) {
            $data['foto'] = ImagemService::saveAsWebp(
                $request->file('foto'),
                'fotos_maes'
            );
        }

        // Cria a mãe
        $mae = Mae::create($data);

        // Cria endereço se existir
        if ($request->filled('endereco')) {
            $mae->endereco()->create($request->input('endereco'));
        }

        return $mae;
    }

    /**
     * Atualiza mãe
     */
    public function update(Mae $mae, $request): Mae
    {
        $data = $request->validated();

        // Atualiza senha se enviada
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        } else {
            unset($data['password']);
        }

        // Upload da nova foto
        ImagemService::delete($mae->foto);

        if ($request->hasFile('foto')) {
            $data['foto'] = ImagemService::saveAsWebp(
                $request->file('foto'),
                'fotos_maes'
            );
        }
        
        

        // Não permite atualizar CPF
        unset($data['cpf']);

        // Atualiza a mãe
        $mae->update($data);

        // Atualiza ou cria endereço
        if ($request->filled('endereco')) {

            if ($mae->endereco) {
                $mae->endereco()->update($request->input('endereco'));
            } else {
                $mae->endereco()->create($request->input('endereco'));
            }
        }

        return $mae;
    }

    /**
     * Delatar mãe
     * 
     */
    public function destroy(Mae $mae): bool
    {
        // Remove foto se existir
        if ($mae->foto && Storage::disk('public')->exists($mae->foto)) {
            Storage::disk('public')->delete($mae->foto);
        }

        // Exclui do banco
        return $mae->delete();
    }

    /**
     * Atualiza dados da mãe
     * Padrão de transaction
     */
    public function updateTransaction(Mae $mae, $request): Mae
    {
        return DB::transaction(function () use ($mae, $request) {

            $data = $request->validated();

            /*
            |--------------------------------------------------------------------------
            | Senha
            |--------------------------------------------------------------------------
            */
            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            } else {
                unset($data['password']);
            }

            /*
            |--------------------------------------------------------------------------
            | Foto
            |--------------------------------------------------------------------------
            */
            if ($request->hasFile('foto')) {

                // opcional: remover foto antiga
                if ($mae->foto) {
                    Storage::disk('public')->delete($mae->foto);
                }

                $data['foto'] = $request->file('foto')
                                        ->store('fotos_maes', 'public');
            }

            /*
            |--------------------------------------------------------------------------
            | Remove campos que não devem ser atualizados
            |--------------------------------------------------------------------------
            */
            unset($data['cpf']); // garante que nunca atualize

            /*
            |--------------------------------------------------------------------------
            | Atualiza mãe
            |--------------------------------------------------------------------------
            */
            $mae->update($data);

            /*
            |--------------------------------------------------------------------------
            | Endereço (update ou create)
            |--------------------------------------------------------------------------
            */
            if ($request->filled('endereco')) {

                if ($mae->endereco) {
                    $mae->endereco()->update($data['endereco']);
                } else {
                    $mae->endereco()->create($data['endereco']);
                }
            }

            return $mae;
        });
    }
}