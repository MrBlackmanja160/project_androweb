<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_levelingjabatan extends CI_Model{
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
        $this->db->select("a.*,b.yt as hs,c.yt as hq,d.yt as store,a.aplikasi");
        $this->db->from($this->tabel);
        $this->db->join("m_yt b","b.id=a.aksesHS","left");
        $this->db->join("m_yt c","c.id=a.aksesHQ","left");
        $this->db->join("m_yt d","d.id=a.aksesStore","left");
        $this->db->join("jenisaplikasi e","e.id=a.idkategoriaplikasi","left");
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


        $data["scope"] = $scope;
        $data["level"] = $level;
        
        // $data["parent"] = $this->input->post("parent");
        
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
             $ada    = $this->db->query("select $kolom from $tabel where $kolom='$value' and scope='$scope' and isdeleted=0 $kondisi")->num_rows();

             $Sukses = ($ada>0) ? "T":"Y";
             $Pesan  = ($Sukses=="T") ? "$label : $value Sudah digunakan":"";
             if($Sukses=="T"){
                break;
             }

           }

           if($level=="1"){
               $parent = "0";
            $dt = $this->db->query("select id,menu,urutlev1 from menu where 
                                    isdeleted=0 and scope='$scope' 
                                    and level='1' 
                                    and urutlev1 >=$urutlev1 
                                    and id<>'$id'

                                    order by urutlev1 asc")->result();
              $num = $urutlev1;                      
            foreach($dt as $d){
                $idxy = $d->id;
                $num++;
                $this->db->query("update menu set urutlev1=$num where id='$idxy'");
            }                        

        }elseif($level=="2"){
            
            if($action=="add"){
                $parent = $this->input->post("parent");
            }elseif($action=="edit"){
                $k= $this->db->query("select parent from menu where id='$id'")->row_array();
                $parent = $k["parent"];
            }

            $dt = $this->db->query("select id,menu,urutlev2 from menu where 
                                    isdeleted=0 and scope='$scope' 
                                    and level='2' 
                                    and urutlev2 >=$urutlev2 
                                    and id<>'$id'
                                    and parent='$parent'
                                    order by urutlev2 asc")->result();
              $num = $urutlev2;                      
            foreach($dt as $d){
                $idxy = $d->id;
                $num++;
                $this->db->query("update menu set urutlev2=$num where id='$idxy'");
            }
            
        }elseif($level=="3"){
            
            if($action=="add"){
                $parent = $this->input->post("parent");
            }elseif($action=="edit"){
                $k= $this->db->query("select parent from menu where id='$id'")->row_array();
                $parent = $k["parent"];
            }

            $dt = $this->db->query("select id,menu,urutlev2,urutlev3 from menu where 
                                    isdeleted=0 and scope='$scope' 
                                    and level='3' 
                                    and urutlev3 >=$urutlev3 
                                    and id<>'$id'
                                    and parent='$parent'
                                    order by urutlev2 asc")->result();
              $num = $urutlev2;                      
            foreach($dt as $d){
                $idxy = $d->id;
                $num++;
                $this->db->query("update menu set urutlev2=$num where id='$idxy'");
            }
            
        }
        //cek apakah sdh ada file tsb, supaya tidak kereplace 
        $anc = $this->input->post("anc");

           if($Sukses=="Y"){
             //eksekusi
              if($action=="add"){
                 $data["parent"] = $parent;
                 $data["scope"]= $this->input->post("scope");
                 $this->db->set('id', 'UUID()', FALSE); 
                 $this->db->insert("$tabel",$data);

                //  print_r($data);
                //  echo $this->db->last_query();

                //jika file duplikasi sdh ada batalkan
                

                 //mari melakukan duplikasi 
                 // 1. cEK NAMA Controller

                 $idacuancontroll = $this->input->post("idacuancontroll");
                 if($idacuancontroll!==""){
                    $dtcont = $this->db->query("select * from menu where id='$idacuancontroll'")->row_array();
                    $namacon = $dtcont["anc"];
                    $tabel1  = $dtcont["tabel1"];
                    $tabel2  = $dtcont["tabel2"];
                    $tabel3  = $dtcont["tabel3"];
   
                    $tabel1new = $this->input->post("tabel1");
                    $tabel2new = $this->input->post("tabel2");
                    $tabel3new = $this->input->post("tabel2");
   
                    $scopeacuan = $dtcont["scope"];
                    $scopetujuan = $this->input->post("scope");
                    $controllerbaru = $this->input->post("anc");
   
                    $srcfile = FCPATH."application/controllers/$scopeacuan/$namacon.php";
                    $destfile = FCPATH."application/controllers/$scopetujuan/$controllerbaru.php";

                    if(file_exists($destfile)){
                        $hasil    = array('Sukses'=>"T",'Pesan'=>"FILE CONTROLLER $anc sdh ada","concopy"=>"","concopyModel"=>"","conView"=>"",
                        "concopyJS"=>"","concopyJSDet"=>"");
                        return $hasil;
                    }
   
                    if (!copy($srcfile, $destfile)) { 
                       $concopy = "File cannot be copied! \n"; 
                   } 
                   else { 
                       $concopy = "File has been copied!"; 
                   } 
   
                   //replace isi string.. 
                   $str=file_get_contents($destfile);
                   //ubah kapital
                   $str=str_replace($namacon, $controllerbaru,$str);
   
                   //ubah lowercase
                   $lowa = lcfirst($namacon);
                   $lowb = lcfirst($controllerbaru);
                   $str  = str_ireplace("$lowa", "$lowb",$str);
                   file_put_contents($destfile, $str);

                   ////ubah namatabel1
                   $lowa2 = lcfirst($tabel1);
                   $lowb2 = lcfirst($tabel1new);
                   $str2  = str_ireplace("$lowa2", "$lowb2",$str);
                   file_put_contents($destfile, $str2);

                   ////ubah namatabel2
                   $lowa3 = lcfirst($tabel2);
                   $lowb3 = lcfirst($tabel2new);
                   $str3  = str_ireplace("$lowa3", "$lowb3",$str);
                   file_put_contents($destfile, $str3);

                   ////ubah namatabel3
                   $lowa4 = lcfirst($tabel3);
                   $lowb4 = lcfirst($tabel3new);
                   $str4  = str_ireplace("$lowa4", "$lowb4",$str);
                   file_put_contents($destfile, $str4);


                 


   
                   //remove tabel lama ke tabel baru
                   if($tabel1new!=""){
                       $str=str_replace("$tabel1", "$tabel1new",$str);
                       $cek = $this->db->query("SHOW TABLES LIKE '$tabel1new'")->num_rows();
                       if($cek==0){
                           $this->db->query("create table $tabel1new like $tabel1");
                       }
                     //  $this->db->query("DROP TABLE IF EXISTS `$tabel1new`");
                       
                   }
   
                   if($tabel2new!=""){
                       $str=str_replace("$tabel2", "$tabel2new",$str);
                       $cek = $this->db->query("SHOW TABLES LIKE '$tabel2new'")->num_rows();
                       if($cek==0){
                           $this->db->query("create table $tabel2new like $tabel2");
                       }
                       
                   }
   
                   if($tabel3new!=""){
                       $str=str_replace("$tabel2", "$tabel3new",$str);
                       $cek = $this->db->query("SHOW TABLES LIKE '$tabel3new'")->num_rows();
                       if($cek==0){
                           $this->db->query("create table $tabel3new like $tabel3");
                       }
                      
                   }
   
                   //copy model
                   //cek file is exist
                   if(file_exists(FCPATH."application/models/$scopeacuan/Model_$lowa.php" )){
                       $srcfileModel = FCPATH."application/models/$scopeacuan/Model_$lowa.php";
                       $destfileModel = FCPATH."application/models/$scopetujuan/Model_$lowb.php";
                   }elseif(FCPATH."application/models/global/Model_$lowa.php"){
                       $srcfileModel = FCPATH."application/models/global/Model_$lowa.php";
                       $destfileModel = FCPATH."application/models/global/Model_$lowb.php";
                   }
   
                    if (!copy($srcfileModel, $destfileModel)) { 
                       $concopyModel = "File cannot be copied! from : $srcfileModel to : $destfileModel\n"; 
                   } 
                   else { 
                       $concopyModel = "File has been copied!"; 
                   } 
   
                    //replace isi string.. 
                    $strModel=file_get_contents($destfileModel);
                    //ubah kapital
                    $strModel=str_replace("Model_$lowa", "Model_$lowb",$strModel);
                    file_put_contents($destfileModel, $strModel);
   
                    //copy view 
   
                    if(is_dir(FCPATH."application/views/$scopeacuan/$lowa")){
                       $srcfileView = FCPATH."application/views/$scopeacuan/$lowa";
                       $destfileView = FCPATH."application/views/$scopetujuan/$lowb";
                       
                   }elseif(is_dir(FCPATH."application/views/global/$lowa")){
                       $srcfileView = FCPATH."application/views/global/$lowa";
   
                       $destfileView = FCPATH."application/views/global/$lowb";
   
                   }
   
                  //  directory_copy(srcfileView,$destfileView);

                    if(recurse_copy($srcfileView,$destfileView)){
                          $conView = "Folder Copied ! from : $srcfileView to : $destfileView \n";
                    }else{
                          $conView = "Folder Viewd not Copied from : $srcfileView to : $destfileView";
                    };


                    $srcJstabel = FCPATH."assets/js/app/tabel/tabel$namacon.js";
                    $destJstabel = FCPATH."assets/js/app/tabel/tabel$controllerbaru.js";

                    $srcJstabelDet = FCPATH."assets/js/app/tabel/tabel".$namacon."Det.js";
                    $destJstabelDet = FCPATH."assets/js/app/tabel/tabel".$controllerbaru."Det.js";
   
                    if(file_exists($srcJstabel)){
                        if (!copy($srcJstabel, $destJstabel)) { 
                            $concopyJS = "File cannot be copied! from : $srcJstabel to : $destJstabel \n"; 
                        } 
                        else { 
                            $concopyJS = "File has been copied! "; 
                        } 
                    }

                   if(file_exists($srcJstabelDet)){
                    if (!copy($srcJstabelDet, $destJstabelDet)) { 
                        $concopyJSDet = "File cannot be copied! from : $srcJstabelDet to : $destJstabelDet \n"; 
                    } 
                    else { 
                        $concopyJSDet = "File has been copied! "; 
                    } 

                   }

                   

                 }
                 

              }elseif($action=="edit"){
                 $this->db->where("id",$id);
                 $this->db->update("$tabel",$data);
              }
              //update urut lev
              $Pesan = "Berhasil";
           }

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