<?php 
session_start();
// Prevent browser caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (isset($_SESSION['role']) && isset($_SESSION['id']) && $_SESSION['role'] == "admin") {
    include "DB_connection.php";
    include "app/Model/User.php";

    $users = get_all_users($conn); 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Vehicle</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include "inc/header.php" ?>
    <div class="body">
        <?php include "inc/nav.php" ?>
        <section class="section-1">
            <h3 class="title">Vehicle Information</h3>

            <form class="form-1 two-col-form" method="POST" action="app/add-vehicle.php">

                <?php if(isset($_GET['error'])) {?>
                    <div class="danger"><?php echo stripcslashes($_GET['error']); ?></div>
                <?php } ?>

                <?php if(isset($_GET['success'])) {?>
                    <div class="success"><?php echo stripcslashes($_GET['success']); ?></div>
                <?php } ?>

                <div class="progress-container">
                    <div id="progress-bar"></div>
                </div>

                <div class="form-container">
                    <div class="form-grid">

                        <div class="form-step active">

                <div class="row">
                    <div class="input-holder">
                        <label>Registration Number</label>
                        <input type="text" name="veh_reg" class="input-1" placeholder="Enter Vehicle Registration number">
                    </div>
                    <div class="input-holder">
                        <label>Chassis Number / VIN</label>
                        <input type="text" name="veh_chassis" class="input-1" placeholder="Enter Chassis Number / VIN">
                    </div>
                </div>

                <br><br>

                <div class="row">
                    <div class="input-holder">
                        <label>Vehicle Model</label>
                        <input type="text" name="veh_model" class="input-1" placeholder="Enter Vehicle Model">
                    </div>
                    <div class="input-holder">
                        <label>Vehicle Type</label>
                        <select name="veh_type" class="input-1">
                            <option value="0">Select Vehicle Type</option>
                            <option>SUV</option>
                            <option>Truck</option>
                            <option>Bus</option>
                            <option>Sedan</option>
                        </select>
                    </div>
                </div>

                <br><br>

                <div class="row">
                    <div class="input-holder">
                        <label>Vehicle Color</label>
                        <input type="text" name="veh_color" class="input-1" placeholder="Enter Vehicle Color">
                    </div>
                    <div class="input-holder">
                        <label>Year of Manufacture</label>
                        <input type="text" name="veh_year" class="input-1" placeholder="Enter Year of Manufacture">
                    </div>
                </div>

                <br><br>

                <div class="row">
                    <div class="input-holder">
                        <label>Fuel Type</label>
                        <select name="fuel_type" class="input-1">
                            <option value="0">Select Fuel Type</option>
                            <option>Petrol</option>
                            <option>Diesel</option>
                        </select>
                    </div>
                    <div class="input-holder">
                        <label>Mileage</label>
                        <input type="text" name="veh_mileage" class="input-1" placeholder="Enter Mileage">
                    </div>
                </div>

                <br><br>

                <button type="button" class="edit-btn next-btn">Next</button>
            </div>

                        <div class="form-step">
                        <div class="row">
                        <div class="input-holder">
                        <label>Date of Registration</label>
                        <input type="date" name="date_reg" class="input-1">
                    </div>
                    <div class="input-holder">
                        <label>Insurance Company</label>
                        <input type="text" name="ins_comp" class="input-1">
                    </div>
                </div>

<br><br>

                    <div class="row">
                    <div class="input-holder">
                        <label>Policy Number</label>
                        <input type="text" name="pol_num" class="input-1">
                    </div>
                    <div class="input-holder">
                        <label>Expiry Date</label>
                        <input type="date" name="exp_date" class="input-1">
                    </div>
                </div>

<br><br>

                        <div class="row">
                            <div class="input-holder">
                                <label>Roadworthy Certification Date</label>
                                <input type="date" name="road_cert_date" class="input-1">
                            </div>
                            <div class="input-holder">
                                <label>Roadworthy Expiry Date</label>
                                <input type="date" name="road_exp_date" class="input-1">
                            </div>
                        </div>

