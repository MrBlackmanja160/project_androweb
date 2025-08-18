<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_ikanoutletandroid extends CI_Model{
    var $tabel;
    var $column_order;
    var $column_search;
    var $order;
    var $iddivisi;

    function set_variable($tabel,$column_order,$column_search,$order,$iddivisi) {
        $this->tabel         = $tabel;
        $this->column_order  = $column_order;
        $this->column_search = $column_search;
        $this->order         = $order;
        $this->iddivisi         = $iddivisi;
    }

    private function _get_datatables_query()
    {   
        //it set manually
        $iddivisi = $this->iddivisi;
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
        $idkelompokikan = getIdKelompokBarang("STOK OUTLET");
        $this->db->where("d.id='$idkelompokikan'");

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

        //DISABLE
        // $hargabeli = $this->input->post("hargabeli");
        // if($hargabeli=="0"){
        //     $Sukses = "T";
        //     $Pesan  = "Belum Ada Pembelian, Belum Bisa Set Harga Jual";
        // }

        if($Sukses=="Y"){
            //Perulangan setiap suplier
            $kk = $this->db->query("select * from m_typeharga where isdeleted=0")->result_array();
            foreach($kk as $k){
                $idtype = $k["id"];
                $typeharga = $k["type"];
                $harga = isset($_POST["harga_$idtype"]) ? $this->input->post("harga_$idtype") : "0";
                $harga = ($harga == "") ? "0" : valtodb("formatmoney", $harga);//    moneyIndotoSql($harga);

                if($harga!="0"){

                    // if($harga<=$hargabeli){
                    //     $Sukses = "T";
                    //     $Pesan  = "Harga Jual Tidak Boleh lebih kecil dari Harga Rata2 Beli";
                    //     break;
                    // }else{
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
                //    }

                }
            }
        }

        $this->db->trans_commit();
        $hasil    = array('Sukses'=>$Sukses,'Pesan'=>$Pesan);
        return $hasil;
    }

    function savelimit(){
        $this->db->trans_begin();;
        $idbarang = $this->input->post("idbarang");
      //  echo "ini yang dipakai".$this->input->post("suplieryangdipakai");
        $Sukses = "Y";
        $Pesan  = "T";

        //DISABLE
        // $hargabeli = $this->input->post("hargabeli");
        // if($hargabeli=="0"){
        //     $Sukses = "T";
        //     $Pesan  = "Belum Ada Pembelian, Belum Bisa Set Harga Jual";
        // }

        if($Sukses=="Y"){
            //Perulangan setiap suplier
            $kk = $this->db->query("select * from divisi where isdeleted=0 and idjenis=2")->result_array();
            foreach($kk as $k){
                $iddivisi = $k["id"];
                $limitstok = isset($_POST["limitstok_$iddivisi"]) ? $this->input->post("limitstok_$iddivisi") : "0";
                $limitstok = ($limitstok == "") ? "0" : valtodb("formatmoney", $limitstok);//    moneyIndotoSql($harga);

                if($limitstok!="0"){

                    // if($harga<=$hargabeli){
                    //     $Sukses = "T";
                    //     $Pesan  = "Harga Jual Tidak Boleh lebih kecil dari Harga Rata2 Beli";
                    //     break;
                    // }else{
                        $new["idbarang"] = $idbarang;
                        $new["iddivisi"] = $iddivisi;
                        $new["limit"] = $limitstok;

                        $cek = $this->db->query("select id from limitstok where iddivisi='$iddivisi' and idbarang='$idbarang'")->num_rows();
                        if($cek == 0){
                            $this->db->set('id', 'UUID()', FALSE);
                            $this->db->insert("limitstok",$new);
                        }else{
                            $this->db->where(array("iddivisi"=> $iddivisi,"idbarang"=>$idbarang));
                            $this->db->update("limitstok",$new);
                        }
                //    }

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
                /*
                1. idbarang
                2. idsatuandefault
                3. idsatuanconvert
                4. rasiodefault
                5. rasioconvert
                6. rasio 
                */
            foreach($kk as $k){
                $no++;
                $idsatuanconvert = $k["id"];
                $satuanconvert   = $k["satuan"];

                $rasioconvert = $this->input->post("satuanconvert_$idsatuanconvert");
                $rasiodefault = $this->input->post("satuandefault_$idsatuandefault"."_".$idsatuanconvert);
                $hargajual    = $this->input->post("hargajual_$idsatuanconvert");

                if($rasioconvert!="" && $rasiodefault!="" && $hargajual!=""){
                    $new = array();
                    $hargajual = valtodb("formatmoney",$hargajual);
                    $rasio     = $rasiodefault/$rasioconvert;

                    $idtypehargaUmum = getIdHargaUmum();
                    $y = $this->db->query("select harga from hargajualbarang where idtypeharga='$idtypehargaUmum' and idbarang='$idbarang'")->row_array();
                    $hargapersatuan = $y["harga"];
                    $hargarasio = $hargapersatuan*$rasio;

                    if($hargajual<$hargarasio){
                        $Sukses = "T";
                        $hjual = convMoney($hargajual);
                        $Pesan  = "Harga Jual per $satuanconvert : $hjual lebih kecil dari (Harga Jual Normal * rasio) => ( ".convMoney($hargapersatuan)." * ".$rasio." = ".convMoney($hargarasio)." )";
                        break;
                    }else{
                        $new["hargajual"] = $hargajual;
                        $new["idbarang"]        = $idbarang;
                        $new["idsatuandefault"] = $idsatuandefault;
                        $new["idsatuanconvert"] = $idsatuanconvert;
                        $new["rasiodefault"]    = $rasiodefault;
                        $new["rasioconvert"]    = $rasioconvert;
                        $new["rasio"]           = $rasio;
                        $new["isdeleted"]       = 0;

                        $kondisi = $new;
                        unset($kondisi["hargajual"]);
                        unset($kondisi["rasiodefault"]);
                        unset($kondisi["rasioconvert"]);
                        unset($kondisi["rasio"]);

                        $this->db->where($kondisi);
                        $ada = $this->db->get("satuanjual");

                        if($ada->num_rows()==0){
                            $this->db->set('id', 'UUID()', FALSE);
                            $this->db->insert("satuanjual",$new);

                        }else{
                            $dy = $ada->row_array();
                            $idn = $dy["id"];
                            $this->db->where("id",$idn);
                            $this->db->update("satuanjual",$new);
                        }

                    }

                    }
                    
                }
             } //sukses Y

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


    function saveM7($master,$items){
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
            // $kodebarang = $this->input->post("kode");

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
            // qrcodemake($kodebarang);
            $idtype     = $this->input->post("idtype");
            //dapetin id kategorinya
            $uye = $this->db->query("select idkategori from m_typebarang where id='$idtype'")->row_array();
            $idkategori = $uye["idkategori"];
           
            // $idkategori = $this->input->post("idkategori");
            $kodebarang = setKodeBarang($idkategori,$idtype);
            $data["idkategori"] = $idkategori;
            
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
            //  print_r($data);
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

        // foreach ($syarathapus as $s) {
        //   $tabel       = $s['tabel'];
        //   $relasikolom = $s['relasikolom'];
        //   $pesan_gagal = $s['pesan_gagal'];
        //   $ada = $this->db->query("select $relasikolom from $tabel where $relasikolom='$id' and isdeleted=0")->num_rows();
        //   if($ada>0){
        //     $Sukses = "T";
        //     $Pesan  = $pesan_gagal;
        //     break; 
        //   }
        // }

        //cek apakah ada stok, jika masih, gagal tidak bisa hapus

        //cek ada stoknya dibulan ini tidak?

        $dtakum = getAkumBarang($id,$this->session->userdata("iddivisi"));
        $s_akhir = $dtakum["s_akhir"];

        if($s_akhir>0){
            $Sukses = "T";
            $Pesan  = "Stok Tidak No, Tidak Bisa Hapus";
        }

        //$row[]  = "<b>".convMoney($dtakum["s_akhir"])."</b>";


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