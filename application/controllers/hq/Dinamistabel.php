<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dinamistabel extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        
        $this->scope  = "hq";
        $this->lastversion = getLastVersion(); 
        $this->load->model($this->scope.'/Model_dinamistabel');
        $this->folderview = "dinamistabel";
        $this->things = "Dinamistabel";
        $this->master = array(
            "company_id" => COMPANY_ID,
            "scope" =>  $this->scope,
            "leveluser" => $this->session->userdata("level"),
            "id_form" => "formM7", // form input edit
            "tabel" => "m_dinamistabel",
            "id_name" => "idM7", // id data per row
            "kolom" => 2, // jml kolom saat di form inputan
            "judul" => "Master " . $this->things, // Judul Tabel
            "controller" => $controller, // Nama Kontroller
            "btnSubmitID" => "btM7", // id Button submit di Form Input Edit
            "addbtn" => "addM7", // id Button Add
            "edtbtn" => "edtM7",
            "hpsbtn" => "hpsM7",
            "tbl" => "tabelM7", // id data tabel
            "control2" => "ieM7", //nama fungsi di Kontroller untuk Input Edit
            "con_save" => "saveM7",
            "con_hapus" => "hpsM7",
            "con_detail" => "detailM7",
            "body" => "bodyM7", // div untuk mengisi data di modal
            "modal" => "modalM7", // nama modal
            "bread" => array( // bread
                array('caption' => 'Home',
                    'sparepart' => 'Dashboard',
                    'href' => 'Y'),
                array('caption' => 'Master',
                    'sparepart' => "Master",
                    'href' => 'Y'),
                array('caption' => $this->things,
                    'sparepart' => '',
                    'href' => 'T'),
            ),
            "forload" => "masterM7", // untuk load //refresh data
            "panelBody" => "datatabelM7", // namapanel
            "idTabel" => "data-table", // id tabel,
            "tampilkolom" => array("#","Action" ,"Kategori","Urut","Type Barang"),
           
            "base_url" => base_url(),
            "syarathapus" => array( //bisa beberapa tabel.
               
            ),
        );
        //variable for model
        $this->tabel = "m_dinamistabel a";
        $this->column_order = array( null, null,"a.kode","a.type");
        $this->column_search = array("a.type");
        $this->order = array("a.num" => "asc");

     //untuk select kolom nm = harus sama dengan nama kolom di base_tabel
       

    }
    public function ieDinamisTabel()
    {
        $action = $this->input->post('action');
        $temp_id = $this->input->post('temp_id');
        $temp_idtabel = $this->input->post('temp_idtabel');
        $idparent = $this->input->post('idparent');

        $ie_items = getIeItemsBuatForm($idparent);

        $t = $this->db->query("select namatabeldet,label,idtabel from t_buatformdet where id='$idparent'")->row_array();
        $tabel = $t["namatabeldet"];
        $judul = $t["label"];
        $idtabel = $t["idtabel"];

        $master = $this->master;
        $master["tabel"] = $tabel;
        $master["judul"] = $judul;
        $master["idtabel"] = $idtabel;
        $master["temp_id"] = $temp_id;

        $master["idparent"] = $idparent;

        $data['act'] = $action;
        $data['master'] = $master;
        $data['items'] = $ie_items;
        return $this->load->view($this->scope."/".$this->folderview . '/ieDinamisTabel', $data);
    }

    public function saveM7()
    {
        $idparent = $this->input->post('idparent');
        $temp_id = $this->input->post('temp_id');

        $ie_items = getIeItemsBuatForm($idparent);
        $t = $this->db->query("select namatabeldet,label,idtabel from t_buatformdet where id='$idparent'")->row_array();

        $tabel = $t["namatabeldet"];
        $judul = $t["label"];
        $idtabel = $t["idtabel"];

        $master = $this->master;
        $master["tabel"] = $tabel;
        $master["judul"] = $judul;
        $master["idtabel"] = $idtabel;
        $master["temp_id"] = $temp_id;

        $master["idparent"] = $idparent;

        $items = $ie_items;
        // print_r($items);
        $hasil = $this->Model_dinamistabel->saveM7($master, $items);
        $hasil["vartabel"] = "tabel_$tabel";
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
    }

    public function hpsM7()
    {
        $idparent = $this->input->post('idparent');
        $temp_id = $this->input->post('temp_id');
       

        $t = $this->db->query("select namatabeldet,label,idtabel from t_buatformdet where id='$idparent'")->row_array();

        $tabel = $t["namatabeldet"];
        $judul = $t["label"];
        $idtabel = $t["idtabel"];

        $master = $this->master;
        $master["tabel"] = $tabel;
        $master["judul"] = $judul;
        $master["idtabel"] = $idtabel;
        $master["temp_id"] = $temp_id;

        $master["idparent"] = $idparent;


        $master = $this->master;
        $tabelmaster = $tabel;
        $syarathapus = array();
        $id = $this->input->post("id");
        $hasil = $this->Model_dinamistabel->hpsM7($tabelmaster, $syarathapus, $id);
        $hasil["vartabel"] = "tabel_$tabel";
        $hasil["idtabel"] = $idtabel;
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
    }

    function updateNewID(){
        $dt = $this->db->query("select * from temp1 order by id desc")->result_array();
        foreach($dt as $d){
            $id = $d["id"];
            echo "idsebelumnya $id";
            $newid = $id+5;
            echo "- idskrg $newid <br>";
             $this->db->query("update temp1 set id=$newid");
        }
    }

    function pindahForm(){
        $tabeldetAsal = "t_buatformdetarif";
        $tabeldetRowAsal = "t_buatformdetrowarif";

        $tabelDetTujuan  = "t_buatformdet";
        $tabeldetRowTujuan = "t_buatformdetrow";

        $dataDet = $this->db->query("select * from $tabeldetAsal order by id asc")->result_array();
        foreach($dataDet as $d){
            $idparent = $d["id"];
            unset($d["id"]);
            $this->db->insert("$tabelDetTujuan",$d);
            $last_id =  $this->db->insert_id();

            $cekDetail = $this->db->query("select * from $tabeldetRowAsal where idparent=$idparent")->result_array();
            foreach($cekDetail as $c){
                unset($c["idparent"]);
                unset($c["id"]);
                $c["idparent"] = $last_id;
                $this->db->insert("$tabeldetRowTujuan",$c);
            }
        }
    }

    public function ajax_list()
    {

        // $temp_id_tabel = $this->master["temp_id_tabel"];
        $idparent = $this->uri->segment(4); // id t_buatformdet
        $temp_id = $this->uri->segment(5); // id t_buatformdet
        $dttabel       = showDataTabelNewDet($idparent);
        $tabel         = $dttabel["namatabeldet"]." a"; // $this->tabel;
     
        $showtampilkolom = showTampilKolomDetail($idparent,"tabel");
        $ajax_column     = $showtampilkolom["ajax_column"];
        $this->Model_dinamistabel->set_variable($showtampilkolom,$tabel,$temp_id);
        $list            = $this->Model_dinamistabel->get_datatables();

        $data   = array();
        $no     = $_POST['start'];
        $master = $this->master;
        $edtbtn =  "";
        $edtdis =  "";
        $hpsbtn = "";
        $hpsdis = "";
        // $edtbtn =  $master['edtbtn'];
        // $edtdis = $master["yEdit"] == "T" ? "disabled" : "";
        // $hpsbtn = $master['hpsbtn'];
        // $hpsdis = $master["yDelete"] == "T" ? "disabled" : "";

        foreach ($list as $dt) {
            $id = $dt->id;
            $no++;
            $row = array();

            $edit = "editdinamis_".$idparent;
            $hapus = "hapusdinamis_".$idparent;
           
            $row[] = $no;
            $row[] = "<div class='btn-group' >
                        <button type='button' $edtdis data-id='$id' data-idparent='$idparent' data-toggle='tooltip' title='Edit'
                        class='btn btn-primary btn-xs $edit'>
                        <i class='fa fa-edit fa-md'></i>
                        </button>
                        <button type='button' $hpsdis data-item='$dt->id' data-idparent='$idparent'  data-id='$dt->id' data-toggle='tooltip' title='Hapus'
                            class='btn btn-danger btn-xs $hapus'>
                            <i class='fa fa-trash fa-md'></i>
                        </button>
                    </div>";


            foreach($ajax_column as $a){
                $row[] = $dt->$a;   
            }

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_dinamistabel->count_all(),
            "recordsFiltered" => $this->Model_dinamistabel->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);



    }

    
}
