<?php //route: system/checkschedules

//Add codes here...
use Tables\Schedule;
use Classes\DB;

$schedule = Schedule::table();

$query =  "update schedule set status = 0 where date_end < ?";
$param = [now()];

$result = DB::query($query, $param);










?>