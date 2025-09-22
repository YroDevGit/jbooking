<?php //route: password/change

//Add codes here...

use Classes\Request;
use Classes\Response;
use Tables\Customer;

$pass1 = Request::input("pass1");
$pass2 = Request::input("pass2");
$userid = Request::input("id");

if(strlen($pass1) < 8){
    Response::code(404)->message("Password must be 8 or more characters")->send();
}

if(! $pass1){
    Response::code(404)->message("New password is required")->send();
}

if(! $pass2){
    Response::code(404)->message("Re-enter password is required")->send();
}

if($pass1 !== $pass2){
    Response::code(404)->message("Password not matched")->send();
}

$changed = Customer::update(["id"=>$userid], ["password"=>$pass1]);

Response::code(200)->message("Ok")->send();





?>