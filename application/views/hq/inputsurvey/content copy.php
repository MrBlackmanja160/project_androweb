<?php 
$iduser = $this->session->userdata("iduser");
$username = $this->session->userdata("username");

$temp_idsoal = $this->uri->segment(4);
$temp_idcheckin = $this->uri->segment(5);

$cek1 = $this->db->query("select a.idkelompoksoal,b.nama as kelompoksoal from m_masterjawaban a left join m_kelompoksoal b on a.idkelompoksoal=b.id where a.temp_id=$temp_idsoal")->row_array();
$kelompoksoal = $cek1["kelompoksoal"];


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
            <h4 class="card-title"><?php echo $dtx["log"]; ?> </h4>
            <p class="card-text">Survey <b><?php echo $kelompoksoal; ?></b></p>
           
            
            <a href='javascript:history.back()' class='btn btn-warning  btn-sm'><i class='fa fa-arrow-left'></i> KEMBALI</a>
        </div>
        <div class="card-footer text-muted">
            SISTEM SURVEY INDEPENDENT
        </div>
    </div>
    </div>
</div>

<div class="row">
<div class="col-md-12">

<!-- Cek Soal yang ada -->
<div class='table-responsive'>
<table class='table table-bordered widget-table widget-table-rounded' data-id='widget'>
<!-- <thead>
    <tr>
        <th>Point</th>
    </tr>
</thead> -->
<tbody>
<?php
  $body = "";
  $nopoint = 0;

   $pointsoal = $this->db->query("select a.id,a.idpointsoal,b.idpoint,c.nama from m_jawaban a left join m_pointsoal b on a.idpointsoal=b.id 
                                  left join m_subkategorisurvey c on b.idpoint=c.id
                                  where a.temp_id=$temp_idsoal and a.isdeleted=0 group by a.idpointsoal")->result_array();
   foreach($pointsoal as $p){
       $nopoint ++;
     $point = $p["nama"];
     $idpointsoal = $p["idpointsoal"];
     $body .= "<tr> 
                <td col><h4 class='widget-table-title'>$nopoint. $point</h4></td>
              </tr>
              ";

     $dtsubpoint = $this->db->query("select a.idsubpointsoal,b.nama,b.ytgambar,b.gambar  from m_jawaban a 
                                     left join m_subpointsoal b on a.idsubpointsoal=b.id 
                                     where a.idpointsoal=$idpointsoal and a.isdeleted=0  
                                     and a.temp_id=$temp_idsoal 
                                     group by a.idsubpointsoal")->result_array();
    // echo $this->db->last_query(); 
    $indexabjad = indexAbjad();
    $urut = -1;
    foreach($dtsubpoint as $ds){
        $urut ++;
        $huruf = $indexabjad["$urut"];

         $subpoint = $ds["nama"];
         $idsubpointsoal = $ds["idsubpointsoal"];
         $ytgambar = $ds["ytgambar"];
         $gambar = $ds["gambar"];
         $subpointsoal = $ds["nama"];
         if($ytgambar=="1"){
             $link = base_url()."/assets/images/lampiran/".$gambar;
             $img = "<img width='' class='card-img-top' src='$link' alt=''>";
         }else{
             $img = "";
         }

         $body .= "<tr>
                    <td>
                      <div class='row'>
                        <div class='col-md-4' >
                            <div class='card'>
                              
                                <div class='card-block'>
                                    <h4 style='font-size:12px' class='widget-table-title'>$huruf. $subpointsoal</h4>
                                </div>
                                $img
                            </div>
                        </div>
                        <div class='col-md-8'>
                        ";

        
        
         $body .= "<table class='table table-bordered widget-table widget-table-rounded' data-id='widget'>
                            <thead>
                                <tr>
                                    <th style='width:30px'>No</th>
                                    <th style='width:300px'>Pertanyaan</th>
                                    <th>Jawaban</th>
                                </tr>
                            </thead>
                            <tbody>
                    ";

                    $dtsoal = $this->db->query("select a.*  from m_jawaban a 
                                                where idsubpointsoal=$idsubpointsoal and a.isdeleted=0  
                                                and a.temp_id=$temp_idsoal ")->result_array();
                    $nosub = 0;
                    foreach($dtsoal as $dts){
                        $nosub++;
                        $soal = $dts["soal"];
                        $idsoal = $dts["idsoal"];
                        $idjawabansoal = $dts["idjawabansoal"];

                        $dtinputjawaban = $this->db->query("select * from m_pilihanjawaban where isdeleted=0")->result_array();
                        $jawaban = "<div class='row'>";
                        $z = 0;
                         foreach($dtinputjawaban as $di){
                             $z++;
                             $label = $di["label"];
                             $poin = $di["poin"];
                             $namenya = "opsi_$idsoal";
                             $idsoalnya = "opsi_$idsoal"."_".$z;

                             $jawaban .="<div class='col-md-4'>
                                            <div class='radio radio-css'>
                                                <input  type='radio' value='$poin' name='$namenya' id='$idsoalnya'>
                                                <label for='$idsoalnya'>$label</label>
                                            </div>
                                        </div>
                                        ";
                         }
                        $jawaban .= "</div>
                        ";


                        $body .= "<tr>
                                   <td>$nosub</td>
                                   <td>$soal</td>
                                   <td>$jawaban</td>
                                 </tr>";
                        
                        
                    }
         $body .="        </tbody>
                    </table>
                  ";
         $body .=        "</div>
                      </row>
                    <td>
                  </tr>
                  ";
     }

   } 
echo $body;
?>
</tbody>
</table>
</div>

</div>

</div>