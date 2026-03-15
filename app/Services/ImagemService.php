<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ImagemService
{
    public static function saveAsWebp($file, $folder, $width = 600, $quality = 70)
    {
        $manager = new ImageManager(new Driver());

        $imagem = $manager->read($file);

        // Corrige rotação automática de fotos de celular
        $imagem->orient();

        // redimensiona mantendo proporção
        if ($imagem->width() > $width) {
            $imagem->scale(width: $width);
        }

        // converte para webp
        $webp = $imagem->toWebp($quality);

        $nome = Str::uuid() . '.webp';

        $path = "$folder/$nome";

        Storage::disk('public')->put($path, (string) $webp);

        return $path;
    }

    public static function delete($path)
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}