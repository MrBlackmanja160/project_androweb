<?php
class Model_login extends CI_Model{
    function login($username,$post_password,$from = "website")
    {
        $Lanjut = true;
        $Sukses = "Y";
        $Pesan  = "Berhasil";

        $pilihScope = "Y";
        $scope = "";
        $iddivisi = "";
        $url_home = "";
        $namadepan = "";
        $namabelakang = "";
        $session = [];

        $username = (string)$username;

        $chek=  $this->db->get_where('m_user',array('user'=>$username,"isdeleted"=>"0","idaplikasi"=>getIdAplikasi()));
        // echo $this->db->last_query();
    
       
        if($chek->num_rows()==0){
            $Sukses="T";
            $Lanjut = false;
            $Pesan = "User $username tidak ditemukan";
        }

        if($Lanjut){
            $data = $chek->row_array();
            $db_password = $data["password"];
            //verivy password
           
            if(!password_verify($post_password, $db_password)){
               $Lanjut = false;
               $Sukses = "T";
               $Pesan  = "Password Tidak Sesuai";
            }
        }

        if($Lanjut){
            //cek idlevel
            $idlevel     = $data["idlevel"];
            $x           = $this->db->get_where("m_level",array("id"=>$idlevel))->row_array();
            $level       = $x["level"];
            $idlevel     = $x["id"];
            $url_home    = $x["url_home"];
            $iduser      = $data["id"];


            $pilihScope = "T";
            $scope = "hq";
            $iddivisi = $data["iddivisi"]; 

            //cek 
            $newpassword = $data["newpassword"]; //--> Jika New PAssword -> Maka masuk halaman profil untuk ganti password
            $idjabatan   = $data["idjabatan"]; 
            $namadepan = $data["namadepan"];
            $namabelakang = $data["namabelakang"];
            $jabatan     = getJabatanSales($idjabatan);

            // echo "ini jabatan $jabatan";
        

            $datateam = getTeam($idjabatan,$iduser);
            $idjabatanteamlevel = $data["idjabatanteamlevel"];
            $datateamlevel = getTeamLevel($idjabatanteamlevel, $iduser);
          
            $token = guidv4(openssl_random_pseudo_bytes(16));

            $temp_idcheckin  = checkStatusLog($iduser);
            if($temp_idcheckin==0){
                $status_check_in = "T";
                $idtoko = "";
                $typeToko = "";
                $typeToko = "";
            }else{
                $infoLog         = infoLog($temp_idcheckin,$iduser);
                $status_check_in = $infoLog["status_check_in"];
                $idtoko          = $infoLog["idtoko"];
                $typeToko        = $infoLog["typeToko"];
                $namaToko        = $infoLog["namaToko"];

            }


            $session = array("iddivisi"=>$iddivisi,
                             "idsales_asdivisi"=>$iduser,
                             "level" => $level,
                             "idlevel" => $idlevel,
                             "scope" => $scope,
                             "iduser" => $iduser,
                             "statuslogin" => "oke",
                             "username" => $data["user"],
                             "namadepan" => $data["namadepan"],
                             "namabelakang" => $data["namabelakang"],
                             "newpassword" => $newpassword,
                             "idjabatan" => $idjabatan,
                             "jabatan" => $jabatan,
                             "idteamleader" => $datateam["idteamleader"],
                             "teamleader" => $datateam["teamleader"],
                             "idarea" => $datateam["idarea"],
                             "area" => $datateam["area"],
                             "areasalesmanager" => $datateam["areasalesmanager"],
                             "idregional" => $datateam["idregional"],
                             "regional" => $datateam["regional"],
                             "regionalsalesmanager" => $datateam["regionalsalesmanager"],
                             "token" => $token,
                             "status_check_in" => $status_check_in,
                             "idtoko" => $idtoko,
                             "typeToko" => $typeToko,
                             "idteamlevel1"          => $datateamlevel["idteamlevel1"],
                             "teamlevel1"           => $datateamlevel["teamlevel1"],
                             "teamlevel1manager"      => $datateamlevel["teamlevel1manager"],
                             "idteamlevel1manager"   => $datateamlevel["idteamlevel1manager"],
                             "idteamlevel2"          => $datateamlevel["idteamlevel2"],
                             "teamlevel2"            => $datateamlevel["teamlevel2"],
                             "teamlevel2manager"      => $datateamlevel["teamlevel2manager"],
                             "idteamlevel2manager"   => $datateamlevel["idteamlevel2manager"],
                             "idteamlevel3"         => $datateamlevel["idteamlevel3"],
                             "teamlevel3"            => $datateamlevel["teamlevel3"],
                             "teamlevel3manager"      => $datateamlevel["teamlevel3manager"],
                             "idteamlevel3manager"    => $datateamlevel["idteamlevel3manager"],
                             "idteamlevel4"          => $datateamlevel["idteamlevel4"],
                             "teamlevel4"            => $datateamlevel["teamlevel4"],
                             "teamlevel4manager"      => $datateamlevel["teamlevel4manager"],
                             "idteamlevel4manager"    => $datateamlevel["idteamlevel4manager"],
                             "idjabatanteamlevel"    => $datateamlevel["idjabatanteamlevel"],
                             "jabatanteamlevel"       => $datateamlevel["jabatanteamlevel"]
                             
             );

            //  print_r($session);
            $this->session->set_userdata($session);
            $date = date("Y-m-d H:i:s");

            if($from=="android"){
                  $upd = array("last_login"=>$date,"token"=>$token);
            }else{
                $upd = array("last_login"=>$date);
            }
            $this->db->where("id",$iduser);
            $this->db->update("m_user",$upd);

           
        }

        return array("Sukses"=>$Sukses,"Pesan"=>$Pesan,"PilihScope"=>$pilihScope,"Scope"=>$scope,"IdDivisi"=>$iddivisi,"url_home"=>$url_home,"session"=>$session);
       
        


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