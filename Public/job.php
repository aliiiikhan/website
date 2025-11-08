<?php

    require_once '../Config/Database.php';

    class Jobs extends Database{

        public function read(){
            return $this->con->query("SELECT * FROM jobs");
        }
        public function create($j_id,$j_title,$min,$max)
        {
            $sql = "INSERT INTO jobs(job_id,job_title,min_salary,max_salary) VALUES (?,?,?,?)";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param('ssii',$j_id,$j_title,$min,$max);
            return $stmt->execute();
        }
    }

?>