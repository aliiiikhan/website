<?php

    require_once '../Config/Database.php';

    class Employees extends Database{

        public function read(){
            return $this->con->query("SELECT * FROM employees");
        }
        public function create($f_name,$l_name,$email,$num,$j_id,$sal,$com,$mgr_id,$dpt_id)
        {
            $sql = "INSERT INTO employees(first_name,last_name,email,phone_number,job_id,salary,commission_pct,manager_id,department_id) VALUES (?,?,?,?,?,?,?,?,?)";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param('sssssddii',$f_name,$l_name,$email,$num,$j_id,$sal,$com,$mgr_id,$dpt_id);
            return $stmt->execute();
        }
    }

?>