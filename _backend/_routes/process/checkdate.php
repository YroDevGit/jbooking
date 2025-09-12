<?php //route: process/checkdate

//Add codes here...

use Classes\Request;
use Classes\Response;
use Models\systemModel;

$date = Request::post("date");
$time = Request::post("time");

if(! $date || !$time){
    Response::code(failed_code)->message("date and time is required")->exec();
}

$fulldate = $date." ".$time;

$limit = systemModel::getLimit();

$newdate = change_date($fulldate, $limit);


$newtime = get_date($newdate, "h A");

Response::code(success_code)->text($date." ".$newtime)->exec();



?>