<?php 
    namespace Tables;
    use Classes\BaseTable;

    class Tbl_attendance extends BaseTable{
        
        protected $table = "tbl_attendance";

        protected $fillable = [];

        protected $guarded = [];

        protected $hidden = [];

        protected $timestamps = false;

    }
?>