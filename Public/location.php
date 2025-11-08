<?php

    require_once '../Config/Database.php';

    class Location extends Database{

        public function read(){
            return $this->con->query("SELECT * FROM locations");
        }
        public function create($str_address,$p_code,$city,$st_province,$c_id)
        {
            $sql = "INSERT INTO locations(street_address,postal_code,city,state_province,country_id) VALUES (?,?,?,?,?)";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param('sssss',$str_address,$p_code,$city,$st_province,$c_id);
            return $stmt->execute();
        }
    }

?>