<?php //route: test/sample

use Classes\Response;
use Classes\Date;

$message = Date::change_date(date("Y-m-d"), "+5 minutes");

Response::code(200)->message($message)->send();








?>