<?php

namespace Models;
use Classes\DB;

class schedulemodel
{

    public function __construct()
    {
        // Constructor code here
        // You can initialize properties or perform setup tasks
    }


    static function test()
    {
        echo 'Hello CodeTazer user. This is model file';
    }

    static function checkSchedule($date)
    {
        $has = DB::query('SELECT * FROM `schedule` where DATE(date_sched) = DATE(?) ', [$date]);

        if ($has) {
            return true;
        }
        return false;
    }
}
