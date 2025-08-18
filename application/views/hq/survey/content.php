<?php 
$iduser = $this->session->userdata("iduser");
$username = $this->session->userdata("username");

//last activity 
$dtx = lastUserRecord($iduser);
// print_r($dtx);

?>

<div class="row">
    <div class="col-md-12">
    <div class="card text-center">
        <div class="card-header">
            Username : <?php echo $username; ?>
        </div>
        <div class="card-block">
            <input type="hidden" id="namadealer" value="<?php echo $dtx["dealer"]; ?>" />
            <h4 class="card-title"><?php echo $dtx["log"]; ?> </h4>
            <p class="card-text">Jenis Dealer <b><?php echo $dtx["jenisdealer"]; ?></b></p>
            <p class="card-text">Main Dealer <b><?php echo $dtx["maindealer"]; ?></b></p>
            <p class="card-text">Check In <b><?php echo $dtx["time"]; ?></b></p>
            <button id="<?php echo $dtx["id_check"]; ?>" class="<?php echo $dtx["class_button"]; ?>"><?php echo $dtx["btn_check"]; ?></button>
        </div>
        <div class="card-footer text-muted">
            SISTEM SURVEY INDEPENDENT
        </div>
    </div>
    </div>
</div>

<div class="row">
<div class="col-md-12">
<div class="card-group">
        <!-- begin card -->
        <div class="card">
            <img class="card-img-top" src="../assets/img/gallery/gallery-1.jpg" alt="">
            <div class="card-block">
                <h4 class="card-title m-t-0 m-b-10">H1 Premises</h4>
                <p class="card-text">Input Survey untuk H1 Premises.</p>
                <button data-temp_idcheckin="<?php echo $dtx["temp_id"]; ?>" data-temp_id="<?php echo $dtx["temp_idH1Premise"] ?>" <?php echo $dtx["enableH1Premise"]; ?> class="btn btn-md btn-<?php echo $dtx["classH1Premise"]; ?> goinputsurvey">INPUT SURVEY</button>
            </div>
        </div>
        <!-- end card -->
        <!-- begin card -->
        <div class="card" style='cursor:pointer'>
            <img class="card-img-top" src="../assets/img/gallery/gallery-7.jpg" alt="Card image cap">
            <div class="card-block">
                <h4 class="card-title">H1 Process</h4>
                <p class="card-text">Input Survey untuk H1 Process.</p>
                <button data-temp_idcheckin="<?php echo $dtx["temp_id"]; ?>" data-temp_id="<?php echo $dtx["temp_idH1Process"] ?>" <?php echo $dtx["enableH1Process"]; ?> class="btn btn-md btn-<?php echo $dtx["classH1Process"]; ?> goinputsurvey">INPUT SURVEY</button>
            </div>
        </div>
        <!-- end card -->
        <!-- begin card -->
        <div class="card" style='cursor:pointer'>
            <img class="card-img-top" src="../assets/img/gallery/gallery-8.jpg" alt="Card image cap">
            <div class="card-block">
                <h4 class="card-title">H23 Premises</h4>
                <p class="card-text">Input Survey untuk H23 Premises.</p>
                <button  data-temp_idcheckin="<?php echo $dtx["temp_id"]; ?>" data-temp_id="<?php echo $dtx["temp_idH23Premise"] ?>"  <?php echo $dtx["enableH23Premise"]; ?> class="btn btn-md btn-<?php echo $dtx["classH23Premise"]; ?> goinputsurvey">INPUT SURVEY</button>
            </div>
        </div>
        <!-- end card -->
        <!-- begin card -->
        <div class="card" style='cursor:pointer'>
            <img class="card-img-top" src="../assets/img/gallery/gallery-9.jpg" alt="Card image cap">
            <div class="card-block">
                <h4 class="card-title">H23 Process</h4>
                <p class="card-text">Input Survey untuk H23 Process.</p>
                <button data-temp_idcheckin="<?php echo $dtx["temp_id"]; ?>" data-temp_id="<?php echo $dtx["temp_idH23Process"] ?>"  <?php echo $dtx["enableH23Process"]; ?> class="btn btn-md btn-<?php echo $dtx["classH23Process"]; ?> goinputsurvey">INPUT SURVEY</button>
            </div>
        </div>
        <!-- end card -->
    </div>
</div>

</div>