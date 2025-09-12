<?php 
namespace Tables;
use Classes\BaseTable;

class Order extends BaseTable {
    
    protected $table = "order";

    protected $fillable = [];

    protected $guarded = [];

    protected $hidden = [];

    protected $timestamps = false;
}
?>