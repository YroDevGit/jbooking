<?php //route: events/add

//Add codes here...

use Classes\Request;
use Classes\Response;
use Classes\Validator;
use Tables\Events;

$event = Validator::post("event")->required()->maxChars(50)->exec();
$description = Validator::post("description")->required()->minChars(20)->exec();

if(Validator::failed()){
    $err = Validator::errors(false);
    Response::code(failed_code)->message("Validation failed")->errors($err)->exec();
}

$find = Events::findOne(["event"=>$event]);
if($find){
    Response::code(badrequest_code)->message("Event already exist")->exec();
}

$add = Events::create([
    "event" => $event,
    "description" => $description,
    "date_added" => now()
]);

Response::code(success_code)->message("OK")->exec();









?>