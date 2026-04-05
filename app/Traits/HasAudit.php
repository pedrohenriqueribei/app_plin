<?php

namespace App\Traits;

trait HasAudit
{
    //
    protected static function bootHasAudit()
    {
        static::creating(fn($model) => $model->created_by = auth('user_admin')->id());
        static::updating(fn($model) => $model->updated_by = auth('coordenador')->id());
    }

}
