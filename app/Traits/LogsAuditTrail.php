<?php

namespace App\Traits;

use App\Models\AuditTrail;
use Illuminate\Database\Eloquent\Model;

trait LogsAuditTrail
{
    /*
    |--------------------------------------------------------------------------
    | LOG CREATE
    |--------------------------------------------------------------------------
    */

    protected function auditCreated(
        Model $model,
        string $module,
        string $description,
        array $after = []
    ): AuditTrail {

        if (empty($after)) {
            $after = $model->getAttributes();
        }

        $modelId = is_numeric($model->getKey())
            ? (int) $model->getKey()
            : null;

        return AuditTrail::log(
            'create',
            $module,
            $description,
            get_class($model),
            $modelId,
            [
                'after' => $after
            ]
        );
    }


    /*
    |--------------------------------------------------------------------------
    | LOG UPDATE
    |--------------------------------------------------------------------------
    */

    protected function auditUpdated(
        Model $model,
        string $module,
        string $description,
        array $before,
        array $after
    ): ?AuditTrail {

        $beforeChanges = [];
        $afterChanges = [];

        $keys = array_unique(array_merge(
            array_keys($before),
            array_keys($after)
        ));

        // Membandingkan data sebelum dan sesudah
        foreach ($keys as $key) {

            $oldValue = $before[$key] ?? null;
            $newValue = $after[$key] ?? null;

            if ($oldValue != $newValue) {

                $beforeChanges[$key] = $oldValue;

                $afterChanges[$key] = $newValue;
            }
        }

        // Tidak mencatat apabila tidak ada perubahan
        if (empty($beforeChanges)) {
            return null;
        }

        $modelId = is_numeric($model->getKey())
            ? (int) $model->getKey()
            : null;

        return AuditTrail::log(
            'update',
            $module,
            $description,
            get_class($model),
            $modelId,
            [
                'before' => $beforeChanges,
                'after' => $afterChanges,
            ]
        );
    }


    /*
    |--------------------------------------------------------------------------
    | LOG DELETE
    |--------------------------------------------------------------------------
    */

    protected function auditDeleted(
        Model $model,
        string $module,
        string $description,
        array $before = []
    ): AuditTrail {

        if (empty($before)) {
            $before = $model->getAttributes();
        }

        $modelId = is_numeric($model->getKey())
            ? (int) $model->getKey()
            : null;

        return AuditTrail::log(
            'delete',
            $module,
            $description,
            get_class($model),
            $modelId,
            [
                'before' => $before
            ]
        );
    }
}