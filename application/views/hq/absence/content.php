<?php
$iduser    = $this->session->userdata("iduser");
$idjabatan = $this->session->userdata("idjabatan");
$username  = $this->session->userdata("username");

$data = getTeam($idjabatan, $iduser);

//last activity 
// $dtx = lastUserRecord($iduser);
// print_r($dtx);

?>

<link rel="stylesheet" href="<?= base_url('assets/leafletmap/leaflet/leaflet.css') ?>">
<script src="<?= base_url('assets/leafletmap/leaflet/leaflet.js') ?>"></script>
<script src="<?= base_url('assets/leafletmap/leaflet/esri-leaflet.js') ?>"></script>

<!-- Leaflet full screen control -->
<script src="<?= base_url('assets/leafletmap/leaflet/leaflet-fullscreen/Control.FullScreen.js') ?>"></script>
<link rel="stylesheet" href="<?= base_url('assets/leafletmap/leaflet/leaflet-fullscreen/Control.FullScreen.css') ?>">

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                USER INFORMATION
            </div>
            <div class="card-block">
                <!-- <input type="hidden" id="namadealer" value="<?php echo $dtx["dealer"]; ?>" /> -->

                <div class="note note-success  m-b-15" style='margin-left:15px;margin-right:15px'>
                    <div class="note-icon"><i class="fa fa-lightbulb"></i></div>
                    <div class="note-content text-left">
                        <h4><b>Hai.. <?php echo $this->session->userdata("namadepan") . " " . $this->session->userdata("namabelakang"); ?></b></h4>
                        <p>
                           Satu-satunya cara untuk melakukan pekerjaan hebat adalah mencintai apa yang Anda lakukan. (Steve Jobs)
                        </p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                    <div class="row">
                            <div class="col-md-12">
                                <div class="card-block">
                                    <div class="note note-success  m-b-10">
                                    <table class="table table-borderless m-b-0 text-left">
                                    <thead>
                                        <tr>
                                            <th>Info</th>
                                            <th>Description</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr >
                                            <td>Nama</td>
                                            <td><b><?php echo $this->session->userdata("namadepan") . " " . $this->session->userdata("namabelakang"); ?></b></td>
                                        </tr>
                                        <tr>
                                            <td>Jabatan</td>
                                            <td><b><?php echo $this->session->userdata("jabatan"); ?></b></td>
                                        </tr>
                                        <tr>
                                            <td>Team Leader</td>
                                            <td><b><?php echo $data["teamleader"]; ?></b></td>
                                        </tr>
                                        <tr>
                                            <td>Area</td>
                                            <td><b><?php echo $data["area"] . "( " . $data["areasalesmanager"] . " )" ?></b></td>
                                        </tr>
                                        <tr>
                                            <td>Regional</td>
                                            <td><b><?php echo $data["regional"] . "( " . $data["regionalsalesmanager"] . " )" ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                                    </div>

                                </div>
                              
                            </div>

                        </div>
                        <div class="row">
                        <div class="col-md-12" style='margin-left:15px'>
                        <div class="alert alert-danger fade show m-b-0" style="margin-right:30px">
                            <span class="close" data-dismiss="alert">×</span>
                            <strong>Check!</strong>
                            Jika Titik Lokasi Tidak Sesuai, Silakan Refresh Halaman <button class='btn btn-xs btn-danger' id='reloadHalaman'>Reload Halaman</button>.
                        </div>
                        <div style='height:300px;margin-right:30px' id="map">

                        </div>
                    </div>
                        </div>
                       
                        <div class="row">
                            <div class="col-md-12">
                                <?php
                                $temp_id_tabel   = $this->master["temp_id_tabel"];
                                $ie_item         = getIEItem($temp_id_tabel, "all", 1);

                                $ie_item[1]["customquery"] = "select a.id,a.nama as text from m_toko a where a.isdeleted=0";

                                $iduser          = $this->session->userdata("iduser");
                                $temp_idcheckin  = checkTempIdLog($iduser);
                                $attribut        = array("master_tabel" => "m_log", "temp_id" => $temp_idcheckin, "action" => "edit");
                                $infoLog         = infoLog($temp_idcheckin,$this->session->userdata("iduser"));
                                $status_check_in = $infoLog["status_check_in"];
                                
                                if($status_check_in=="T"){
                                      echo form_checkin($ie_item,$temp_idcheckin,$attribut);
                                }else{
                                      echo form_checkout($ie_item,$temp_idcheckin,$attribut,$infoLog);
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
           
            </div>

        </div>
    </div>
</div>