<?php //route: user/add

//Add codes here...
use Tables\User;
use Classes\Request;
use Classes\Response;
use Classes\Validator;

$firstname = Validator::post("firstname")->required()->maxChars(50)->exec();
$lastname = Validator::post("lastname")->required()->maxChars(50)->exec();
$middlename = Validator::post("middlename")->maxChars(50)->exec();
$email = Validator::post("email")->required()->max(50)->exec();
$password = Validator::post("password")->required()->minChars(8)->maxChars(50)->exec();
$contact = Validator::post("contact")->required()->minChars(10)->maxChars(14)->exec();
$address = Validator::post("contact")->maxChars(200)->exec();

if(Validator::failed()){
    $errors = Validator::errors(false);
    Response::code(badrequest_code)->errors($errors)->exec();
}

$existingEmail = User::findOne(["email"=>$email]);

if($existingEmail){
    Response::code(409)->message("Email already exist")->exec();
}


$create = User::create([
    "email" => $email,
    "password" => $password,
    "firstname" => $firstname,
    "lastname" => $lastname,
    "middlename" =>$middlename,
    "contact" => $contact,
    "address" => $address,
    "date_added" => now()
]);

Response::code(success_code)->data(["id"=>$create->_id()])->exec();










?>