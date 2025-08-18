<?php 
$iduser = $this->session->userdata("iduser");
$username = $this->session->userdata("username");

$temp_idsoal = $this->uri->segment(4);
$temp_idcheckin = $this->uri->segment(5);

$cek1 = $this->db->query("select a.idkelompoksoal,b.nama as kelompoksoal from 
                          m_masterjawaban a left join m_kelompoksoal b on a.idkelompoksoal=b.id where a.temp_id=$temp_idsoal")->row_array();
$kelompoksoal = $cek1["kelompoksoal"];
$idkelompoksoal = $cek1["idkelompoksoal"];


//last activity 
$dtx = lastUserRecord($iduser);
/*
"dealer"=>$dealer,
                "iddealer"=>$iddealer,
                "idjenisdealer"=>$idjenisdealer,

*/
$iddealer = $dtx["iddealer"];
$idjenisdealer = $dtx["idjenisdealer"];
$idmaindealer = $dtx["idmaindealer"];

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
           
            
            <button id='backtoopsisurvey' class='btn btn-warning  btn-sm'><i class='fa fa-arrow-left'></i> KEMBALI</button>
        </div>
        <div class="card-footer text-muted">
            SISTEM SURVEY INDEPENDENT
        </div>
    </div>
    </div>
</div>



<!-- Cek Soal yang ada -->

<?php
  $body = "<form action='' class='form-horizontal' id='formM7' autocomplete='off' method='post' accept-charset='utf-8'>
  <input type='hidden' name='temp_idsoal' value='$temp_idsoal' />
  <input type='hidden' name='temp_idcheckin' value='$temp_idcheckin' />
  <input type='hidden' name='iddealer' value='$iddealer' />
  <input type='hidden' name='idmaindealer' value='$idmaindealer' />
  <input type='hidden' name='idjenisdealer' value='$idjenisdealer' />
  <input type='hidden' name='idkelompoksoal' value='$idkelompoksoal' />


  <button type='submit' class='btn btn-icon btn-circle btn-success btn-scroll-to-top fade show' ><i class='fa fa-save'></i></button>
  
  ";
  $nopoint = 0;

  //cek m_masterjawaban sdh diinput blm 
  $cekm = $this->db->query("select * from m_masterjawaban a 
                            where a.temp_id=$temp_idsoal 
                            and a.temp_idcheckin=$temp_idcheckin 
                            and a.idmaindealer = $idmaindealer 
                            and a.iddealer = $iddealer
                            and a.idkelompoksoal = $idkelompoksoal
                            ")->row_array();
  $idm_jawaban = $cekm["id"];
  $start = $cekm["start"];

  if($start==""){
    $this->db->where("id",$idm_jawaban);
    $updx = array("start"=>date("Y-m-d H:i:s"));
    $this->db->update("m_masterjawaban",$updx);
  }
  


   $pointsoal = $this->db->query("select a.id,a.idpointsoal,b.idpoint,c.nama from m_jawaban a 
                                  left join m_pointsoal b on a.idpointsoal=b.id 
                                  left join m_subkategorisurvey c on b.idpoint=c.id
                                  where a.temp_id=$temp_idsoal 
                                  and a.temp_idcheckin=$temp_idcheckin 
                                  and a.idmaindealer = $idmaindealer 
                                  and a.iddealer = $iddealer
                                  and a.idkelompoksoal = $idkelompoksoal
                                  and a.isdeleted=0 
                                  group by a.idpointsoal order by a.idpointsoal asc")->result_array();
   foreach($pointsoal as $p){
       $nopoint ++;
     $point = $p["nama"];
     $idpointsoal = $p["idpointsoal"];
     $body .= "<div class='m-b-10 f-s-10 m-t-10'><b class='text-inverse'>$nopoint. $point</b></div>";
     

     $dtsubpoint = $this->db->query("select a.idsubpointsoal,b.nama,b.ytgambar,b.gambar  from m_jawaban a 
                                     left join m_subpointsoal b on a.idsubpointsoal=b.id 
                                     where a.idpointsoal=$idpointsoal 
                                     and a.isdeleted=0  
                                     and a.temp_id=$temp_idsoal 
                                     and a.temp_idcheckin = $temp_idcheckin
                                     and a.idmaindealer = $idmaindealer 
                                     and a.iddealer = $iddealer
                                     and a.idkelompoksoal = $idkelompoksoal
                                     group by a.idsubpointsoal order by a.idsubpointsoal asc")->result_array();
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
             $img = "<img  class='card-img-top' src='$link' alt=''>";
         }else{
             $img = "";
         }

         /*

         */

         $body .= "
                      <!-- gambar -->
                     
                      <div class='card card-outline-danger'>
                        <div class='row'>
                          <div class='col-md-4'>
                            $img
                             <div class='card-block'>
                                <h4 class='card-title m-t-0 m-b-10'>$nopoint$huruf. $subpointsoal</h4>
                             </div>
                          </div>

                          <div class='col-md-8'>
                            <div class='row'>";
                          //Mari Isi Soal dan Jawabannya.
                          $dtsoal = $this->db->query("select a.*  from m_jawaban a 
                                                    where idsubpointsoal=$idsubpointsoal 
                                                    and a.isdeleted=0  
                                                    and a.temp_id=$temp_idsoal 
                                                    and a.temp_idcheckin=$temp_idcheckin 
                                                    and a.idmaindealer = $idmaindealer 
                                                    and a.iddealer = $iddealer
                                                    and a.idkelompoksoal = $idkelompoksoal
                                                    order by idsoal asc")->result_array();
                            $nosub = 0;
                            foreach($dtsoal as $dts){
                            $nosub++;
                            $soal = $dts["soal"];
                            $id = $dts["id"];
                            $idsoal = $dts["idsoal"];
                            $idjawabansoal = $dts["idjawabansoal"];
                            $idelementjawaban = "elemen_".$id;

                            $body .= "<div style='padding-top:5px' class='col-md-12'>
                                      <div id='$idelementjawaban' style='margin-right:10px;margin-left:10px' class='card card-outline-success'>
                                        <ul class='list-group list-group-flush'>
                                            <li class='list-group-item'><b>$nosub. $soal ?</b></li>
                                            
                                            
                                        ";
                                   

                            $dtinputjawaban = $this->db->query("select * from m_pilihanjawaban where isdeleted=0")->result_array();
                           
                            $z = 0;
                            foreach($dtinputjawaban as $di){
                                $z++;

                                $label = $di["label"];
                                $idpilihan = $di["id"];
                                $poin = $di["poin"];
                                $namenya = "opsi_$id";
                                $idjawabannya = "opsi_$idsoal"."_".$z;

                                $checked = "";
                                if($idpilihan==$idjawabansoal){
                                      $checked = "checked";
                                }

                                $body .= "<li class='list-group-item'>
                                            <div class='radio radio-css'>
                                                <input $checked  type='radio' value='$poin' name='$namenya' id='$idjawabannya'>
                                                <label for='$idjawabannya'>$label</label>
                                            </div>
                                          </li>";

                                // $jawaban .="<div class='col-md-4'>
                                //                 <div class='radio radio-css'>
                                //                     <input  type='radio' value='$poin' name='$namenya' id='$idsoalnya'>
                                //                     <label for='$idsoalnya'>$label</label>
                                //                 </div>
                                //             </div>
                                //             ";
                            }

                            $body .= " </ul>
                                      </div>
                                      </div>";
                           


                            // $body .= "<tr>
                            //            <td>$nosub</td>
                            //            <td>$soal</td>
                            //            <td>$jawaban</td>
                            //          </tr>";
                            
                            
                            }

        $body .= "        </div>  
                          </div>
                        </div>
                     </div>
                     <!-- end gambar -->
                   ";



                   
        
     }

   } 

   ?>
                   

   <?php

   $body .= "<div class='row'>
               <div class='col-md-12'>
               <div class='card text-center'>
                <div class='card-header'>
                    Selesai
                </div>
                <div class='card-block'>
                    <h4 class='card-title'>Terima Kasih Telah Mengisi Data Survey</h4>
                    <button  type='submit' class='btn btn-sm btn-primary'>SIMPAN DATA</button>
                </div>
                <div class='card-footer text-muted'>
                   <button id='kembaliundersimpan' type='button' class='btn btn-sm btn-danger'>KEMBALI</button>
                </div>
                </div>
               </div>
                
             </div>
   
   
   </form>";


echo $body;
?>

