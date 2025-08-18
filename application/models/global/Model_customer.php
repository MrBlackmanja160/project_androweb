<?php
class Model_customer extends CI_Model{
    var $tabel;
    var $column_order;
    var $column_search;
    var $order;
    var $scope;

    function set_variable($tabel,$column_order,$column_search,$order,$scope) {
        $this->tabel         = $tabel;
        $this->column_order  = $column_order;
        $this->column_search = $column_search;
        $this->order         = $order;
        $this->scope         = $scope;
    }

    private function _get_datatables_query()
    {   

        //it set manually
     //   $this->db->select("a.*,b.level,c.cabang");
        
        if($this->scope=="hq"){
            $kondisi = array("a.isdeleted"=>"0");
        }elseif($this->scope=="hs"){
            $kondisi = array("a.isdeleted"=>"0");
        }elseif($this->scope=="store"){
            $iddivisi = $this->session->userdata("iddivisi");
            $kondisi = array("a.isdeleted"=>"0",);
        }

        // if(COMPANY_ID=="HIPENTA"){
        //     $level = "ADMIN PERUSAHAAN";
        //     $idlev = getIdLevel($level);
        //     $kondisi["a.idlevel<>"] = $idlev; 
        // }

        $idaplikasi = getIdAplikasi();
        // $kondisi["a.idaplikasi"] = $idaplikasi;

        $this->db->select("a.*,b.level");
        $this->db->from($this->tabel);
        $this->db->join("m_level b","a.idlevel=b.id","left");
    //    $this->db->join("m_cabang c","a.idcabang=c.id","left");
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
    function login($username,$password)
    {
        $chek=  $this->db->get_where('m_user',array('user'=>$username,'password'=>md5($password)));
        if($chek->num_rows()>0){
            return 1;
        }
        else{
            return 0;
        }
    }
    
    
    function tampildata()
    {
        return $this->db->get('operator');
    }

    function dtjabatan(){
        //$data = $this->db->query("select * from m_level order by field(level,'SUPER ADMIN','ADMIN','PELTEK')");
        $data = $this->db->query("select * from jabatan");
        return $data;
    }
    
    function ketkab()
    {
        $data = $this->db->query("select a.id,b.kab_kota,a.nama from m_kab a left join kab_kota b on a.id_kab_kota=b.id where a.HPS='0'");
        return $data;
    }

   function saveM7(){
        $id                    = $this->input->post('idM7');
        $action                = $this->input->post('action');
        $user                  = $this->input->post('user');
        $idlevel               = $this->input->post('idlevel');
        $namafile              = $this->input->post('namafile');
        $photo                 = "img/profil/".$namafile;
        $password              = $this->input->post('password');
        $repassword            = $this->input->post('repassword');
        $username              = $this->session->userdata("username");
        $modified              = date('Y-m-d H:i:s');
        $email                 = $this->input->post("email");
        $namalengkap           = $this->input->post("namalengkap");
        $scope                 = $this->input->post("scope");
        $iddivisi              = $this->session->userdata("iddivisi");

        //cek jumlah user..
      //  $jmu = $this->db->query("select jmluser from jabatan where id=$idjabatan")->row_array();
      //  $jmuser = $jmu["jmluser"];
      $options = ['cost' => 10, ];

        if($action=='add')
        { 
            $data  = array('user'        => $user,
                           'idlevel'     => $idlevel,
                           "iddivisi"    => $iddivisi,
                           'idaplikasi'  => getIdAplikasi(),
                           'namafile'    => $namafile,
                           'photo'       => $photo,
                           'email'       => $email,
                           'password'    => password_hash($password, PASSWORD_DEFAULT, $options),
                           'userI'       => $username,
                           "namalengkap" => $namalengkap,
                           'modified'    => $modified,
                           'isdeleted'   => '0');
/*
            if($scope=="store"){
                $data["iddivisi"] = $iddivisi;
            }               
            */

            $data["iddivisi"] = $iddivisi;

            
            $c = $this->db->query("select id from m_user where user='$user' and isdeleted=0 and idaplikasi='".getIdAplikasi()."'")->num_rows();

            if(trim($password)!=trim($repassword)){
                $Pesan  = 'Gagal, Password tidak sama';
                $Sukses = 'T';
            }elseif($c>0){
                $Pesan  = "Gagal, Username ".$user." sudah ada yang menggunakan" ;
                $Sukses = 'T'; 
            }else{
                $this->db->set('id', 'UUID()', FALSE); 
                $this->db->insert('m_user',$data);
                $Pesan  ='Berhasil Tambah Data';
                $Sukses = 'Y';
                 
            }

        }elseif($action=='edit'){
            
            $data1  = array('user'       => $user,
                           'idlevel'   => $idlevel,
                           "iddivisi"    => $iddivisi,
                           'idaplikasi'  => getIdAplikasi(),
                           'namafile'    => $namafile,
                           'photo'       => $photo,
                           'userI'       => $username,
                           "namalengkap" => $namalengkap,
                           'email'       => $email,
                           'modified'    => $modified);


            $data2  = array('user'       => $user,
                           'idlevel'     => $idlevel,
                           "iddivisi"    => $iddivisi,
                           'idaplikasi'  => getIdAplikasi(),
                           'namafile'    => $namafile,
                           "namalengkap" => $namalengkap,
                           'photo'       => $photo,
                           'email'       => $email,
                           'password'    => password_hash($password, PASSWORD_DEFAULT, $options),
                           'userI'       => $username,
                           'modified'    => $modified);
            //Cek Ubah Password Tidak.
            $oldpassword = trim($this->input->post('oldpassword'));
            if($oldpassword!=''){
                //berubah password
                //Cek Password lama sesuai tidak?
                $dx = $this->db->query("select password from m_user where id='$id' and isdeleted=0")->row_array();
               
                $db_password = $dx["password"];
                if(!password_verify($oldpassword, $db_password)){
                    $Pesan  = 'Password Lama Salah';
                    $Sukses = 'T'; 
                    $Lanjut = 'T';
                }else{
                    //jika password lama betul
                    //compare password dan new password.
                    if($password!=$repassword){
                        $Pesan  = 'Input Password Baru Tidak Sama';
                        $Sukses = 'T';
                        $Lanjut = 'T';
                    }else{
                        //lakukan update.
                        $Pesan  = 'Password Sama';
                        $Sukses = 'Y';
                        $Lanjut = 'Y';
                        $UbahP  = 'Y';
                    }
                }
            }else{
                //tidak berubah password
                $Lanjut = 'Y';
                $UbahP  = 'T';
            }
            if($Lanjut=='Y'){
                

                //jika user ADMIN PERUSAHAAN ATAU ADMIN LEMBAGA PELATIHAN
                if($UbahP=="Y"){
                     $cek = $this->db->query("select idperusahaan from m_user where id='$id'")->row_array();
                     $idperusahaan = $cek["idperusahaan"];

                    if($idlevel==getIdLevel("ADMIN PERUSAHAAN")){
                        $this->db->query("update m_perusahaan set password='$password' where id='$idperusahaan'");
                    }elseif($idlevel==getIdLevel("ADMIN LEMBAGA PELATIHAN")){
                        $this->db->query("update m_lembagapelatihan set password='$password' where id='$idperusahaan'");
                    }

                }
               


                $finishData = ($UbahP=='T') ? $data1:$data2;
                $this->db->where('id',$id);
                $this->db->update('m_user',$finishData);
                $Pesan  ='Berhasil Update Data';
                $Sukses = 'Y';
            }
            
        }
        $unik     = "M7-".$id;
        $hasil    = array('Sukses'=>$Sukses,'Pesan'=>$Pesan,'unik'=>$unik,'action'=>$action);
        return $hasil;

    }
    function ShowM7(){
        return $this->db->query("select a.*,b.level,c.cabang from m_user a 
                                 left join m_level b on a.idlevel=b.id 
                                 left join m_cabang c on a.idcabang=c.id
                                  where a.HPS='0'");
    }
    function hpsM7(){
        $id    = $this->input->post('id');
        $this->db->where('id',$id);
        $this->db->update('m_user',array('isdeleted'=>'1'));
        $hasil = array('Sukses'=>'Y');
        return $hasil;
    }

    function resetM7(){
        $id    = $this->input->post('id');
        $this->db->query("update m_user set password=md5(user) where id=$id");
        $hasil = array('Sukses'=>'Yapz');
        return json_encode($hasil);
    }
}