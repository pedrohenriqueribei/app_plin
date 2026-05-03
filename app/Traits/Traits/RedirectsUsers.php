<?php

namespace App\Traits\Traits;

trait RedirectsUsers
{
    protected function redirectAfterLogin($user, string $routeName)
    {
        $urlPretendida = session()->get('url.intended');

        if ($urlPretendida) {

            $path = parse_url($urlPretendida, PHP_URL_PATH);

            if (
                str_contains($path, 'login') ||
                $path === '/' // ajuste se sua home for diferente
            ) {
                session()->forget('url.intended');
            }
        }

        return redirect()->intended(
            route($routeName, ['id' => $user->id])
        )->with('success', 'Usuário logado com sucesso!');
    }
}
