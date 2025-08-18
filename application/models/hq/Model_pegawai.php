<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_pegawai extends CI_Model
{
    var $tabel;
    var $column_order;
    var $column_search;
    var $order;
    var $showtampilkolom;
    var $dtfordb;

    function set_variable($showtampilkolom, $tabel)
    {

        $this->showtampilkolom  = $showtampilkolom;
        $this->tabel            = $tabel;
        $this->column_order     = $showtampilkolom["order"];
        $search = $showtampilkolom["order"];
        array_shift($search);
        array_shift($search);
        $this->column_search      = $search;
        $this->order              = $showtampilkolom["order"];
        $this->dtfordb            = $showtampilkolom["dtfordb"];
    }

    private function _get_datatables_query($alone = NULL)
    {

        $queryselect = $this->showtampilkolom["queryselect"];

        //it set manually
        $this->db->select($queryselect);
        $this->db->from($this->tabel);

        $dtfordb = $this->dtfordb;
        foreach ($dtfordb as $d) {
            $customquery = $d["customquery"];
            $alias = $d["alias"];
            $nm = $d["nm"];

            $aliasnya = $alias . ".id";

            $this->db->join("($customquery) $alias", "a.$nm = $aliasnya", "left");
        }

        $this->db->where('a.isdeleted', 0);
        $this->db->where('a.ispegawai', "Y");
        // $this->db->where('a.idjabatan', "8");

        if ($alone == NULL) {
            $i = 0;
            foreach ($this->column_search as $item) // loop column 
            {
                if ($_POST['search']['value']) // if datatable send POST for search
                {

                    if ($i === 0) // first loop
                    {
                        $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                        $this->db->like($item, $_POST['search']['value']);
                    } else {
                        $this->db->or_like($item, $_POST['search']['value']);
                    }

                    if (count($this->column_search) - 1 == $i) //last loop
                        $this->db->group_end(); //close bracket
                }
                $i++;
            }
        }
    }

    function get_datatables()
    {
        $this->_get_datatables_query();
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }

    function get_datatables_one($id)
    {
        $this->_get_datatables_query("ALONE");
        $this->db->where("a.id", $id);
        $query = $this->db->get();
        return $query->row_array();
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

    //getSubData($iditem,$selcustomquery)
    public function getSubData($iditem, $customquery, $kolom_tabelparent)
    {
        $query = $customquery . " and $kolom_tabelparent ='$iditem'";

        $hasil = $this->db->query($query)->result_array();
        //    echo $this->db->last_query();
        return json_encode($hasil);
    }

    function saveAkses()
    {
        $idlevel = $this->input->post("idlevel");
        $scope   = $this->input->post("scope");
        $menu = $this->db->query("select id,menu,level as menulevel from menu where scope='$scope' order by id asc")->result_array();
        foreach ($menu as $m) {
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
            if ($cek == 0) {
                $this->db->set('id', 'UUID()', FALSE);
                $this->db->insert("detailakses", $data);
            } else {
                $this->db->where(array("idlevel" => $idlevel, "idmenu" => $idmenu));
                $this->db->update("detailakses", $data);
            }
        }
        $hasil    = array('Sukses' => "Y", 'Pesan' => "Berhasil");
        return $hasil;
    }

    function saveM7Wizard($master, $items, $mode)
    {
        $this->db->trans_begin();;
        $id_name        = $master['id_name']; //mendapatkan name element id
        // $idperusahaan   = $this->session->userdata("idperusahaan");

        $action         = $master["act"];
        $tabelMaster    = $master['tabel'];
        // $tabel          = $master['tabeldet'];

        // print_r($_POST);
        $temp_id        = $this->input->post('temp_id');

        // echo "ini temp_id $temp_id, ini request $temp_idrequest";

        $data      = []; //array data insert/update
        $fieldunik = []; //array for cek unik data
        foreach ($items as $k) { //menginisialisasi value per colom dan cek unik data
            $field          = $k['nm'];
            $value          = $this->input->post("$field");
            $jenis          = $k['jns'];

            if ($jenis == "checkbox") {
                $data["$field"] = isset($_POST["$field"]) ? "Y" : "T";
            } elseif ($jenis == "checkboxgroup") {
                if (isset($_POST["$field"])) {
                    $value = implode(",", $value);
                } else {
                    $value = "";
                }
                $data["$field"] = $value;
            } else {
                $value =  valtodb($jenis, $value);
                if ($jenis == "text" || $jenis == "textarea") {
                    $value = strtoupper($value);
                }
                $data["$field"] =  $value;
            }

            $unik           = $k['unik'];
            $label          = $k['label'];

            if ($unik == "Y") {
                $dt['kolom'] = $field;
                $dt['label'] = $label; //fungsinya buat nanti show
                $dt['value'] = $this->input->post("$field");
                $fieldunik[]   = $dt;
            }
        }

        if ($action == "add") {
            $data['isdeleted']        = 0;
            $data['useri']      = $this->session->userdata("username");
            $data['iduseri']      = $this->session->userdata("iduser");
            $data['created']    = date('Y-m-d H:i:s');
        } elseif ($action == "edit") {
            $data['usere']      = $this->session->userdata("username");
            $data['idusere']      = $this->session->userdata("iduser");
            $data['modified']    = date('Y-m-d H:i:s');
        }
        $Sukses  = "Y";
        $Pesan   = "";



        $status = "";
        if ($Sukses == "Y") {
            if ($mode == "draft") {
                $status = "O";
            } elseif ($mode == "submit") {
                $status = "I";
            } else {
                $status = "O";
            }
            $data["status"] = $status;
        }

        //    print_r($data);

        if ($Sukses == "Y") {
            //eksekusi
            $kondisi = array("temp_id" => $temp_id);
            //  $dy["last_modified"] = date("Y-m-d H:i:s");
            $data["modified"] = date("Y-m-d H:i:s");
            $data["status"] = $status;
            $data["usere"]  = $this->session->userdata("username");
            $this->db->where($kondisi);
            $this->db->update("$tabelMaster", $data);
            //   echo $this->db->last_query();
            $Pesan = "Berhasil";
        }


        $this->db->trans_commit();
        $hasil    = array('Sukses' => $Sukses, 'Pesan' => $Pesan);
        return $hasil;
    }


    function saveM7($master, $items, $from = NULL, $dataexcel = NULL)
    {

        if ($from == NULL) {
            $ytexcel = "T";
        } else {
            $ytexcel = "Y";
        }

        $this->db->trans_begin();
        $id_name   = $master['id_name']; //mendapatkan name element id
        $id        = $this->input->post("$id_name");
        $action    = ($ytexcel == "Y") ? "add" : $this->input->post('action');
        $tabel     = $master['tabel'];
        $data      = []; //array data insert/update
        $fieldunik = []; //array for cek unik data



        foreach ($items as $k) { //menginisialisasi value per colom dan cek unik data
            $field          = $k['nm'];
            $value          = ($ytexcel == "Y") ? $dataexcel["$field"] : $this->input->post("$field");
            $jenis          = $k['jns'];
            $data["$field"] = valtodb($jenis, $value);
            $unik           = $k['unik'];
            $label          = $k['label'];

            if ($jenis == "checkbox") {
                $data["$field"] = isset($_POST["$field"]) ? "Y" : "T";
            }

            if ($unik == "Y") {
                $dt['kolom'] = $field;
                $dt['label'] = $label; //fungsinya buat nanti show
                $dt['value'] = ($ytexcel == "Y") ? $dataexcel["$field"] : $this->input->post("$field");
                $this->input->post("$field");
                $fieldunik[]   = $dt;
            }
        }

        if ($action == "add") {
            $data["status"] = "O";
            $data["temp_id"]    = cek_id();

            $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from $tabel where isdeleted=0")->row_array();
            $data["num"]        = $k["maxnum"];
            $data['isdeleted']  = 0;
            $data['useri']      = $this->session->userdata("username");
            $data['iduseri']    = $this->session->userdata("iduser");
            $data['created']    = date('Y-m-d H:i:s');
        } elseif ($action == "edit") {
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

            $kondisi = ($action == "add") ? "" : " and id<>'$id'";
            $ada    = $this->db->query("select $kolom from $tabel where $kolom='$value' and isdeleted=0 $kondisi")->num_rows();

            $Sukses = ($ada > 0) ? "T" : "Y";
            $Pesan  = ($Sukses == "T") ? "$label : $value Sudah digunakan" : "";
            if ($Sukses == "T") {
                break;
            }
        }
        //update idaplikasi dan idlevel 
        $idjabatan = $this->input->post("idjabatan");
        $lev = $this->db->query("select idlevel from m_jabatan where id='$idjabatan'")->row_array();
        $idlevel = $lev["idlevel"];
        $idaplikasi = getIdAplikasi();
        $data["idlevel"] = $idlevel;
        $data["idaplikasi"] = $idaplikasi;
        $data["ispegawai"] = "Y";

        $idjabatanteamlevel = $this->input->post("idjabatanteamlevel");
        $idlevteam          = $this->db->query("select idlevel,nama from m_jabatanteamlevel where id='$idjabatanteamlevel'")->row_array();
        $idlevelteam        = $idlevteam["idlevel"];
        $jabatanteamlevel   = $idlevteam["nama"];
        $data["idlevelteam"] = $idlevelteam;
        $data["jabatanteamlevel"] = $jabatanteamlevel;


        //    $data["ispegawai"] = "Y";

        if ($Sukses == "Y") {
            //eksekusi
            if ($action == "add") {
                //kode 
                $kode = getKodePegawai($idlevel);
                $data["kode"] = $kode;
                $options = ['cost' => 10,];
                $firstpassword = "BlesscomHebat";
                $data["password"] = password_hash($firstpassword, PASSWORD_DEFAULT, $options);
                $data["newpassword"] = "Y";
                $this->db->set('id', 'UUID()', FALSE);
                $this->db->insert("$tabel", $data);
            } elseif ($action == "edit") {
                $this->db->where("id", $id);
                $this->db->update("$tabel", $data);
            }
            $Pesan = "Berhasil";
        }

        $this->db->trans_commit();
        $hasil    = array('Sukses' => $Sukses, 'Pesan' => $Pesan);
        return $hasil;
    }

    function hpsM7($tabelmaster, $syarathapus, $id)
    {
        //cek syarat hapus dulu.
        $Sukses = "Y";
        $this->db->trans_begin();;

        foreach ($syarathapus as $s) {
            $tabel       = $s['tabel'];
            $relasikolom = $s['relasikolom'];
            $pesan_gagal = $s['pesan_gagal'];
            $ada = $this->db->query("select $relasikolom from $tabel where $relasikolom='$id' and isdeleted=0")->num_rows();
            if ($ada > 0) {
                $Sukses = "T";
                $Pesan  = $pesan_gagal;
                break;
            }
        }

        if ($Sukses == "Y") {
            $this->db->where("id", $id);
            $this->db->update("$tabelmaster", array("isdeleted" => "1", "iduserd" => $this->session->userdata("iduser"), "deleted" => date("Y-m-d H:i:s")));
            $Pesan = "Berhasil";
        }
        $this->db->trans_commit();
        return array('Sukses' => $Sukses, "Pesan" => $Pesan);
    }

    // ------------------
    // Wilayah Kerja
    // ------------------
    public function getUserLevel($iduser)
    {
        $q = $this->db
            ->select('b.level')
            ->from('m_user a')
            ->join('m_level b', 'a.idlevel = b.id')
            ->where('a.id', $iduser)
            ->get()->row();

        return $q->level;
    }

    public function getWilayahKerjaByUser($iduser)
    {
        // Check role
        $level = $this->getUserLevel($iduser);

        $this->db
            ->from('t_wilayah_kerja a')
            ->where('iduser', $iduser);

        switch ($level) {
            case 'OT':
                $this->db
                    ->select('b.id, concat(b.nama, " - ", c.nama, ",", d.nama, ",", e.nama, ",", f.nama) as text')
                    ->join('m_toko b', 'a.idtoko = b.id')
                    ->join('m_provinsi c', 'b.idprovinsi = c.id')
                    ->join('m_kabupaten d', 'b.idkabupaten = d.id')
                    ->join('m_kecamatan e', 'b.idkecamatan = e.id')
                    ->join('m_kelurahan f', 'b.idkelurahan = f.id');
                break;
            default:
                $this->db
                    ->select('b.id,b.nama as text')
                    ->join('m_kabupaten b', 'a.idkabupaten = b.id');
                break;
        }

        return $this->db->get()->result();
    }

    public function getListWilayahKerja($filter)
    {
        $limit = 20;

        switch ($filter['level']) {
            case 'OT':
                $this->db->select('a.id, concat(a.nama, " - ", b.nama, ",", c.nama, ",", d.nama, ",", e.nama) as text')
                    ->from('m_toko a')
                    ->join('m_provinsi b', 'a.idprovinsi = b.id')
                    ->join('m_kabupaten c', 'a.idkabupaten = c.id')
                    ->join('m_kecamatan d', 'a.idkecamatan = d.id')
                    ->join('m_kelurahan e', 'a.idkelurahan = e.id');
                break;
            default:
                $this->db->select('a.id,a.nama as text')
                    ->from('m_kabupaten a');
                break;
        }
        $this->db->where(['a.isdeleted' => 0]);

        // Search terms
        if (isset($filter['search'])) {
            $this->db->like('a.nama', $filter['search']);
        }

        // Pagination
        $this->db->order_by('text');
        $this->db->limit($limit, $filter['page'] * $limit);

        $q = $this->db->get()->result();

        $data['results'] = $q;
        $data['pagination'] = ["more" => count($q) >= $limit];

        return $data;
    }

    public function saveWilayahKerja($data)
    {
        $table = 't_wilayah_kerja';

        $this->db->trans_start();

        // Clear this user data
        $this->db->delete($table, ['iduser' => $data['iduser']]);

        // Insert new data
        if (!empty($data['wilayah'])) {
            foreach ($data['wilayah'] as $key => $value) {
                $insertData = [
                    'iduser' => $data['iduser'],
                    'iduseri' => $this->session->iduser,
                ];
                switch ($data['level']) {
                    case "OT":
                        $insertData['idtoko'] = $value;
                        break;
                    default:
                        $insertData['idkabupaten'] = $value;
                        break;
                }

                $this->db->insert($table, $insertData);
            }
        }
        $this->db->trans_complete();
    }
}
