<?php //route: schedule/add

//Add codes here...

use Classes\Request;
use Classes\Response;
use Classes\Validator;
use Tables\User;
use Tables\Customer;
use Tables\Schedule;
use Classes\Mail;
use Models\schedulemodel;

$fullname = Validator::post("fullname")->required()->max(100)->exec();
$date = Validator::post("date")->required()->date()->exec();
$contact = Validator::post("contact")->required()->startsWith("09")->exec();
$address = Validator::post("address")->required()->exec();
$email = Validator::post("email")->required()->email()->exec();
$venue = 1;
//$date_end = Validator::post("date_end")->required()->exec();
$event = Validator::post("event")->required()->number()->exec();

if(Validator::failed()){
    $errors = Validator::errors(false);
    Response::code(failed_code)->errors($errors)->message("Validation failed")->exec();
}

try{
db_start();

$evt = schedulemodel::checkSchedule($date);
if($evt){
    Response::code(1)->message("Date has been scheduled recently")->exec();
}
/**
 * creating password
 */
$pass[] = random_int(1, 9);
$pass[] = random_int(1, 9);
$pass[] = random_int(1, 9);
$pass[] = random_int(1, 9);
$pass[] = random_int(1, 9);

$password = implode("", $pass);

$find = Customer::findOne(["email"=>$email]);
if($find){
    db_rollback();
    Response::code(badrequest_code)->message("Email already exist")->exec();
}

$customer = Customer::insert([
    "name" => $fullname,
    "contact" => $contact,
    "address" => $address,
    "email" => $email,
    "password" => $password,
    "date_added" => now()
]);

$customerid = $customer->_id();

$schedule = Schedule::insert([
    "customer" => $customerid,
    "date_sched" => $date,
    "date_end" => change_date($date, "+8 hours"),
    "venue" => $venue,
    "event" => $event,
    "date_added" => now()
]);

$message = Mail::email_template("createaccount",["username"=>$email, "password"=>$password]);

$mail = Mail::send_email($email, getenv("app_name"),$message);

db_commit();

Response::code(success_code)->message("OK")->data(["customer"=>$customerid, "schedule"=>$schedule->_id()])->exec();

}catch(Throwable $e){
    db_rollback();
    throw $e;
}





?>