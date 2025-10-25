<?php 
namespace Tables;
use Classes\BaseTable;

class Department extends BaseTable {
    
    protected $table = "department";

    protected $fillable = [];

    protected $guarded = [];

    protected $hidden = [];

    protected $timestamps = false;
}
?>