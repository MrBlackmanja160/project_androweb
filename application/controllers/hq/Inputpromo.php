<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Inputpromo extends CI_Controller
{

    /**
     * Index Page for this controller.
     *
     * Maps to the following URL
     *         http://example.com/index.php/welcome
     *    - or -
     *         http://example.com/index.php/welcome/index
     *    - or -
     * Since this controller is set as the default controller in
     * config/routes.php, it's displayed at http://example.com/
     *
     * So any other public methods not prefixed with an underscore will
     * map to /index.php/welcome/<method_name>
     * @see https://codeigniter.com/user_guide/general/urls.html
     */
    public $master;
    public $lastversion;
    public $ie_items;
    public $ie_detail;
    public $ie_detailsub;
    public $ie_master;
    public $column_order;
    public $column_search;
    public $order;
    public $column_orderDet;
    public $column_searchDet;
    public $orderDet;
    public $tabel;
    public $tabelDet;
    public $folderview;
    public $things;
    public $scope;
    public $isglobal;
    //default tabel ada userI,created,userE,modified
    //urutan. ubah class paling atas.
    //find replace Model_xxx to Model_yyyy
    //isi data master.
    //show error log ada di index.php di direktori utama.
    // set define('ENVIRONMENT', isset($_SERVER['CI_ENV']) ? $_SERVER['CI_ENV'] : 'development');
    /*
    case 'development':
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    break;
     */

    public function __construct()
    {
        parent::__construct();

        chek_session();
        //Standard Tabel , ada kolum userI varchar(20),created datetime,userE varchar(),modified datetime,HPS int

        $hs = $this->uri->segment(1);
        $controller = $this->uri->segment(2);
        $z = $this->db->query("select id from menu where anc='$controller' and scope='$hs' and isdeleted=0")->row_array();
        $idmenu = $z["id"];
        $p = $this->db->query("select a.parent,
                               a.menu,
                               b.id,
                               b.menu as menuparent
                               from menu a
                               left join menu b
                               on a.parent=b.id
                               where a.id='$idmenu'")->row_array();

        $idlevel = $this->session->userdata("idlevel");
        $query2 = "select a.add,a.edit,a.delete,a.print from detailakses a 
                   where a.idmenu='$idmenu' and a.idlevel='$idlevel'";
        $akses  = $this->db->query($query2)->row_array();

        //  echo $this->db->last_query();

        $iduser = $this->session->userdata("iduser");
        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin,$iduser);
        $status_check_in = $infoLog["status_check_in"];

        //set manualy
        $this->scope = "hq";
        $this->lastversion = getLastVersion();
        $this->isglobal = "T";
        ($this->isglobal == "Y") ? $this->load->model('global/Model_inputpromo') : $this->load->model($this->scope . '/Model_inputpromo');
        $this->folderview = ($this->isglobal == "Y") ? "global/inputpromo" : $this->scope . "/inputpromo";
        $this->things = "Inputpromo";
        $this->master = array(
            "company_id" => COMPANY_ID,
            "iduser" => $this->session->userdata("iduser"),
            "scope" => $this->scope,
            "leveluser" => $this->session->userdata("level"),
            "idmenu" => $idmenu,
            "menuparent" => $p["menuparent"],
            "menu" => $p["menu"],
            "yAdd" => isset($akses["add"]) ? $akses["add"] : "T",
            "yEdit" => isset($akses["edit"]) ? $akses["edit"] : "T",
            "yDelete" => isset($akses["delete"]) ? $akses["delete"] : "T",
            "yPrint" => isset($akses["print"]) ? $akses["print"] : "T",
            "form_master" => "formM7", // form input edit
            "form_detail" => "formM7det",
            "tabel" => "t_inputpromo",
            "tabeldet" => "t_inputpromodet",
            "save_master" => "savemaster",
            "save_detail" => "savedetail",
            "idTabel" => "data-table", // id tabel,
            "idTabelDet" => "data-tabledet", // id tabel,
            "id_name" => "idM7", // id data per row
            "tampilkolom" => array("#", "Action", "Nobukti", "Tanggal","MD", "Toko"),
            "tampilkolomdet" => array("#","Keterangan", "Foto"),
            "judul" => $p["menu"], // Judul Tabel
            "detail_judul" => "Detail " . $p["menu"],
            "controller" => $this->things, // Nama Kontroller
            "btnSubmitID" => "btM7", // id Button submit di Form Input Edit
            "btnsubmit_master" => "btsubmitmaster", // id Button submit di Form Input Edit
            "btnsubmit_detail" => "btsubmitdetail", // id Button submit di Form Input Edit
            "addbtn" => "addM7", // id Button Add
            "edtbtn" => "edtM7",
            "hpsbtn" => "hpsM7",
            "edtbtntransaksi" => "edtM7Transaksi",
            "control2" => "ieM7", //nama fungsi di Kontroller untuk Input Edit
            "con_save" => "saveM7",
            "con_hapus" => "hpsM7",
            "con_detail" => "detailM7",
            "body" => "bodyM7", // div untuk mengisi data di modal
            "modal" => "modalM7", // nama modal
            "forload" => "masterM7", // untuk load //refresh data
            "panelBody" => "datatabelM7", // namapanel
            "base_url" => base_url(),
            "status_check_in" => $infoLog["status_check_in"],
            "idtoko" => $infoLog["idtoko"],
            "typeToko" => $infoLog["typeToko"],
            "syarathapus" => array( //bisa beberapa tabel.
            ),
            "syarathapusDet" => array( //bisa beberapa tabel.

            ),
        );
        //variable for model
        $this->tabel = "t_inputpromo a";
        $this->tabelDet = "t_inputpromodet a";

        $this->column_order = array(null, null, "a.nobukti","b.nama","a.useri");
        $this->column_search = array("a.nobukti","b.nama","a.useri");
        $this->order = array("a.created" => "desc");

        
        $this->column_orderDet = array(null, null, "a.kode", "a.nama", "f.type", "c.merk", "g.satuan", "h.kategori", "d.kelompokinputpromo");
        $this->column_searchDet = array("a.kode", "a.nama", "f.type", "c.merk", "g.satuan", "h.kategori", "d.kelompokinputpromo");
        $this->orderDet = array("a.created" => "asc");

        //untuk select kolom nm = harus sama dengan nama kolom di base_tabel
        //"tampilkolom" => array("#","Action" ,"Kode","Nama","Merk","Kelompok","Jenis","PPN"),



        $level = $this->session->userdata("level");
        $idtoko = $infoLog["idtoko"];
        $iduser = $this->session->userdata("iduser");

        $this->ie_master = ieMasterInputPromo($level, $idtoko, $iduser);
        // $this->ie_detail = ieDetailPembelianProduk();
        $this->ie_detailsub = ieDetailSubinputpromo();
    }

    public function retur()
    {

        $temp_id = $this->input->post("temp_id");
        $this->db->trans_begin();

        $Pesan = "Berhasil";
        $Sukses = "T";

        $dtbukti = $this->db->query("select * from t_inputpromo where temp_id=$temp_id")->row_array();
        $nobuktibeli = $dtbukti["nobukti"];
        // echo $nobukti;
        $pj           = strlen($nobuktibeli);
        $potong       = substr($nobuktibeli, 2, $pj);
        $nobuktiretur = "RB" . $potong;
        if ($nobuktiretur == $nobuktibeli) {
            $nobuktiretur = $nobuktibeli . "-1";
        }
        $new_temp_id  = "";


        $cek = $this->db->query("select * from t_returinputpromo where isdeleted=0 and status='O'")->num_rows();
        if ($cek > 0) {
            $Sukses = "T";
            $Pesan  = "Masih Ada Bukti Retur Status O";
        } else {

            $dtmasterduplikat = $dtbukti;
            $new_temp_id  = cek_id();
            unset($dtmasterduplikat["temp_id"]);
            unset($dtmasterduplikat["tglinvoice"]);
            unset($dtmasterduplikat["created"]);
            unset($dtmasterduplikat["num"]);
            unset($dtmasterduplikat["useri"]);
            unset($dtmasterduplikat["nobukti"]);
            unset($dtmasterduplikat["nobuktiexport"]);
            unset($dtmasterduplikat["nobuktiretur"]);
            unset($dtmasterduplikat["id"]);
            unset($dtmasterduplikat["status"]);
            $dtmasterduplikat["nobukti"]      = $nobuktiretur;
            $dtmasterduplikat["status"]       = "O";
            $dtmasterduplikat["nobuktibeli"]  = $nobuktibeli;
            $dtmasterduplikat["temp_id"]      = $new_temp_id;
            $dtmasterduplikat["temp_idbeli"]  = $temp_id;
            $dtmasterduplikat["tglinvoice"]   = date("Y-m-d");
            $dtmasterduplikat["created"] = date("Y-m-d H:i:s");
            $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from t_inputpromo where isdeleted=0")->row_array();
            $dtmasterduplikat["num"]        = $k["maxnum"]; //nnati tidak perlu diubah
            $dtmasterduplikat["useri"]      = $this->session->userdata("username");

            $this->db->set('id', 'UUID()', FALSE);
            $this->db->insert("t_returinputpromo", $dtmasterduplikat);

            $detail = $this->db->query("select * from t_inputpromodet where temp_id=$temp_id")->result_array();
            foreach ($detail as $d) {
                unset($d["temp_id"]);
                unset($d["created"]);
                unset($d["deleted"]);
                unset($d["id"]);
                $d["temp_id"] = $new_temp_id;
                $d["created"] = date("Y-m-d H:i:s");
                $this->db->set('id', 'UUID()', FALSE);
                $this->db->insert("t_returinputpromodet", $d);
            }

            $Sukses = "Y";
            $Pesan  = "Berhasil";
        }

        $this->db->trans_commit();

        $hasil         =  array("Sukses" => $Sukses, "Pesan" => $Pesan, "temp_idretur" => $new_temp_id);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function index()
    {
        $kopjudul      = getKopJudul();
        $master        = $this->master;
        $judul         = $master['judul'];
        $data["scope"] = $this->scope;
        $namastore     = "";

        if ($this->scope == "store") {
            $iddivisi = $this->session->userdata("iddivisi");
            $div = $this->db->query("select * from divisi where id='$iddivisi'")->row_array();
            $namastore = $div["name"];
        }

        $this->session->set_userdata(
            array(
                "menuaktif" => $master["menuparent"], //khusus home tampilkan
                "submenuaktif" => $master["menu"], //khusus home tampilkan
                "judul" => $judul . ' | ' . $kopjudul
            )
        );

        $master = $this->master;
        $master["status_checkin"] = $this->session->userdata("status_checkin");
        $data['master'] = $this->master;
        $data["idt"] = $this->db->query("select * from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
        $iduser = $this->session->userdata("iduser");
        $user = $this->db->query("select * from m_user where id='$iduser'")->row_array();
        $data["user"] = $user;
        $data["namastore"] = $namastore;

        $data["csspagelevel"] = array(
            "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css",
            "assets/plugins/gritter/css/jquery.gritter.css",
            "assets/plugins/bootstrap-select/bootstrap-select.css",
            "assets/plugins/DataTables/media/css/dataTables.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/Buttons/css/buttons.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/Responsive/css/responsive.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/AutoFill/css/autoFill.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/ColReorder/css/colReorder.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/KeyTable/css/keyTable.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/RowReorder/css/rowReorder.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/Select/css/select.bootstrap.min.css",
            "assets/plugins/select2/dist/css/select2.min.css",
            "assets/css/sevensmarts.css?version=" . $this->lastversion,
        );

        $data["jspagelevel"] = array(
            "assets/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js",
            "assets/js/app/jquery.form-validator.min.js",
            "assets/plugins/bootstrap-sweetalert/sweetalert.min.js",
            "assets/plugins/bootstrap-select/bootstrap-select.min.js",
            "assets/plugins/DataTables/media/js/jquery.dataTables.js",
            "assets/plugins/DataTables/media/js/dataTables.bootstrap.min.js",
            "assets/plugins/DataTables/extensions/Buttons/js/dataTables.buttons.min.js",
            "assets/plugins/DataTables/extensions/Buttons/js/buttons.bootstrap.min.js",
            "assets/plugins/DataTables/extensions/Buttons/js/buttons.flash.min.js",
            "assets/plugins/DataTables/extensions/Buttons/js/jszip.min.js",
            "assets/plugins/DataTables/extensions/Buttons/js/pdfmake.min.js",
            "assets/plugins/DataTables/extensions/Buttons/js/vfs_fonts.min.js",
            "assets/plugins/DataTables/extensions/Buttons/js/buttons.html5.min.js",
            "assets/plugins/DataTables/extensions/Buttons/js/buttons.print.min.js",
            "assets/plugins/DataTables/extensions/Responsive/js/dataTables.responsive.min.js",
            "assets/plugins/DataTables/extensions/AutoFill/js/dataTables.autoFill.min.js",
            "assets/plugins/DataTables/extensions/ColReorder/js/dataTables.colReorder.min.js",
            "assets/plugins/DataTables/extensions/KeyTable/js/dataTables.keyTable.min.js",
            "assets/plugins/DataTables/extensions/RowReorder/js/dataTables.rowReorder.min.js",
            "assets/plugins/DataTables/extensions/Select/js/dataTables.select.min.js",
            "assets/plugins/jquery-datatables-checkboxes/js/dataTables.checkboxes.min.js",
            "assets/plugins/bootstrap-combobox/js/bootstrap-combobox.js",
            "assets/js/bootstrap-filestyle.min.js",
            "assets/loading/loadingoverlay.min.js",
            "assets/plugins/highlight/highlight.common.js",
            "assets/js/demo/render.highlight.js",

            "assets/plugins/select2/dist/js/select2.min.js",
            "assets/js/app/tabel/tabel" . $this->things . ".js?version=" . $this->lastversion,
            "assets/js/number-divider.js",
            "assets/js/app/sevensmarts.js?version=" . $this->lastversion,
            "assets/js/app/firebase.js?version=" . $this->lastversion,
        );
        $data["customscript"] = "Tabel.init('" . base_url() . "');
                                  Sevensmarts.init('" . base_url() . "');
                                  
                                  Highlight.init();
$('.formatmoney').divide({
                                        delimiter:'.',
                                        divideThousand:true,
                                        delimiterRegExp: /[\.\,\s]/g
                                    });
                                  ";

        $otority = cekOtority($this->scope);
        $this->load->view("global/header_menu", $data);
        if ($otority) {
            $this->load->view($this->folderview . "/content");
            $this->load->view('global/modalscope');
            $this->load->view("global/modalwidth");
        } else {
            $this->load->view("global/forbidden");
        }
        $this->load->view("global/footer");
    }

    public function saveSub()
    {
        $master        = $this->master;
        $items         = $this->ie_detailsub;
        $temp_id       = $this->input->post("temp_id");


    $hasil         = $this->Model_inputpromo->saveSub($master, $items, $temp_id,"website");
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function savemaster()
    {
        $master        = $this->master;
        $items         = $this->ie_master;
        $mode          = $this->uri->segment(4);
        $idsales_asdivisi        = $this->input->post("idsales_asdivisi"); //->userdata("iduser");
        $idtoko        = $this->input->post("idpelanggan"); //->userdata("iduser");
        $temp_id             = $this->input->post("temp_id");

        // Upload foto
        // $photos = [];
        // foreach ($this->input->post() as $key => $value) {
        //     $substr = substr($key, 0, 10);
        //     $idjenisfoto = substr($key, 10);

        //     if ($substr == "foto-file-") {
        //         if (!empty($value)) {
        //             $photos[] = [
        //                 "temp_id" => $temp_id,
        //                 "idjenisphoto" => $idjenisfoto,
        //                 "foto" => $value,
        //             ];
        //         }
        //     }
        // }

        $hasil         = $this->Model_inputpromo->savemaster($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }


    public function savedetail()
    {

        $master        = $this->master;
        $items         = $this->ie_detail;

        $hasil         = $this->Model_inputpromo->savedetail($master, $items);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function explore()
    {
        $kopjudul = getKopJudul();
        $master = $this->master;
        $judul = $master['judul'];
        $data["scope"] = $this->scope;
        $namastore = "";

        if ($this->scope == "store") {
            $iddivisi = $this->session->userdata("iddivisi");
            $div = $this->db->query("select * from divisi where id='$iddivisi'")->row_array();
            $namastore = $div["name"];
        }

        $this->session->set_userdata(
            array(
                "menuaktif" => $master["menuparent"], //khusus home tampilkan
                "submenuaktif" => $master["menu"], //khusus home tampilkan
                "judul" => $judul . ' | ' . $kopjudul
            )
        );

        $temp_id = $this->uri->segment(4);
        $data["temp_id"] = $temp_id;
        $tabel = $master["tabel"];
        $tabeldetail = $master["tabeldet"];

        $cek = $this->db->query("select *,date_format(tglinvoice,'%d/%/m%/Y') as tanggal from $tabel where temp_id=$temp_id");

        if ($cek->num_rows() == 0) {
            $action = "add";
            $status = "O";
            $statusadddetail = "T";
            $iddivisiinput = "";
            $tanggalbukti  = date("d/m/Y");
        } else {
            $action = "edit";
            $y = $cek->row_array();
            $status = $y["status"];
            $iddivisiinput = $y["iddivisi"];
            if ($status == "O") {
                $statusadddetail = "Y";
            } else {
                $statusadddetail = "T";
            }
            $tanggalbukti = $y["tanggal"];
        }

        $detail = $this->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0")->num_rows();
        if ($detail > 0) {
            $enable = "T";
        } else {
            $enable = "Y";
        }

        $data["action"]   = $action;
        $data["status"]   = $status;

        $master           = $this->master;


        //untuk setting master yang di disable pada kondisi tertentu
        $master["disablemaster"] = [
            "transaksi" => $master["controller"],
            "content" => [
                ["id" => "idsuplier", "enable" => $enable],
                ["id" => "idsales_asdivisi", "enable" => $enable]
            ]
        ];  //func

        $master["status"] = $status;
        $master["action"] = $action;
        $master["statusadddetail"] = $statusadddetail;

        $data['master'] = $master;
        $data["idt"] = $this->db->query("select * from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
        $iduser = $this->session->userdata("iduser");
        $user = $this->db->query("select * from m_user where id='$iduser'")->row_array();
        $data["user"] = $user;
        $data["namastore"] = $namastore;

        $data["csspagelevel"] = cssPageLevel();


        $data["jspagelevel"] = jsPageLevel($this->things, $this->lastversion, "detail");
        $data["jspagelevel"][] = "assets/js/boki.js?v=" . $this->lastversion;

        $data["customscript"] = "Tabel.init('" . base_url() . "','" . $temp_id . "');
                                  Sevensmarts.init('" . base_url() . "');
                                  
                                  Highlight.init();

                                  $('.formatmoney').divide({
                                    delimiter:'.',
                                    divideThousand:true,
                                    delimiterRegExp: /[\.\,\s]/g
                                  });

                                  ";

        $data["ie_master"] = $this->ie_master;
        $data["ie_detail"] = $this->ie_detail;

        $otority = cekOtority($this->scope);

        $iddivisiaktif = $this->session->userdata("iddivisi");
        if ($iddivisiinput == "") {
            $aksesok = true;
        } elseif ($iddivisiaktif == $iddivisiinput) {
            $aksesok = true;
        } else {
            $aksesok = false;
        }

        $this->load->view("global/header_menu", $data);


        if ($otority && $aksesok) {
            $this->load->view($this->folderview . "/contentinput");
            $this->load->view('global/modalscope');
            $this->load->view("global/modalwidth");
        } else {
            $this->load->view("global/forbidden");
        }
        $this->load->view("global/footer");
    }

    public function cektempid()
    {
        $tempid = cek_id();
        $hasil = array("temp_id" => $tempid);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }



    public function setidsuplier()
    {
        $idjenissuplier = $this->input->post("idjenissuplier");
        $temp_id = $this->input->post("temp_id");
        $tabel   = $this->master["tabeldet"];
        $tabelmaster = $this->master["tabel"];

        $new["idjenissuplier"] = $idjenissuplier;
        $this->db->where(array("temp_id" => $temp_id, "isdeleted" => "0"));
        $this->db->update("$tabelmaster", $new);

        $hasil    = array(
            'Sukses'    => "Y",
            'Pesan'     => "Berhasil"
        );
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function ytpajak()
    {
        $ytpajak     = $this->input->post("ytpajak");
        $potonganinputpromo = valtodb("moneyjava", $this->input->post("potongan"));
        $temp_id     = $this->input->post("temp_id");
        $tabel       = $this->master["tabeldet"];
        $tabelmaster = $this->master["tabel"];

        $su          = $this->db->query("select ifnull(sum(total),0) as total from $tabel where temp_id=$temp_id and isdeleted=0")->row_array();
        $sa          = $this->db->query("select ifnull(potonganinputpromo,0) as potonganinputpromo from $tabelmaster where temp_id=$temp_id and isdeleted=0")->row_array();

        $total       = $su["total"];
        //  $potonganinputpromo = $sa["potonganinputpromo"];
        $grandtotal = $total - $potonganinputpromo;
        $pajak = 0;
        if ($ytpajak == "Y") {
            $pajak = $grandtotal * (10 / 100);
        }

        $grandakhir = $grandtotal + $pajak;
        $new["total"] = $total;
        $new["potonganinputpromo"] = $potonganinputpromo;
        $new["grandtotal"] = $grandtotal;
        $new["pajak"] = $pajak;
        $new["grandakhir"] = $grandakhir;

        $terbilang = terbilang($grandakhir);
        ///batas

        $this->db->where(array("temp_id" => $temp_id, "isdeleted" => "0"));
        $this->db->update("$tabelmaster", $new);

        $hasil    = array(
            'Sukses'    => "Y",
            'Pesan'     => "Berhasil",
            "data"      => array(
                "transaksi"           => "storepesanbaru",
                "total"             => convMoney($total),
                "potonganinputpromo" => convMoney($potonganinputpromo),
                "grandtotal"        => convMoney($grandtotal),
                "pajak"             => convMoney($pajak),
                "grandakhir"        => convMoney($grandakhir),


                "terbilang"   => $terbilang
            )
        );
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }


    function cetaknota()
    {
        $temp_id = $this->uri->segment(4);
        $master = $this->db->query("select a.*,concat(b.kode,' - ',b.nama) as suplier
                                   from t_inputpromo a 
                                   left join m_suplier b 
                                   on a.idsuplier = b.id
                                   left join divisi c 
                                   on a.iddivisi = c.id
                                   where a.temp_id=$temp_id ")->row_array();

        $detail = $this->db->query("select a.*,b.satuan,c.kode as kode,c.nama as namabarang,concat(c.kode,' - ',c.nama) as barang from 
                                    t_inputpromodet a
                                    left join m_satuanbarang b on a.idsatuan = b.id
                                    left join m_barang c on a.idbarang=c.id
                                    where a.temp_id=$temp_id and a.isdeleted=0 order by a.created asc");
        $idt     = $this->db->query("select * from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'");
        $data["record"] = $master;
        $data["detail"] = $detail->result_array();
        $data["idt"] = $idt->row_array();
        $iddivisi = $master["iddivisi"]; //$this->session->userdata("idcabang");
        $data["terbilang"] = terbilang($master["grandtotal"]);
        $data["divisi"] = $this->db->query("select * from divisi where id='$iddivisi'")->row_array();
        return $this->load->view($this->folderview . '/cetaknota', $data);
    }

    public function loaddetail()
    {

        $master        = $this->master;
        $items         = $this->ie_detail;
        $temp_id       = $this->input->post("temp_id");
        $hasil         = $this->Model_inputpromo->loaddetail($master, $temp_id);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function ajax_list()
    {
        $tabel = $this->tabel;
        $column_order = $this->column_order;
        $column_search = $this->column_search;
        $order = $this->order;
        $this->Model_inputpromo->set_variable($tabel, $column_order, $column_search, $order);
        $list = $this->Model_inputpromo->get_datatables();
        // echo $this->db->last_query();
        $data = array();
        $no     = $_POST['start'];
        $master = $this->master;
        $edtbtntransaksi = $master['edtbtntransaksi'];
        $edtdis =   $master["yEdit"] == "T" ? "disabled" : "";
        $hpsbtn =   $master['hpsbtn'];
        $hpsdis =   $master["yDelete"] == "T" ? "disabled" : "";
        $printdis = $master["yPrint"] == "T" ? "disabled" : "";



        foreach ($list as $dt) {
            //"tampilkolom" => array("#", "Action", "Nobukti","User Input", "Tanggal", "Keterangan", "Total","PPN","Grandtotal", "Status"),
            $id = $dt->id;
            $temp_id = $dt->temp_id;
            $no++;
            $row = array();
            $status = $dt->status;
            if ($status != "O") {
                $hpsdis = "disabled";
            }

            if ($status == "R") {
                //  $edtdis = "disabled";
                $printdis = "disabled";
                $hpsdis = "disabled";
            }
            $ppn = $dt->ytpajak;
            if ($ppn == "Y") {
                $pajak = convMoney($dt->pajak); //"<i class='fa fa-check' style='color:green'></i>";
            } else {
                $pajak = convMoney("0"); //"<i class='fa fa-times' style='color:red'></i>";
            }

            $btnubah = "";
            if($status=="O"){
                $hpsdis = "";
                $btnubah = "disabled";
            }

            if ($this->master["status_check_in"] == "") {
                $edtdis = "disabled";
                $hpsdis = "disabled";
            }


            // "tampilkolom" => array("#","Action" ,"Kode","Nama","Type","Merk","Satuan","Kategori","Kelompok","Suplier","Harga Beli","PPN"),
            $row[] = $no;
            $row[] = "<div class='btn-group' >
                        <button $edtdis type='button' data-temp_id='$temp_id' data-id='$id' data-toggle='tooltip' title='Edit'
                        class='btn btn-primary btn-xs $edtbtntransaksi'>
                        <i class='fa fa-edit fa-md'></i>
                        </button>

                        <button $printdis type='button'  data-temp_id='$temp_id' data-id='$id' data-status='$status' data-toggle='tooltip' title='Print'
                        class='btn btn-info btn-xs cetaknota'>
                        <i class='fa fa-print fa-md'></i>
                        </button>

                        <button $hpsdis type='button'  data-item='$dt->nobukti' data-id='$dt->id' data-toggle='tooltip' title='Hapus'
                        class='btn btn-danger btn-xs $hpsbtn'>
                        <i class='fa fa-trash fa-md'></i>
                        </button>

                        <button $btnubah data-id='$id' data-toggle='tooltip' title='Open Transaksi'
                            class='btn btn-warning btn-xs opentransaksi'>
                            <i class='fa fa-undo fa-md'></i>
                        </button>
                    </div>";

            $status = $dt->status;
            $nobukti = $dt->nobukti;
            if ($status == "O") {
                $btnnobukti = "<button class='btn btn-xs btn-danger' data-toggle='tooltip' title='Status O'>$nobukti</button>";
            } elseif ($status == "I") {
                $btnnobukti = "<button class='btn btn-xs btn-warning' data-toggle='tooltip' title='Status I'>$nobukti</button>";
            } elseif ($status == "C") {
                $btnnobukti = "<button class='btn btn-xs btn-success' data-toggle='tooltip' title='Status C'>$nobukti</button>";
            } elseif ($status == "R") {
                $btnnobukti = "<button class='btn btn-xs btn-grey' data-toggle='tooltip' title='Status Retur'>$nobukti</button>";
            } else {
                $btnnobukti = "<button class='btn btn-xs btn-default' data-toggle='tooltip' title='Status -'>$nobukti</button>";
            }

            $row[] = $btnnobukti;
            $row[] = tglX2Indonesia($dt->tglinvoice);
            $row[] = $dt->useri;
            $row[] = $dt->toko;
            
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_inputpromo->count_all(),
            "recordsFiltered" => $this->Model_inputpromo->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    public function ajax_listDet()
    {
        $tabelDet = $this->tabelDet;
        $column_orderDet = $this->column_orderDet;
        $column_searchDet = $this->column_searchDet;
        $orderDet = $this->orderDet;
        $temp_id = $this->uri->segment(4);
        $this->Model_inputpromo->set_variableDet($tabelDet, $column_orderDet, $column_searchDet, $orderDet, $temp_id);
        $list = $this->Model_inputpromo->get_datatablesDet();
        //    echo $this->db->last_query();
        $data = array();
        $no = 0;
        $master = $this->master;
        $edtbtn = $master['edtbtn'];
        $edtdis = $master["yEdit"] == "T" ? "disabled" : "";
        $hpsbtn = $master['hpsbtn'];
        $hpsdis = $master["yDelete"] == "T" ? "disabled" : "";

        $status_closed = $this->Model_inputpromo->checkMasterClosed($temp_id);

        $base_url = base_url();

        foreach ($list as $dt) {
            $id = $dt->id;
            $no++;
            $row = array();
            $status = $dt->status;

            if ($status != "O") {
                $hpsdis = "disabled";
                $edtdis = "disabled";
            }

            if ($status == "R") {
                $hpsdis = "disabled";
                $edtdis = "disabled";
            }

            //  "tampilkolomdet" => array("#", "Action", "Barang", "@Harga", "Qty","Total"),

            $row[] = $no;
           $row[] = $dt->ket;
           
            $foto = $dt->foto;

            $src = base_url("assets/images/lampiran/pilihimage.png");
            if (!empty($foto)) {
                $src = base_url("assets/images/lampiran/" . $foto);
            }

            $row[] = '
            <a href="' . $src . '" data-lightbox="gallery-group-1">
                <img class="foto-preview" id="img-file-' . $id . '" src="' . $src . '" alt="Foto activity"/>
            </a>
            ';

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_inputpromo->count_allDet(),
            "recordsFiltered" => $this->Model_inputpromo->count_filteredDet(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    public function ajax_listDetSub()
    {
        $tabel          = "t_inputpromodet a";
        $column_order = array("");
        $column_search = array("");
        $order = array("");

        // print_r($this->input->post());

        $idjenisphoto = $this->input->post("idjenisphoto");
        $temp_id = $this->input->post("temp_id");

        $this->Model_inputpromo->set_variableDetSub($tabel,$idjenisphoto,$temp_id,$column_order, $column_search, $order);
        $list = $this->Model_inputpromo->get_datatablesDetSub();

        // echo $this->db->last_query();
        $data = array();
        $no = $_POST['start'];

        $master = $this->master;
        $edtbtn = $master['edtbtn'];
        $edtdis = $master["yEdit"] == "T" ? "disabled" : "";
        $hpsbtn = $master['hpsbtn'];
        $hpsdis = $master["yDelete"] == "T" ? "disabled" : "";

        foreach ($list as $dt) {
            //"tampilkolom" => array("#", "Action", "Nobukti","User Input", "Tanggal", "Keterangan", "Total","PPN","Grandtotal", "Status"),
            $id = $dt->id;
            $temp_id = $dt->temp_id;
            $no++;
            $row = array();
            $status = $dt->status;
            if($status!="O"){
                $hpsdis = "disabled";
                $edtdis = "disabled";
            }

            

            $row[] = "<div class='btn-group' >
            <button $edtdis data-id='$id' data-idjenisphoto='".$dt->idjenisphoto."' data-temp_id='".$temp_id."' data-toggle='tooltip' title='Edit'
                class='btn btn-primary btn-xs editdetailsub2' >
                <i class='fa fa-edit fa-md'></i>
            </button>

            <button $hpsdis data-id='$id' data-item='Foto' data-idjenisphoto='".$dt->idjenisphoto."' data-id='$dt->id' data-toggle='tooltip' title='Hapus'
                class='btn btn-danger btn-xs hapusdetailsub2'>
                <i class='fa fa-trash fa-md'></i>
            </button>

             </div>";
            // $row[] = "";
            $foto = base_url()."assets/images/lampiran/".$dt->foto;
            $row[] = !empty($dt->foto) ? "<img style='cursor:pointer' class='klikimage' data-link='$foto' href='javascript:void(0)' src='$foto' width='100px' />" : "";
            $row[] = $dt->remark;
            $row[] = $dt->lokasi;
            
            
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_inputpromo->count_allDetSub(),
            "recordsFiltered" => $this->Model_inputpromo->count_filteredDetSub(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    public function ieM7()
    {
        $action = $this->input->post('action');
        $data['act'] = $action;
        $data['master'] = $this->master;
        $data['items'] = $this->ie_items;
        return $this->load->view($this->folderview . '/ieM7', $data);
    }

    public function iEAddDetail()
    {
        $action          = $this->input->post('action');
        $data['act']     = $action;
        $data['master']  = $this->master;
        $temp_id         = $this->input->post("temp_id");
        $tabel           = $this->tabel;

        $data['items']   = $this->ie_detail;
        $data["temp_id"] = $this->input->post("temp_id");
        return $this->load->view($this->folderview . '/iEAddDetail', $data);
    }

    public function iEAddDetailSub2()
    {
        $action          = $this->input->post('action');
        $id              = $this->input->post('id');
        $temp_id         = $this->input->post('temp_id');
        $idjenisphoto    = $this->input->post('idjenisphoto');
        // echo $idjenisphoto;

        $data['act']     = $action;
        $data['id']     = $id;
        $data['temp_id']     = $temp_id;
        $data['idjenisphoto']     = $idjenisphoto;
        $data['action']     = $action;
        $master = $this->master;

        $master["temp_id"] = $temp_id;
        $master["idjenisphoto"] = $idjenisphoto;
        $master["id"] = $id;

        $data['master']  = $master;

        $ie_items = $this->ie_detailsub;

        $data['items']   = $ie_items;
       
        return $this->load->view($this->folderview . '/iEAddDetailSub', $data);
    }



    public function savehargabeli()
    {

        $hasil = $this->Model_inputpromo->savehargabeli();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function aksesmenu()
    {
        return $this->load->view($this->folderview . '/aksesmenu');
    }

    public function setsuplier()
    {
        $id = $this->input->post("id");
        $data["id"] = $this->input->post("id");
        $data["rec"] = $this->db->query("select * from m_inputpromo where id='$id'")->row_array();
        return $this->load->view($this->folderview . '/setsuplier', $data);
    }

    public function saveM7()
    {
        $master = $this->master;
        $items = $this->ie_items;
        $hasil = $this->Model_inputpromo->saveM7($master, $items);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveAkses()
    {
        $hasil = $this->Model_inputpromo->saveAkses();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function hpsM7()
    {
        $master = $this->master;
        $tabelmaster = $master['tabel'];
        $syarathapus = $master['syarathapus'];
        $id = $this->input->post("id");
        $iduser = $this->session->userdata("iduser");
        $hasil = $this->Model_inputpromo->hpsM7($tabelmaster, $syarathapus, $id, $iduser);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function tabelsubdetail()
    {
        $data["idjenisphoto"] = $this->input->post('idjenisphoto');
        $data["temp_id"] = $this->input->post('temp_id');

        $kolomdetail[] = "Action";
        $kolomdetail[] = "Foto";
        $kolomdetail[] = "Remark";
        $kolomdetail[] = "Lokasi";
        $data["kolomdetail"] = $kolomdetail;

        return $this->load->view($this->folderview . '/tabelsubdetail', $data);
    }
    public function hapusdetail()
    {
        $master      = $this->master;
        $tabeldetail = $this->tabelDet;
        $tabelmaster = $this->tabel;
        $syarathapus = $master['syarathapusDet'];
        $id          = $this->input->post("id");
        $temp_id     = $this->input->post("temp_id");
        $iduser      = $this->session->userdata("iduser");
        $hasil       = $this->Model_inputpromo->hapusdetail($tabeldetail, $tabelmaster, $syarathapus, $id, $temp_id, $iduser);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function hapusdetailsub2()
    {
        $master      = $this->master;
        $tabeldetail = $this->tabelDet;
        $id          = $this->input->post("id");
        $hasil       = $this->Model_inputpromo->hapusdetailsub2($tabeldetail,$id);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function uploadcsv()
    {
        $fileName = $_FILES["file"]["name"];
        $extension = pathinfo($fileName, PATHINFO_EXTENSION);
        $fileTemp = $_FILES["file"]["tmp_name"];
        $fileType = $_FILES["file"]["type"];
        $fileSize = $_FILES["file"]["size"];

        $file = date("YmdHis");
        $nmfile = $file . '.' . $extension;
        $filetujuan = "csv/stok/" . $nmfile;

        if (move_uploaded_file($fileTemp, $filetujuan)) {
            $Sukses = "Y";
            $Pesan = "Pesan Berhasil";

            $no = -1;
            foreach (file("$filetujuan") as $line) {
                $no++;
                if ($no > 0) {
                    $inputpromo = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($inputpromo);
                    if ($banyak == 7) {

                        $type = str_replace("\"", "", $inputpromo[2]);
                        $merk = str_replace("\"", "", $inputpromo[3]);
                        $satuan = str_replace("\"", "", $inputpromo[4]);
                        $kategori = str_replace("\"", "", $inputpromo[5]);

                        inputType($type);
                        inputMerk($merk);
                        inputSatuan($satuan);
                        inputKategori($kategori);
                    }
                }
            }

            $no = -1;
            $Pesan = "";
            foreach (file("$filetujuan") as $line) {
                $no++;
                if ($no > 0) {
                    $inputpromo = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($inputpromo);
                    if ($banyak == 7) {
                        // 0           1,       2        3        4       5          6
                        //"PART_NO","NM_BRG","TY_BRG","MR_BRG","SATUAN","KT_BRG","JML_STOK"
                        $kode = str_replace("\"", "", $inputpromo[0]);
                        $nama = str_replace("\"", "", $inputpromo[1]);
                        $new["kode"] = $kode;
                        $new["nama"] = $nama;
                        $new["useri"] = $this->session->userdata("username");
                        $new["created"] = date("Y-m-d H:i:s");
                        $new["ytupload"] = "Y";
                        $new["isdeleted"] = 0;

                        $type = str_replace("\"", "", $inputpromo[2]);
                        $merk = str_replace("\"", "", $inputpromo[3]);
                        $satuan = str_replace("\"", "", $inputpromo[4]);
                        $kategori = str_replace("\"", "", $inputpromo[5]);

                        $idtype = cekInputType($type);
                        $idmerk = cekInputMerk($merk);
                        $idsatuan = cekInputSatuan($satuan);
                        $idkategori = cekInputKategori($kategori);

                        $new["idtype"] = $idtype;
                        $new["idmerk"] = $idmerk;
                        $new["idsatuan"] = $idsatuan;
                        $new["idkategori"] = $idkategori;

                        if ($type == "") {
                            $errorline = $no + 1;
                            $Pesan .= "Type Kosong->Line Number $errorline
                                    ";
                            $Sukses = "T";
                        } elseif ($merk == "") {
                            $errorline = $no + 1;
                            $Pesan .= "Merk Kosong ->Line Number $errorline
                                    ";
                            $Sukses = "T";
                        } elseif ($satuan == "") {
                            $errorline = $no + 1;
                            $Pesan .= "Satuan Kosong ->Line Number $errorline
                                    ";
                            $Sukses = "T";
                        } elseif ($kategori == "") {
                            $errorline = $no + 1;
                            $Pesan .= "Kategori Kosong ->Line Number $errorline
                                   ";
                            $Sukses = "T";
                        } elseif ($kode == "") {
                            $errorline = $no + 1;
                            $Pesan .= "Kode Kosong ->Line Number $errorline
                                   ";
                            $Sukses = "T";
                        } elseif ($nama == "") {
                            $errorline = $no + 1;
                            $Pesan .= "Nama Kosong ->Line Number $errorline
                                   ";
                            $Sukses = "T";
                        } elseif ($kode != "") {
                            $verifikasi = checkStokExist($kode);
                            if ($verifikasi) {
                                $this->db->set('id', 'UUID()', false);
                                $this->db->insert("m_inputpromo", $new);
                            }
                        }
                    }
                }
            }

            $hasil = array('Sukses' => $Sukses, "Pesan" => $Pesan);
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($hasil));
        }
    }

    public function do_upload()
    {
        $temp_id = $this->input->post("temp_id");
        $idjenisfoto = $this->input->post("idjenisfoto");

        $config['upload_path']      = 'assets/images/lampiran';
        $config['allowed_types']    = 'gif|jpg|png';
        $config['overwrite']        = TRUE;
        // $config['max_size']             = 2048;
        // $config['max_width']            = 1920;
        // $config['max_height']           = 1080;

        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        $result["success"] = false;
        $result["error"] = "";
        $result["data"] = "";

        // Check saved (temp_id exist in master table)
        $master_exist = $this->Model_inputpromo->checkMasterExist($temp_id);
        if (!$master_exist) {
            $result["error"] = "Data belum disimpan. Silahkan save dahulu";
        } else {
            if (!$this->upload->do_upload('file')) {
                $result["error"] = $this->upload->display_errors();
                $result["data"] = $config['upload_path'];
            } else {
                $result["success"] = true;
                $result["data"] = $this->upload->data();

                $this->load->library('image_lib');
                $configer =  array(
                    'image_library'   => 'gd2',
                    'source_image'    =>  $result["data"]['full_path'],
                    'maintain_ratio'  =>  TRUE,
                    'width'           =>  1024,
                    'height'          =>  1024,
                );
                $this->image_lib->clear();
                $this->image_lib->initialize($configer);
                $this->image_lib->resize();

                // Upload foto
                $q = $this->Model_inputpromo->saveFotoDetail($temp_id, $idjenisfoto, $result["data"]["file_name"]);
            }
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($result));
    }

    public function opentransaksi()
    {
        $tabel = $this->master["tabel"];
        $id = $this->input->post("id");
        $data["status"] = "O";

        $this->db->where("id", $id);
        $this->db->update("$tabel", $data);

        $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil");

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
}
