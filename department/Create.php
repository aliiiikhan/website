<?php require_once '../Templates/Header.php'; ?>


<?php
require_once '../Public/department.php';

$d = new Department();

if (isset($_POST['submit'])) {
    $dn = $_POST['department_name'];
    $m_id = $_POST['manager_id'];
    $l_id = $_POST['location_id'];
    $result = $d->create($dn,$m_id,$l_id);
    if ($result) {
        header('location:../Views/department.php');
    } else {
        echo '<p class="container bg-danger text-center text-light">Failed TO Store<p>';
    }
}

?>

<div class="container-fluid my-3">
    <div class="row">
        <div class="col-4"></div>
        <div class="col-4">
            <form action="" method="post">
                <div class="mb-3">
                    <label for="" class="form-label">Department Name</label>
                    <input
                        type="text"
                        class="form-control"
                        name="department_name"
                        require
                        aria-describedby="helpId"
                        placeholder="Enter Name" />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Manager ID</label>
                    <select
                        class="form-select form-select-lg"
                        name="manager_id"
                        id="">
                        <option selected>Select one</option>

                        <?php
                                require_once '../Public/Employee.php';
                                $emp = new Employees();
                            $result = $emp->read();
                            while($row = $result->fetch_assoc())
                            {
                                echo '
                                        <option value='.$row['manager_id'].'>'.$row['first_name'].' '.$row['last_name'].'</option> 
                                ';
                            }
                        ?>
                        
                    </select>
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Location ID</label>
                    <select
                        class="form-select form-select-lg"
                        name="location_id"
                        id="">
                        <option selected>Select one</option>

                        <?php
                                require_once '../Public/location.php';
                                $loc = new Location();
                            $result = $loc->read();
                            while($row = $result->fetch_assoc())
                            {
                                echo '
                                        <option value='.$row['location_id'].'>'.$row['city'].'</option> 
                                ';
                            }
                        ?>
                        
                    </select>
                </div>


                <div>
                    <input type="submit" name="submit" value="Add Department" class="btn btn-success text-center text-light">
                </div>

            </form>
        </div>
        <div class="col-4"></div>
    </div>
</div>

<?php require_once '../Templates/Footer.php'; ?>