<?php

namespace App\Services;

use App\Models\LogActivity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLogService
{
    /**
     * Log an activity
     */
    public static function log($action, $description, $model = null, $properties = [])
    {
        $data = [
            'user_id' => Auth::id(),
            'action' => $action,
            'description' => $description,
            'properties' => $properties,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ];

        if ($model) {
            $data['model_type'] = get_class($model);
            $data['model_id'] = $model->id;
        }

        return LogActivity::create($data);
    }

    /**
     * Log user login
     */
    public static function logLogin($user)
    {
        return self::log(
            'login',
            "User {$user->nama} logged in",
            $user,
            ['email' => $user->email]
        );
    }

    /**
     * Log user logout
     */
    public static function logLogout($user)
    {
        return self::log(
            'logout',
            "User {$user->nama} logged out",
            $user
        );
    }

    /**
     * Log model creation
     */
    public static function logCreate($model, $description = null)
    {
        $modelName = class_basename($model);
        $description = $description ?? "Created new {$modelName}";
        
        return self::log(
            'create',
            $description,
            $model,
            $model->toArray()
        );
    }

    /**
     * Log model update
     */
    public static function logUpdate($model, $changes = [], $description = null)
    {
        $modelName = class_basename($model);
        $description = $description ?? "Updated {$modelName}";
        
        return self::log(
            'update',
            $description,
            $model,
            ['changes' => $changes]
        );
    }

    /**
     * Log model deletion
     */
    public static function logDelete($model, $description = null)
    {
        $modelName = class_basename($model);
        $description = $description ?? "Deleted {$modelName}";
        
        return self::log(
            'delete',
            $description,
            $model,
            $model->toArray()
        );
    }

    /**
     * Log GPS tracking update
     */
    public static function logGpsUpdate($tracking, $armada)
    {
        return self::log(
            'gps_update',
            "GPS location updated for armada {$armada->no_polisi}",
            $tracking,
            [
                'armada_id' => $armada->id_armada,
                'latitude' => $tracking->latitude,
                'longitude' => $tracking->longitude,
                'status' => $tracking->status
            ]
        );
    }

    /**
     * Log journey start
     */
    public static function logJourneyStart($jadwal, $driver)
    {
        return self::log(
            'journey_start',
            "Journey started for armada {$jadwal->armada->no_polisi} to {$jadwal->tujuan}",
            $jadwal,
            [
                'driver_id' => $driver->id_driver,
                'driver_name' => $driver->user->nama,
                'destination' => $jadwal->tujuan
            ]
        );
    }

    /**
     * Log journey end
     */
    public static function logJourneyEnd($jadwal, $driver, $jarakTempuh = null)
    {
        return self::log(
            'journey_end',
            "Journey completed for armada {$jadwal->armada->no_polisi}",
            $jadwal,
            [
                'driver_id' => $driver->id_driver,
                'driver_name' => $driver->user->nama,
                'jarak_tempuh' => $jarakTempuh
            ]
        );
    }
}
