<?php //route: user/login

//Add codes here...
use Classes\Request;
use Tables\Customer;
use Classes\Response;
use Classes\Validator;

$email = Validator::post("email")->label("Email")->required()->email()->exec();
$password = Validator::post("password")->label("Password")->required()->exec();

if($err = Validator::field_error("email")){
    Response::code(10)->message($err)->X();
}

if($err = Validator::field_error("password")){
    Response::code(10)->message($err)->X();
}

$findOne = Customer::findOne(['email'=>$email]);

if(! $findOne){
    Response::code(10)->message("email $email not found.!")->X();
}

$pass = $findOne['password'];

if($pass !== $password){
    Response::code(10)->message("incorrect password")->X();
}


Response::code(200)->message("OK")->variable(["id"=>$findOne['id']])->X();












?>