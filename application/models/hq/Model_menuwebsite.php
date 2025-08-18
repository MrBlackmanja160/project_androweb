<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_menuwebsite extends CI_Model{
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

        /*
        select a.*,b.nama as jenishalaman from menuwebsite a 
                           left join m_jenishalaman b on a.idjenishalaman=b.id
                           where a.level=1 
                           and a.isdeleted=0 order by a.urutlev1 asc

        */

        //it set manually
        $this->db->select("a.*,b.nama as jenishalaman");
        $this->db->from($this->tabel);
        $this->db->join("m_jenishalaman b","a.idjenishalaman=b.id","left");
      
        $this->db->where('a.isdeleted',0);
        $this->db->where('a.level',1);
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
         
        // if(isset($_POST['order'])) // here order processing
        // {
        //     $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        // } 
        // else if(isset($this->order))
        // {
        //     $order = $this->order;
        //     $this->db->order_by(key($order), $order[key($order)]);
        // }

        $this->db->order_by("level","asc");
        $this->db->order_by("urutlev1","asc");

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

        $concopy = "";
        $concopyModel = "";
        $conView = "";
        $concopyJS = "";
        $concopyJSDet = "";
        
        foreach ($items as $k) { //menginisialisasi value per colom dan cek unik data
            $field          = $k['nm'];
            $value          = $this->input->post("$field");
            $jenis          = $k['jns'];
            $data["$field"] = valtodb($jenis,$value);
            $unik           = $k['unik'];
            $label          = $k['label'];
            if($unik=="Y"){
                $dt['kolom'] = $field;
                $dt['label'] = $label; //fungsinya buat nanti show
                $dt['value'] = $this->input->post("$field");
                $fieldunik[]   = $dt;
            }
        }

        $scope = $this->input->post("scope");
        $level = $this->input->post("level");
        $urutlev1 = $this->input->post("urutlev1");
        $urutlev2 = $this->input->post("urutlev2");
        $urutlev3 = $this->input->post("urutlev3");

        $parent = $this->input->post("parent");

        $data["scope"] = $scope;
        $data["level"] = $level;
        
        $data["parent"] = $this->input->post("parent");
        
        if($action=="add"){
            $data['isdeleted']    = 0;
            $data['created']      = date('Y-m-d H:i:s'); 
        }elseif($action=="edit"){
            $data['modified']    = date('Y-m-d H:i:s'); 
        }
        $Sukses  = "Y";
        $Pesan   = "";
        
        foreach ($fieldunik as $e) { //inisialisasi data valid , 
             $kolom  = $e['kolom'];
             $label  = $e['label'];
             $value  = $e['value'];

             $kondisi = ($action=="add") ? "": " and id<>'$id'";
             $ada    = $this->db->query("select $kolom from $tabel where $kolom='$value' and isdeleted=0 $kondisi")->num_rows();

             $Sukses = ($ada>0) ? "T":"Y";
             $Pesan  = ($Sukses=="T") ? "$label : $value Sudah digunakan":"";
             if($Sukses=="T"){
                break;
             }

           }

           $kondisi = ($action=="add") ? "": " and id<>'$id'";
           if($level=="1"){
            
            if($urutlev1==""){
                //cek max 
                $maxurutlev1 = $this->db->query("select ifnull(max(urutlev1),0)+1 as nextId from menuwebsite where isdeleted=0")->row_array();
                $data["urutlev1"] = $maxurutlev1["nextId"];
            }else{
                $dt = $this->db->query("select id,menuwebsite,urutlev1 from menuwebsite where 
                                    isdeleted=0 
                                    and level='1' 
                                    and urutlev1 >=$urutlev1 
                                    $kondisi

                                    order by urutlev1 asc")->result();
              $num = $urutlev1;                      
            foreach($dt as $d){
                $idxy = $d->id;
                $num++;
                $this->db->query("update menuwebsite set urutlev1=$num where id='$idxy'");
            }  

            }
                                  

        }elseif($level=="2"){
            
            // $urutlev1 = $this->input->post("urutlev1");
            // $cek = $this->db->query("select urutlev1,id from menuwebsite where urutlev1='$urutlev1' and isdeleted=0")->row_array();
            // $parent = $cek["id"];

            // $data["parent"] = $parent;

            

            // unset($data["urutlev1"]);

            if($urutlev2==""){
                //cek max 
                $maxurutlev2 = $this->db->query("select ifnull(max(urutlev2),0)+1 as nextId from menuwebsite where isdeleted=0 and parent='$parent' and level=2")->row_array();
                // echo $this->db->last_query();
                $data["urutlev2"] = $maxurutlev2["nextId"];
            }else{
                $dt = $this->db->query("select id,menuwebsite,urutlev2 from menuwebsite where 
                                    isdeleted=0 
                                    and level='2' 
                                    and urutlev2 >=$urutlev2 
                                    $kondisi
                                    and parent='$parent'
                                    order by urutlev2 asc")->result();
                $num = $urutlev2;                      
                foreach($dt as $d){
                    $idxy = $d->id;
                    $num++;
                    $this->db->query("update menuwebsite set urutlev2=$num where id='$idxy'");
                }
            }
            
        }elseif($level=="3"){
            
            // $urutlev2 = $this->input->post("urutlev2");
            // $cek = $this->db->query("select urutlev2,id from menuwebsite where urutlev2='$urutlev2' and isdeleted=0")->row_array();
            // $parent = $cek["id"];

            // $data["parent"] = $parent;

            // unset($data["urutlev1"]);
            // unset($data["urutlev2"]);

            if($urutlev3==""){
                //cek max 
                $maxurutlev3 = $this->db->query("select ifnull(max(urutlev3),0)+1 as nextId from menuwebsite where isdeleted=0 and parent='$parent' and level=3")->row_array();
                $data["urutlev3"] = $maxurutlev3["nextId"];
            }else{
                $dt = $this->db->query("select id,menuwebsite,urutlev3 from menuwebsite where 
                                    isdeleted=0 
                                    and level='3' 
                                    and urutlev3 >=$urutlev3
                                    $kondisi
                                    and parent='$parent'
                                    order by urutlev3 asc")->result();
              $num = $urutlev2;                      
            foreach($dt as $d){
                $idxy = $d->id;
                $num++;
                $this->db->query("update menuwebsite set urutlev3=$num where id='$idxy'");
            }

            }

            
            
        }

        $menuwebsite = $this->input->post("menuwebsite");
        $slug = str_replace(" ","-",strtolower($menuwebsite));
        $data["slug"] = $slug;

        // print_r($data);
           if($Sukses=="Y"){
             //eksekusi
           
              if($action=="add"){
                 $temp_id = cek_id();
                 $data["temp_id"] = $temp_id;
                 $this->db->set('id', 'UUID()', FALSE); 
                 $this->db->insert("$tabel",$data);


              }elseif($action=="edit"){
                 $this->db->where("id",$id);
                 $this->db->update("$tabel",$data);
              }
              //update urut lev
              $Pesan = "Berhasil";
           }

        //    echo $this->db->last_query();

           $this->db->trans_commit();
           $hasil    = array('Sukses'=>$Sukses,'Pesan'=>$Pesan,"concopy"=>$concopy,"concopyModel"=>$concopyModel,"conView"=>$conView,"concopyJS"=>$concopyJS,"concopyJSDet"=>$concopyJSDet);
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
            $this->db->update("$tabelmaster",array("isdeleted"=>"1"));
            $Pesan = "Berhasil";
        }
        $this->db->trans_commit();
        return array('Sukses'=>$Sukses,"Pesan"=>$Pesan);
    }
}