<?php //route: curl/checkpay

//Add codes here...

use Classes\Response;
use Classes\Tyrux;
use Classes\Request;

$phone = Request::post("phone");
$merchant = "EBooking";
$amount = Request::post("amount");

if(! $phone){
    Response::code(404)->message("Phone number is required")->send();
}
if(! $amount){
    Response::code(404)->message("Amount is required")->send();
}


$post = Tyrux::post([
    "url" => "https://gcash.alwaysdata.net/?be=transaction/prepay",
    "headers" => ["apikey"=>"yt763d435436fcfgcv3654v"],
    "data" => ["phone"=>$phone,"amount"=>$amount,"merchant"=>"Ebooking"]
]);

if(! $post){
    $error =Tyrux::lastError();
    Response::code(404)->message($error)->send();
}
$post['amount'] = $amount;

Response::code(200)->message("OK")->data($post)->send();









?>