<?php //route: schedule/all

//Add codes here...

use Classes\Request;
use Classes\Response;
use Classes\DB;

$date = Request::post("date");

if(! $date){
    Response::code(badrequest_code)->message("date is required")->exec();
}

$findOne = DB::query("select * from schedule where DATE(`date_sched`) = DATE(?)",[$date]);

if($findOne){
    Response::code(failed_code)->message("Date is not available")->exec();
}


Response::success("OK", ["lastquery"=>DB::getLastQuery()]);






?>