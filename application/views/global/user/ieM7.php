<style>
.btn-group.bootstrap-select select {
width: 1px !important;
}
.select2-container{
    z-index:9999999
}
.form-group{
    height:40px;
}
</style>
<?php
$id = '';
$action = $this->input->post('action');
if ($action == 'edit') {
    $edit = true;
    $id = ($action == 'edit' ? $this->input->post("id") : '');
    $dt = $this->db->query("select a.*,b.level from m_user a
					    	left join m_level b on a.idlevel=b.id
  						    where a.id='$id'")->row_array();
    $judul = 'EDIT MASTER USER - '.scopeInfo($scope);
} else {
    $edit = false;
    $judul = 'TAMBAH MASTER USER - '.scopeInfo($scope);
}

$edit = ($action == 'edit' ? true : false);
$user = ($action == 'edit' ? $dt['user'] : '');
//$jabatan       = ($action=='edit' ? $dt['jabatan']:'');
// $photo = ($action == 'edit' ? $dt['photo'] : '/img/profil/nouser.png');
$photo = ($action == 'edit' ? $dt['photo'] : 'nouser.png');
$password = ($action == 'edit' ? $dt['password'] : '');
$idlevel = ($action == 'edit' ? $dt['idlevel'] : '');
$iddivisi = ($action == 'edit' ? $dt['iddivisi'] : '');
$namadepan = ($action == 'edit' ? $dt['namadepan'] : '');
$namabelakang = ($action == 'edit' ? $dt['namabelakang'] : '');
$email = ($action == 'edit' ? $dt['email'] : '');
$notelp = ($action == 'edit' ? $dt['notelp'] : '');

?>

 <div class="panel panel-<?php echo getPanelColorTheme(); ?>" data-sortable-id="form-stuff-9">
     <!-- begin panel-heading -->
     <div class="panel-heading">
         <div class="panel-heading-btn">
             <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i
                     class="fa fa-expand"></i></a>
             <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i
                     class="fa fa-redo"></i></a>
             <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i
                     class="fa fa-minus"></i></a>
             <a href="javascript:;" id="closeit" class="btn btn-xs btn-icon btn-circle btn-danger" data-dismiss="modal"
                 data-click="panel-remove"><i class="fa fa-times"></i></a>
         </div>
         <h4 class="panel-title"><?php echo $judul; ?></h4>
     </div>
     <div class="panel-body panel-form">
         <?php
        $attr = array('class' => 'form-horizontal', 'id' => 'formM7', 'autocomplete' => 'off');
        echo form_open('', $attr);
?>
         <input type="hidden" name="idM7" id="idM7" value="<?php echo $id; ?>"> <!-- hidden -->
         <input type="hidden" name="action" id="action" value="<?php echo $action; ?>"> <!-- hidden -->
         <input type="hidden" name="scope" id="scope" value="<?php echo $scope; ?>"> <!-- hidden -->
         <br>
         <fieldset>
             <div class="row" style="padding:10px">
                 <div class="col-md-4">
                     <div class="profile_img">
                         <div id="crop-avatar">
                             <img id="gbprofil" width="200px" height="200px" class="img-responsive avatar-view"
                                 src="<?php echo base_url() ."assets/images/lampiran/". $photo; ?> " alt="" title="">
                         </div>
                     </div>
                     <br />
                     <input type="file" class="filestyle" data-input="false" id="updatephoto" name="datafilephoto">
                     <br>
                     Max Size : 2 Mb / Sebelum Upload Crop foto rasio 1:1 dengan resolusi 500x500px
                     <input value="<?php echo $photo ?>" type='text' id='photo' name="photo">
                     <!-- hidden -->
                 </div>
                 <div class="col-md-8">
                     <div class="form-group row m-b-15">
                         <label class="col-form-label col-md-3">Username</label>
                         <div class="col-md-9">
                             <input tabindex="1" required="required" id="user" name="user" value="<?php echo $user ?>"
                                 type="text" class="form-control go" placeholder="Username" data-akhir="T" />
                         </div>
                     </div>

                     <div class="form-group row m-b-15">
                         <label class="col-form-label col-md-3">Nama Depan</label>
                         <div class="col-md-9">
                             <input tabindex="2" required="required" id="namadepan" name="namadepan"
                                 value="<?php echo $namadepan ?>" type="text" class="form-control go"
                                 placeholder="Nama Depan" data-akhir="T"/>
                         </div>
                     </div>

                     <div class="form-group row m-b-15">
                         <label class="col-form-label col-md-3">Nama Belakang</label>
                         <div class="col-md-9">
                             <input tabindex="2" required="required" id="namabelakang" name="namabelakang"
                                 value="<?php echo $namabelakang ?>" type="text" class="form-control go"
                                 placeholder="Nama Belakang" data-akhir="T"/>
                         </div>
                     </div>

                     <div class="form-group row m-b-15">
                         <label class="col-form-label col-md-3">Email</label>
                         <div class="col-md-9">
                             <input tabindex="3" id="email" name="email"
                                 value="<?php echo $email ?>" type="email" class="form-control go"
                                 placeholder="Email" data-akhir="T"/>
                         </div>
                     </div>


                     <div class="form-group row m-b-15">
                         <label class="col-form-label col-md-3">Level</label>
                         <div class="col-md-9">
                             <select tabindex="4" required="required" style="width: 100%" name="idlevel" id="idlevel"
                                 class="select2 form-control " data-akhir="T">
                                 <option value=''></option>
                                 <?php
                                 $idaplikasi = getIdAplikasi();
                                 $query= "select * from m_level where isdeleted=0 and idaplikasi='$idaplikasi'";
                           
                                    $dtlevel = $this->db->query($query);
                                        foreach ($dtlevel->result_array() as $l) {
                                                $idl = $l['id'];
                                                $dlevel = $l['level'];
                                                $gas = ($idl == $idlevel) ? "selected" : "";
                                                echo "<option value='$idl' $gas>$dlevel</option>";
                                        }
                                    ?>
                             </select>
                         </div>
                     </div>

                     <!-- <div class="form-group row m-b-15">
                         <label class="col-form-label col-md-3">Lokasi</label>
                         <div class="col-md-9">
                             <select tabindex="4" required="required" style="width: 100%" name="iddivisi" id="iddivisi"
                                 class="select2 form-control " data-akhir="T">
                                 <option value=''></option>
                                 <?php
                                    $dtlokasi = $this->db->query("select id,name as text from divisi where isdeleted=0")->result_array();
                                    // $dtlokasi = $this->db->query($query);
                                    foreach ($dtlokasi as $lok) {

                                            $idl  = $lok['id'];
                                            $text = $lok['text'];
                                            $gas  = ($idl == $iddivisi) ? "selected" : "";
                                            echo "<option value='$idl' $gas>$text</option>";
                                    }
                                    ?>
                             </select>
                         </div>
                     </div> -->


                     <?php
			$need = ($action == 'edit') ? '' : "required='required'";
			if ($action == 'edit') {
			?>
                     <div class="form-group row m-b-15">
                         <label class="col-form-label col-md-3">Password Lama</label>
                         <div class="col-md-9">
                             <input tabindex="4" <?php echo $need; ?> id="oldpassword" name="oldpassword" value=""
                                 type="password" class="go form-control " placeholder="Password Lama" data-akhir="T" />
                         </div>
                     </div>

                     <?php
            }
            ?>
                     <div class="form-group row m-b-15">
                         <label class="col-form-label col-md-3">Password</label>
                         <div class="col-md-9">
                             <input tabindex="5" <?php echo $need; ?> id="password" name="password" value=""
                                 type="password" class="go form-control " placeholder="Password" data-akhir="T" />
                         </div>
                     </div>

                     <div class="form-group row m-b-15">
                         <label class="col-form-label col-md-3">Re Password</label>
                         <div class="col-md-9">
                             <input tabindex="6" <?php echo $need; ?> id="repassword" name="repassword" value=""
                                 type="password" class="go form-control " placeholder="Input Ulang Password" data-akhir="Y"/>
                         </div>
                     </div>

                 </div>
                 </div>
                 <div class="row">
                     
                     <button style="margin-left:20px;margin-right:20px" class="pull-right btn btn-danger btn-md"
                         data-dismiss="modal" type="button"><i class="ion-arrow-right-b"></i>[Esc] Batal</button>
                         <button class="pull-right btn btn-primary btn-md" id="btM7" type="submit"><i
                             class="ion-arrow-right-b"></i>[F2] Simpan</button>
                 </div>
                 

         </fieldset>
         </form>
     </div>
 </div>

 <script>
 $('#idlevel').select2({
              placeholder: 'Pilih Level',
              allowClear: true
          });
 $('#iddivisi').select2({
              placeholder: 'Pilih Divisi',
              allowClear: true
          });

          $("#modalM7").on("shown.bs.modal", function() {
		setTimeout(function() {
			$("#user").focus();
		}, 200);
	});        
 </script>