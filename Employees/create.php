<?php require_once '../Templates/Header.php'; ?>


<?php
require_once '../Public/Employee.php';

$emp = new Employees();

if (isset($_POST['submit'])) {
    $fn = $_POST['first_name'];
    $ln = $_POST['last_name'];
    $e = $_POST['email'];
    $ph = $_POST['phone'];
    $jd = $_POST['job_id'];
    $s = $_POST['salary'];
    $c = $_POST['commission'];
    $m_id = $_POST['manager_id'];
    $d_id = $_POST['department_id'];
    $result = $emp->create($fn,$ln,$e,$ph,$jd,$s,$c,$m_id,$d_id);
    if ($result) {
        header('location:../Views/Employee.php');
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
                    <label for="" class="form-label">First Name</label>
                    <input
                        type="text"
                        class="form-control"
                        name="first_name"
                        require
                        aria-describedby="helpId"
                        placeholder="Enter First Name" />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Last Name</label>
                    <input
                        type="text"
                        class="form-control"
                        name="last_name"
                        require
                        aria-describedby="helpId"
                        placeholder="Enter last Name" />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Email</label>
                    <input
                        type="text"
                        class="form-control"
                        name="email"
                        require
                        aria-describedby="helpId"
                        placeholder="Enter email" />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Phone Number</label>
                    <input
                        type="text"
                        class="form-control"
                        name="phone"
                        require
                        aria-describedby="helpId"
                        placeholder="Enter Phone Number" />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Job ID</label>
                    <select
                        class="form-select form-select-lg"
                        name="job_id"
                        id="">
                        <option selected>Select one</option>

                        <?php
                                require_once '../Public/job.php';
                                $j = new Jobs();
                            $result = $j->read();
                            while($row = $result->fetch_assoc())
                            {
                                echo '
                                        <option value='.$row['job_id'].'>'.$row['job_title'].'</option> 
                                ';
                            }
                        ?>
                        
                    </select>
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Salary</label>
                    <input
                        type="text"
                        class="form-control"
                        name="salary"
                        require
                        aria-describedby="helpId"
                        placeholder="Enter Salary" />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Commission</label>
                    <input
                        type="text"
                        class="form-control"
                        name="commission"
                        require
                        aria-describedby="helpId"
                        placeholder="Enter Commission" />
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
                    <label for="" class="form-label">Department ID</label>
                    <select
                        class="form-select form-select-lg"
                        name="department_id"
                        id="">
                        <option selected>Select one</option>

                        <?php
                                require_once '../Public/department.php';
                                $dpt = new Department();
                            $result = $dpt->read();
                            while($row = $result->fetch_assoc())
                            {
                                echo '
                                        <option value='.$row['department_id'].'>'.$row['department_name'].'</option> 
                                ';
                            }
                        ?>
                        
                    </select>
                </div>


                <div>
                    <input type="submit" name="submit" value="Add Employee" class="btn btn-success text-center text-light">
                </div>

            </form>
        </div>
        <div class="col-4"></div>
    </div>
</div>

<?php require_once '../Templates/Footer.php'; ?>