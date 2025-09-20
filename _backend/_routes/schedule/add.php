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
use Classes\Date;

$fullname = Validator::post("fullname")->required()->max(100)->exec();
$date = Validator::post("date")->required()->date()->exec();
$contact = Validator::post("contact")->required()->startsWith("09")->exec();
$address = Validator::post("address")->required()->exec();
$email = Validator::post("email")->required()->email()->exec();
$venue = 1;
//$date_end = Validator::post("date_end")->required()->exec();
$event = Validator::post("event")->required()->number()->exec();

if (Validator::failed()) {
    $errors = Validator::errors(false);
    Response::code(failed_code)->errors($errors)->message("Validation failed")->exec();
}

try {
    db_start();

    $evt = schedulemodel::checkSchedule($date);
    if ($evt) {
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

    $usertype = "EXISTING USER";
    $find = Customer::findOne(["email" => $email]);
    $customerid = $find["id"] ?? null;
    $password = $find['password'] ?? $password;
    if (! $find) {
        $usertype = "NEW USER";
        $customer = Customer::insert([
            "name" => $fullname,
            "contact" => $contact,
            "address" => $address,
            "email" => $email,
            "password" => $password,
            "date_added" => now()
        ]);
        $customerid = $customer->_id();
    }

    $findSched = Schedule::findOne(["customer"=>$customerid, "status"=>1]);
    if($findSched){
        db_rollback();
        $datename = Date::get_name($findSched['date_sched']);
        Response::code(1)->message("You already have incomming schedule @ $datename")->send();
    }

    $schedule = Schedule::insert([
        "customer" => $customerid,
        "date_sched" => $date,
        "date_end" => change_date($date, "+8 hours"),
        "venue" => $venue,
        "event" => $event,
        "date_added" => now()
    ]);

    $message = Mail::email_template("createaccount", ["username" => $email, "password" => $password, "usertype"=>$usertype]);

    $mail = Mail::send_email($email, getenv("app_name"), $message,"EBooking");

    db_commit();

    Response::code(success_code)->message("OK")->data(["customer" => $customerid, "schedule" => $schedule->_id()])->exec();
} catch (Throwable $e) {
    db_rollback();
    throw $e;
}