<br><br>

                                <button type="button" class="edit-btn prev-btn">Back</button>
                            <button type="button" class="edit-btn next-btn">Next</button>
                        </div>

                        <div class="form-step">
                        <div class="row">
                        <div class="input-holder">
                        <label>Last Service Date</label>
                        <input type="date" name="last_service" class="input-1">
                    </div>
                    <div class="input-holder">
                        <label>Next Service Due</label>
                        <input type="date" name="next_service" class="input-1">
                    </div>
                </div>

<br><br>

        <div class="row">
                        <div class="input-holder">
                        <label>Vehicle Status/Availability</label>
                        <select name="veh_status" class="input-1">
                            <option value="0">Select Vehicle Status</option>
                            <option>Active</option>
                            <option>Under Maintenance</option>
                            <option>Out of Service</option>
                            <option>Disposed</option>
                        </select>
                    </div>
                </div>

<br><br>

                                <button type="button" class="edit-btn prev-btn">Back</button>
                            <button type="button" class="edit-btn next-btn">Next</button>
                        </div>

                        <div class="form-step">
                        <div class="row">
                         <div class="input-holder">
                        <label>Department</label>
                        <select name="department" class="input-1">
                            <option value="0">Select Vehicle Department</option>
                            <option>HR</option>
                            <option>Accounts</option>
                            <option>Sales</option>
                            <option>NSD</option>
                            <option>NLD</option>
                            <option>Marketing</option>
                            <option>IT</option>
                            <option>Service</option>
                        </select>
                    </div>
                     <div class="input-holder">
                        <label>Location</label>
                        <select name="loc" class="input-1">
                            <option value="0">Select Vehicle Location</option>
                            <option>Accra Branch</option>
                            <option>Motorway Branch</option>
                            <option>Legon Branch</option>
                            <option>Tema Branch</option>
                            <option>Kumasi Branch</option>
                            <option>Tarkwa Branch</option>
                            <option>Takoradi Branch</option>
                            <option>Tamale Branch</option>
                        </select>
                    </div>
                </div>

<br><br>

                            <div class="input-holder">
                                <label>Assigned To</label>
                                <select name="assigned_to" class="input-1">
                                    <option value="0">Select Employee</option>
                                    <?php if ($users != 0) { 
                                        foreach ($users as $user) { ?>
                                            <option value="<?= $user['id'] ?>"><?= $user['full_name'] ?></option>
                                    <?php } } ?>
                                </select>
                            </div>

                            <br><br>

                            <button type="button" class="edit-btn prev-btn">Back</button>
                            <button type="submit" class="edit-btn">Submit</button>
                        </div>

                    </div>
                </div>
            </form>
        </section>
    </div>

<script type="text/javascript">
const steps = document.querySelectorAll(".form-step");
const nextBtns = document.querySelectorAll(".next-btn");
const prevBtns = document.querySelectorAll(".prev-btn");
const progressBar = document.getElementById("progress-bar");

let currentStep = 0;

nextBtns.forEach(btn => {
  btn.addEventListener("click", () => {
    steps[currentStep].classList.remove("active");
    steps[currentStep].classList.add("slide-left");

    currentStep++;

    steps[currentStep].classList.add("active");
    steps[currentStep].classList.remove("slide-right");

    updateProgress();
  });
});

prevBtns.forEach(btn => {
  btn.addEventListener("click", () => {
    steps[currentStep].classList.remove("active");
    steps[currentStep].classList.add("slide-right");

    currentStep--;

    steps[currentStep].classList.add("active");
    steps[currentStep].classList.remove("slide-left");

    updateProgress();
  });
});

function updateProgress() {
  const percent = (currentStep / (steps.length - 1)) * 100;
  progressBar.style.width = percent + "%";
}

var active = document.querySelector("#navList li:nth-child(3)");
active.classList.add("active");
</script>
</body>
</html>

<?php 
} else { 
    $em = "First Login";
    header("Location: index.php?error=$em");
    exit();
} 
?>
