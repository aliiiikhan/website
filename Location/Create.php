<?php require_once '../Templates/Header.php'; ?>


<?php
require_once '../Public/location.php';

$loc = new Location();

if (isset($_POST['submit'])) {
    $str = $_POST['street_address'];
    $pc = $_POST['postal_code'];
    $c = $_POST['city'];
    $st = $_POST['state_province'];
    $c_id = $_POST['country_id'];
    $result = $loc->create($str,$pc,$c,$st,$c_id);
    if ($result) {
        header('location:../Views/location.php');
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
                    <label for="" class="form-label">Street Address</label>
                    <input
                        type="text"
                        class="form-control"
                        name="street_address"
                        require
                        aria-describedby="helpId"
                        placeholder="Enter Adress" />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Postal Code</label>
                    <input
                        type="text"
                        class="form-control"
                        name="postal_code"
                        require
                        aria-describedby="helpId"
                        placeholder="Enter Postal Code" />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">City</label>
                    <input
                        type="text"
                        class="form-control"
                        name="city"
                        require
                        aria-describedby="helpId"
                        placeholder="Enter your City" />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">State Province</label>
                    <input
                        type="text"
                        class="form-control"
                        name="state_province"
                        require
                        aria-describedby="helpId"
                        placeholder="Enter your Province" />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Country ID</label>
                    <select
                        class="form-select form-select-lg"
                        name="country_id"
                        id="">
                        <option selected>Select one</option>

                        <?php
                                require_once '../Public/Countries.php';
                                $c = new Countries();
                            $result = $c->read();
                            while($row = $result->fetch_assoc())
                            {
                                echo '
                                        <option value='.$row['country_id'].'>'.$row['country_name'].'</option> 
                                ';
                            }
                        ?>
                        
                    </select>
                </div>
                <div>
                    <input type="submit" name="submit" value="Add Location" class="btn btn-success text-center text-light">
                </div>

            </form>
        </div>
        <div class="col-4"></div>
    </div>
</div>

<?php require_once '../Templates/Footer.php'; ?>