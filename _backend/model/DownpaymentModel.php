<?php 
namespace Models;

class downpaymentModel{
    
    public function __construct() {
        // Constructor code here
        // You can initialize properties or perform setup tasks
    }


    static function test(){
        echo 'Hello CodeTazer user. This is model file';
    }

    static function calculate($price , $percent=20){
        $downpayment = $price / 100;
        $downpayment = $downpayment * $percent;
        return $downpayment;
    }


}
?>