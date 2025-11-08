<?php require_once '../Templates/Header.php'; ?>


<?php 
    require_once '../Public/job.php';
    $j = new Jobs();

    if(isset($_POST['submit']))
    {
        $ji =  $_POST['job_id'];
        $jt = $_POST['job_title'];
        $min = $_POST['min_salary'];
        $max = $_POST['max_salary'];
        $result = $j->create($ji,$jt,$min,$max);
        if($result)
        {
            header('location:../Views/jobs.php');
        }
        else{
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
                    <label for="" class="form-label">Job ID</label>
                    <input
                        type="text"
                        class="form-control"
                        name="job_id"
                        require
                        aria-describedby="helpId"
                        placeholder="Enter Job ID" />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Job Title</label>
                    <input
                        type="text"
                        class="form-control"
                        name="job_title"
                        require
                        aria-describedby="helpId"
                        placeholder="Enter Job title" />
                </div>
                 <div class="mb-3">
                    <label for="" class="form-label">Minimum Salary</label>
                    <input
                        type="text"
                        class="form-control"
                        name="min_salary"
                        require
                        aria-describedby="helpId"
                        placeholder="Enter Minimum Salary" />
                </div>
                 <div class="mb-3">
                    <label for="" class="form-label">Maximum Salary</label>
                    <input
                        type="text"
                        class="form-control"
                        name="max_salary"
                        require
                        aria-describedby="helpId"
                        placeholder="Enter maximum salary" />
                </div>

                <div>
                    <input type="submit" name="submit" value="Add Job" class="btn btn-success text-center text-light">
                </div>

            </form>
        </div>
        <div class="col-4"></div>
    </div>
</div>

<?php require_once '../Templates/Footer.php'; ?>