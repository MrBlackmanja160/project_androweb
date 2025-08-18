<?php
class Model_authpenta extends CI_Model{

    function login($nip)
    {
        $Lanjut = true;
        $Sukses = "Y";
        $Pesan  = "Berhasil";

        $pilihScope = "Y";
        $scope = "";
        $iddivisi = "";


        // $secret="6LftCeoUAAAAAAsze-z3_NMiiFr4zTJzOfKIF9ZZ";
        // $response=$_POST["recaptcha"];

        // $verify=file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$secret}&response={$response}");
        // $captcha_success=json_decode($verify);

        // if ($captcha_success->success==false) {
        // //This user was not verified by recaptcha.
        // $Lanjut = false;    
        // $Sukses = "T";
        // $Pesan = "Silakan Check Captcha";

        // }
        // else if ($captcha_success->success==true) {
        //     $Lanjut = true;

        // }

     

        if($Lanjut){
            $chek=  $this->db->get_where('dbo_sysdb_pns',array('nip_baru'=>$nip));
            
            if($chek->num_rows()==0){
                $Sukses="T";
                $Lanjut = false;
                $Pesan = "NIP Tidak Ditemukan";
            }
        }

if($Lanjut){
    $level      = "PNS";
            $dtlevel    = getIdLevel($level);
            $idlevel    = $dtlevel["id"];
            $iduser     = $nip;

            $pilihScope = "T";
            $scope = "hq";
            $iddivisi = "d471bd4b-cc93-11e9-bd1b-4cedfb2c8d58";// manuk $data["iddivisi"];

            $dtuser = $chek->row_array();

            $session = array("iddivisi"=>$iddivisi,
                             "level" => $level,
                             "idlevel" => $idlevel,
                             "scope" => $scope,
                             "iduser" => $iduser,
                             "statuslogin" => "oke",
                             "username" => $dtuser["pns_pnsnam"]
                             
             );


             $date = date("Y-m-d H:i:s");

             $this->db->query("update dbo_sysdb_pns set last_login='$date' where nip_baru='$iduser'");
              $this->session->set_userdata($session);

            //Contoh :
            //1. KOMISARIS -> ada opsi untuk memilih
        
        }
        return array("Sukses"=>$Sukses,"Pesan"=>$Pesan,"PilihScope"=>$pilihScope,"Scope"=>$scope,"IdDivisi"=>$iddivisi);
}


    
    
    function tampildata()
    {
        return $this->db->get('operator');
    }
    
    function get_one($id)
    {
        $param  =   array('operator_id'=>$id);
        return $this->db->get_where('operator',$param);
    }
}