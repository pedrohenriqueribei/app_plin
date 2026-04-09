<?php

namespace App\Traits;

trait HasAudit
{
    protected static function bootHasAudit()
    {
        static::creating(function ($model) {
            [$id, $type] = self::resolveAuthUser();

            $model->created_by = $id;
            $model->created_by_type = $type;
        });

        static::updating(function ($model) {
            [$id, $type] = self::resolveAuthUser();

            $model->updated_by = $id;
            $model->updated_by_type = $type;
        });
    }

    protected static function resolveAuthUser(): array
    {
        if (auth('coordenador')->check()) {
            return [
                auth('coordenador')->id(),
                \App\Models\Coordenador::class
            ];
        }

        if (auth('professor')->check()) {
            return [
                auth('professor')->id(),
                \App\Models\Professor::class
            ];
        }

        if (auth('user_admin')->check()) {
            return [
                auth('user_admin')->id(),
                \App\Models\UserAdmin::class
            ];
        }

        return [null, null];
    }
}
