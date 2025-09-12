<?php //route: schedule/check

//Add codes here...

use Classes\Request;
use Classes\Response;
use Classes\DB;
use Classes\Validator;
use Models\schedulemodel;

$date = Validator::post("date")->required()->date()->exec();

if(! $date){
    Response::code(badrequest_code)->message("date is required")->exec();
}

if(Validator::failed()){
    $err = Validator::errors();
    Response::code(2)->errors($err)->message("Validation Failed")->exec();
}

$noslot = schedulemodel::checkSchedule($date);

if($noslot){
    Response::code(badrequest_code)->message("Date not available")->exec();
}

Response::code(200)->message("OK")->exec();










?>