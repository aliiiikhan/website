<?php 
    require_once "../Config/Database.php";

    class Department extends Database{
        public function read()
        {
            return $this->con->query("SELECT * FROM departments");
        }
        public function create($dpt_name,$mgr_id,$loc_id)
        {
            $sql = "INSERT INTO departments(department_name,manager_id,location_id) VALUES (?,?,?)";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param('sii',$dpt_name,$mgr_id,$loc_id);
            return $stmt->execute();
        }
    }
?>