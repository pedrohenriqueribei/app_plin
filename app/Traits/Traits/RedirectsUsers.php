<?php

namespace App\Traits\Traits;

trait RedirectsUsers
{
    protected function redirectAfterLogin($user, string $routeName, string $param = 'id')
    {
        $urlPretendida = session()->get('url.intended');

        if ($urlPretendida) {

            $path = parse_url($urlPretendida, PHP_URL_PATH);

            if (
                str_contains($path, 'login') ||
                $path === '/'
            ) {
                session()->forget('url.intended');
            }
        }

        return redirect()->intended(
            route($routeName, [$param => $user->id])
        )->with('success', 'Usuário logado com sucesso!');
    }
}
