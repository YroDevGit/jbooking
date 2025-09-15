<?php //route: schedule/getbyid

//Add codes here...
use Classes\Request;
use Classes\Response;
use Tables\Schedule;

$id = Request::get("id");

if(! $id){
    Response::code(404)->message("ID error")->send();
}

$get = Schedule::findOne(["id"=>$id]);

Response::code(200)->var(["schedule"=>$get]);









?>