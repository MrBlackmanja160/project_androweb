<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_homeajarbakul extends CI_Model{
    var $tabel;
    var $column_order;
    var $column_search;
    var $order;

    function set_variable($tabel,$column_order,$column_search,$order) {
        $this->tabel         = $tabel;
        $this->column_order  = $column_order;
        $this->column_search = $column_search;
        $this->order         = $order;
    }

    private function _get_datatables_query()
    {   

        //it set manually
        $iddivisi = $this->session->userdata("iddivisi");
        $this->db->select("a.*,b.jenisbarang,c.merk,d.kelompokbarang,ifnull(e.namanya,'') as suplierX,
                          ifnull(i.s_akhir,0) as saldoakhir,
                          ifnull(e.harga,'') as hargabeliX,f.type,g.satuan,h.kategori");
        $this->db->from($this->tabel);
        $this->db->join("m_jenisbarang b","a.idjenis=b.id","left");
        $this->db->join("m_merkbarang c","a.idmerk=c.id","left");
        $this->db->join("m_kelompokbarang d","a.idkelompok=d.id","left");
        $this->db->join("m_typebarang f","a.idtype=f.id","left");
        $this->db->join("m_satuanbarang g","a.idsatuan=g.id","left");
        $this->db->join("m_kategoribarang h","a.idkategori=h.id","left");
        $this->db->join("(select a.*,concat(b.kode,' - ',b.nama) as namanya from
                          hargabelibarang a
                          left join m_suplier b on a.idsuplier=b.id
                          where a.ypakai='Y' ) 
                          e","e.idbarang=a.id","left");
        $this->db->join("(select a.* from akum_stok a where a.iddivisi='$iddivisi'
                           ) 
                          i","i.idbarang=a.id","left");                  


        $this->db->where('a.isdeleted',0);
        $i = 0;

     
        foreach ($this->column_search as $item) // loop column 
        {
            if($_POST['search']['value']) // if datatable send POST for search
            {
                 
                if($i===0) // first loop
                {
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_POST['search']['value']);
                }
                else
                {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
 
                if(count($this->column_search) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }
         
        if(isset($_POST['order'])) // here order processing
        {
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } 
        else if(isset($this->order))
        {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }

    }
 
    function get_datatables()
    {
        $this->_get_datatables_query();
        if($_POST['length'] != -1)
        $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }
 
    function count_filtered()
    {
        $this->_get_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }
 
    public function count_all()
    {
        $this->db->from($this->tabel);
        return $this->db->count_all_results();
    }

    function savehargajual(){
        $this->db->trans_begin();;
        $idbarang = $this->input->post("idbarang");
      //  echo "ini yang dipakai".$this->input->post("suplieryangdipakai");
        $Sukses = "Y";
        $Pesan  = "T";

        $hargabeli = $this->input->post("hargabeli");
        if($hargabeli=="0"){
            $Sukses = "T";
            $Pesan  = "Belum Ada Pembelian, Belum Bisa Set Harga Jual";
        }

        if($Sukses=="Y"){
            //Perulangan setiap suplier
            $kk = $this->db->query("select * from m_typeharga where isdeleted=0")->result_array();
            foreach($kk as $k){
                $idtype = $k["id"];
                $typeharga = $k["type"];
                $harga = isset($_POST["harga_$idtype"]) ? $this->input->post("harga_$idtype") : "0";
                $harga = ($harga == "") ? "0" : valtodb("formatmoney", $harga);//    moneyIndotoSql($harga);

                if($harga!="0"){

                    if($harga<=$hargabeli){
                        $Sukses = "T";
                        $Pesan  = "Harga Jual Tidak Boleh lebih kecil dari Harga Rata2 Beli";
                        break;
                    }else{
                        $new["idbarang"] = $idbarang;
                        $new["idtypeharga"] = $idtype;
                        $new["harga"] = $harga;

                        $cek = $this->db->query("select id from hargajualbarang where idtypeharga='$idtype' and idbarang='$idbarang'")->num_rows();
                        if($cek == 0){
                            $this->db->set('id', 'UUID()', FALSE);
                            $this->db->insert("hargajualbarang",$new);
                        }else{
                            $this->db->where(array("idtypeharga"=> $idtype,"idbarang"=>$idbarang));
                            $this->db->update("hargajualbarang",$new);
                        }
                   }

                }
            }
        }

        $this->db->trans_commit();
        $hasil    = array('Sukses'=>$Sukses,'Pesan'=>$Pesan);
        return $hasil;
    }

    function savesatuanjual(){
        $this->db->trans_begin();;
        $idbarang = $this->input->post("idbarang");
        $idsatuandefault = $this->input->post("idsatuandefault");
      //  echo "ini yang dipakai".$this->input->post("suplieryangdipakai");
        $Sukses = "Y";
        $Pesan  = "T";

      

        if($Sukses=="Y"){
            //Perulangan setiap suplier
            $kk = $this->db->query("select * from m_satuanbarang where isdeleted=0 and id<>'$idsatuandefault'")->result_array();
            $no = 0;
            foreach($kk as $k){
                $no++;
                $idsatuanconvert = $k["id"];
                $rasio = $_POST["satuan_$idsatuanconvert"];
                $hargajual = $_POST["hargajual_$idsatuanconvert"];
              //  echo "ini $no rasio $rasio";
                $st = $this->db->query("select satuan from m_satuanbarang where id='$idsatuanconvert'")->row_array();
                $satuan = $st["satuan"];
               

                if($rasio!="" && $hargajual!="" && $rasio!="0.00"){
                    $new = array();
                  //  echo "ini $no masuk di rasio $rasio";
                    $hargajual = isset($_POST["hargajual_$idsatuanconvert"]) ? $this->input->post("hargajual_$idsatuanconvert") : "0";
                 //   echo "ini hargajual ".$hargajual;
                    if($hargajual=="0" || $hargajual==""){
                        $Sukses = "T";
                      
                        $Pesan  = "Harga Jual per $satuan belum di Set (Tidak Boleh Kosong)";

                    }else{
                        $y = $this->db->query("select harga from hargajualbarang where idtypeharga=3 and idbarang='$idbarang'")->row_array();
                    $hargapersatuan = $y["harga"];
                    $hargarasio = $hargapersatuan*$rasio;
                   

                    if($hargajual<$hargarasio){
                        $Sukses = "T";
                        $hjual = convMoney($hargajual);
                        $Pesan  = "Harga Jual per $satuan : $hjual lebih kecil dari (Harga Jual Normal * rasio) => ( ".convMoney($hargapersatuan)." * ".$rasio." = ".convMoney($hargarasio)." )";
                    break;

                    }else{
                        $new["hargajual"] = $hargajual;
                    }

                    }

                    
                    $new["idbarang"] = $idbarang;
                    $new["idsatuandefault"] = $idsatuandefault;
                    $new["idsatuanconvert"] = $idsatuanconvert;
                    $new["rasio"] = $rasio;

                    $cek = $this->db->query("select id from satuanjual where idsatuandefault='$idsatuandefault' and idbarang='$idbarang' and idsatuanconvert='$idsatuanconvert'")->num_rows();
                    if($cek == 0){
                        $this->db->set('id', 'UUID()', FALSE);
                        $this->db->insert("satuanjual",$new);
                    }else{
                        $this->db->where(array("idsatuandefault"=> $idsatuandefault,"idsatuanconvert"=>$idsatuanconvert,'idbarang'=>$idbarang));
                        $this->db->update("satuanjual",$new);
                    }
                    
                }else{
                    $new = array();
                    $new["idbarang"] = $idbarang;
                    $new["idsatuandefault"] = "";
                    $new["idsatuanconvert"] = "";
                    $new["rasio"] = "";
                    $this->db->where(array("idsatuandefault"=> $idsatuandefault,"idsatuanconvert"=>$idsatuanconvert,'idbarang'=>$idbarang));
                    $this->db->update("satuanjual",$new);

                }
                
                //cek apakah harga jual dibagi rasio lebih besar or lebih kecil 

               
                
            }
        }

        $this->db->trans_commit();
        $hasil    = array('Sukses'=>$Sukses,'Pesan'=>$Pesan);
        return $hasil;
    }

    function saveAkses(){
        $idlevel = $this->input->post("idlevel");
        $scope   = $this->input->post("scope");
        $menu = $this->db->query("select id,menu,level as menulevel from menu where scope='$scope' order by id asc")->result_array();
        foreach($menu as $m){
            $idmenu    = $m["id"];
            $data = array(
                            "idlevel"   => $idlevel,
                            "idmenu"    => $idmenu,
                            "menu"      => $m["menu"],
                            "menulevel" => $m["menulevel"],
                            "akses"     => isset($_POST["akses_$idmenu"]) ? "Y" : "T",
                            "add"       => isset($_POST["add_$idmenu"]) ? "Y" : "T",
                            "edit"      => isset($_POST["edit_$idmenu"]) ? "Y" : "T",
                            "delete"    => isset($_POST["delete_$idmenu"]) ? "Y" : "T",
                            "print"     => isset($_POST["print_$idmenu"]) ? "Y" : "T"
                        );
            $cek = $this->db->query("select id from detailakses where idlevel='$idlevel' and idmenu='$idmenu'")->num_rows();
            if($cek == 0){
                $this->db->set('id', 'UUID()', FALSE);
                $this->db->insert("detailakses",$data);
            }else{
                $this->db->where(array("idlevel"=> $idlevel,"idmenu"=>$idmenu));
                $this->db->update("detailakses",$data);
            }
        }
        $hasil    = array('Sukses'=>"Y",'Pesan'=>"Berhasil");
        return $hasil;

    }

    function saveM7(){
        $user                  = $this->input->post('username');
        $email                 = $this->input->post("email");
        $notelp                = $this->input->post("notelp");
        $nmlengkap             = $this->input->post("namalengkap");
        $password              = $this->input->post('password');
        $repassword            = $this->input->post('repassword');
        
       
        $options = ['cost' => 10,];
        $temp_id  = cek_id();
        $token = rand(1000,9999);
        
        
            $data  = array('user'        => $user,
                           'email'       => $email,
                           'notelp'      => $notelp,
                           'namalengkap' => $nmlengkap,
                           'password'    => password_hash($password, PASSWORD_DEFAULT, $options),
                           'temp_id'     => $temp_id,
                           'token'       => $token,
                           'isdeleted'   => '0');


           
            $c = $this->db->query("select id from m_member where user='$user' and isdeleted=0")->num_rows();
            $d = $this->db->query("select id from m_member where email='$email' and isdeleted=0")->num_rows();

            if(trim($password)!=trim($repassword)){
                $Pesan  = 'Gagal, Password tidak sama';
                $Sukses = 'T';
            }elseif($c>0){
                $Pesan  = "Gagal, Username ".$user." sudah ada yang menggunakan" ;
                $Sukses = 'T'; 
            }elseif($d>0){
                $Pesan  = "Gagal, Email ".$email." sudah di daftarkan" ;
                $Sukses = 'T'; 
            }else{
                $this->db->set('id', 'UUID()', FALSE); 
                $this->db->insert('registermember',$data);
                $Pesan  ='Berhasil Tambah Data';
                $Sukses = 'Y'; 

                sendemail($token, $email);

                $chek = $this->db->query("select id from registermember where email='$email' and temp_id='$temp_id' and token='$token' and isdeleted=0")->row_array();
                $idbrand = $chek['id'];
                $this->session->set_userdata("idbrand",$idbrand);
            }


        $hasil    = array('Sukses'=>$Sukses,'Pesan'=>$Pesan);
        return $hasil;

    }

    function verifikasiKode(){
        $satu = $this->input->post("satu");
        $dua = $this->input->post("dua");
        $tiga = $this->input->post("tiga");
        $empat = $this->input->post("empat");
        $idbrand = $this->input->post("idbrand");

        $kode = $satu.$dua.$tiga.$empat;

        $chekdata = $this->db->query("select * from registermember where id='$idbrand' and isdeleted=0")->row_array();
        $idbrn = $chekdata['id'];
        $usernama = $chekdata['user'];
        $passwod= $chekdata['password'];
        $idlev = $chekdata['idlevel'];
        $iddiv = $chekdata['iddivisi'];
        $token = $chekdata['token'];

        if ($kode != $token){
            $Pesan  = "Goblok Pasword salah" ;
            $Sukses = 'T'; 
        }else{
            $Pesan  = "Berhasil" ;
            $Sukses = 'Y';

            $this->db->insert("m_member",$chekdata);

            $datasession = array("usernama"=>$usernama,
                                 "passwod" =>$passwod,
                                 "idlev"   =>$idlev,
                                 "statusmember" =>"oke",
                                 "iddiv"   =>$iddiv);
            $this->session->set_userdata($datasession);
            $this->db->query("delete from registermember where id='$idbrand'");
        }

        $hasil    = array('Sukses'=>$Sukses,'Pesan'=>$Pesan,"username"=>$usernama,"Pssword"=>$passwod);
        return $hasil;

    }

    function authlogin($username,$post_password)
    {
        $Lanjut = true;
        $Sukses = "Y";
        $Pesan  = "Berhasil";

        $pilihScope = "Y";
        $usernama = "";
        $passwod = "";

        $chek=  $this->db->get_where('m_member',array('user'=>$username,"isdeleted"=>"0"));
      //  echo $this->db->last_query();
     //   echo "<br> ini password ".$post_password;
       
        if($chek->num_rows()==0){
            $Sukses="T";
            $Lanjut = false;
            $Pesan = "User $username tidak ditemukan";
        }

        if($Lanjut){
            $data = $chek->row_array();
            $db_password = $data["password"];
            $idbrn = $data['id'];
            $usernama = $data['user'];
            $passwod= $data['password'];
            $idlev = $data['idlevel'];
            $iddiv = $data['iddivisi'];
            $token = $data['token'];
            //verivy password
           
            if(!password_verify($post_password, $db_password)){
               $Lanjut = false;
               $Sukses = "T";
               $Pesan  = "Password Tidak Sesuai";
            }


            $datasession2 = array("usernama"=>$usernama,
            "passwod" =>$passwod,
            "idlev"   =>$idlev,
            "statusmember" =>"oke",
            "iddiv"   =>$iddiv);
            $this->session->set_userdata($datasession2);
        }

        

        return array('Sukses'=>$Sukses,'Pesan'=>$Pesan,"username"=>$usernama,"Pssword"=>$passwod);


    }


    function saveM7Old($master,$items){
        $this->db->trans_begin();;

        $id_name   = $master['id_name']; //mendapatkan name element id
        $id        = $this->input->post("$id_name");
        $action    = $this->input->post('action');
        $tabel     = $master['tabel'];
        $data      = []; //array data insert/update
        $fieldunik = []; //array for cek unik data
        foreach ($items as $k) { //menginisialisasi value per colom dan cek unik data
            $field          = $k['nm'];
            $value          = $this->input->post("$field");
            $jenis          = $k['jns'];
            if($jenis=="checkbox"){
                $data["$field"] = isset($_POST["$field"]) ? "Y" : "T";
            }else{
                $data["$field"] = valtodb($jenis,$value);
            }
           
            $unik           = $k['unik'];
            $label          = $k['label'];
            if($unik=="Y"){
                $dt['kolom'] = $field;
                $dt['label'] = $label; //fungsinya buat nanti show
                $dt['value'] = $this->input->post("$field");
                $fieldunik[]   = $dt;
            }
        }

        if($action=="add"){
            //cek last 
            //buat kode barang
            //kategori -> type  -> urut 3 digit
            $idtype     = $this->input->post("idtype");
            //dapetin id kategorinya
            $uye = $this->db->query("select idkategori from m_typebarang where id='$idtype'")->row_array();
            $idkategori = $uye["idkategori"];
           
            // $idkategori = $this->input->post("idkategori");
            $kodebarang = setKodeBarang($idkategori,$idtype);
            $data["idkategori"] = $idkategori;

            $kodebarang = (COMPANY_ID=="BLESSCOMSHOP" || COMPANY_ID=="AJARBAKUL") ? $this->input->post("kode") : $kodebarang;

            // echo "kode barang $kodebarang";
            $data["kode"] = $kodebarang;
            
            qrcodemake($kodebarang);

            $data["idjenis"] = "1";
            $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from $tabel where isdeleted=0")->row_array();
            $data["num"]        = $k["maxnum"]; 
            $data['isdeleted']  = 0;
            $data['useri']      = $this->session->userdata("username");
            $data['iduseri']    = $this->session->userdata("iduser");
            $data['created']    = date('Y-m-d H:i:s'); 

        }elseif($action=="edit"){
            $data['usere']      = $this->session->userdata("username");
            $data['idusere']    = $this->session->userdata("iduser");
            $data['modified']   = date('Y-m-d H:i:s'); 
        }
        
        $Sukses  = "Y";
        $Pesan   = "";
        
        foreach ($fieldunik as $e) { //inisialisasi data valid , 
             $kolom  = $e['kolom'];
             $label  = $e['label'];
             $value  = $e['value'];

             $kondisi = ($action=="add") ? "": " and id<>'$id'";
             $ada    = $this->db->query("select $kolom from $tabel where $kolom='$value' and isdeleted=0 $kondisi")->num_rows();

            
             if($kolom=="kodebarcode"){
                 if($value!=""){
                    $Sukses = ($ada>0) ? "T":"Y";
                    $Pesan  = ($Sukses=="T") ? "$label : $value Sudah digunakan":"";
                    
                    if($Sukses=="T"){
                       break;
                    }

                 }
             }else{
                $Sukses = ($ada>0) ? "T":"Y";
                $Pesan  = ($Sukses=="T") ? "$label : $value Sudah digunakan":"";
                if($Sukses=="T"){
                   break;
                }
             }
             

           }

           if($Sukses=="Y" || $action=="edit"){
               //cek apakah satuan default berubah.
                
               $dtbarang = barangShowOne($id);               //cek apakah sudah ada pembelian. 
               $idsatuan = $this->input->post("idsatuan");
               $idbarang = $dtbarang["id"];
               $idsatuansbl = $dtbarang["idsatuan"];
               if($idsatuansbl!=$idsatuan){
                $ad = $this->db->query("select * from t_pembeliandet where idbarang='$idbarang' and idsatuan='$idsatuansbl' and isdeleted=0");
                if($ad->num_rows()>0){
                    $Sukses = "T";
                    $Pesan  = "Satuan Tidak bisa diubah, sudah ada Pembelian Dengan Satuan sebelumnya, Ubah Satuan Gagal";
                }

               }
              
           }

           if($Sukses=="Y"){
             //eksekusi
              if($action=="add"){
                 $this->db->set('id', 'UUID()', FALSE); 
                 $this->db->insert("$tabel",$data);
              }elseif($action=="edit"){
                 $this->db->where("id",$id);
                 $this->db->update("$tabel",$data);
              }

             

              $Pesan = "Berhasil";
           }
        

           $this->db->trans_commit();
        $hasil    = array('Sukses'=>$Sukses,'Pesan'=>$Pesan);
        return $hasil;

    }

   
   
    function hpsM7($tabelmaster,$syarathapus,$id){
        //cek syarat hapus dulu.
        $Sukses = "Y";
        $this->db->trans_begin();;

        foreach ($syarathapus as $s) {
          $tabel       = $s['tabel'];
          $relasikolom = $s['relasikolom'];
          $pesan_gagal = $s['pesan_gagal'];
          $ada = $this->db->query("select $relasikolom from $tabel where $relasikolom='$id' and isdeleted=0")->num_rows();
          if($ada>0){
            $Sukses = "T";
            $Pesan  = $pesan_gagal;
            break; 
          }
        }

        if($Sukses=="Y"){
            $this->db->where("id",$id);
            $this->db->update("$tabelmaster",array("isdeleted"=>"1","iduserd"=>$this->session->userdata("iduser"),"deleted"=>date("Y-m-d H:i:s")));
            $Pesan = "Berhasil";
        }
        $this->db->trans_commit();
        return array('Sukses'=>$Sukses,"Pesan"=>$Pesan);
    }

    public function getType($idkelompok){
        $query = "select a.id,concat(b.kode,' - ',b.kategori,' - ',a.urut,' - ',a.type) as text 
                    from 
                    m_typebarang a 
                    left join m_kategoribarang b 
                    on a.idkategori=b.id 
                    left join m_kelompokbarang c 
                    on b.idkelompokbarang = c.id
                    where a.isdeleted=0 and c.id='$idkelompok'";

        $hasil = $this->db->query($query)->result_array();
     //   echo $this->db->last_query();
        return json_encode($hasil);
    }
}