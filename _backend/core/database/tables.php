<?php
use Classes\Migration;


Migration::table("authorization",[
    "id" => ["int"=>11, "primary key", "auto_increment"],
    "key" => "text",
    "user" => ["int"=>11],
    "status" => ["int"=>1, "default"=>1],
    "date" => "datetime"
]);

Migration::table("logs",[
    "id" => ["int"=>11, "primary key", "auto_increment"],
    "message" => "text",
    "type" => ["varchar"=>"20"],
    "date" => "datetime"
]);

Migration::table("user",[
    "id" => ["int"=>11, "primary key", "auto_increment"],
    "password" => ["varchar"=>100],
    "firstname" => ["varchar"=>100],
    "lastname" => ["varchar"=>100],
    "middlename" => ["varchar"=>100],
    "email" => ["varchar"=>100],
    "password" =>["varchar"=>100],
    "contact" => ["varchar"=>100],
    "address" => "text",
    "status" => ["int"=>11, "default"=>1],
    "date_added" => "datetime"
]);

Migration::table("events", [
    "id" => ["int"=>11, "primary key", "auto_increment"],
    "event" => "text",
    "description" => "text",
    "date_added" => "datetime",
    "status" => ["int"=>11, "default" => 1]
]);

Migration::table("manager", [
    "id" => ["int"=>11, "primary key", "auto_increment"],
    "fullname" => "text",
    "contact" => "text",
    "address" => "text",
    "email" => "text",
    "date_added" => "datetime",
    "status" => ["int"=>11, "default" => 1]
]);

Migration::table("venue", [
    "id" => ["int"=>11, "primary key", "auto_increment"],
    "venue" => "text",
    "location" => "text",
    "manager" => ["int"=>11],
    "date_added" => "datetime",
    "status" => ["int"=>11, "default" => 1]
]);


Migration::table("schedule", [
    "id" => ["int"=>11, "primary key", "auto_increment"],
    "event" => ["int"=>11],
    "date_sched" => "datetime",
    "date_end" => "datetime",
    "customer" => ["int"=>11],
    "venue" => ["int"=>11],
    "customer" => ["int"=>11],
    "status" => ["int"=>11, "default"=>1],
    "date_added" => "datetime"
]);

Migration::table("customer", [
    "id" => ["int"=>11, "primary key", "auto_increment"],
    "name" => ["varchar"=>100],
    "contact" => ["varchar"=>14],
    "address" => "text",
    "email" => ["varchar"=>50],
    "password" => ["varchar"=>50],
    "status"=> ["int"=>11, "default"=>1],
    "type" => ["varchar"=>10,"default"=>"C"],
    "date_added" => "datetime"
]);


Migration::table("system", [
    "id" => ["int"=>11, "primary key", "auto_increment"],
    "key" => "text",
    "value" => "text",
    "status" => ["int"=>11, "default"=>1],
    "date_added" => "timestamp"
]);

Migration::table("orders", [
    "id" => "@primary",
    "userid" => "int",
    "schedule" => "int",
    "package" => "int",
    "theme" => "text",
    "status" => ["int"=>11, "default"=>1],
    "date_added" => "datetime"
]);

Migration::table("package", [
    "id" => "@primary",
    "name" => "varchar",
    "description" => ["varchar" => 200],
    "price" => "float",
    "downpayment" => ["float"=>20, "default"=>0],
    "status" => ["int"=>11, "default"=>1],
    "date_added" => "datetime"
]);

Migration::table("food", [
    "id" => "@primary",
    "name" => "varchar",
    "img" => "mediumblob",
    "description" => "text",
    "status" => ["int"=>11, "default"=>1],
    "date_added" => "datetime"
]);


Migration::table("colors", [
    "int" => "@primary",
    "order" => "int",
    "color" => "varchar",
    "status" => ["int"=>11, "default"=>1]
]);


Migration::table("theme", [
    "id" => "@primary",
    "name" => "varchar",
    "colors" => "text",
    "status" => ["int"=> 11, "default" => 1],
    "date_added" => "datetime"
]);

Migration::table("assign", [
    "id" => "@primary",
    "package" => "int",
    "food" => "int",
    "status" => ["int"=> 11, "default" => 1],
    "date_added" => "datetime"
]);

Migration::table_ts("order", [
    "id" => "@primary",
    "customer" => "int",
    "ordernumber"=> "varchar",
    "schedule" => "int",
    "package" => "int",
    "theme" => "varchar",
    "colors" => "text",
    "paid" => ["int"=>11, "default"=>0],
    "status" => ["int"=>11, "default"=>1],
]);

Migration::table_ts("transaction", [
    "id"=> "@primary",
    "order" => "varchar",
    "type" => "varchar",
    "date" => "datetime",
    "amount" => "float",
    "status" => ["int"=>11, "default"=>1]
]);










?>