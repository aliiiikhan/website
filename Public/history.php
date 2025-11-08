<?php

    require_once '../Config/Database.php';

    class History extends Database{

        public function read(){
            return $this->con->query("SELECT * FROM job_history");
        }
    }

?>