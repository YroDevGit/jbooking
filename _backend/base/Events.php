<?php 
namespace Tables;
use Classes\BaseTable;

class Events extends BaseTable {
    
    protected $table = "events";

    protected $fillable = [];

    protected $guarded = [];

    protected $hidden = [];

    protected $timestamps = false;
}
?>