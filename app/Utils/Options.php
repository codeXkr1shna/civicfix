<?php
namespace App\Utils;
use App\Setting;

class Options
{
    private static $options = null;
    private static function load()
    {
        if (self::$options === null) {
            self::$options = Setting::pluck('value', 'key')->toArray();
        }
    }

    public static function get($key, $default = null)
    {
        self::load();
        if(isset(self::$options[$key])){
            return self::$options[$key];
        }

        return $default;
        
    }
    public static function set($key, $value)
    {
        self::load();
        Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        self::$options[$key] = $value;
        return true;
    }
}





?>