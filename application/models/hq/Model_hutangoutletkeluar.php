<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_hutangoutletkeluar extends CI_Model{
    var $tabel;
    var $column_order;
    var $column_search;
    var $order;
    var $idakun;
    var $bulan;
    var $iddivisi;


    function set_variable($tabel,$column_order,$column_search,$order,$idakun,$bulan,$iddivisi) {
        $this->tabel         = $tabel;
        $this->column_order  = $column_order;
        $this->column_search = $column_search;
        $this->order         = array("a.tglposting" => "asc","a.created"=>"asc");
        $this->idakun        = $idakun;
        $this->bulan         = $bulan;
        $this->iddivisi         = $iddivisi;
    }

    private function _get_datatables_query()
    {   

        $bulan = $this->bulan;
        if($bulan==""){
            $bl = date("m");
            $th = date("Y");
        }else{
            $conv = explode("-",$bulan);
            $th   = $conv[0];
            $bl   = $conv[1];
        }


        $kondisi = array("a.isdeleted"=>"0","a.idakun"=>$this->idakun,
                         "a.iddivisi"=>$this->iddivisi,
                         "YEAR(a.tglposting)" => $th,
                         "MONTH(a.tglposting)" => $bl,
                         "a.dk" => 1,
                        );

        //it set manually
        $this->db->select("a.*");
        $this->db->from($this->tabel);
        $this->db->where($kondisi);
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
        //array("a.tglposting" => "asc","a.created"=>"asc");

        $this->db->order_by("a.tglposting asc");
        $this->db->order_by("a.num asc");
        $this->db->order_by("a.created asc");
         
        // if(isset($_POST['order'])) // here order processing
        // {
        //     $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        // } 
        // else if(isset($this->order))
        // {
        //     $order = $this->order;
        //     $this->db->order_by(key($order), $order[key($order)]);
        // }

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

    function saveDisAksesBB(){
        $idakun  = $this->input->post("idakun");
        $namaakun = $this->input->post("namaakun");
        $menu = $this->db->query("select id,level from m_level where isdeleted=0 order by id asc")->result_array();
        foreach($menu as $m){
            $idlevel   = $m["id"];
            $data = array(
                            "idlevel"   => $idlevel,
                            "idakun"    => $idakun,
                            "namaakun"  => $namaakun,
                            "isdisable" => isset($_POST["aksesbb_$idlevel"]) ? "Y" : "T",
                        );
            $cek = $this->db->query("select id from disableaksesbb where idlevel='$idlevel' and idakun='$idakun'")->num_rows();
            if($cek == 0){
                $this->db->set('id', 'UUID()', FALSE);
                $this->db->insert("disableaksesbb",$data);
            }else{
                $this->db->where(array("idlevel"=> $idlevel,"idakun"=>$idakun));
                $this->db->update("disableaksesbb",$data);
            }
        }
        $hasil    = array('Sukses'=>"Y",'Pesan'=>"Berhasil");
        return $hasil;

    }


    function saveM7($master,$items){
        $savemaster = $this->session->userdata("savemaster");
        
        if($savemaster=="open"){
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

        $idurut = $this->input->post("idurut");
        $cek = $this->db->query("select a.id,b.idap from m_urutbb a left join m_kategoribb b on a.idkat=b.id where a.id='$idurut'")->row_array();
        $data["idap"] = $cek["idap"];
        
        if($action=="add"){
            $data['isdeleted']        = 0;
            $data['useri']      = $this->session->userdata("username");
            $data['iduseri']      = $this->session->userdata("iduser");
            $data['created']    = date('Y-m-d H:i:s'); 
        }elseif($action=="edit"){
            $data['usere']      = $this->session->userdata("username");
            $data['idusere']      = $this->session->userdata("iduser");
            $data['modified']    = date('Y-m-d H:i:s'); 
        }
        $Sukses  = "Y";
        $Pesan   = "";
        
        foreach ($fieldunik as $e) { //inisialisasi data valid , 
             $kolom  = $e['kolom'];
             $label  = $e['label'];
             $value  = $e['value'];

             $kondisi = ($action=="add") ? "": " and id<>$id";
             $ada    = $this->db->query("select $kolom from $tabel where $kolom='$value' and isdeleted=0 $kondisi")->num_rows();

             $Sukses = ($ada>0) ? "T":"Y";
             $Pesan  = ($Sukses=="T") ? "$label : $value Sudah digunakan":"";
             if($Sukses=="T"){
                break;
             }

           }

           //cek apakah akun laba rugi berjalan, jika iya, cek apakah akun laba rugi bulan xx sdh ada di master.
           $idurut = $this->input->post("idurut");
           $idurutbb = getAkunUrutBB("LABA RUGI TAHUN BERJALAN");
           if($idurut==$idurutbb){
               $bulantutupbuku = $this->input->post("bulantutupbuku");
               $cek1 = $this->db->query("select * from m_akun where bulantutupbuku='$bulantutupbuku' and isdeleted=0 ")->num_rows();
               if($cek1>0){
                   $Sukses = "T";
                   $Pesan  = "Periode Bulan tsb, Sudah ada Akunnya";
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
        $this->session->set_userdata("savemaster","done");
        return $hasil;

        }else{
            $Sukses = "Y";
            $Pesan  = "Berhasil";
            $hasil    = array('Sukses'=>$Sukses,'Pesan'=>$Pesan);
            return $hasil;
        }
       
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
            $this->db->update("$tabelmaster",array("isdeleted"=>"1"));
            $Pesan = "Berhasil";
        }
        $this->db->trans_commit();
        return array('Sukses'=>$Sukses,"Pesan"=>$Pesan);
    }
}