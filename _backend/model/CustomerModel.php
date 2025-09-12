<?php 
namespace Models;

use Tables\Customer;

class customerModel{
    
    public function __construct() {
        // Constructor code here
        // You can initialize properties or perform setup tasks
    }


    static function test(){
        echo 'Hello CodeTazer user. This is model file';
    }

    static function add($customer){
        return Customer::create($customer);
    }



}
?>