<?php

// app/Models/Setting.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'options'; // Add this line to specify the table name
    protected $fillable = ['option_name', 'option_value'];

    /**
     * Get a setting value
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function get($key, $default = null)
    {
        $setting = static::where('option_name', $key)->first();
        return $setting ? $setting->option_value : $default;
    }

    /**
     * Set a setting value
     *
     * @param string $key
     * @param mixed $value
     * @return Setting
     */
    public static function set($key, $value)
    {
        return static::updateOrCreate(
            ['option_name' => $key],
            ['option_value' => $value]
        );
    }
}