<?php //route: checkout/pre

//Add codes here...
use Classes\Request;
use Classes\Response;
use Tables\Order;
use Tables\Schedule;
use Classes\Random;

$package = Request::post("package");
$theme = Request::post("theme");
$colors = Request::post("colors");
$userid = Request::post("id");

if(! $package){
    Response::code(404)->message("Package is required")->send();
}
if(! $theme){
    Response::code(404)->message("Theme is required")->send();
}
if(! $colors){
    Response::code(404)->message("Colors not selected")->send();
}
if(! $userid){
    Response::code(404)->message("Auth error")->send();
}

$last = Schedule::last(["customer"=>$userid, "status"=>1]);
if(! $last){
    Response::code(404)->message("This is an unexpected error")->send();
}

$findorer = Order::findOne(["customer"=>$userid, "status"=>1]);

if($findorer){
    Response::code(404)->message("You still have a pending order.!")->send();
}
$num = Random::integer(13, true);

$add = Order::insert([
    "customer" => $userid,
    "schedule" => $last['id'],
    "package" => $package,
    "theme" => $theme,
    "colors" => $colors,
    "ordernumber" => $num
]);

Response::code(200)->message("Order submitted")->send();












?>