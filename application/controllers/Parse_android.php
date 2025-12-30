<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Parse_android extends CI_Controller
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



    public function returkirimoutlet()
    {

        $master = $this->master;
        $hasil = $this->Model_kirimoutlet->returkirimoutlet($master);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    function inputulangretur()
    {
        $temp_id = $this->input->post("temp_id");
        $iddivisi = $this->session->userdata("iddivisi");
        $this->db->trans_begin();
        $master = $this->master;
        $tabel = $master["tabel"];
        $tabeldet = $master["tabeldet"];

        $temp_idnew = cek_id();
        //ambil data lama : 
        $datamasterlama = $this->db->query("select * from $tabel where temp_id=$temp_id")->row_array();
        unset($datamasterlama["tglretur"]);
        unset($datamasterlama["id"]);

        $datamasterbaru = $datamasterlama;

        $datamasterbaru["temp_id"] = $temp_idnew;
        $datamasterbaru["sdhbayarservice_charge"] = "O";
        $datamasterbaru["status"] = "O";
        $datamasterbaru["useri"]   = $this->session->userdata("username");
        $datamasterbaru["created"] = date("Y-m-d H:i:s");
        $datamasterbaru["tglinvoice"] = date("Y-m-d");
        $datamasterbaru["nobukti"] = getNobuktiNew("JK", $iddivisi);

        $this->db->set('id', 'UUID()', FALSE);
        $this->db->insert("$tabel", $datamasterbaru);

        //insert detail

        $detaillama = $this->db->query("select * from $tabeldet where temp_id=$temp_id and isdeleted=0")->result_array();
        foreach ($detaillama as $d) {
            unset($d["id"]);
            $d["temp_id"] = $temp_idnew;
            $d["sdhbayarjasaorang"] = "O";
            $d["sdhbayarbon"] = "O";
            $d["sdhbayarspv"] = "O";
            $d["sdhbayarkantor"] = "O";
            $d["status"] = "O";

            $jenisitem = $d["jenisitem"];
            if ($jenisitem == "barang") {
                unset($d["hpp"]);
            }
            $d["useri"] = $this->session->userdata("username");
            $d["created"] = date("Y-m-d H:i:s");

            $this->db->set('id', 'UUID()', FALSE);
            $this->db->insert("$tabeldet", $d);
        }



        $this->db->trans_commit();

        $hasil = array("temp_idnew" => $temp_idnew);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getToko()
    {
        $search = $this->input->post("search");
        $token  = $this->input->post("token");
        $iduser = $this->input->post("iduser");

        if (validToken($token, $iduser)) {
            $query = "select a.id,concat(a.nama,' (',a.kode,')' ) as text from m_toko a where a.nama like '%$search%'";
            $yes = $this->db->query($query)->result_array();
            echo json_encode($yes);
        }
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

    public function savemaster()
    {
        $master        = $this->master;
        $items         = $this->ie_master;
        $mode          = $this->uri->segment(4);
        $hasil         = $this->Model_kirimoutlet->savemaster($master, $items, $mode);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }


    public function savedetail()
    {

        $master        = $this->master;
        $items         = $this->ie_detail;
        $hasil         = $this->Model_kirimoutlet->savedetail($master, $items);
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
            "content" => [["id" => "idsuplier", "enable" => $enable]]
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
            "assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker.css",
            "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css",
            "assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.css",
            "assets/plugins/bootstrap-combobox/css/bootstrap-combobox.css",
            "assets/plugins/x-editable-bs4/dist/bootstrap4-editable/css/bootstrap-editable.css",
            "assets/plugins/x-editable-bs4/dist/inputs-ext/address/address.css",
            "assets/plugins/x-editable-bs4/dist/inputs-ext/typeaheadjs/lib/typeahead.js-bootstrap.css"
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
            "assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js",
            "assets/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js",
            "assets/js/bootstrap-filestyle.min.js",
            "assets/plugins/jquery-datatables-checkboxes/js/dataTables.checkboxes.min.js",
            "assets/plugins/bootstrap-combobox/js/bootstrap-combobox.js",
            "assets/loading/loadingoverlay.min.js",
            "assets/plugins/highlight/highlight.common.js",
            "assets/js/demo/render.highlight.js",

            "assets/plugins/x-editable-bs4/dist/bootstrap4-editable/js/bootstrap-editable.min.js",
            "assets/plugins/x-editable-bs4/dist/inputs-ext/address/address.js",
            "assets/plugins/x-editable-bs4/dist/inputs-ext/typeaheadjs/lib/typeahead.js",
            "assets/plugins/x-editable-bs4/dist/inputs-ext/typeaheadjs/typeaheadjs.js",
            "assets/plugins/x-editable-bs4/dist/inputs-ext/wysihtml5/wysihtml5.js",
            "assets/js/simple.money.format.js",
            "assets/js/number-divider.js",

            "assets/plugins/select2/dist/js/select2.min.js",
            "assets/js/app/tabel/tabel" . $this->things . "Det.js?version=" . $this->lastversion,
            "assets/js/number-divider.js",
            "assets/js/app/sevensmarts.js?version=" . $this->lastversion,
            "assets/js/app/firebase.js?version=" . $this->lastversion,
        );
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

    public function getStokOutlet()
    {
        $iddivisi = $this->input->post("iddivisi");
        $bulan    = date("m");
        $tahun    = date("Y");

        $this->db->select("a.*,b.jenisbarang,c.merk,d.kelompokbarang,ifnull(e.namanya,'') as suplierX,
                          ifnull(i.s_akhir,0) as saldoakhir,
                          ifnull(e.harga,'') as hargabeliX,f.type,g.satuan,h.kategori");
        $this->db->from("m_barang a");
        $this->db->join("m_jenisbarang b", "a.idjenis=b.id", "left");
        $this->db->join("m_merkbarang c", "a.idmerk=c.id", "left");
        $this->db->join("m_kelompokbarang d", "a.idkelompok=d.id", "left");
        $this->db->join("m_typebarang f", "a.idtype=f.id", "left");
        $this->db->join("m_satuanbarang g", "a.idsatuan=g.id", "left");
        $this->db->join("m_kategoribarang h", "a.idkategori=h.id", "left");
        $this->db->join("(select a.*,concat(b.kode,' - ',b.nama) as namanya from
                          hargabelibarang a
                          left join m_suplier b on a.idsuplier=b.id
                          where a.ypakai='Y' ) 
                          e", "e.idbarang=a.id", "left");
        $this->db->join("(select a.* from akum_stok a where a.iddivisi='$iddivisi'
                           ) 
                          i", "i.idbarang=a.id", "left");


        $this->db->where('a.isdeleted', 0);
        $idkelompokikan = getIdKelompokBarang("STOK OUTLET");
        $this->db->where("d.id='$idkelompokikan'");

        $dataikan = $this->db->get()->result_array();
        $data = [];
        foreach ($dataikan as $d) {
            $nama   = $d["nama"];
            $satuan = $d["satuan"];

            $dtakum = getAkumBarang($d["id"], $iddivisi);
            $query = $this->db->last_query();
            $s_akhir = convMoney($dtakum["s_akhir"]);

            $row = [];
            $row["id"] = $d["id"];
            $row["nama"] = $nama;
            $row["satuan"] = $satuan;
            $row["s_akhir"] = $s_akhir;
            $row["query"] = $query;

            $data[] = $row;
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    public function getJenisKonsumen()
    {
        $iddivisi = $this->input->post("iddivisi");
        $user = $this->input->post("user");

        $data = $this->db->query("select id,type from m_typeharga where isdeleted=0 and id<>'ca525607-d8d2-11eb-848e-001c4211794e'")->result_array();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    public function updatePassword()
    {
        $token  = $this->input->post("token");
        $iduser = $this->input->post("iduser");

        // print_r($_POST);

        if (validToken($token, $iduser)) {
            $this->load->model("hq/Model_newpassword");
            $hasil = $this->Model_newpassword->saveM7();
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($hasil));
        }
    }

    public function saveKonsumen()
    {
        $this->load->model('hq/Model_pelanggan');
        $master = [];
        $tabel = "m_pelanggan";
        $master["tabel"] = "$tabel";
        $master["id_name"] = "idM7";
        $items =  array(
            array(
                "nm" => "namalengkap", "label" => "Nama", "maxlength" => 50,
                "jns"  => "text", "readonly" => false,
                "unik" => "Y", "required" => "Y"
            ),
            array(
                "nm" => "alamat", "label" => "Alamat", "maxlength" => 50,
                "jns"  => "text", "readonly" => false,
                "unik" => "T", "required" => "T"
            ),
            array(
                "nm" => "telp", "label" => "HP", "maxlength" => 20,
                "jns"  => "text", "readonly" => false,
                "unik" => "T", "required" => "T"
            ),
            array(
                "nm" => "idjenis", "label" => "Type Harga", "maxlength" => 20,

                "jns"  => "selcustomquery", "readonly" => false,
                "customquery" => "select id,type from m_typeharga where isdeleted=0", "base_kolom" => "type",
                "unik" => "T", "required" => "Y"
            ),

        );

        $iddivisi = $this->input->post("iddivisi");
        $from = $this->input->post("from");

        $data = $this->Model_pelanggan->saveM7($master, $items, $iddivisi, $from);
        $Sukses = $data["Sukses"];
        $Pesan = $data["Pesan"];
        $temp_idpenjualan = $this->input->post("temp_idpenjualan");

        if ($Sukses == "Y") {
            $maxnum = $data["maxnum"];


            $this->db->select("a.*,b.type");
            $this->db->from($tabel . " a");
            $this->db->join("m_typeharga b", "a.idjenis=b.id", "left");

            $kondisi = ["a.isdeleted" => "0", "a.num" => $maxnum]; //1 adalah internal
            $this->db->where($kondisi);

            $pelanggan       = $this->db->get()->row_array();
            $idpelanggan     = $pelanggan["id"];
            $jenispelanggan  = $pelanggan["type"];

            $this->db->query("update t_penjualanoutlet set idpelanggan='$idpelanggan' and jenispelanggan='$jenispelanggan' where temp_id='$temp_idpenjualan'");

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "temp_idpenjualan" => $temp_idpenjualan);
        } else {
            $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan, "temp_idpenjualan" => $temp_idpenjualan);
        }


        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getBarangOutlet()
    {
        $temp_id  = $this->input->post("temp_id");
        $action   = $this->input->post("action");
        $idbarang   = $this->input->post("idbarang");
        $iddetail   = $this->input->post("iddetail");
        $idsatuan   = $this->input->post("idsatuan");

        $master = $this->db->query("SELECT a.*, d.bayar, e.namalengkap,d.ketbayar as carabayar,f.type,e.idjenis
                                    FROM t_penjualanoutlet a
                                    LEFT JOIN m_bayar d ON a.idbayar=d.id
                                    LEFT JOIN m_pelanggan e ON a.idpelanggan=e.id
                                    LEFT JOIN m_typeharga f on e.idjenis=f.id
                                    WHERE a.isdeleted = 0 and a.temp_id = $temp_id ")->row_array();

        $idjenis = $master["idjenis"];
        $type = $master["type"];

        $idkelompokstokoutlet = getIdKelompokBarang("STOK OUTLET");

        $queryAll = $this->db->query($this->queryStokByKategoriAll($idkelompokstokoutlet, $idjenis, $type, $action, $idbarang))->result_array();

        if ($action == "edit") {
            $cek = $this->db->query("select * from t_penjualanoutletdet where id='$iddetail'")->row_array();
            $qty = $cek["qty"];
        } else {
            $qty = 0;
        }

        $hasil = array(
            "all"      => $queryAll,
            "action"   => $action,
            "idbarang" => $idbarang,
            "idsatuan" => $idsatuan,
            "iddetail" => $iddetail,
            "qty"      => $qty
        );

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getBarangOutletReady()
    {
        $temp_id    = $this->input->post("temp_id");
        $action     = $this->input->post("action");
        $idbarang   = $this->input->post("idbarang");
        $iddetail   = $this->input->post("iddetail");
        $idsatuan   = $this->input->post("idsatuan");
        $iddivisi   = $this->input->post("iddivisi");


        $queryAll = $this->db->query($this->queryStokIkanMatiSusut($iddivisi, $idbarang))->result_array();

        // echo $this->db->last_query();

        if ($action == "edit") {
            $cek = $this->db->query("select * from t_ikanmatisusutdet where id='$iddetail'")->row_array();
            $qty = $cek["qty"];
        } else {
            $qty = 0;
        }

        $hasil = array(
            "all"      => $queryAll,
            "action"   => $action,
            "idbarang" => $idbarang,
            "idsatuan" => $idsatuan,
            "iddetail" => $iddetail,
            "qty"      => $qty
        );


        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function queryStokByKategoriAll($idkelompok, $idjenis, $type, $action, $idbarang)
    {

        return "SELECT a.id,a.nama,a.idsatuan,b.satuan,IFNULL(FORMAT(c.harga,0,'de_DE'),'$type Belum Di setting') AS harga,a.contentgambar,if(a.id='$idbarang','TRUE','FALSE') as selected 
                FROM m_barang a 
                left join m_satuanbarang b 
                on a.idsatuan=b.id
                left join (
                    SELECT * FROM hargajualbarang WHERE idtypeharga='$idjenis'
                ) c on c.idbarang = a.id
                where a.isdeleted=0 and a.idkelompok='$idkelompok' order by a.idkategori asc";
    }

    public function queryStokIkanMatiSusut($iddivisi, $idbarang)
    {

        $bulan = date("m");
        $tahun = date("Y");

        return "SELECT a.id,a.nama, a.idsatuan,b.satuan,FORMAT(e.hargaperpcs,0,'de_DE') as harga,a.contentgambar,if(a.id='$idbarang','TRUE','FALSE') as selected 
                FROM m_barang a 
                left join m_satuanbarang b 
                on a.idsatuan=b.id
                LEFT JOIN 
                (
            SELECT * FROM stok_bulanan WHERE bulan='$bulan' and tahun='$tahun' and iddivisi='$iddivisi'
                )
                as e on e.idbarang=a.id 
                LEFT JOIN m_kategoribarang h on a.idkategori = h.id
                where e.s_akhir>0 and a.isdeleted=0 and (h.kategori='SEAFOOD' or h.kategori='IKAN')";

        // return "SELECT a.id,a.nama,a.idsatuan,b.satuan,IFNULL(FORMAT(c.harga,0,'de_DE'),'$type Belum Di setting') AS harga,a.contentgambar,if(a.id='$idbarang','TRUE','FALSE') as selected 
        //         FROM m_barang a 
        //         left join m_satuanbarang b 
        //         on a.idsatuan=b.id
        //         left join (
        //             SELECT * FROM hargajualbarang WHERE idtypeharga='$idjenis'
        //         ) c on c.idbarang = a.id
        //         where a.isdeleted=0 and a.idkelompok='$idkelompok' order by a.idkategori asc";

    }

    public function queryStokByKategori($idkelompok, $idkategori, $idjenis, $type)
    {
        return "SELECT a.id,a.nama,b.satuan,IFNULL(FORMAT(c.harga,0,'de_DE'),'$type Belum Di setting') AS harga,a.contentgambar 
                FROM m_barang a 
                left join m_satuanbarang b 
                on a.idsatuan=b.id
                left join (
                    SELECT * FROM hargajualbarang WHERE idtypeharga='$idjenis'
                ) c on c.idbarang = a.id
                where a.isdeleted=0 and a.idkelompok='$idkelompok' and a.idkategori='$idkategori'";
    }


    public function getDataPengembalianProduk()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan   = $this->input->post("bulan");
        $tahun   = $this->input->post("tahun");
        $rows    = [];
        if (validToken($token, $iduser)) {
            $que = $CI->db->query("SELECT a.*
                        FROM t_pengembalianproduk a
                        WHERE a.isdeleted = 0
                        and idsales_asdivisi='$iduser'
                        and MONTH(a.created)='$bulan'
                        and YEAR(a.created)='$tahun'
                        ORDER BY a.created DESC")->result();
            foreach ($que as $q) {
                $row = [];
                $row["id"]    = $q->id;
                $row["nobukti"]    = $q->nobukti;
                $row["tanggal"]    = tglX2Indonesia($q->tglinvoice);
                // $row["distributor"] = $q->toko;
                $row["temp_id"]    = $q->temp_id;
                $row["foto"]     = $q->foto;
                $row["status"]     = $q->status;
                $row["grandtotal"] = convMoneyCustom($q->total, 0);
                $rows[] = $row;
            }
            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDataSetorUang()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan = $this->input->post("bulan");
        $tahun = $this->input->post("tahun");
        $rows = [];

        if (validToken($token, $iduser)) {
            $que = $CI->db->query("SELECT a.*, b.nama as toko 
            FROM t_serahuang a 
            LEFT JOIN m_toko b ON a.idsuplier=b.id 
            WHERE a.isdeleted = 0 and MONTH(a.created)='$bulan' 
            and YEAR(a.created)='$tahun'
            AND a.idsales_asdivisi = '$iduser' order by a.created desc")->result();


            foreach ($que as $q) {
                $row = [];
                $row["id"]    = $q->id;
                $row["nobukti"]    = $q->nobukti;
                $row["tanggal"]    = tglX2Indonesia($q->tglinvoice);
                $row["temp_id"]    = $q->temp_id;
                $row["status"]     = $q->status;
                $row["foto"]     = $q->foto;
                $row["grandtotal"] = convMoneyCustom($q->grandtotal, 0);
                $row["setoranmanual"]  = convMoneyCustom($q->setoranmanual, 0);
                $rows[] = $row;
            }
            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDataFotoActivity()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan = $this->input->post("bulan");
        $tahun = $this->input->post("tahun");
        $rows = [];

        if (validToken($token, $iduser)) {
            // $kondisi = ["a.isdeleted" => 0,"YEAR(a.created)"=>$tahun,"MONTH(a.created)"=>$bulan];
            $kondisi = ["a.isdeleted" => 0, "YEAR(a.created)" => $tahun, "MONTH(a.created)" => $bulan, "a.idsales_asdivisi" => $iduser];

            $CI->db->select("a.*,b.nama as toko");
            $CI->db->from("t_fotoactivity a");
            $CI->db->join("m_toko b", "a.idpelanggan=b.id", "left");
            $CI->db->where($kondisi);
            $CI->db->order_by("a.created", "desc");

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];
                $row["id"]    = $q->id;
                $row["nobukti"]    = $q->nobukti;
                $row["tanggal"]    = tglX2Indonesia($q->tglinvoice);
                $row["temp_id"]    = $q->temp_id;
                $row["status"]     = $q->status;
                // $row["foto"]     = $q->foto;
                $row["toko"] = $q->toko;
                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDataFotoActivitySMD()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan = $this->input->post("bulan");
        $tahun = $this->input->post("tahun");
        $rows = [];

        if (validToken($token, $iduser)) {

            $kondisi = ["a.isdeleted" => 0, "YEAR(a.created)" => $tahun, "MONTH(a.created)" => $bulan, "a.idsales_asdivisi" => $iduser];

            $CI->db->select("a.*,b.nama as toko");
            $CI->db->from("t_fotoactivitysmd a");
            $CI->db->join("m_toko b", "a.idpelanggan=b.id", "left");
            $CI->db->where($kondisi);
            $CI->db->order_by("a.created", "desc");

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];
                $row["id"]    = $q->id;
                $row["nobukti"]    = $q->nobukti;
                $row["tanggal"]    = tglX2Indonesia($q->tglinvoice);
                $row["temp_id"]    = $q->temp_id;
                $row["status"]     = $q->status;
                // $row["foto"]     = $q->foto;
                $row["toko"] = $q->toko;
                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDataPembelianProduk()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan = $this->input->post("bulan");
        $tahun = $this->input->post("tahun");
        $rows = [];



        if (validToken($token, $iduser)) {
            $que = $CI->db->query("SELECT a.*, b.nama as toko
                        FROM t_pembelianproduk a
                        LEFT JOIN m_toko b ON a.idsuplier=b.id
                        WHERE a.isdeleted = 0
                        and idsales_asdivisi='$iduser'
                        and MONTH(a.created)='$bulan'
                        and YEAR(a.created)='$tahun'
                        ORDER BY a.created DESC")->result();


            foreach ($que as $q) {
                $row = [];
                $row["id"] = $q->id;
                $row["nobukti"] = $q->nobukti;
                $row["tanggal"] = tglX2Indonesia($q->tglinvoice);
                $row["distributor"] = $q->toko;
                $row["temp_id"] = $q->temp_id;
                $row["foto"]     = $q->foto;
                $row["status"] = $q->status;
                $row["grandtotal"] = convMoneyCustom($q->grandtotal, 0);
                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

public function getDataPembelianSuplyer()
{
    $CI     = &get_instance();
    $token  = $this->input->post("token");
    $iduser = $this->input->post("iduser");
    $bulan  = $this->input->post("bulan"); // 1-12
    $tahun  = $this->input->post("tahun"); // yyyy

    $start  = (int)$this->input->post("start");   // offset (DataTables)
    $length = (int)$this->input->post("length");  // limit  (DataTables)

    /* DataTables search */
    $searchArr   = $this->input->post("search");
    $searchValue = "";
    if (is_array($searchArr) && isset($searchArr["value"])) {
        $searchValue = trim((string)$searchArr["value"]);
    } else {
        $sv = $this->input->post("search[value]");
        if (!empty($sv)) {
            $searchValue = trim((string)$sv);
        }
    }

    /* DataTables order */
    $orderArr    = $this->input->post("order");
    $orderColIdx = null;
    $orderDir    = "DESC";
    if (is_array($orderArr) && isset($orderArr[0]["column"])) {
        $orderColIdx = (int)$orderArr[0]["column"];
        if (!empty($orderArr[0]["dir"])) {
            $orderDir = (strtolower($orderArr[0]["dir"]) === "asc") ? "ASC" : "DESC";
        }
    }

    $hasil = array(
        "Sukses"          => "T",
        "Pesan"           => "Anda tidak memiliki hak akses",
        "rows"            => array(),
        "recordsTotal"    => 0,
        "recordsFiltered" => 0,
        "master"          => array(),
    );

    if (!validToken($token, $iduser)) {
        return $this->output->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    // Helper UUID inline (agar tidak bentrok redeclare method)
    $is_uuid = function ($s) {
        $s = trim((string)$s);
        if ($s === "") return false;
        return (bool)preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[1-5][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i', $s);
    };

    // Ambil nama sales login sekali (tanpa JOIN tabel, menghindari error collation)
    $salesLogin = "-";
    try {
        // kalau Anda sudah punya helper _salesNameByIdUser, pakai itu
        if (method_exists($this, "_salesNameByIdUser")) {
            $salesLogin = (string)$this->_salesNameByIdUser($iduser);
        } else {
            // fallback minimal: ambil dari m_user (tanpa join antar kolom)
            $ru = $CI->db->select("namadepan, namabelakang, user, username, nama", false)
                ->from("m_user")
                ->where("id", $iduser)
                ->limit(1)->get()->row_array();
            if (is_array($ru)) {
                $nd = trim((string)($ru["namadepan"] ?? ""));
                $nb = trim((string)($ru["namabelakang"] ?? ""));
                $full = trim($nd . " " . $nb);
                if ($full !== "") $salesLogin = $full;
                elseif (!empty($ru["user"])) $salesLogin = trim((string)$ru["user"]);
                elseif (!empty($ru["nama"])) $salesLogin = trim((string)$ru["nama"]);
                elseif (!empty($ru["username"])) $salesLogin = trim((string)$ru["username"]);
            }
        }
    } catch (\Throwable $e) {
        $salesLogin = "-";
    }
    if (trim($salesLogin) === "") $salesLogin = "-";

    /*
     * Base query:
     * - sumber utama dari header (h)
     * - join supplier (s)
     * - join detail per transaksi (d)
     */
    $CI->db->from("t_pembeliansuplyer_h h");

    // Join snapshot supplier (tetap seperti normal)
    $CI->db->join(
        "(
            SELECT
                kode,
                MAX(nama_supplier) AS nama_supplier,
                MAX(alamat)        AS alamat,
                MAX(kategori)      AS kategori,
                MAX(sub_kategori)  AS sub_kategori
            FROM m_suplyer
            WHERE IFNULL(isdeleted,0) = 0
              AND status_aktif = 'Aktif'
              AND IFNULL(kode,'') != ''
            GROUP BY kode
        ) s",
        "BINARY s.kode = BINARY COALESCE(NULLIF(h.kode_supplier,''), NULLIF(h.idsuplyer,''))",
        "left",
        FALSE
    );

    // Join agregasi detail (1 row per idtransaksi) (tetap seperti normal)
    $CI->db->join(
        "(
            SELECT
                idtransaksi,
                SUM(IFNULL(qty,0))   AS total_qty,
                SUM(IFNULL(total,0)) AS grand_total,
                COUNT(*)             AS item_count,
                MIN(NULLIF(nama_produk,'')) AS produk_first,
                GROUP_CONCAT(NULLIF(nama_produk,'') SEPARATOR ', ') AS produk_list,
                MAX(NULLIF(foto_bukti,'')) AS foto_bukti,
                MAX(IFNULL(harga,0)) AS harga_unit
            FROM t_pembeliansuplyer_d
            WHERE IFNULL(isdeleted,0) = 0
            GROUP BY idtransaksi
        ) d",
        "BINARY d.idtransaksi = BINARY h.idtransaksi",
        "left",
        FALSE
    );

    /* Filter wajib */
    $CI->db->where("IFNULL(h.isdeleted,0) = 0", NULL, FALSE);
    $CI->db->where("h.iduser", $iduser);

    if (!empty($bulan)) {
        $bulanSafe = (int)$bulan;
        $CI->db->where("MONTH(COALESCE(h.tanggal_pembelian, h.created)) = {$bulanSafe}", NULL, FALSE);
    }
    if (!empty($tahun)) {
        $tahunSafe = (int)$tahun;
        $CI->db->where("YEAR(COALESCE(h.tanggal_pembelian, h.created)) = {$tahunSafe}", NULL, FALSE);
    }

    /* recordsTotal (tanpa search) */
    $dbTotal      = clone $CI->db;
    $recordsTotal = (int)$dbTotal->count_all_results();

    /* Search (opsional) */
    if ($searchValue !== "") {
        $sv = $CI->db->escape_like_str($searchValue);

        $CI->db->group_start();

        $CI->db->like("COALESCE(NULLIF(h.nama_supplier,''), s.nama_supplier)", $sv, "both", FALSE);
        $CI->db->or_like("COALESCE(NULLIF(h.kode_supplier,''), NULLIF(h.idsuplyer,''), s.kode)", $sv, "both", FALSE);
        $CI->db->or_like("IFNULL(d.produk_list,'')", $sv, "both", FALSE);
        $CI->db->or_like("IFNULL(h.idtransaksi,'')", $sv, "both", FALSE);

        // no_pembelian tersimpan + fallback format lama
        $CI->db->or_like("IFNULL(h.no_pembelian,'')", $sv, "both", FALSE);
        $CI->db->or_like(
            "CONCAT('PB', DATE_FORMAT(COALESCE(h.tanggal_pembelian, h.created), '%Y%m%d'), LPAD(h.id, 4, '0'))",
            $sv,
            "both",
            FALSE
        );

        // tambahan: search by sales (tanpa mengubah dropdown)
        $CI->db->or_like("IFNULL(h.useri,'')", $sv, "both", FALSE);

        $CI->db->group_end();
    }

    /* recordsFiltered (setelah search, sebelum limit) */
    $dbFiltered      = clone $CI->db;
    $recordsFiltered = (int)$dbFiltered->count_all_results();

    /*
     * Select output:
     * - tetap seperti normal
     * - tambah: h.useri untuk sales tersimpan
     */
    $CI->db->select("
        h.id,
        h.idtransaksi,
        h.idsuplyer,
        h.no_pembelian,
        h.useri,

        COALESCE(
            NULLIF(h.no_pembelian,''),
            CONCAT(
                'PB',
                DATE_FORMAT(COALESCE(h.tanggal_pembelian, h.created), '%Y%m%d'),
                LPAD(h.id, 4, '0')
            )
        ) AS kode,

        COALESCE(NULLIF(h.kode_supplier,''), NULLIF(h.idsuplyer,''), s.kode) AS kode_supplier,
        COALESCE(NULLIF(h.nama_supplier,''), s.nama_supplier) AS nama_supplier,
        COALESCE(NULLIF(h.nama_supplier,''), s.nama_supplier) AS suplyer,

        COALESCE(NULLIF(h.alamat,''), s.alamat, '') AS alamat,
        COALESCE(NULLIF(h.kategori,''), s.kategori, '') AS kategori,
        COALESCE(NULLIF(h.sub_kategori,''), s.sub_kategori, '') AS sub_kategori,

        DATE_FORMAT(COALESCE(h.tanggal_pembelian, h.created), '%Y-%m-%d') AS created,
        IFNULL(h.status, 'O') AS status,

        IFNULL(d.total_qty, 0) AS qty_total,
        IFNULL(d.grand_total, 0) AS grand_total,
        IFNULL(d.item_count, 0) AS item_count,

        IFNULL(d.produk_first, '') AS produk_first,
        IFNULL(d.produk_list, '')  AS produk_list,

        IFNULL(d.foto_bukti, '') AS foto_bukti,
        IFNULL(d.harga_unit, 0) AS harga_unit
    ", FALSE);

    /* ORDER BY (mapping index DataTables -> kolom SQL) */
    $cols = array(
        0 => "h.id",
        1 => "IFNULL(h.idtransaksi,'')",
        2 => "COALESCE(h.tanggal_pembelian, h.created)",
        3 => "COALESCE(NULLIF(h.nama_supplier,''), s.nama_supplier)",
        4 => "IFNULL(d.produk_first,'')",
        5 => "IFNULL(d.grand_total,0)",
    );

    if ($orderColIdx !== null && isset($cols[$orderColIdx])) {
        $CI->db->order_by($cols[$orderColIdx], $orderDir, FALSE);
    } else {
        $CI->db->order_by("COALESCE(h.tanggal_pembelian, h.created)", "DESC", FALSE);
        $CI->db->order_by("h.id", "DESC", FALSE);
    }

    if ($length > 0) {
        $CI->db->limit($length, $start);
    }

    $query        = $CI->db->get();
    $rows         = array();
    $no           = $start + 1;
    $baseFotoPath = base_url("assets/images/lampiran/");

    foreach ($query->result() as $r) {
        $namaFileFoto = $r->foto_bukti;

        // nama produk untuk list: kalau item > 1, ringkas
        $namaProduk = (string)$r->produk_first;
        if ((int)$r->item_count > 1) {
            $namaProduk = trim($namaProduk);
            if ($namaProduk === "") $namaProduk = "(Multi Item)";
            $namaProduk .= " (+" . ((int)$r->item_count - 1) . " item)";
        }
        if ($namaProduk === "") $namaProduk = "(Belum dipilih)";

        // harga satuan hanya relevan kalau single item
        $hargaSatuan = "0";
        if ((int)$r->item_count <= 1) {
            $hargaSatuan = (string)$r->harga_unit;
        }

        // kode/no pembelian (utama dari DB)
        $kodeDisplay = (string)$r->kode;
        $noPembelian = isset($r->no_pembelian) ? trim((string)$r->no_pembelian) : "";
        if ($noPembelian === "") {
            $noPembelian = $kodeDisplay; // fallback kompatibilitas data lama
        }

        // SALES: ambil dari h.useri (kalau masih UUID / sama dengan iduser / kosong -> ganti jadi salesLogin)
        $sales = isset($r->useri) ? trim((string)$r->useri) : "";
        if ($sales === "" || $sales === "-" || $sales === (string)$iduser || $is_uuid($sales)) {
            $sales = $salesLogin;
        }
        if ($sales === "") $sales = "-";

        $rows[] = array(
            "id"             => (string)$r->id,
            "idtransaksi"    => (string)$r->idtransaksi,

            // sales fields (untuk Flutter Nota/Preview)
            "useri"          => $sales,
            "nama_sales"     => $sales,
            "sales_name"     => $sales,

            // kompatibilitas field lama
            "idsuplyer"      => isset($r->idsuplyer) ? (string)$r->idsuplyer : "",
            "idbarang"       => "",

            // field baru
            "no_pembelian"   => $noPembelian,

            // field lama (UI pakai "kode" untuk NO PEMBELIAN)
            "kode"           => $kodeDisplay,

            "kode_supplier"  => (string)$r->kode_supplier,
            "suplyer"        => (string)$r->nama_supplier,
            "nama_supplier"  => (string)$r->nama_supplier,

            "nama_produk"    => $namaProduk,
            "nama"           => $namaProduk,

            "alamat"         => (string)$r->alamat,
            "kategori"       => (string)$r->kategori,
            "sub_kategori"   => (string)$r->sub_kategori,

            "qty"            => (string)$r->qty_total,
            "harga"          => $hargaSatuan,
            "total"          => (string)$r->grand_total,

            "item_count"     => (int)$r->item_count,
            "produk_list"    => (string)$r->produk_list,

            "foto_bukti"     => $namaFileFoto,
            "foto_bukti_url" => (!empty($namaFileFoto) ? $baseFotoPath . $namaFileFoto : ""),

            "created"        => (string)$r->created,
            "status"         => (string)$r->status,
            "no"             => $no++,
        );
    }

    /* Master (query dropdown) - JANGAN DIUBAH */
    $master = array();

    $master["queryAddPembelianSuplyer"] = "
        SELECT a.id, a.text, a.nama_supplier
        FROM (
            SELECT
                kode               AS id,
                MAX(nama_supplier) AS text,
                MAX(nama_supplier) AS nama_supplier
            FROM m_suplyer
            WHERE IFNULL(isdeleted,0) = 0
              AND status_aktif = 'Aktif'
              AND IFNULL(kode,'') != ''
            GROUP BY kode
        ) a
        WHERE 1=1
    ";

    $master["queryAddPembelianSuplyerProduk"] = "
        SELECT a.id, a.text, a.nama
        FROM (
            SELECT
                id   AS id,
                nama AS text,
                nama AS nama
            FROM m_product_suplyer
            WHERE IFNULL(isdeleted,0) = 0
        ) a
        WHERE 1=1
    ";

    $hasil["Sukses"]          = "Y";
    $hasil["Pesan"]           = "";
    $hasil["rows"]            = $rows;
    $hasil["recordsTotal"]    = $recordsTotal;
    $hasil["recordsFiltered"] = ($searchValue !== "" ? $recordsFiltered : $recordsTotal);
    $hasil["master"]          = $master;

    return $this->output->set_content_type('application/json')
        ->set_output(json_encode($hasil));
}

private function _salesNameByIdUser($iduser)
{
    $CI = &get_instance();

    $iduser = trim((string)$iduser);
    if ($iduser === "") return "-";

    $row = $CI->db->select("namadepan, namabelakang, user", false)
        ->from("m_user")
        ->where("id", $iduser)
        ->limit(1)
        ->get()
        ->row_array();

    if (!is_array($row)) return "-";

    $nd = trim((string)($row["namadepan"] ?? ""));
    $nb = trim((string)($row["namabelakang"] ?? ""));
    $full = trim($nd . " " . $nb);

    if ($full !== "" && $full !== "-") return $full;

    $u = trim((string)($row["user"] ?? ""));
    if ($u !== "" && $u !== "-") return $u;

    return "-";
}



public function cetakThermalPembelianSuplyer()
{
    $CI = &get_instance();

    // Ambil dari GET/POST (CI3). XSS filter pakai parameter kedua = TRUE.
    $token       = trim((string)$this->input->get_post("token", TRUE));
    $iduser      = trim((string)$this->input->get_post("iduser", TRUE));
    $idtransaksi = trim((string)$this->input->get_post("idtransaksi", TRUE));

    // Header HTML + anti-cache (biar preview selalu data terbaru)
    header("Content-Type: text/html; charset=utf-8");
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");

    // 1) Validasi token
    if (!validToken($token, $iduser)) {
        echo "<h3>Token tidak valid</h3>";
        return;
    }

    // 2) Validasi input
    if ($idtransaksi === "") {
        echo "<h3>idtransaksi kosong</h3>";
        return;
    }

    // Pastikan UUID
    if (!preg_match('/^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$/', $idtransaksi)) {
        echo "<h3>Format idtransaksi tidak valid</h3>";
        return;
    }

    // 3) Ambil data (hanya yang belum dihapus) + JOIN m_user untuk nama sales
    // Catatan perbaikan:
    // - JOIN m_user pakai IFNULL(u.isdeleted,0)=0 agar user yg terhapus tidak terbaca
    // - COALESCE aman untuk namadepan/namabelakang null + TRIM agar tidak jadi " "
    // - Ambil nama dari: (namadepan+namabelakang) -> user -> '-'
    $row = $CI->db->query("
        SELECT
            t.id,
            t.idtransaksi,
            t.idbarang,
            t.idsuplyer,
            t.kode_supplier,
            t.nama_supplier,
            t.alamat,
            t.kategori,
            t.sub_kategori,
            t.nama_produk,
            t.qty,
            t.harga,
            t.total,
            t.foto_bukti,
            t.status,
            t.iduser,
            t.useri,
            t.created,
            t.tanggal_pembelian,

            COALESCE(
                NULLIF(TRIM(CONCAT(IFNULL(u.namadepan,''), ' ', IFNULL(u.namabelakang,''))), ''),
                NULLIF(TRIM(IFNULL(u.user,'')), ''),
                '-'
            ) AS nama_sales

        FROM t_pembeliansuplyer t
        LEFT JOIN m_user u
            ON u.id = t.iduser
           AND IFNULL(u.isdeleted,0)=0
        WHERE IFNULL(t.isdeleted,0)=0
          AND t.idtransaksi=?
        LIMIT 1
    ", array($idtransaksi))->row_array();

    if (!$row) {
        echo "<h3>Data tidak ditemukan / sudah terhapus</h3>";
        return;
    }

    // 4) Format tanggal & rupiah
    $tgl = !empty($row["tanggal_pembelian"])
        ? (string)$row["tanggal_pembelian"]
        : substr((string)$row["created"], 0, 10);

    $rupiah = function ($n) {
        $n = (float)$n;
        return "Rp " . number_format($n, 0, ",", ".");
    };

    // normalisasi nama sales (biar tidak pernah kosong)
    $salesName = isset($row["nama_sales"]) ? trim((string)$row["nama_sales"]) : "";
    if ($salesName === "") $salesName = "-";

    $data = array(
        "row"         => $row,
        "tgl"         => $tgl,
        "harga_fmt"   => $rupiah($row["harga"]),
        "total_fmt"   => $rupiah($row["total"]),
        "status_text" => ((string)$row["status"] === "O") ? "OPEN" : "CLOSED",

        // samakan nama key agar mudah dipakai di view / flutter:
        // gunakan "nama_sales" (lebih jelas)
        "nama_sales"  => $salesName,
    );

    // 5) Render view lintas modul
    $this->load->view("global/thermal/nota_pembelian_suplyer", $data);
}



public function getHargaJualSuplyer()
{
    $CI     = &get_instance();
    $token  = $this->input->post("token");
    $iduser = $this->input->post("iduser");

    // OPTIONAL: nama field yang diminta (mis: "idbarang_2")
    $fieldRequested = trim((string)$this->input->post("field"));

    // Ambil semua POST untuk fallback scanning (CI3)
    $allPost = $this->input->post(NULL, TRUE);
    if (!is_array($allPost)) $allPost = array();

    // 1) Normal (kompatibel lama): idbarang
    $idbarang = trim((string)$this->input->post("idbarang"));

    // 2) Jika client mengirim field khusus (mis: field=idbarang_2), ambil dari situ
    if ($idbarang === "" && $fieldRequested !== "" && isset($allPost[$fieldRequested])) {
        $idbarang = trim((string)$allPost[$fieldRequested]);
    }

    // 3) Fallback: scan semua key POST yang diawali "idbarang" (idbarang_2, idbarang2, dst)
    //    Ambil yang pertama valid UUID.
    if ($idbarang === "") {
        foreach ($allPost as $k => $v) {
            if (!is_string($k)) continue;

            // match: idbarang, idbarang_2, idbarang2, idbarang_10, dll
            if (preg_match('/^idbarang(_?\d+)?$/', $k)) {
                $candidate = trim((string)$v);
                if ($candidate !== "" && $this->_is_uuid($candidate)) {
                    $idbarang = $candidate;
                    // kalau field belum ditentukan, isi untuk info response
                    if ($fieldRequested === "") $fieldRequested = $k;
                    break;
                }
            }
        }
    }

    $hasil = array(
        "Sukses" => "T",
        "Pesan"  => "Data tidak valid",
        "harga"  => "0",
        // info tambahan agar client tahu harga ini untuk field mana
        "field"  => ($fieldRequested !== "" ? $fieldRequested : "idbarang"),
        "idbarang" => $idbarang,
    );

    if (!validToken($token, $iduser)) {
        $hasil["Pesan"] = "User Anda login melalui device lain, Silakan Log Out dan Log In kembali.";
        return $this->output->set_content_type('application/json')->set_output(json_encode($hasil));
    }

    if ($idbarang === "") {
        $hasil["Pesan"] = "Produk belum dipilih";
        return $this->output->set_content_type('application/json')->set_output(json_encode($hasil));
    }

    if (!$this->_is_uuid($idbarang)) {
        $hasil["Pesan"] = "Format idbarang tidak valid (harus UUID produk).";
        return $this->output->set_content_type('application/json')->set_output(json_encode($hasil));
    }

    $idtypehargaUmum = function_exists('getIdHargaUmum') ? getIdHargaUmum() : "";
    if ($idtypehargaUmum === "") {
        $hasil["Pesan"] = "Konfigurasi idtypeharga umum belum tersedia.";
        return $this->output->set_content_type('application/json')->set_output(json_encode($hasil));
    }

    $row = $CI->db->select("harga")
        ->from("hargajualproduct_suplyer")
        ->where("isdeleted", 0)
        ->where("idbarang", $idbarang)
        ->where("idtypeharga", $idtypehargaUmum)
        ->order_by("created", "DESC")
        ->order_by("id", "DESC")
        ->limit(1)
        ->get()
        ->row();

    if ($row && (float)$row->harga > 0) {
        $hasil["Sukses"] = "Y";
        $hasil["Pesan"]  = "";
        $hasil["harga"]  = (string)$row->harga; // contoh: "1500.00"
    } else {
        $hasil["Pesan"] = "Harga jual belum diset untuk produk ini";
    }

    return $this->output->set_content_type('application/json')->set_output(json_encode($hasil));
}

    public function getDataPenjualanProduk()
    {
        $CI = &get_instance();

        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan   = $this->input->post("bulan");
        $tahun   = $this->input->post("tahun");
        $rows = [];

        if (validToken($token, $iduser)) {
            $que = $CI->db->query("SELECT a.*, b.nama as pelanggan
                        FROM t_penjualanproduk a
                        LEFT JOIN m_toko b ON a.idpelanggan=b.id
                        WHERE a.isdeleted = 0
                        and idsales_asdivisi='$iduser'
                        and MONTH(a.created)='$bulan'
                        and YEAR(a.created)='$tahun'
                        ORDER BY a.created DESC")->result();

            foreach ($que as $q) {
                $row = [];
                $row["id"] = $q->id;
                $row["nobukti"] = $q->nobukti;
                $row["tanggal"] = tglX2Indonesia2($q->tglinvoice);
                $row["pelanggan"] = $q->pelanggan;
                $row["temp_id"] = $q->temp_id;
                $row["foto"]     = $q->foto;
                $row["status"] = $q->status;
                $row["ytsdhsetor"] = ($q->ytsdhsetor == "") ? "O" : $q->ytsdhsetor;
                $row["grandtotal"] = convMoneyCustom($q->grandtotal, 0);
                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }


    public function getDataInputStok()
    {
        $CI = &get_instance();

        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan   = $this->input->post("bulan");
        $tahun   = $this->input->post("tahun");
        $rows = [];

        if (validToken($token, $iduser)) {

            $kondisi = ["a.isdeleted" => 0, "YEAR(a.created)" => $tahun, "MONTH(a.created)" => $bulan, "a.idsales_asdivisi" => $iduser];
            $CI->db->select("a.*,b.nama as toko");
            $CI->db->from("t_inputstok a");
            $CI->db->join("m_toko b", "a.idpelanggan=b.id", "left");
            $CI->db->where($kondisi);
            $CI->db->order_by("a.created", "desc");

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];
                $row["id"] = $q->id;
                $row["nobukti"] = $q->nobukti;
                $row["tanggal"] = tglX2Indonesia($q->tglinvoice);
                $row["pelanggan"] = $q->toko;
                $row["temp_id"] = $q->temp_id;
                $row["foto"]     = $q->foto;
                $row["status"] = $q->status;
                $row["ytsdhsetor"] = $q->ytsdhsetor;
                $row["grandtotal"] = convMoneyCustom($q->grandtotal, 0);
                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }


    public function getDataDistribusiProduk()
    {
        $CI = &get_instance();

        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan   = $this->input->post("bulan");
        $tahun   = $this->input->post("tahun");
        $rows = [];

        if (validToken($token, $iduser)) {


            $kondisi = ["a.isdeleted" => 0, "a.idsales_asdivisi" => $iduser, "YEAR(a.created)" => $tahun, "MONTH(a.created)" => $bulan];


            $CI->db->select("a.*,b.nama as pelanggan");
            $CI->db->from("t_checklistdistribusi a");
            $CI->db->join("m_toko b", "a.idpelanggan=b.id", "left");
            $CI->db->where($kondisi);
            $CI->db->order_by("a.created", "desc");

            $que  = $CI->db->get()->result();


            foreach ($que as $q) {
                $row              = [];
                $row["id"]        = $q->id;
                $row["nobukti"]   = $q->nobukti;
                $row["tanggal"]   = tglX2Indonesia($q->tglinvoice);
                $row["pelanggan"] = $q->pelanggan;
                $row["temp_id"]   = $q->temp_id;
                $row["status"]    = $q->status;
                $rows[]           = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

public function getDetailPembelianSuplyer()
{
    $this->output->set_content_type('application/json');

    $token       = trim((string)$this->input->post('token'));
    $iduser      = trim((string)$this->input->post('iduser'));
    $idtransaksi = trim((string)$this->input->post('idtransaksi'));
    $idLegacy    = trim((string)$this->input->post('id')); // optional

    $hasil = array(
        "Sukses" => "T",
        "Pesan"  => "Data tidak valid",
        "header" => null,
        "items"  => array(),
        "row"    => null, // compatibility untuk app lama
    );

    if (!validToken($token, $iduser)) {
        $hasil["Pesan"] = "User Anda login melalui device lain, Silakan Log Out dan Log In kembali.";
        return $this->output->set_output(json_encode($hasil));
    }

    // Jika idtransaksi kosong, coba resolve dari id legacy
    if ($idtransaksi === "" && $idLegacy !== "") {
        $h0 = $this->db->select("idtransaksi", false)
            ->from("t_pembeliansuplyer_h")
            ->where("id", (int)$idLegacy)
            ->where("iduser", $iduser)
            ->where("IFNULL(isdeleted,0)=0", null, false)
            ->limit(1)->get()->row_array();

        if ($h0 && !empty($h0["idtransaksi"])) {
            $idtransaksi = (string)$h0["idtransaksi"];
        }
    }

    if ($idtransaksi === "") {
        $hasil["Pesan"] = "idtransaksi kosong";
        return $this->output->set_output(json_encode($hasil));
    }

    // HEADER
    $h = $this->db->select("
            id,
            idtransaksi,
            idsuplyer,
            kode_supplier,
            nama_supplier,
            alamat,
            kategori,
            sub_kategori,
            tanggal_pembelian,
            created,
            status,
            grand_total,
            isdeleted
        ", false)
        ->from("t_pembeliansuplyer_h")
        ->where("idtransaksi", $idtransaksi)
        ->where("iduser", $iduser)
        ->where("IFNULL(isdeleted,0)=0", null, false)
        ->limit(1)->get()->row_array();

    if (!$h) {
        $hasil["Pesan"] = "Data tidak ditemukan";
        return $this->output->set_output(json_encode($hasil));
    }

    // Tambahan field agar konsisten dengan list
    $tgl = !empty($h["tanggal_pembelian"]) ? $h["tanggal_pembelian"] : $h["created"];
    $h["created_date"] = (strlen($tgl) >= 10) ? substr($tgl, 0, 10) : $tgl;

    $h["kode"] = "PB" . date("Ymd", strtotime($h["created_date"])) . str_pad((int)$h["id"], 4, "0", STR_PAD_LEFT);

    // ITEMS
    $items = $this->db->select("
            id,
            idtransaksi,
            idbarang,
            nama_produk,
            qty,
            harga,
            total,
            foto_bukti
        ", false)
        ->from("t_pembeliansuplyer_d")
        ->where("idtransaksi", $idtransaksi)
        ->where("IFNULL(isdeleted,0)=0", null, false)
        ->order_by("id", "ASC")
        ->get()->result_array();

    // hitung grand total dari detail (lebih aman)
    $sum = 0;
    foreach ($items as $it) {
        $sum += (float)($it["total"] ?? 0);
    }

    $h["grand_total_calc"] = $sum;
    $h["item_count"]       = count($items);

    // COMPATIBILITY: row = gabungan header + items
    $row = $h;
    $row["items"] = $items;

    $hasil["Sukses"] = "Y";
    $hasil["Pesan"]  = "";
    $hasil["header"] = $h;
    $hasil["items"]  = $items;
    $hasil["row"]    = $row;

    return $this->output->set_output(json_encode($hasil));
}



    public function getDetailPembelianProduk()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $temp_id = $this->input->post("temp_id");
        $rows = [];

        if (validToken($token, $iduser)) {
            $que = $CI->db->query("SELECT a.*, concat(b.kode, ' # ', b.nama) as namabarang, 
                                ifnull(e.harga, '0') as hargabeli, c.satuan, h.status
                                FROM t_pembelianprodukdet a
                                LEFT JOIN m_barang b ON a.idbarang=b.id
                                LEFT JOIN t_pembelianproduk h ON a.temp_id=h.temp_id
                                LEFT JOIN m_satuanbarang c ON b.idsatuan=c.id
                                LEFT JOIN (select a.*,concat(b.kode,' - ',b.nama) as namanya from
                                                        hargabelibarang a
                                                        left join m_suplier b on a.idsuplier=b.id
                                                        where a.ypakai='Y' ) 
                                                        e ON e.idbarang=a.idbarang
                                WHERE a.temp_id = '$temp_id'
                                AND a.isdeleted = '0'
                                ORDER BY a.created ASC")->result();


            foreach ($que as $q) {
                $row = [];

                $row["id"]      = $q->id;
                $row["barang"]  = $q->namabarang;
                $row["qty"] = convMoneyCustom($q->qty, 0);
                $row["harga"] = convMoneyCustom($q->harga, 0);
                $row["total"] = convMoneyCustom($q->total, 0);

                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    

    public function getDetailPengembalianProduk()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $temp_id = $this->input->post("temp_id");
        $rows = [];

        if (validToken($token, $iduser)) {
            $que = $CI->db->query("SELECT a.*, concat(b.kode, ' # ', b.nama) as namabarang, ifnull(e.harga, '0') as hargabeli, 
                                c.satuan, h.status FROM t_pengembalianprodukdet a 
                                LEFT JOIN m_barang b ON a.idbarang=b.id 
                                LEFT JOIN t_pengembalianproduk h ON a.temp_id=h.temp_id 
                                LEFT JOIN m_satuanbarang c ON b.idsatuan=c.id 
                                LEFT JOIN 
                                (select a.*,concat(b.kode,' - ',b.nama) as namanya from hargabelibarang a 
                                left join m_suplier b on a.idsuplier=b.id where a.ypakai='Y' ) e ON e.idbarang=a.idbarang 
                                WHERE a.temp_id = '$temp_id' AND a.isdeleted = '0' ORDER BY a.created ASC")->result();


            foreach ($que as $q) {
                $row = [];

                $row["id"]      = $q->id;
                $row["barang"]  = $q->namabarang;
                $row["qty"]     = convMoneyCustom($q->qty, 0);
                $row["harga"]   = convMoneyCustom($q->harga, 0);
                // $row["total"]   = convMoneyCustom($q->total,0);

                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }



    public function getDetailSetorUang()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $temp_id = $this->input->post("temp_id");
        $rows = [];

        if (validToken($token, $iduser)) {
            $que = $CI->db->query("SELECT a.*, concat(b.kode, ' # ', b.nama) as namabarang,
             e.nama as toko, ifnull(e.harga, '0') as hargabeli, c.satuan, h.status
              FROM t_serahuangdet a LEFT JOIN m_barang b ON a.idbarang=b.id 
              LEFT JOIN m_toko e ON a.idpelanggan=e.id 
              LEFT JOIN t_serahuang h ON a.temp_id=h.temp_id 
              LEFT JOIN m_satuanbarang c ON b.idsatuan=c.id 
              LEFT JOIN (select a.*,concat(b.kode,' - ',b.nama) as namanya from hargabelibarang a left join m_suplier b on a.idsuplier=b.id where a.ypakai='Y' ) e 
              ON e.idbarang=a.idbarang WHERE a.temp_id = '$temp_id' AND a.isdeleted = '0' ORDER BY a.created ASC")->result();


            foreach ($que as $q) {
                $row = [];

                $row["id"]      = $q->id;
                $row["nobukti"]      = $q->nobukti;
                $row["tanggal"]  = tglX2Indonesia($q->tanggal);
                $row["toko"] = $q->toko;
                $row["total"]     = convMoneyCustom($q->total, 0);
                // $row["total"]   = convMoneyCustom($q->total,0);

                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDetailPenjualanProduk()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $temp_id = $this->input->post("temp_id");
        $rows = [];

        if (validToken($token, $iduser)) {
            $que = $CI->db->query("SELECT a.*, concat(b.kode, ' # ', b.nama) as namabarang, 
            ifnull(e.harga, '0') as hargabeli, c.satuan, h.status FROM t_penjualanprodukdet a 
            LEFT JOIN m_barang b ON a.idbarang=b.id LEFT JOIN t_penjualanproduk h ON a.temp_id=h.temp_id 
            LEFT JOIN m_satuanbarang c ON b.idsatuan=c.id LEFT JOIN (select a.*,concat(b.kode,' - ',b.nama) as namanya 
            from hargabelibarang a left join m_suplier b on a.idsuplier=b.id where a.ypakai='Y' ) e ON e.idbarang=a.idbarang 
            WHERE a.temp_id = '$temp_id' AND a.isdeleted = '0' ORDER BY a.created ASC")->result();


            foreach ($que as $q) {
                $row = [];

                $row["id"]      = $q->id;
                $row["barang"]  = $q->namabarang;
                $row["qty"]     = convMoneyCustom($q->qty, 0);
                $row["harga"]   = convMoneyCustom($q->harga, 0);
                $row["total"]   = convMoneyCustom($q->total, 0);

                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }



    public function getDetailInputStok()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $temp_id = $this->input->post("temp_id");
        $rows = [];

        if (validToken($token, $iduser)) {


            $CI->db->select("a.*,ifnull(i.nama,'') as remark,b.nama as namabarang,c.satuan,h.status");
            $CI->db->from("t_inputstokdet a");
            $CI->db->join("m_barang b", "a.idbarang=b.id", "left");
            $CI->db->join("t_inputstok h", "a.temp_id=h.temp_id", "left");
            $CI->db->join("m_satuanbarang c", "b.idsatuan=c.id", "left");
            $CI->db->join("m_remark i", "a.idremark=i.id", "left");


            $kondisi = ["a.temp_id" => $temp_id, "a.isdeleted" => "0"];
            $CI->db->where($kondisi);

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];
                $row["id"]       = $q->id;
                $row["temp_id"]  = $q->temp_id;
                $row["idbarang"] = $q->idbarang;
                $row["barang"]   = $q->namabarang;
                $row["qty"]      = convMoneyCustom($q->qty, 0);
                $row["idremark"] = $q->idremark;
                $row["remark"]   = $q->remark;
                $row["pkm"]   = convMoneyCustom($q->pkm, 0);
                $row["minor"]   = convMoneyCustom($q->minor, 0);
                $row["harga"]   = convMoneyCustom($q->harga, 0);

                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDetailSubFotoActivitySMD()
    {
        // ambil parameter
        $token        = $this->input->post("token");
        $iduser       = $this->input->post("iduser");
        $temp_id      = $this->input->post("temp_id");
        $idjenisphoto = $this->input->post("idjenisphoto");

        $rows = [];

        // validasi token
        if (validToken($token, $iduser)) {
            // ambil data detail + join master untuk label
            $this->db->select("
                a.id, a.temp_id,
                a.qty,
                a.idjenisphoto,
                IFNULL(a.foto,'')               AS foto,
                IFNULL(a.foto_rak_ndb,'')       AS foto_rak_ndb,
                IFNULL(a.keterangan_rak_ndb,'') AS keterangan_rak_ndb,
                IFNULL(a.remark,'')             AS remark,
                IFNULL(a.lokasi,'')             AS lokasi,
                c.status,
                d.nama AS lokasidisplay,
                d.id   AS idlokasi,
                e.nama AS brand,
                e.id   AS idbrand,
                f.nama AS produk,
                f.id   AS idproduk,
                g.nama AS keterangan,
                a.idketerangan,
                a.idkelompoknds,
                a.idjenisnds,
                h.nama AS kelompoknds,
                i.nama AS jenisnds,

                UPPER(REPLACE(h.nama,' ','_')) AS kelompok_code,
                UPPER(REPLACE(i.nama,' ','_')) AS jenis_code,
                CASE WHEN UPPER(REPLACE(h.nama,' ','_')) = 'RAK_NDB'     THEN 1 ELSE 0 END AS is_rak_ndb,
                CASE WHEN UPPER(REPLACE(i.nama,' ','_')) = 'ADA_RAK_NDB' THEN 1 ELSE 0 END AS is_ada_rak_ndb,
                CASE
                WHEN UPPER(REPLACE(h.nama,' ','_')) = 'RAK_NDB'
                AND UPPER(REPLACE(i.nama,' ','_')) = 'ADA_RAK_NDB'
                THEN 'Y' ELSE 'T'
                END AS y_rak_ndb_required
            ", false);

            $this->db->from("t_fotoactivitysmddet a");
            $this->db->join("t_fotoactivitysmd c", "a.temp_id=c.temp_id", "left");
            $this->db->join("m_lokasidisplay d",  "a.idlokasi=d.id",      "left");
            $this->db->join("m_brand e",          "a.idbrand=e.id",       "left");
            $this->db->join("m_barang f",         "a.idproduk=f.id",      "left");
            $this->db->join("m_keterangan g",     "a.idketerangan=g.id",  "left");
            $this->db->join("m_kelompoknds h",    "a.idkelompoknds=h.id", "left");
            $this->db->join("m_jenisnds i",       "a.idjenisnds=i.id",    "left");

            $this->db->where([
                "a.isdeleted"    => "0",
                "c.isdeleted"    => 0,
                "a.temp_id"      => $temp_id,
                "a.idjenisphoto" => $idjenisphoto
            ]);

            $this->db->order_by('a.id', 'DESC');

            $result = $this->db->get()->result();

            // bentuk rows
            foreach ($result as $q) {
                // normalisasi nama file (simpan basename saja)
                $foto = $q->foto ?: '';
                if ($foto !== '' && (strpos($foto, '/') !== false || strpos($foto, '\\') !== false)) {
                    $foto = basename($foto);
                }
                $fotoRak = $q->foto_rak_ndb ?: '';
                if ($fotoRak !== '' && (strpos($fotoRak, '/') !== false || strpos($fotoRak, '\\') !== false)) {
                    $fotoRak = basename($fotoRak);
                }

                // flag required jika parent RAK_NDB & child ADA_RAK_NDB
                $is_rak_ndb     = isset($q->is_rak_ndb) ? (int)$q->is_rak_ndb : 0;
                $is_ada_rak_ndb = isset($q->is_ada_rak_ndb) ? (int)$q->is_ada_rak_ndb : 0;
                $y_required     = isset($q->y_rak_ndb_required) ? $q->y_rak_ndb_required : (($is_rak_ndb === 1 && $is_ada_rak_ndb === 1) ? 'Y' : 'T');

                $rows[] = [
                    "id"                 => $q->id,
                    "temp_id"            => $q->temp_id,
                    "idjenisphoto"       => $q->idjenisphoto,
                    "foto"               => $foto,
                    "foto_rak_ndb"       => $fotoRak,
                    "keterangan_rak_ndb" => $q->keterangan_rak_ndb ?: "",
                    "remark"             => $q->remark ?: "",
                    "lokasi"             => $q->lokasi ?: "",
                    "lokasidisplay"      => $q->lokasidisplay ?: "",
                    "brand"              => $q->brand ?: "",
                    "produk"             => $q->produk ?: "",
                    "qty"                => convMoneyCustom($q->qty, 0),
                    "idlokasi"           => $q->idlokasi ?: "",
                    "idbrand"            => $q->idbrand ?: "",
                    "idproduk"           => $q->idproduk ?: "",
                    "keterangan"         => $q->keterangan ?: "",
                    "idketerangan"       => $q->idketerangan ?: "",
                    "idkelompoknds"      => $q->idkelompoknds ?: "",
                    "idjenisnds"         => $q->idjenisnds ?: "",
                    "kelompoknds"        => $q->kelompoknds ?: "",
                    "jenisnds"           => $q->jenisnds ?: "",
                    "kelompok_code"      => isset($q->kelompok_code) ? $q->kelompok_code : "",
                    "jenis_code"         => isset($q->jenis_code) ? $q->jenis_code : "",
                    "is_rak_ndb"         => $is_rak_ndb,
                    "is_ada_rak_ndb"     => $is_ada_rak_ndb,
                    "y_rak_ndb_required" => $y_required,
                ];
            }

            $hasil = ["Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows];
        } else {
            // token tidak valid
            $hasil = [
                "Sukses" => "T",
                "Pesan"  => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.",
                "rows"   => $rows
            ];
        }

        // keluarkan JSON
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getProdukDanKompetitor()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $rows = [];

        if (validToken($token, $iduser)) {


            $products = $CI->db->query("select * from m_barang where isdeleted=0 ")->result_array();
            foreach ($products as $p) {

                $row = [];
                $row["id"]    = $p["id"];
                $row["nama"] = $p["nama"];
                $row["competitor1"] = $p["competitor1"];
                $row["competitor2"] = $p["competitor2"];
                $row["competitor3"] = $p["competitor3"];
                $row["competitor4"] = $p["competitor4"];
                $row["competitor5"] = $p["competitor5"];

                $rows[] = $row;
            }
            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function getDetailDistribusiProduk()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $temp_id = $this->input->post("temp_id");
        $rows = [];

        if (validToken($token, $iduser)) {
            $que = $CI->db->query("select a.*,b.nama,b.competitor1,b.competitor2,b.competitor3,b.competitor4,b.competitor5  from t_checklistdistribusidet a 
            left join m_barang b on a.idbarang=b.id where a.temp_id=$temp_id and a.isdeleted=0")->result();


            foreach ($que as $q) {
                $row = [];

                $row["id"]      = $q->id;
                $row["idbarang"]  = $q->idbarang;
                $row["nama"]  = $q->nama;
                $row["competitor1"]  = $q->competitor1;
                $row["competitor2"]  = $q->competitor2;
                $row["competitor3"]  = $q->competitor3;
                $row["competitor4"]  = $q->competitor4;
                $row["competitor5"]  = $q->competitor5;
                $row["yt_product"]  = $q->yt_product;
                $row["yt_competitor1"]  = $q->yt_competitor1;
                $row["yt_competitor2"]  = $q->yt_competitor2;
                $row["yt_competitor3"]  = $q->yt_competitor3;
                $row["yt_competitor4"]  = $q->yt_competitor4;
                $row["yt_competitor5"]  = $q->yt_competitor5;

                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getLogProduk()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $idbarang  = $this->input->post("idbarang");
        $bulan  = $this->input->post("bulan");
        $tahun  = $this->input->post("tahun");

        $infoBarang = [];
        $rows = [];


        if (validToken($token, $iduser)) {

            $infoBarang =  getAkumBarang($idbarang, $iduser, $bulan, $tahun);

            $list = $CI->db->query("SELECT a.*, b.satuan as satuaninput, c.satuan as satuandefault
                        FROM log_stok a
                        LEFT JOIN m_satuanbarang b ON a.idsatuaninput=b.id
                        LEFT JOIN m_satuanbarang c ON a.idsatuandefault=c.id
                        WHERE a.idbarang = '$idbarang'
                        AND a.iddivisi = '$iduser'
                        AND MONTH(a.tgl) = '$bulan'
                        AND YEAR(a.tgl) = '$tahun'
                        AND a.dk != 'O'
                        ORDER BY a.created ASC");

            $dtakum   = getAkumBarang($idbarang, $iduser, $bulan, $tahun);
            $sawal    = $dtakum["s_awal"];

            foreach ($list->result() as $dt) {
                $row = [];
                $DK                 = $dt->dk;
                $qty                = $dt->qty;
                $saldoakhir         = hitungSaldoAkhirBarang($sawal, $DK, $qty);
                $sawal              = $saldoakhir;
                $row["tgl"]         = tglX2Indonesia($dt->tgl);
                $row["ket"]         = $dt->ket;
                $row["dk"]          = $DK;
                $row["qty"]         = convMoney($dt->qtyinput);
                $row["saldoakhir"]  = convMoney($saldoakhir);
                $rows[]     = $row;
            }

            $Sukses     = "Y";
            $Pesan      = "Berhasil";
        } else {

            $Sukses = "T";
            $Pesan  = "Anda Tidak Memiliki Hak Akses";
        }

        $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan, "infoBarang" => $infoBarang, "rows" => $rows);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getArchievment()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $idbarang  = $this->input->post("idbarang");
        $bulan  = $this->input->post("bulan");
        if (strlen($bulan) == 1) {
            $bulan = "0" . $bulan;
        }
        $tahun  = $this->input->post("tahun");

        $bulantahun = $tahun . "-" . $bulan;

        $infoBarang = [];
        $rows = [];


        if (validToken($token, $iduser)) {

            $t = tglAwalAkhir($bulan, $tahun);
            $ta = $t["awal"];
            $tb = $t["akhir"];
            // a.created >= '$ta' and a.created <='$tb'
            $CI->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");
            $list = $CI->db->query("
                                    SELECT 
                                    b.idsales_asdivisi, 
                                    concat(year(b.tglinvoice), '-',
                                    month(b.tglinvoice)) as periode,
                                    b.regional,
                                    b.area, 
                                    b.teamleader, 
                                    b.nama, 
                                    sum(a.total) as totpenjualan
                                    FROM t_inputpenjualansalesdet a
                                    JOIN t_inputpenjualansales b ON a.temp_id = b.temp_id
                                    JOIN m_barang h ON a.idbarang = h.id
                                    WHERE 
                                    b.tglinvoice >= '$ta' AND
                                    b.tglinvoice <= '$tb'
                                    AND a.isdeleted = '0'
                                    AND b.isdeleted = '0'
                                    GROUP BY b.idsales_asdivisi
                                    order by (sum(a.total)) desc");


            $no = 0;

            foreach ($list->result() as $dt) {
                $row = [];
                $no++;
                $row["no"]     = $no;
                $row["regional"]     = $dt->regional;
                $row["area"]         = $dt->area;
                $row["teamleader"]   = $dt->teamleader;
                $row["nama"]         = $dt->nama;
                $row["totpenjualan"] = convMoneyCustom($dt->totpenjualan, 0);
                $totpenjualan = $dt->totpenjualan;

                $idsales_asdivisi = $dt->idsales_asdivisi;
                //cek jabatannya. 
                $target = 0;
                $cek1 = $this->db->query("select idjabatan from m_user where id='$idsales_asdivisi'")->row_array();
                $idjabatan = $cek1["idjabatan"];
                //cek temp_id 
                $cek2 = $this->db->query("select temp_id from t_targetpersales where bulantahun='$bulantahun' and status='C' and isdeleted=0");
                // echo $this->db->last_query();
                if ($cek2->num_rows() > 0) {
                    $cek3 = $cek2->row_array();
                    $temp_id = $cek3["temp_id"];
                    $cek4 = $this->db->query("select target from t_targetpersalesdet where temp_id=$temp_id and idsales='$idsales_asdivisi' and isdeleted=0");
                    if ($cek4->num_rows() > 0) {
                        $cek5 = $cek4->row_array();
                        $target = $cek5["target"];
                        $kettarget = "Sdh Diset";
                    }
                }
                $pencapaian = 0;
                if ($target > 0 && $totpenjualan > 0) {
                    $pencapaian = ($totpenjualan / $target) * 100;
                }

                $row["target"] = convMoneyCustom($target, 0);
                $row["pencapaian"] = convMoneyCustom($pencapaian, 0) . "%";


                $rows[]     = $row;
            }

            $Sukses     = "Y";
            $Pesan      = "Berhasil";
        } else {

            $Sukses = "T";
            $Pesan  = "Anda Tidak Memiliki Hak Akses";
        }

        $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan, "rows" => $rows);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getLogUang()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $idakun  = $this->input->post("idakun");
        $bulan  = $this->input->post("bulan");
        $tahun  = $this->input->post("tahun");

        $infoAkun = [];
        $rows = [];


        if (validToken($token, $iduser)) {
            $list = $CI->db->query("SELECT a.* FROM det_bukubesar a WHERE a.isdeleted = '0' 
            AND a.idakun = '$idakun' 
            AND a.iddivisi = '$iduser' 
            AND YEAR(a.tglposting) = '$tahun' AND MONTH(a.tglposting) = '$bulan' 
            ORDER BY a.tglposting asc, a.num asc, a.created asc");

            $infoAkun = infoAkunAPI($idakun, $iduser, $bulan, $tahun);
            $sawal = getSAwalBulan($idakun, $bulan, $tahun, $iduser);


            foreach ($list->result() as $dt) {
                $row = [];
                $DK                 = $dt->dk;
                // $qty                = $dt->qty;
                $idakun             = $dt->idakun;
                $nominal = $dt->nominal;
                $saldoakhir = hitungSaldoAkhir($idakun, $sawal, $dt->dk, $nominal);

                $sawal              = $saldoakhir;

                $row["tgl"]         = tglX2Indonesia($dt->tglposting);
                $row["ket"]         = $dt->uraian;
                $row["dk"]          = $DK;
                $row["nominal"]         = convMoneyCustom($dt->nominal, 0);
                $row["saldoakhir"]  = convMoneyCustom($saldoakhir, 0);
                $rows[]     = $row;
            }

            $Sukses     = "Y";
            $Pesan      = "Berhasil";
        } else {

            $Sukses = "T";
            $Pesan  = "Anda Tidak Memiliki Hak Akses";
        }

        $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan, "infoAkun" => $infoAkun, "rows" => $rows);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getLogActivity()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $tglawal  = $this->input->post("tglawal");
        $tglakhir  = $this->input->post("tglakhir");

        $infoActivity = [];
        $rows = [];

        //informasi yang dikirimkan = 
        /*
         jml kunjungan ke Distributor
         jml pembelian ke Distributor
         jml nominal pembelian 
         
         jml kunjungan ke Toko 
         jml penjualan ke Toko 
         jml nominal penjualan 
         jml setor uang 

         Tabel : 
         Jam/Tgl Check In 
         Jam/Tgl Check Out 
         Durasi 
         Foto 

        */
        if (validToken($token, $iduser)) {

            $dt = $CI->db->query("select IFNULL(count(if(idtypetoko=1,1,0)),0) as jmlkunjungantoko,
                             IFNULL(count(if(idtypetoko=2,1,0)),0) as jmlkunjungandistributor
                             from m_log where DATE(date_check_in) 
                             BETWEEN '$tglawal' AND '$tglakhir' and idsales_asdivisi='$iduser' 
                             group by idsales_asdivisi")->row_array();

            // echo $this->db->last_query();

            $infoActivity["jmlkunjungantoko"]        = !empty($dt) ? $dt["jmlkunjungantoko"] : 0;
            $infoActivity["jmlkunjungandistributor"] = !empty($dt) ? $dt["jmlkunjungandistributor"] : 0;

            $dt2 = $CI->db->query("select IFNULL(count(id),0) as jmltransaksibeli, IFNULL(sum(grandakhir),0) as totalbeli
                               from t_pembelianproduk  where DATE(tglinvoice) 
                               BETWEEN '$tglawal' AND '$tglakhir' and idsales_asdivisi='$iduser' 
                               and status='C'
                               group by idsales_asdivisi");


            $infoActivity["jmltransaksibeli"]    = ($dt2->num_rows() > 0) ? $dt2->row()->jmltransaksibeli : "0";
            $infoActivity["totalbeli"]           = ($dt2->num_rows() > 0) ? $dt2->row()->totalbeli : "0";

            $dt3 = $CI->db->query("select IFNULL(count(id),0) as jmltransaksijual, IFNULL(sum(grandakhir),0) as totaljual
                                        from t_penjualanproduk  where DATE(tglinvoice) 
                                        BETWEEN '$tglawal' AND '$tglakhir' and idsales_asdivisi='$iduser' 
                                        and status='C'
                                        group by idsales_asdivisi");

            $infoActivity["jmltransaksijual"]    = ($dt3->num_rows() > 0) ? $dt3->row()->jmltransaksijual : "0";
            $infoActivity["totaljual"]           = ($dt3->num_rows() > 0) ? $dt3->row()->totaljual : "0";

            $dt4 = $CI->db->query("select IFNULL(sum(total),0) as jmlsetoruang
                                        from t_serahuang  where DATE(tglinvoice) 
                                        BETWEEN '$tglawal' AND '$tglakhir' and idsales_asdivisi='$iduser' 
                                        and status='C'
                                        group by idsales_asdivisi");

            $infoActivity["jmlsetoruang"]   = ($dt4->num_rows() > 0) ? $dt4->row()->jmlsetoruang : "0";
            $list = $CI->db->query("select * from m_log where idsales_asdivisi = '$iduser' 
        and date_check_in between '$tglawal' and '$tglakhir' order by time_check_in desc");


            foreach ($list->result() as $dt) {
                $row = [];
                $row["date_check_in"]   = $dt->time_check_in;
                $row["date_check_out"]  = $dt->time_check_out;
                $row["foto_check_in"]  = base_url() . $dt->foto_check_in;
                $row["foto_check_out"]  = base_url() . $dt->foto_check_out;
                $row["work_duration"]  = $dt->work_duration;
                $row["status"]  = $dt->status;

                $rows[]     = $row;
            }

            $Sukses     = "Y";
            $Pesan      = "Berhasil";
        } else {

            $Sukses = "T";
            $Pesan  = "Anda Tidak Memiliki Hak Akses";
        }

        $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan, "infoAkun" => $infoActivity, "rows" => $rows);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getTempId()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");

        if (validToken($token, $iduser)) {
            $CI->db->trans_start();
            $temp_id = cek_id();
            $CI->db->trans_complete();
            $Sukses = "Y";
            $Pesan = "Berhasil";
        } else {
            $temp_id = "";
            $Sukses = "T";
            $Pesan  = "Anda Tidak Memiliki Hak Akses";
        }

        $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan, "temp_id" => $temp_id);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function hapusDataPembelianProduk()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "Y" && $typeToko == "DISTRIBUTOR") {
                $tabelmaster      = "t_pembelianproduk";
                $tabeldetail      = "t_pembelianprodukdet";
                $syarathapus      = [];
                $id               = $this->input->post("id");

                $this->load->model("hq/Model_pembelianproduk");
                $hasil = $this->Model_pembelianproduk->hpsM7($tabelmaster, $syarathapus, $id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

public function hapusDataPembelianSuplyer()
{
    $CI     = &get_instance();
    $token  = trim((string)$this->input->post("token"));
    $iduser = trim((string)$this->input->post("iduser"));

    $id          = trim((string)$this->input->post("id"));          // BIGINT header (legacy param)
    $idtransaksi = trim((string)$this->input->post("idtransaksi")); // UUID transaksi (utama)

    $hasil = array(
        "Sukses"      => "T",
        "Pesan"       => "Anda tidak memiliki hak akses",
        "id"          => null,
        "idtransaksi" => null
    );

    if (!validToken($token, $iduser)) {
        return $this->output->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    if ($idtransaksi === "" && $id === "") {
        $hasil["Pesan"] = "Parameter id / idtransaksi kosong";
        return $this->output->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    // =========================================================
    // Ambil header transaksi (untuk validasi & dapatkan idtransaksi)
    // =========================================================
    $CI->db->select("id, idtransaksi, status, isdeleted, iduser");
    $CI->db->from("t_pembeliansuplyer_h");

    if ($idtransaksi !== "") {
        $CI->db->where("idtransaksi", $idtransaksi);
    } else {
        $CI->db->where("id", (int)$id);
    }

    // keamanan: pastikan data milik user ini
    $CI->db->where("iduser", $iduser);

    $rowH = $CI->db->limit(1)->get()->row_array();

    if (!$rowH) {
        $hasil["Pesan"] = "Data tidak ditemukan";
        return $this->output->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    $hasil["id"]          = $rowH["id"];
    $hasil["idtransaksi"] = $rowH["idtransaksi"];

    if ((int)$rowH["isdeleted"] === 1) {
        $hasil["Pesan"] = "Data sudah terhapus";
        return $this->output->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    if (isset($rowH["status"]) && $rowH["status"] !== "O") {
        $hasil["Pesan"] = "Data sudah Closed / tidak boleh dihapus";
        return $this->output->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    $idtransaksiFinal = (string)$rowH["idtransaksi"];
    if ($idtransaksiFinal === "") {
        $hasil["Pesan"] = "idtransaksi tidak valid di header";
        return $this->output->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    // =========================================================
    // Soft delete HEADER + semua DETAIL dalam 1 transaksi
    // =========================================================
    $CI->db->trans_begin();

    // Header
    $CI->db->where("idtransaksi", $idtransaksiFinal);
    $CI->db->where("iduser", $iduser);
    $CI->db->update("t_pembeliansuplyer_h", array(
        "isdeleted" => 1
    ));

    // Detail (semua item di transaksi ini)
    $CI->db->where("idtransaksi", $idtransaksiFinal);
    $CI->db->update("t_pembeliansuplyer_d", array(
        "isdeleted" => 1
    ));

    if ($CI->db->trans_status() === FALSE) {
        $CI->db->trans_rollback();
        $hasil["Pesan"] = "Gagal menghapus data";
    } else {
        $CI->db->trans_commit();
        $hasil["Sukses"] = "Y";
        $hasil["Pesan"]  = "Data berhasil dihapus";
    }

    return $this->output->set_content_type('application/json')
        ->set_output(json_encode($hasil));
}



    public function hapusDataPengembalianProduk()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "Y" && $typeToko == "DISTRIBUTOR") {
                $tabelmaster      = "t_pengembalianproduk";
                $tabeldetail      = "t_pengembalianprodukdet";
                $syarathapus      = [];
                $id               = $this->input->post("id");

                $this->load->model("hq/Model_pengembalianproduk");
                $hasil = $this->Model_pengembalianproduk->hpsM7($tabelmaster, $syarathapus, $id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function hapusDataSetorUang()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "Y" && $typeToko == "DISTRIBUTOR") {
                $tabelmaster      = "t_serahuang";
                $tabeldetail      = "t_serahuangdet";
                $syarathapus      = [];
                $id               = $this->input->post("id");

                $this->load->model("hq/Model_serahuang");
                $hasil = $this->Model_serahuang->hpsM7($tabelmaster, $syarathapus, $id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function hapusDataPenjualanProduk()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "Y" && $typeToko == "TOKO") {
                $tabelmaster      = "t_penjualanproduk";
                $tabeldetail      = "t_penjualanprodukdet";
                $syarathapus      = [];
                $id               = $this->input->post("id");

                $this->load->model("hq/Model_penjualanproduk");
                $hasil = $this->Model_penjualanproduk->hpsM7($tabelmaster, $syarathapus, $id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function hapusDataFotoActivity()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "Y" && $typeToko == "TOKO") {
                $tabelmaster      = "t_fotoactivity";
                $tabeldetail      = "t_fotoactivitydet";
                $syarathapus      = [];
                $id               = $this->input->post("id");

                $this->load->model("hq/Model_fotoactivity");
                $hasil = $this->Model_fotoactivity->hpsM7($tabelmaster, $syarathapus, $id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function hapusDataFotoActivitySMD()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "Y" && $typeToko == "TOKO") {
                $tabelmaster      = "t_fotoactivitysmd";
                $tabeldetail      = "t_fotoactivitysmddet";
                $syarathapus      = [];
                $id               = $this->input->post("id");

                $this->load->model("hq/Model_fotoactivity");
                $hasil = $this->Model_fotoactivity->hpsM7($tabelmaster, $syarathapus, $id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }



    public function hapusDataInputStok()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "Y" && $typeToko == "TOKO") {
                $tabelmaster      = "t_inputstok";
                $tabeldetail      = "t_inputstokdet";
                $syarathapus      = [];
                $id               = $this->input->post("id");

                $this->load->model("hq/Model_inputstok");
                $hasil = $this->Model_inputstok->hpsM7($tabelmaster, $syarathapus, $id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function hapusDataDistribusiProduk()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "Y" && $typeToko == "TOKO") {
                $tabelmaster      = "t_checklistdistribusi";
                $tabeldetail      = "t_checklistdistribusidet";
                $syarathapus      = [];
                $id               = $this->input->post("id");

                $this->load->model("hq/Model_checklistdistribusi");
                $hasil = $this->Model_checklistdistribusi->hpsM7($tabelmaster, $syarathapus, $id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function hapusDetailPembelianProduk()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "Y" && $typeToko == "DISTRIBUTOR") {
                $tabelmaster      = "t_pembelianproduk";
                $tabeldetail      = "t_pembelianprodukdet";
                $syarathapus      = [];
                $id               = $this->input->post("id");
                $temp_id          = $this->input->post("temp_id");

                $this->load->model("hq/Model_pembelianproduk");
                $hasil = $this->Model_pembelianproduk->hapusdetail($tabeldetail, $tabelmaster, $syarathapus, $id, $temp_id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function hapusDetailPenjualanProduk()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "Y" && $typeToko == "TOKO") {
                $tabelmaster      = "t_penjualanproduk";
                $tabeldetail      = "t_penjualanprodukdet";
                $syarathapus      = [];
                $id               = $this->input->post("id");
                $temp_id          = $this->input->post("temp_id");

                $this->load->model("hq/Model_penjualanproduk");
                $hasil = $this->Model_penjualanproduk->hapusdetail($tabeldetail, $tabelmaster, $syarathapus, $id, $temp_id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Distributor");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }



    public function hapusDetailInputStok()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "Y" && $typeToko == "TOKO") {
                $tabelmaster      = "t_inputstok";
                $tabeldetail      = "t_inputstokdet";
                $syarathapus      = [];
                $id               = $this->input->post("id");
                $temp_id          = $this->input->post("temp_id");

                $this->load->model("hq/Model_inputstok");
                $hasil = $this->Model_inputstok->hapusdetail($tabeldetail, $tabelmaster, $syarathapus, $id, $temp_id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function saveDetailFotoActivitySMDDet()
    {

        $CI       = &get_instance();
        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $action   = $this->input->post("action");
        $idm7     = $this->input->post("idM7");
        $mode     = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in == "Y" && $typeToko == "TOKO") {
                $master = [];
                $tabel = "t_fotoactivitysmd";
                $tabeldet = "t_fotoactivitysmddet";

                $master["tabel"]    = $tabel;
                $master["tabeldet"] = $tabeldet;
                $master["controller"] = "Fotoactivitysmd";

                $master        = $master;
                $items         = ieDetailSubFotoActivitySMD();
                $mode          = "simpan";

                $this->load->model("hq/Model_fotoactivitysmd");
                $hasil         = $this->Model_fotoactivitysmd->saveSub($master, $items, $temp_id, "android");
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveDetailFotoActivitySMDDetV2()
    {

        $CI       = &get_instance();
        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $action   = $this->input->post("action");
        $idm7     = $this->input->post("idM7");
        $mode     = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");
        

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in == "Y" && $typeToko == "TOKO") {
                $master = [];
                $tabel = "t_fotoactivitysmd";
                $tabeldet = "t_fotoactivitysmddet";

                $master["tabel"]    = $tabel;
                $master["tabeldet"] = $tabeldet;
                $master["controller"] = "Fotoactivitysmd";

                $master        = $master;
                $items         = ieDetailSubFotoActivitySMD();
                $mode          = "simpan";

                $this->load->model("hq/Model_fotoactivitysmd");
                $hasil         = $this->Model_fotoactivitysmd->saveSubV2($master, $items, $temp_id, "android");
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }


    public function saveDetailPembelianProduk()
    {

        $CI       = &get_instance();
        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $action   = $this->input->post("action");
        $idm7     = $this->input->post("idM7");
        $mode     = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in == "Y" && $typeToko == "DISTRIBUTOR") {
                $master = [];
                $tabel = "t_pembelianproduk";
                $tabeldet = "t_pembelianprodukdet";

                $master["tabel"]    = $tabel;
                $master["tabeldet"] = $tabeldet;
                $master["controller"] = "Pembelianproduk";

                $master        = $master;
                $items         = ieDetailPembelianProduk();
                $mode          = "simpan";

                $this->load->model("hq/Model_pembelianproduk");
                $hasil         = $this->Model_pembelianproduk->savedetail($master, $items, $mode, $temp_id);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveDetailPenjualanProduk()
    {

        $CI       = &get_instance();
        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $action   = $this->input->post("action");
        $idm7     = $this->input->post("idM7");
        $mode     = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in == "Y" && $typeToko == "TOKO") {
                $master = [];
                $tabel = "t_penjualanproduk";
                $tabeldet = "t_penjualanprodukdet";

                $master["tabel"]    = $tabel;
                $master["tabeldet"] = $tabeldet;
                $master["controller"] = "Penjualanproduk";
                $master["temp_idcheckin"] = $temp_idcheckin;

                $master        = $master;
                $items         = ieDetailpenjualanproduk();
                $mode          = "simpan";

                $this->load->model("hq/Model_penjualanproduk");
                $hasil         = $this->Model_penjualanproduk->savedetail($master, $items, $temp_id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Distributor");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }



    public function saveDetailInputStok()
    {

        $CI       = &get_instance();
        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $action   = $this->input->post("action");
        $idm7     = $this->input->post("idM7");
        $mode     = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in == "Y" && $typeToko == "TOKO") {
                $master = [];
                $tabel = "t_inputstok";
                $tabeldet = "t_inputstokdet";

                $master["tabel"]    = $tabel;
                $master["tabeldet"] = $tabeldet;
                $master["controller"] = "Inputstok";

                $master        = $master;
                $items         = ieDetailinputstok();
                $mode          = "simpan";

                $this->load->model("hq/Model_inputstok");
                $hasil         = $this->Model_inputstok->savedetail($master, $items, $temp_id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveMasterPembelianProduk()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            $this->db->trans_start();
            if ($status_check_in == "Y" && $typeToko == "DISTRIBUTOR") {
                $master = [];
                $tabel = "t_pembelianproduk";
                $tabeldet = "t_pembelianprodukdet";

                //cek apakah ada pembelian yang statusnya masih O 
                $dtbefore = $CI->db->query("select * from $tabel where idsales_asdivisi='$iduser' and status='O' and isdeleted=0");
                if ($dtbefore->num_rows() == 0 || $mode == "posting") {

                    if ($action == "add") {
                        $temp_id       = cek_id();
                    }

                    $master["tabel"]    = $tabel;
                    $master["tabeldet"] = $tabeldet;

                    $level  = $infoLog["leveluser"];
                    $idtoko = $infoLog["idtoko"];

                    $master        = $master;
                    $items         = ieMasterPembelianProduk($level, $idtoko, $iduser);
                    // $mode          = "simpan";
                    $idsales_asdivisi  = $iduser;

                    $this->load->model("hq/Model_pembelianproduk");
                    $hasil         = $this->Model_pembelianproduk->savemaster($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko, "android");
                } else {
                    $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Pembelian Produk status Open, Mohon Selesaikan Dahulu");
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
                // $hasil = array("Sukses"=>"T","Pesan"=>"Wait Maintenance Sistem");
            }
            $this->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

public function saveMasterPembelianSuplyer()
{
    $CI     = &get_instance();
    $token  = $this->input->post("token");
    $iduser = trim((string)$this->input->post("iduser"));

    $action = trim((string)$this->input->post("action")); // add / edit
    $mode   = trim((string)$this->input->post("mode"));   // posting
    $id     = trim((string)$this->input->post("id"));     // id header (BIGINT)
    $idtrx  = trim((string)$this->input->post("idtransaksi")); // UUID transaksi (utama)

    $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki hak akses");

    if (!validToken($token, $iduser)) {
        return $this->output->set_content_type('application/json')->set_output(json_encode($hasil));
    }

    // Inline helper 
    $isUuid = function ($s) {
        $s = trim((string)$s);
        if ($s === "") return false;
        return (bool)preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[1-5][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i', $s);
    };

    // Ambil nama sales dari m_user (kolom sesuai tabel Anda: namadepan, namabelakang, user)
    $getSalesName = function ($iduser) use ($CI) {
        $iduser = trim((string)$iduser);
        if ($iduser === "") return "-";

        $row = $CI->db->select("namadepan, namabelakang, user", false)
            ->from("m_user")
            ->where("id", $iduser)
            ->limit(1)->get()->row_array();

        if (!is_array($row)) return "-";

        $nd   = trim((string)($row["namadepan"] ?? ""));
        $nb   = trim((string)($row["namabelakang"] ?? ""));
        $full = trim($nd . " " . $nb);

        if ($full !== "" && $full !== "-") return $full;

        $u = trim((string)($row["user"] ?? ""));
        if ($u !== "" && $u !== "-") return $u;

        return $iduser;
    };

    $salesName = $getSalesName($iduser);

    $idtransaksi = trim((string)$idtrx);
    $idHeader    = trim((string)$id);

    $makeNoPembelian = function ($tanggal, $idHeader) {
        $ymd = date('Ymd', strtotime((string)$tanggal));
        return 'PB' . $ymd . str_pad((int)$idHeader, 4, '0', STR_PAD_LEFT);
    };

    if ($mode === "posting" && ($idtransaksi !== "" || $idHeader !== "")) {

        $CI->db->from("t_pembeliansuplyer_h");

        if ($idtransaksi !== "") {
            $CI->db->where("idtransaksi", $idtransaksi);
        } else {
            $CI->db->where("id", (int)$idHeader);
        }

        $CI->db->where("iduser", $iduser);
        $rowH = $CI->db->limit(1)->get()->row_array();

        if (!$rowH) {
            $hasil["Sukses"] = "T";
            $hasil["Pesan"]  = "Data tidak ditemukan";
            return $this->output->set_content_type('application/json')->set_output(json_encode($hasil));
        }

        if (isset($rowH["status"]) && $rowH["status"] !== "O") {
            $hasil["Sukses"] = "T";
            $hasil["Pesan"]  = "Data sudah diposting";
            return $this->output->set_content_type('application/json')->set_output(json_encode($hasil));
        }

        $CI->db->where("idtransaksi", $rowH["idtransaksi"]);
        $CI->db->where("iduser", $iduser);
        $CI->db->update("t_pembeliansuplyer_h", array("status" => "C"));

        if ($CI->db->affected_rows() > 0) {
            $hasil["Sukses"] = "Y";
            $hasil["Pesan"]  = "Data pembelian suplyer berhasil diposting";
        } else {
            $hasil["Sukses"] = "T";
            $hasil["Pesan"]  = "Data tidak ditemukan atau sudah diposting";
        }

        if (isset($rowH["no_pembelian"])) {
            $hasil["no_pembelian"] = (string)$rowH["no_pembelian"];
            $hasil["kode"] = (string)$rowH["no_pembelian"];
        }

        // sales info untuk Flutter
        $hasil["useri"]      = $salesName;
        $hasil["nama_sales"] = $salesName;
        $hasil["sales_name"] = $salesName;

        return $this->output->set_content_type('application/json')->set_output(json_encode($hasil));
    }

    // LOAD HEADER 
    $existingH = null;
    if ($action === "edit" && ($idtransaksi !== "" || $idHeader !== "")) {

        $CI->db->from("t_pembeliansuplyer_h");

        if ($idtransaksi !== "") {
            $CI->db->where("idtransaksi", $idtransaksi);
        } else {
            $CI->db->where("id", (int)$idHeader);
        }

        $CI->db->where("iduser", $iduser);
        $existingH = $CI->db->limit(1)->get()->row_array();

        if (!is_array($existingH)) {
            $hasil["Sukses"] = "T";
            $hasil["Pesan"]  = "Data tidak ditemukan";
            return $this->output->set_content_type('application/json')->set_output(json_encode($hasil));
        }

        if (!empty($existingH["status"]) && $existingH["status"] !== "O") {
            $hasil["Sukses"] = "T";
            $hasil["Pesan"]  = "Data sudah Closed / tidak bisa diubah";
            return $this->output->set_content_type('application/json')->set_output(json_encode($hasil));
        }

        if ($idtransaksi === "" && !empty($existingH["idtransaksi"])) {
            $idtransaksi = (string)$existingH["idtransaksi"];
        }
    }

    // INPUT HEADER
    $post_idsuplyer     = trim((string)$this->input->post("idsuplyer"));
    $nama_supplier_post = trim((string)$this->input->post("nama_supplier"));
    $kode_supplier_post = trim((string)$this->input->post("kode_supplier"));
    $tanggal_pembelian  = trim((string)$this->input->post("tanggal_pembelian"));
    $foto_bukti         = trim((string)$this->input->post("foto_bukti"));

    if ($tanggal_pembelian === "") $tanggal_pembelian = date("Y-m-d");

    // bersihkan foto_bukti jika berupa URL
    if ($foto_bukti !== "") {
        $path = parse_url($foto_bukti, PHP_URL_PATH);
        $foto_bukti = basename($path ?: $foto_bukti);
    }

    // UPLOAD FILE foto_bukti (multipart)
    if (empty($foto_bukti) && isset($_FILES['foto_bukti']) && is_array($_FILES['foto_bukti'])) {
        if (($_FILES['foto_bukti']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {

            $root = defined('FCPATH') ? FCPATH : (dirname(__FILE__) . DIRECTORY_SEPARATOR);
            $uploadDir = rtrim($root, "\\/") . DIRECTORY_SEPARATOR
                . 'assets' . DIRECTORY_SEPARATOR
                . 'images' . DIRECTORY_SEPARATOR
                . 'lampiran' . DIRECTORY_SEPARATOR;

            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0777, true);
            }

            if (!is_dir($uploadDir)) {
                $hasil["Sukses"] = "T";
                $hasil["Pesan"]  = "Upload foto bukti gagal";
                $hasil["Detail"] = "Folder upload tidak ditemukan: " . $uploadDir;
                return $this->output->set_content_type('application/json')->set_output(json_encode($hasil));
            }

            if (!is_writable($uploadDir)) {
                $hasil["Sukses"] = "T";
                $hasil["Pesan"]  = "Upload foto bukti gagal";
                $hasil["Detail"] = "Folder upload tidak writable: " . $uploadDir;
                return $this->output->set_content_type('application/json')->set_output(json_encode($hasil));
            }

            $config = array(
                'upload_path'      => $uploadDir,
                'allowed_types'    => 'jpg|jpeg|png|webp',
                'max_size'         => 4096, // KB
                'encrypt_name'     => true,
                'remove_spaces'    => true,
                'file_ext_tolower' => true,
            );

            $CI->load->library('upload');
            $CI->upload->initialize($config, true);

            if (!$CI->upload->do_upload('foto_bukti')) {
                $hasil["Sukses"] = "T";
                $hasil["Pesan"]  = "Upload foto bukti gagal";
                $hasil["Detail"] = $CI->upload->display_errors('', '') . " | path=" . $uploadDir;
                return $this->output->set_content_type('application/json')->set_output(json_encode($hasil));
            }

            $up = $CI->upload->data();
            $foto_bukti = $up['file_name'];
        }
    }

    // Jika edit dan tidak upload ulang, pertahankan foto lama dari detail aktif
    if ($action === "edit" && empty($foto_bukti) && $idtransaksi !== "") {
        $rowFoto = $CI->db->select("foto_bukti")
            ->from("t_pembeliansuplyer_d")
            ->where("idtransaksi", $idtransaksi)
            ->where("IFNULL(isdeleted,0) = 0", NULL, FALSE)
            ->where("foto_bukti IS NOT NULL", NULL, FALSE)
            ->where("TRIM(foto_bukti) <> ''", NULL, FALSE)
            ->order_by("id", "DESC")
            ->limit(1)->get()->row();

        if ($rowFoto && isset($rowFoto->foto_bukti)) {
            $foto_bukti = (string)$rowFoto->foto_bukti;
        }
    }

    // SUPPLIER
    $kode_supplier = "";
    $nama_supplier = "";
    $alamat        = "";
    $kategori      = "";
    $sub_kategori  = "";

    if ($post_idsuplyer !== "") $kode_supplier = $post_idsuplyer;
    elseif ($kode_supplier_post !== "") $kode_supplier = $kode_supplier_post;

    if ($nama_supplier_post !== "") $nama_supplier = $nama_supplier_post;

    if ($action === "edit" && is_array($existingH)) {
        if ($kode_supplier === "" && !empty($existingH["kode_supplier"])) $kode_supplier = (string)$existingH["kode_supplier"];
        if ($nama_supplier === "" && !empty($existingH["nama_supplier"])) $nama_supplier = (string)$existingH["nama_supplier"];

        if (!empty($existingH["alamat"]))       $alamat       = (string)$existingH["alamat"];
        if (!empty($existingH["kategori"]))     $kategori     = (string)$existingH["kategori"];
        if (!empty($existingH["sub_kategori"])) $sub_kategori = (string)$existingH["sub_kategori"];
    }

    if ($kode_supplier !== "") {
        $rowSup = $CI->db->query(
            "SELECT
                kode,
                MAX(nama_supplier) AS nama_supplier,
                MAX(alamat)        AS alamat,
                MAX(kategori)      AS kategori,
                MAX(sub_kategori)  AS sub_kategori
             FROM m_suplyer
             WHERE IFNULL(isdeleted,0)=0
               AND status_aktif='Aktif'
               AND IFNULL(kode,'')<>'' 
               AND kode=?
             GROUP BY kode
             LIMIT 1",
            array($kode_supplier)
        )->row();

        if ($rowSup) {
            $kode_supplier = (string)$rowSup->kode;
            if ($nama_supplier === "" && !empty($rowSup->nama_supplier)) $nama_supplier = (string)$rowSup->nama_supplier;
            if (!empty($rowSup->alamat))        $alamat       = (string)$rowSup->alamat;
            if (!empty($rowSup->kategori))      $kategori     = (string)$rowSup->kategori;
            if (!empty($rowSup->sub_kategori))  $sub_kategori = (string)$rowSup->sub_kategori;
        }
    }

    if ($action !== "edit") {
        if ($kode_supplier === "" && $nama_supplier === "") {
            $hasil["Pesan"] = "Supplier belum dipilih";
            return $this->output->set_content_type('application/json')->set_output(json_encode($hasil));
        }
    }

    // OLD HARGA UNTUK EDIT
    $oldHargaByBarang = array();
    if ($action === "edit" && $idtransaksi !== "") {
        $oldRows = $CI->db->select("idbarang, harga")
            ->from("t_pembeliansuplyer_d")
            ->where("idtransaksi", $idtransaksi)
            ->where("IFNULL(isdeleted,0)=0", NULL, FALSE)
            ->get()->result_array();

        foreach ($oldRows as $or) {
            $bid = isset($or["idbarang"]) ? (string)$or["idbarang"] : "";
            $h   = isset($or["harga"]) ? (float)$or["harga"] : 0;
            if ($bid !== "" && $h > 0) {
                $oldHargaByBarang[$bid] = $h;
            }
        }
    }

    // EXTRACT ITEMS MULTI
    $indices = array(1);
    foreach ($_POST as $k => $v) {
        if (preg_match('/^idbarang_(\d+)$/', $k, $m)) {
            $idx = (int)$m[1];
            if ($idx > 1) $indices[] = $idx;
        }
    }
    $indices = array_values(array_unique($indices));
    sort($indices);

    $items = array();

    foreach ($indices as $idx) {
        $suffix = ($idx === 1) ? "" : "_" . $idx;

        $idbarang_key    = "idbarang" . $suffix;
        $namaproduk_key  = "nama_produk" . $suffix;
        $qty_key         = "qty" . $suffix;
        $harga_key       = "harga" . $suffix;

        $post_idbarang   = trim((string)$this->input->post($idbarang_key));
        $post_namaproduk = trim((string)$this->input->post($namaproduk_key));
        $qty             = (int)$this->input->post($qty_key);
        $harga           = (float)$this->input->post($harga_key);

        if ($post_idbarang === "" && $post_namaproduk === "" && $qty <= 0 && $harga <= 0) {
            continue;
        }

        $uuid_produk = ($post_idbarang !== "" && $isUuid($post_idbarang)) ? $post_idbarang : "";
        if ($uuid_produk === "") {
            $hasil["Pesan"] = "Produk (item {$idx}) belum dipilih / idbarang tidak valid";
            return $this->output->set_content_type('application/json')->set_output(json_encode($hasil));
        }

        if ($qty <= 0) {
            $hasil["Pesan"] = "Qty (item {$idx}) harus lebih dari 0";
            return $this->output->set_content_type('application/json')->set_output(json_encode($hasil));
        }

        // ambil nama produk dari master
        $nama_produk = "";
        $rowProduk = $CI->db->select("nama")
            ->from("m_product_suplyer")
            ->where("id", $uuid_produk)
            ->where("IFNULL(isdeleted,0)=0", NULL, FALSE)
            ->limit(1)->get()->row();
        if ($rowProduk && isset($rowProduk->nama)) $nama_produk = (string)$rowProduk->nama;
        if ($nama_produk === "" && $post_namaproduk !== "") $nama_produk = $post_namaproduk;

        // FIX EDIT: kalau harga kosong/0, ambil dari detail lama dulu
        if ($harga <= 0 && $action === "edit" && isset($oldHargaByBarang[$uuid_produk])) {
            $harga = (float)$oldHargaByBarang[$uuid_produk];
        }

        // harga otomatis kalau masih <= 0 => ambil dari master harga jual umum
        if ($harga <= 0) {
            $idtypehargaUmum = function_exists("getIdHargaUmum") ? getIdHargaUmum() : "";
            if ($idtypehargaUmum !== "") {
                $rowHarga = $CI->db->select("harga")
                    ->from("hargajualproduct_suplyer")
                    ->where("IFNULL(isdeleted,0)=0", NULL, FALSE)
                    ->where("idbarang", $uuid_produk)
                    ->where("idtypeharga", $idtypehargaUmum)
                    ->order_by("created", "DESC")
                    ->order_by("id", "DESC")
                    ->limit(1)->get()->row();

                if ($rowHarga && isset($rowHarga->harga)) $harga = (float)$rowHarga->harga;
            }
        }

        if ($harga <= 0) {
            $hasil["Pesan"] = "Harga (item {$idx}) tidak valid / masih 0";
            return $this->output->set_content_type('application/json')->set_output(json_encode($hasil));
        }

        $total = (float)$qty * (float)$harga;

        $items[] = array(
            "idbarang"    => $uuid_produk,
            "nama_produk" => $nama_produk,
            "qty"         => $qty,
            "harga"       => $harga,
            "total"       => $total,
        );
    }

    if (count($items) === 0) {
        $hasil["Pesan"] = "Minimal 1 item harus diisi";
        return $this->output->set_content_type('application/json')->set_output(json_encode($hasil));
    }

    // TRANSAKSI DB
    $CI->db->trans_begin();

    // idtransaksi untuk ADD
    if ($action !== "edit") {
        $idtransaksi = ($idtransaksi !== "")
            ? $idtransaksi
            : (function_exists("uuid") ? uuid() : $CI->db->query("SELECT UUID() AS u")->row()->u);
    }

    // hitung grand total
    $grand_total = 0;
    foreach ($items as $it) {
        $grand_total += (float)$it["total"];
    }

    $no_pembelian = "";

    if ($action === "edit") {

        // rapikan useri jika kosong / masih UUID / masih iduser
        $existingUseri = (is_array($existingH) && isset($existingH["useri"])) ? trim((string)$existingH["useri"]) : "";
        $shouldFixUseri = false;

        if ($existingUseri === "" || $existingUseri === "-" || $existingUseri === $iduser) {
            $shouldFixUseri = true;
        } elseif ($isUuid($existingUseri)) {
            $shouldFixUseri = true;
        }

        $updH = array(
            "idsuplyer"         => ($kode_supplier !== "" ? $kode_supplier : NULL),
            "kode_supplier"     => ($kode_supplier !== "" ? $kode_supplier : NULL),
            "nama_supplier"     => ($nama_supplier !== "" ? $nama_supplier : NULL),
            "alamat"            => ($alamat !== "" ? $alamat : NULL),
            "kategori"          => ($kategori !== "" ? $kategori : NULL),
            "sub_kategori"      => ($sub_kategori !== "" ? $sub_kategori : NULL),
            "tanggal_pembelian" => $tanggal_pembelian,
            "grand_total"       => $grand_total,
        );

        if ($shouldFixUseri) {
            $updH["useri"] = $salesName; // SIMPAN NAMA SALES
        }

        $CI->db->where("idtransaksi", $idtransaksi);
        $CI->db->where("iduser", $iduser);
        $CI->db->update("t_pembeliansuplyer_h", $updH);

        $idHeaderExisting = (is_array($existingH) && isset($existingH["id"])) ? (int)$existingH["id"] : 0;
        $noExisting       = (is_array($existingH) && isset($existingH["no_pembelian"])) ? trim((string)$existingH["no_pembelian"]) : "";

        if ($idHeaderExisting > 0 && $noExisting === "") {
            $no_pembelian = $makeNoPembelian($tanggal_pembelian, $idHeaderExisting);

            $CI->db->where("id", $idHeaderExisting);
            $CI->db->where("idtransaksi", $idtransaksi);
            $CI->db->where("iduser", $iduser);
            $CI->db->update("t_pembeliansuplyer_h", array("no_pembelian" => $no_pembelian));
        } else {
            $no_pembelian = $noExisting;
        }

        // Replace detail: soft delete semua detail lama, lalu insert ulang
        $CI->db->where("idtransaksi", $idtransaksi);
        $CI->db->update("t_pembeliansuplyer_d", array("isdeleted" => 1));

    } else {

        $insH = array(
            "idtransaksi"       => $idtransaksi,
            "idsuplyer"         => ($kode_supplier !== "" ? $kode_supplier : NULL),
            "kode_supplier"     => ($kode_supplier !== "" ? $kode_supplier : NULL),
            "nama_supplier"     => ($nama_supplier !== "" ? $nama_supplier : NULL),
            "alamat"            => ($alamat !== "" ? $alamat : NULL),
            "kategori"          => ($kategori !== "" ? $kategori : NULL),
            "sub_kategori"      => ($sub_kategori !== "" ? $sub_kategori : NULL),
            "tanggal_pembelian" => $tanggal_pembelian,
            "status"            => "O",
            "iduser"            => $iduser,

            // PENTING: simpan NAMA SALES permanen
            "useri"             => $salesName,

            "created"           => date("Y-m-d H:i:s"),
            "grand_total"       => $grand_total,
            "isdeleted"         => 0,
        );

        $CI->db->insert("t_pembeliansuplyer_h", $insH);

        $newHeaderId = (int)$CI->db->insert_id();
        if ($newHeaderId > 0) {
            $no_pembelian = $makeNoPembelian($tanggal_pembelian, $newHeaderId);

            $CI->db->where("id", $newHeaderId);
            $CI->db->where("idtransaksi", $idtransaksi);
            $CI->db->where("iduser", $iduser);
            $CI->db->update("t_pembeliansuplyer_h", array("no_pembelian" => $no_pembelian));
        }
    }

    // Insert detail baru
    foreach ($items as $it) {
        $insD = array(
            "idtransaksi" => $idtransaksi,
            "idbarang"    => $it["idbarang"],
            "nama_produk" => ($it["nama_produk"] !== "" ? $it["nama_produk"] : NULL),
            "qty"         => (int)$it["qty"],
            "harga"       => (float)$it["harga"],
            "total"       => (float)$it["total"],
            "foto_bukti"  => ($foto_bukti !== "" ? $foto_bukti : NULL),
            "created"     => date("Y-m-d H:i:s"),
            "isdeleted"   => 0,
        );

        $CI->db->insert("t_pembeliansuplyer_d", $insD);
    }

    // Commit / rollback
    if ($CI->db->trans_status() === FALSE) {
        $CI->db->trans_rollback();
        $hasil["Sukses"] = "T";
        $hasil["Pesan"]  = "Gagal menyimpan data";
    } else {
        $CI->db->trans_commit();
        $hasil["Sukses"]       = "Y";
        $hasil["Pesan"]        = "Data berhasil disimpan";
        $hasil["idtransaksi"]  = $idtransaksi;
        $hasil["foto_bukti"]   = ($foto_bukti !== "" ? $foto_bukti : "");
        $hasil["no_pembelian"] = ($no_pembelian !== "" ? $no_pembelian : "");
        $hasil["kode"]         = ($no_pembelian !== "" ? $no_pembelian : "");

        // return sales untuk Flutter (nota/preview)
        $hasil["useri"]      = $salesName;
        $hasil["nama_sales"] = $salesName;
        $hasil["sales_name"] = $salesName;
    }

    return $this->output->set_content_type('application/json')->set_output(json_encode($hasil));
}






private function _is_uuid($s)
{
    $s = trim((string)$s);
    if ($s === '') return false;

    // 36 chars UUID with hyphen OR 32 hex without hyphen
    return (bool) preg_match(
        '/^([0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}|[0-9a-f]{32})$/i',
        $s
    );
}




private function _generateNoPembelian()
{
    $CI = &get_instance();

    // Format: PB + yymmdd + 3 digit urutan
    // Contoh: PB251210001
    $prefix = 'PB' . date('ymd'); // PB + 250610

    // Ambil nomor terakhir dengan prefix hari ini
    $CI->db->select('kode_supplier');
    $CI->db->from('t_pembeliansuplyer');
    $CI->db->like('kode_supplier', $prefix, 'after');
    $CI->db->order_by('kode_supplier', 'DESC');
    $CI->db->limit(1);
    $row = $CI->db->get()->row();

    $lastNumber = 0;
    if ($row && !empty($row->kode_supplier)) {
        $suffix = substr($row->kode_supplier, strlen($prefix)); // ambil 3 digit terakhir
        if (is_numeric($suffix)) {
            $lastNumber = (int) $suffix;
        }
    }

    $next = $lastNumber + 1;

    // 3 digit, leading zero
    return $prefix . sprintf('%03d', $next);
}


    public function saveMasterPenjualanProduk()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        $Sukses = "Y";
        $Pesan = "";


        if (validToken($token, $iduser)) {
            $CI->db->trans_start();


            if ($status_check_in == "Y" && $typeToko == "TOKO") {
                $master = [];
                $tabel = "t_penjualanproduk";
                $tabeldet = "t_penjualanprodukdet";

                //cek apakah ada pembelian yang statusnya masih O 
                $dtbefore = $CI->db->query("select * from $tabel where idsales_asdivisi='$iduser' and status='O' and isdeleted=0");
                if ($dtbefore->num_rows() == 0 || $mode == "posting") {




                    if ($action == "add") {
                        // $CI->db->trans_begin();
                        $cek1 = cekInputanStok($temp_idcheckin, "penjualan");
                        //   print_r($cek1);
                        $Sukses = $cek1["Sukses"];
                        $Pesan = $cek1["Pesan"];
                        $temp_id = $cek1["temp_id"];
                        // $CI->db->trans_commit();
                    }

                    if ($Sukses == "Y") {
                        $master["tabel"]    = $tabel;
                        $master["tabeldet"] = $tabeldet;

                        $level  = $infoLog["leveluser"];
                        $idtoko = $infoLog["idtoko"];

                        $master        = $master;
                        $items         = ieMasterPenjualanProduk($level, $idtoko, $iduser);
                        // $mode          = "simpan";
                        $idsales_asdivisi  = $iduser;

                        $this->load->model("hq/Model_penjualanproduk");
                        $hasil         = $this->Model_penjualanproduk->savemaster($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko, "android");
                    } else {
                        $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan);
                    }
                } else {
                    $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Penjualan Produk status Open, Mohon Selesaikan Dahulu");
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Distributor");
                // $hasil = array("Sukses"=>"T","Pesan"=>"Wait Maintenance Sistem");
            }

            $this->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveMasterFotoActivity()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            $CI->db->trans_start();
            if ($status_check_in == "Y" && $typeToko == "TOKO") {
                $master = [];
                $tabel = "t_fotoactivity";
                $tabeldet = "t_fotoactivitydet";

                //cek apakah ada pembelian yang statusnya masih O 
                $dtbefore = $CI->db->query("select * from $tabel where idsales_asdivisi='$iduser' and status='O' and isdeleted=0");
                if ($dtbefore->num_rows() == 0 || $mode == "posting") {

                    if ($action == "add") {
                        // $CI->db->trans_begin();
                        $temp_id       = cek_id();
                        // $CI->db->trans_commit();
                    }

                    $master["tabel"]    = $tabel;
                    $master["tabeldet"] = $tabeldet;

                    $level  = $infoLog["leveluser"];
                    $idtoko = $infoLog["idtoko"];

                    $master        = $master;
                    $items         = ieMasterfotoactivity($level, $idtoko, $iduser);
                    // $mode          = "simpan";
                    $idsales_asdivisi  = $iduser;

                    $this->load->model("hq/Model_fotoactivity");
                    $hasil         = $this->Model_fotoactivity->savemaster($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko);
                } else {
                    $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Foto Motoris status Open, Mohon Selesaikan Dahulu");
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Distributor");
            }

            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveMasterFotoActivitySMD()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            $CI->db->trans_start();
            if ($status_check_in == "Y" && $typeToko == "TOKO") {
                $master = [];
                $tabel = "t_fotoactivitysmd";
                $tabeldet = "t_fotoactivitysmddet";

                //cek apakah ada pembelian yang statusnya masih O 
                $dtbefore = $CI->db->query("select * from $tabel where idsales_asdivisi='$iduser' and status='O' and isdeleted=0");
                if ($dtbefore->num_rows() == 0 || $mode == "posting") {

                    if ($action == "add") {
                        // $CI->db->trans_begin();
                        $temp_id       = cek_id();
                        // $CI->db->trans_commit();
                    }

                    $master["tabel"]    = $tabel;
                    $master["tabeldet"] = $tabeldet;

                    $level  = $infoLog["leveluser"];
                    $idtoko = $infoLog["idtoko"];

                    $master        = $master;
                    $items         = ieMasterfotoactivitysmd($level, $idtoko, $iduser);
                    // $mode          = "simpan";
                    $idsales_asdivisi  = $iduser;

                    $this->load->model("hq/Model_fotoactivitysmd");
                    $hasil         = $this->Model_fotoactivitysmd->savemaster($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko);
                } else {
                    $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Foto Activity SMD status Open, Mohon Selesaikan Dahulu");
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Distributor");
            }

            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }




    public function saveMasterInputStok()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            $CI->db->trans_start();
            if ($status_check_in == "Y" && $typeToko == "TOKO") {
                $master = [];
                $tabel = "t_inputstok";
                $tabeldet = "t_inputstokdet";

                //cek apakah ada pembelian yang statusnya masih O 
                $dtbefore = $CI->db->query("select * from $tabel where idsales_asdivisi='$iduser' and status='O' and isdeleted=0");
                if ($dtbefore->num_rows() == 0 || $mode == "posting") {

                    if ($action == "add") {
                        // $CI->db->trans_begin();
                        $temp_id       = cek_id();
                        // $CI->db->trans_commit();
                    }

                    $master["tabel"]    = $tabel;
                    $master["tabeldet"] = $tabeldet;
                    $master["controller"] = "Inputstok";

                    $level  = $infoLog["leveluser"];
                    $idtoko = $infoLog["idtoko"];

                    $master        = $master;
                    $items         = ieMasterinputstok($level, $idtoko, $iduser);
                    // $mode          = "simpan";
                    $idsales_asdivisi  = $iduser;

                    $this->load->model("hq/Model_inputstok");
                    $hasil         = $this->Model_inputstok->savemaster($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko, "android");
                    if ($mode == "simpan") {
                        // echo "-4";
                        $this->Model_inputstok->loaddetail($master, $temp_id);
                    }
                } else {
                    $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Input Stok status Open, Mohon Selesaikan Dahulu");
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }

            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getMasterJenisFotoSMD()
    {
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $rows = [];


        if (validToken($token, $iduser)) {
            $CI = &get_instance();
            $data = $CI->db->query("select id,nama from m_fotoactivitysmd where isdeleted=0 order by created asc")->result();

            foreach ($data as $dt) {
                $row = [];
                $id = $dt->id;
                $row["id"] = $dt->id;
                $row["nama"] = $dt->nama;
                //get foto
                $dtf = $CI->db->query("select foto from t_fotoactivitysmddet where temp_id=$temp_id and idjenisphoto='$id'");
                if ($dtf->num_rows() == 0) {
                    $foto = "";
                } else {
                    $xy = $dtf->row_array();
                    $foto = base_url() . "assets/images/lampiran/" . $xy["foto"];
                }

                $row["foto"] = $foto;
                $row["temp_id"] = $temp_id;
                $rows[] = $row;
            }
            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getieDetailSubFotoActivitySMD()
    {
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");

        $ie = [];


        if (validToken($token, $iduser)) {
            $CI = &get_instance();
            $ie =   ieDetailSubFotoActivitySMD();

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $ie);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses", "rows" => $ie);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getMasterJenisFoto()
    {
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $rows = [];


        if (validToken($token, $iduser)) {
            $CI = &get_instance();
            $data = $CI->db->query("select id,nama from m_fotoactivity where isdeleted=0 order by created asc")->result();


            foreach ($data as $dt) {

                $row = [];
                $id = $dt->id;
                $row["id"] = $dt->id;
                $row["nama"] = $dt->nama;

                //get foto
                $dtf = $CI->db->query("select foto from t_fotoactivitydet where temp_id=$temp_id and idjenisphoto='$id'");
                if ($dtf->num_rows() == 0) {
                    $foto = "";
                } else {
                    $xy = $dtf->row_array();
                    $foto = base_url() . "assets/images/lampiran/" . $xy["foto"];
                }

                $row["foto"] = $foto;
                $row["temp_id"] = $temp_id;
                $rows[] = $row;
            }
            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveMasterDistribusiProduk()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            $CI->db->trans_start();
            if ($status_check_in == "Y" && $typeToko == "TOKO") {
                $master = [];
                $tabel = "t_checklistdistribusi";
                $tabeldet = "t_checklistdistribusidet";

                //cek apakah ada pembelian yang statusnya masih O 
                $dtbefore = $CI->db->query("select * from $tabel where idsales_asdivisi='$iduser' and status='O' and isdeleted=0");
                if ($dtbefore->num_rows() == 0 || $mode == "posting") {

                    if ($action == "add") {
                        // $CI->db->trans_begin();
                        $temp_id       = cek_id();
                        // $CI->db->trans_commit();
                    }

                    $master["tabel"]    = $tabel;
                    $master["tabeldet"] = $tabeldet;

                    $level  = $infoLog["leveluser"];
                    $idtoko = $infoLog["idtoko"];

                    $master        = $master;
                    $items         = ieMasterchecklistdistribusi($level, $idtoko, $iduser);
                    // $mode          = "simpan";
                    $idsales_asdivisi  = $iduser;

                    $this->load->model("hq/Model_checklistdistribusi");
                    $hasil         = $this->Model_checklistdistribusi->savemaster($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko);
                } else {
                    $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Distribusi Produk status Open, Mohon Selesaikan Dahulu");
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Distributor");
            }

            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveMasterPengembalianProduk()
    {
        // echo "hai";
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            $CI->db->trans_start();
            // echo "-2";
            if ($status_check_in == "Y" && $typeToko == "DISTRIBUTOR") {
                $master = [];
                $tabel = "t_pengembalianproduk";
                $tabeldet = "t_pengembalianprodukdet";

                if ($action == "add") {
                    // $CI->db->trans_begin();
                    $temp_id       = cek_id();
                    // $CI->db->trans_commit();
                }

                $query = "select * from $tabel where idsales_asdivisi='$iduser' and status='O' and isdeleted=0 and temp_id<>$temp_id";

                $dtbefore = $CI->db->query($query);
                if ($dtbefore->num_rows() == 0 || $mode == "posting") {

                    // $dtjual = $CI->db->query("select * from t_pengembalianproduk where idsales_asdivisi='$iduser' and status='O' and isdeleted=0 ");
                    // if($dtjual->num_rows()==0){
                    // echo "-3";
                    $master["tabel"]    = $tabel;
                    $master["tabeldet"] = $tabeldet;
                    $master["controller"] = "Pengembalianproduk";

                    $level              = $infoLog["leveluser"];
                    $idtoko             = $infoLog["idtoko"];

                    $master             = $master;
                    $items              = ieMasterPengembalianProduk($level, $idtoko, $iduser);
                    $idsales_asdivisi   = $iduser;

                    $this->load->model("hq/Model_pengembalianproduk");
                    $hasil         = $this->Model_pengembalianproduk->savemaster($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko, "android");
                    if ($mode == "simpan") {
                        // echo "-4";
                        $this->Model_pengembalianproduk->loaddetail($master, $temp_id);
                    }
                } else {
                    $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Pengembalian Produk status Open, Mohon Selesaikan Dahulu");
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
                // $hasil = array("Sukses"=>"T","Pesan"=>"Wait,Maintenance Sistem");
            }

            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        // $hasil = array("Sukses"=>"T","Pesan"=>"Gagal , Silakan Konfirmasi ke Admin ");

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveMasterSetorUang()
    {
        // echo "hai";
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            // echo "-2";
            $CI->db->trans_start();
            if ($status_check_in == "Y" && $typeToko == "DISTRIBUTOR") {
                $master = [];
                $tabel = "t_serahuang";
                $tabeldet = "t_serahuangdet";

                if ($action == "add") {
                    // $CI->db->trans_begin();
                    $temp_id       = cek_id();
                    // $CI->db->trans_commit();
                }

                $dtbefore = $CI->db->query("select * from $tabel where idsales_asdivisi='$iduser' and status='O' and isdeleted=0 and temp_id<>$temp_id");
                if ($dtbefore->num_rows() == 0 || $mode == "posting") {

                    $dtjual = $CI->db->query("select * from t_penjualanproduk where idsales_asdivisi='$iduser' and status='O' and isdeleted=0 ");
                    if ($dtjual->num_rows() == 0) {
                        // echo "-3";
                        $master["tabel"]    = $tabel;
                        $master["tabeldet"] = $tabeldet;
                        $master["controller"] = "Serahuang";

                        $level              = $infoLog["leveluser"];
                        $idtoko             = $infoLog["idtoko"];

                        $master             = $master;
                        $items              = ieMasterserahuang($level, $idtoko, $iduser);
                        $idsales_asdivisi   = $iduser;

                        $this->load->model("hq/Model_serahuang");
                        $hasil         = $this->Model_serahuang->savemaster($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko, "android");
                        if ($mode == "simpan") {
                            // echo "-4";
                            $this->Model_serahuang->loaddetail($master, $temp_id);
                        }
                    } else {
                        $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Penjualan Produk status Open, Mohon Selesaikan Dahulu");
                    }
                } else {
                    $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Setor Uang status Open, Mohon Selesaikan Dahulu");
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }

            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function updateSetoranManual()
    {
        // echo "hai";
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        // $action  = $this->input->post("action");
        // $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            // echo "-2";
            if ($status_check_in == "Y" && $typeToko == "DISTRIBUTOR") {
                $master = [];
                $tabel = "t_serahuang";
                // $tabeldet = "t_serahuangdet";

                $data["setoranmanual"] = $this->input->post("setoranmanual");

                $this->db->where("temp_id", $temp_id);
                $this->db->update("$tabel", $data);

                $hasil = array("Sukses" => "Y", "Pesan" => "Update Setoran Manual Berhasil");
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function tambahPembelianProduk()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");

        if (validToken($token, $iduser)) {
        }


        $iddivisi = $this->input->post("iddivisi");
        $user = $this->input->post("user");
        $iduser = $this->input->post("iduser");
        $tempid = cek_id();

        //inputkan penjualan sekalian 
        $master                      = $this->master;
        $items                       = $this->ie_master;

        $master["iddivisi"]          = $iddivisi;
        $master["user"]              = $user;
        $master["iduser"]            = $iduser;
        $mode                        = "simpan";

        //$this->db->join("m_typeharga b","a.idjenis=b.id","left");
        $this->Model_penjualanoutlet->savemasterfirst($master, $items, $tempid);

        $m = $this->db->query("SELECT a.*, d.bayar, e.namalengkap,d.ketbayar as carabayar,f.type
                            FROM t_penjualanoutlet a
                            LEFT JOIN m_bayar d ON a.idbayar=d.id
                            LEFT JOIN m_pelanggan e ON a.idpelanggan=e.id
                            LEFT JOIN m_typeharga f on e.idjenis=f.id
                            WHERE a.isdeleted = 0
                            AND a.iddivisi = '$iddivisi' and a.temp_id='$tempid'")->row_array();

        $master = [];
        $master["nobukti"]           = $m["nobukti"];
        $master["status"]            = $m["status"];
        $master["idpelanggan"]       = $m["idpelanggan"];
        $master["pelanggan"]         = $m["namalengkap"];
        $master["jenisharga"]        = $m["type"];
        $master["total"]             = convMoneyCustom($m["total"], 0);
        $master["potonganpenjualan"] = convMoneyCustom($m["potonganpenjualan"], 0);
        $master["dpp"]               = convMoneyCustom($m["dpp"], 0);
        $master["pajak"]             = convMoneyCustom($m["pajak"], 0);
        $master["ongkoskirim"]       = convMoneyCustom($m["ongkoskirim"], 0);
        $master["grandakhir"]        = convMoneyCustom($m["grandakhir"], 0);
        $master["sdhbayar"]          = convMoneyCustom($m["sdhbayar"], 0);
        $master["blmbayar"]          = convMoneyCustom($m["blmbayar"], 0);
        $master["bayar"]             = $m["carabayar"];
        $master["tglinvoice"]        = tglX2Indonesia($m["tglinvoice"]);

        $hasil = array("temp_id" => $tempid, "master" => $master);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDataPenjualan()
    {
        $iddivisi = $this->input->post("iddivisi");
        $tanggal = $this->input->post("tanggal");

        $master = $this->db->query("SELECT a.*,ifnull(a.ket,'') as keterangan, d.bayar, e.namalengkap,d.ketbayar as carabayar,f.type
        FROM t_penjualanoutlet a 
        LEFT JOIN m_bayar d ON a.idbayar=d.id
        LEFT JOIN m_pelanggan e ON a.idpelanggan=e.id
        LEFT JOIN m_typeharga f on e.idjenis=f.id
        WHERE a.isdeleted = 0
        AND a.iddivisi = '$iddivisi' and a.tglinvoice='$tanggal' and a.isdeleted=0 order by a.created desc")->result_array();

        $datapenjualan  = [];
        foreach ($master as $m) {

            $data = [];
            $data["nobukti"]           = $m["nobukti"];
            $data["status"]            = $m["status"];
            $data["ytsdhsetor"]        = $m["ytsdhsetor"];
            $data["idpelanggan"]       = $m["idpelanggan"];
            $data["pelanggan"]         = $m["namalengkap"];
            $data["ket"]               = $m["keterangan"];
            $data["jenisharga"]        = $m["type"];
            $data["temp_id"]           = $m["temp_id"];
            $data["total"]             = convMoneyCustom($m["total"], 0);
            $data["potonganpenjualan"] = convMoneyCustom($m["potonganpenjualan"], 0);
            $data["dpp"]               = convMoneyCustom($m["dpp"], 0);
            $data["pajak"]             = convMoneyCustom($m["pajak"], 0);
            $data["ongkoskirim"]       = convMoneyCustom($m["ongkoskirim"], 0);
            $data["grandakhir"]        = convMoneyCustom($m["grandakhir"], 0);
            $data["sdhbayar"]          = convMoneyCustom($m["sdhbayar"], 0);
            $data["blmbayar"]          = convMoneyCustom($m["blmbayar"], 0);
            $data["bayar"]             = $m["carabayar"];
            $data["tglinvoice"]        = tglX2Indonesia2($m["tglinvoice"]);

            $datapenjualan[] = $data;
        }
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($datapenjualan));
    }

    public function getDataSetorKas()
    {
        $iddivisi = $this->input->post("iddivisi");
        $tanggal = $this->input->post("tanggal");

        $master = $this->db->query("SELECT a.*
        FROM t_setorkasoutlet a
        WHERE a.isdeleted = 0
        AND a.iddivisi = '$iddivisi' and a.tglinvoice='$tanggal' and a.isdeleted=0 order by a.created desc")->result_array();

        $datasetorkasoutlet  = [];
        foreach ($master as $m) {

            $data = [];
            $data["nobukti"]             = $m["nobukti"];
            $data["status"]              = $m["status"];
            $data["ket"]                 = $m["ket"];
            $data["temp_id"]             = $m["temp_id"];
            $data["totalHPProduksi"]     = convMoneyCustom($m["totalHPProduksi"], 0);
            $data["totalHPPNonProduksi"] = convMoneyCustom($m["totalHPPNonProduksi"], 0);
            $data["totaljual"]           = convMoneyCustom($m["totaljual"], 0);
            $data["totallaba"]           = convMoneyCustom($m["totallaba"], 0);
            $data["tglinvoice"]          = tglX2Indonesia($m["tglinvoice"]);

            $datasetorkasoutlet[] = $data;
        }
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($datasetorkasoutlet));
    }

    public function getDataSusut()
    {
        $iddivisi = $this->input->post("iddivisi");
        $tanggal = $this->input->post("tanggal");

        $master = $this->db->query("SELECT a.*
                                    FROM t_ikanmatisusut a
                                    WHERE a.isdeleted = 0
                                    AND a.iddivisi = '$iddivisi' and a.tglinvoice='$tanggal' and a.isdeleted=0 order by a.created desc")->result_array();

        $datapenjualan  = [];
        foreach ($master as $m) {

            $data = [];
            $data["nobukti"]           = $m["nobukti"];
            $data["status"]            = $m["status"];
            // $data["idpelanggan"]       = $m["idpelanggan"];
            // $data["pelanggan"]         = $m["namalengkap"];
            // $data["jenisharga"]        = $m["type"];
            $data["temp_id"]           = $m["temp_id"];
            $data["total"]             = convMoneyCustom($m["total"], 0);
            // $data["potonganpenjualan"] = convMoneyCustom($m["potonganpenjualan"], 0);
            // $data["dpp"]               = convMoneyCustom($m["dpp"], 0);
            // $data["pajak"]             = convMoneyCustom($m["pajak"], 0);
            // $data["ongkoskirim"]       = convMoneyCustom($m["ongkoskirim"], 0);
            $data["grandakhir"]        = convMoneyCustom($m["grandakhir"], 0);
            // $data["sdhbayar"]          = convMoneyCustom($m["sdhbayar"], 0);
            // $data["blmbayar"]          = convMoneyCustom($m["blmbayar"], 0);
            // $data["bayar"]             = $m["carabayar"];
            $data["tglinvoice"]        = tglX2Indonesia($m["tglinvoice"]);

            $datapenjualan[] = $data;
        }
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($datapenjualan));
    }

    public function getDataPindahOutlet()
    {
        $iddivisi = $this->input->post("iddivisi");
        $tanggal = $this->input->post("tanggal");

        $master = $this->db->query("SELECT a.*,b.name as outlet
                                    FROM t_pindahantaroutlet a
                                    left join divisi b 
                                    on a.idoutlet=b.id
                                    WHERE a.isdeleted = 0
                                    AND a.iddivisi = '$iddivisi' and 
                                    a.tglinvoice='$tanggal' and a.isdeleted=0 order by a.created desc")->result_array();

        $datapenjualan  = [];
        foreach ($master as $m) {

            $data = [];
            $data["nobukti"]           = $m["nobukti"];
            $data["status"]            = $m["status"];
            $data["idoutlet"]          = $m["idoutlet"];
            $data["outlet"]            = $m["outlet"];
            // $data["jenisharga"]        = $m["type"];
            $data["temp_id"]           = $m["temp_id"];
            $data["total"]             = convMoneyCustom($m["total"], 0);
            // $data["potonganpenjualan"] = convMoneyCustom($m["potonganpenjualan"], 0);
            // $data["dpp"]               = convMoneyCustom($m["dpp"], 0);
            // $data["pajak"]             = convMoneyCustom($m["pajak"], 0);
            // $data["ongkoskirim"]       = convMoneyCustom($m["ongkoskirim"], 0);
            $data["grandakhir"]        = convMoneyCustom($m["grandakhir"], 0);
            // $data["sdhbayar"]          = convMoneyCustom($m["sdhbayar"], 0);
            // $data["blmbayar"]          = convMoneyCustom($m["blmbayar"], 0);
            // $data["bayar"]             = $m["carabayar"];
            $data["tglinvoice"]        = tglX2Indonesia($m["tglinvoice"]);

            $datapenjualan[] = $data;
        }
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($datapenjualan));
    }

    public function getKonsumenOutlet()
    {
        $iddivisi = $this->input->post("iddivisi");
        $bulan    = date("m");
        $tahun    = date("Y");

        $this->db->select("a.*,b.type as jenisharga");
        $this->db->from("m_pelanggan a");
        $this->db->join("m_typeharga b", "a.idjenis=b.id", "left");

        $kondisi = ["a.isdeleted" => "0", "a.iddivisi" => $iddivisi]; //1 adalah internal
        $this->db->where($kondisi);

        $datatabel = $this->db->get()->result_array();

        // echo $this->db->last_query();
        $data = [];
        foreach ($datatabel as $d) {
            $row                  = [];
            $row["id"]            = $d["id"];
            $row["namalengkap"]   = $d["namalengkap"];
            $row["jenisharga"]    = $d["jenisharga"];
            $row["idjenisharga"]  = $d["idjenis"];
            $data[]               = $row;
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    public function pindahAntarOutletSaveOutlet()
    {
        $temp_id = $this->input->post("temp_id");
        $idoutlet = $this->input->post("idoutlet");

        $this->db->where("temp_id", $temp_id);
        $this->db->update("t_pindahantaroutlet", array("idoutlet" => $idoutlet));

        $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil");
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getOutlet()
    {
        $iddivisi = $this->input->post("iddivisi");

        $this->db->select("a.*");
        $this->db->from("divisi a");

        // $kondisi = ["a.isdeleted" => "0","a.id "=>$iddivisi]; //1 adalah internal
        $idkantorpusat = getIdKantorPusat();

        $this->db->where("a.isdeleted", 0);
        $this->db->where("a.id<>", $iddivisi);
        $this->db->where("a.id<>", $idkantorpusat);

        $datatabel = $this->db->get()->result_array();

        // echo $this->db->last_query();
        $data = [];
        foreach ($datatabel as $d) {
            $row                  = [];
            $row["id"]            = $d["id"];
            $row["outlet"]        = $d["name"];
            $data[]               = $row;
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    public function getDetailStokOutlet()
    {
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
        $potongankirimoutlet = valtodb("moneyjava", $this->input->post("potongan"));
        $temp_id     = $this->input->post("temp_id");
        $tabel       = $this->master["tabeldet"];
        $tabelmaster = $this->master["tabel"];

        $su          = $this->db->query("select ifnull(sum(total),0) as total from $tabel where temp_id=$temp_id and isdeleted=0")->row_array();
        $sa          = $this->db->query("select ifnull(potongankirimoutlet,0) as potongankirimoutlet from $tabelmaster where temp_id=$temp_id and isdeleted=0")->row_array();

        $total       = $su["total"];
        //  $potongankirimoutlet = $sa["potongankirimoutlet"];
        $grandtotal = $total - $potongankirimoutlet;
        $pajak = 0;
        if ($ytpajak == "Y") {
            $pajak = $grandtotal * (10 / 100);
        }

        $grandakhir = $grandtotal + $pajak;
        $new["total"] = $total;
        $new["potongankirimoutlet"] = $potongankirimoutlet;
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
                "potongankirimoutlet" => convMoney($potongankirimoutlet),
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


    public function cetakThermalPenjualan()
    {
        $temp_id = $this->input->post("temp_id");

        $kondisi = ["a.isdeleted" => 0, "a.temp_id" => $temp_id];
        $this->db->select("a.*,d.bayar,e.namalengkap");
        $this->db->from("t_penjualanoutlet a");
        $this->db->join("m_bayar d", "a.idbayar=d.id", "left");
        $this->db->join("m_pelanggan e", "a.idpelanggan=e.id", "left");
        $this->db->where($kondisi);

        $datamaster = $this->db->get()->row_array();

        $this->db->select("a.*,format(a.qty,0) as qty, concat(b.kode,' # ',b.nama) as namabarang,
                           concat(d.kode,' # ',d.nama) as namaroom,
                           concat(e.kode,' # ',e.nama) as namakitchen,
                           concat(f.kode,' # ',f.nama) as namaguide,
                           concat(g.nobukti,' # ',g.nama) as namapaket,
                           c.satuan");
        $this->db->from("t_penjualanoutlet a");
        $this->db->join("m_barang b", "a.idbarang=b.id", "left");
        $this->db->join("m_rooms d", "a.idbarang=d.id", "left");
        $this->db->join("m_itemkitchen e", "a.idbarang=e.id", "left");
        $this->db->join("m_guideservice f", "a.idbarang=f.id", "left");
        $this->db->join("t_paket g", "a.idbarang=g.id", "left");
        $this->db->join("m_satuanbarang c", "a.idsatuan=c.id", "left");

        $kondisi = ["a.temp_id" => $this->temp_id, "a.isdeleted" => "0", "a.ytpaket<>" => "Y"];

        $this->db->where($kondisi);

        $datadetail = $this->db->get()->result_array();

        $hasil = array("datamaster" => $datamaster, "datadetail" => $datadetail);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function loginAndroid()
    {
        $this->load->Model('Model_login');
        $tokenAplikasi = $this->input->post("tokenaplikasi");

        if ($tokenAplikasi == getIdAplikasi()) {
            $username = $this->input->post("username");
            $password = $this->input->post("password");
            $hasil    = $this->Model_login->login($username, $password, "android");
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveCheckin()
    {
        $token  = $this->input->post("token");
        $iduser = $this->input->post("iduser");

        if (validToken($token, $iduser)) {
            $hasil = saveCheckin("android", $iduser);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function uploadFotoMaster()
    {
        $token  = $this->input->post("token");
        $iduser = $this->input->post("iduser");
        $temp_id = $this->input->post("temp_id");
        $transaksi = $this->input->post("transaksi");

        // print_r($_POST);

        if (validToken($token, $iduser)) {
            if ($transaksi == "pembelian") {
                $tabel = "t_pembelianproduk";
            } elseif ($transaksi == "penjualan") {
                $tabel = "t_penjualanproduk";
            } elseif ($transaksi == "pengembalian") {
                $tabel = "t_pengembalianproduk";
            } elseif ($transaksi == "serahuang") {
                $tabel = "t_serahuang";
            } elseif ($transaksi == "inputpo") {
                $tabel = "t_inputpo";
            } elseif ($transaksi == "InputStok") {
                $tabel = "t_inputstok";
            } elseif ($transaksi == "inputpenjualansales") {
                $tabel = "t_inputpenjualansales";
            }

            $hasil = uploadFotoMaster($temp_id, $tabel);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function uploadFotoProduk()
    {

        $token        = $this->input->post("token");
        $iduser       = $this->input->post("iduser");
        $temp_id      = $this->input->post("temp_id");
        $idjenisphoto = $this->input->post("idjenisphoto");

        if (validToken($token, $iduser)) {
            $hasil = uploadFotoProduk($temp_id, $idjenisphoto);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function uploadFotoProdukSMD()
    {

        $token        = $this->input->post("token");
        $iduser       = $this->input->post("iduser");
        $temp_id      = $this->input->post("temp_id");
        $idjenisphoto = $this->input->post("idjenisphoto");

        if (validToken($token, $iduser)) {
            $hasil = uploadFotoProdukSMD($temp_id, $idjenisphoto);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveCheckout()
    {

        $token  = $this->input->post("token");
        $iduser = $this->input->post("iduser");
        if (validToken($token, $iduser)) {
            $hasil = saveCheckout("android", $iduser);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function infoLog()
    {
        // $this->load->Model('Model_login');
        $tokenAplikasi = $this->input->post("tokenaplikasi");
        $iduser  = $this->input->post("iduser");

        if ($tokenAplikasi == getIdAplikasi()) {

            // $temp_idcheckin  = checkStatusLog($iduser);
            $temp_idcheckin  = checkTempIdLog($iduser);
            if ($temp_idcheckin == 0) {
                $status_check_in = "T";
                $idtoko = "";
                $typeToko = "";
                $namaToko = "";
                $statusPromo = "";
                $infoLog = [];

            } else {
                $infoLog         = infoLog($temp_idcheckin, $iduser);
                $status_check_in = $infoLog["status_check_in"];
                $idtoko          = $infoLog["idtoko"];
                $typeToko        = $infoLog["typeToko"];
                $namaToko        = $infoLog["namaToko"];
                $statusPromo = $infoLog["statusPromo"];
            }

            //cek kunjungan ke berapa di hari ini : 
            $kunjungan = $this->db->query("select * from m_log where idsales_asdivisi='$iduser' and DATE(created)=curdate() and idtypetoko=1")->num_rows();

            $hasil = array(
                "temp_idcheckin" => $temp_idcheckin,
                "status_check_in" => $status_check_in,
                "idtoko" => $idtoko,
                "typeToko" => $typeToko,
                "namaToko" => $namaToko,
                "infoLog" => $infoLog,
                "kunjungantokoke" => (string)$kunjungan,
                "statusPromo" => $statusPromo
            );

            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($hasil));
        }
    }

    public function loginOutlet()
    {
        $userlogin = $this->input->post("userlogin");
        $post_password = $this->input->post("password");

        $Lanjut = true;
        $Sukses = "Y";
        $Pesan  = "Berhasil";

        $level        = "";
        $idlevel      = "";
        $iduser       = "";
        $iddivisi     = "";
        $divisi       = "";
        $user         = "";
        $namalengkap  = "";

        //khusus levelnya adalah 
        $idlevel = getIdLevel("KASIR OUTLET");

        $chek =  $this->db->get_where('m_user', array('user' => $userlogin, "isdeleted" => "0", "idaplikasi" => getIdAplikasi(), "idlevel" => $idlevel));

        if ($chek->num_rows() == 0) {
            $Sukses = "T";
            $Lanjut = false;
            $Pesan = "User $userlogin tidak ditemukan";
        }

        if ($Lanjut) {
            $data = $chek->row_array();
            $db_password = $data["password"];
            //verivy password

            if (!password_verify($post_password, $db_password)) {
                $Lanjut = false;
                $Sukses = "T";
                $Pesan  = "Password Tidak Sesuai";
            }
        }

        if ($Lanjut) {
            //cek idlevel
            // $idlevel = $data["idlevel"];
            $x = $this->db->get_where("m_level", array("id" => $idlevel))->row_array();
            $level      = $x["level"];
            $idlevel    = $x["id"];

            $iduser     = $data["id"];
            $iddivisi   = $data["iddivisi"];
            $user   = $data["user"];
            $namalengkap   = $data["namalengkap"];

            //cek divisi 
            $div = $this->db->query("select name from divisi where id='$iddivisi'")->row_array();
            $divisi = $div["name"];

            $date = date("Y-m-d H:i:s");
            $this->db->query("update m_user set last_login='$date' where id='$iduser'");
        }

        $hasil = array(
            "Sukses" => $Sukses, "Pesan" => $Pesan,
            "iddivisi" => $iddivisi, "level" => $level, "idlevel" => $idlevel, "iduser" => $iduser, "divisi" => $divisi, "user" => $user, "namalengkap" => $namalengkap
        );
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    

    function cetaknota()
    {
        $temp_id = $this->uri->segment(4);
        $master = $this->db->query("select a.*,concat(b.kode,' - ',b.nama) as suplier
                                   from t_kirimoutlet a 
                                   left join m_suplier b 
                                   on a.idsuplier = b.id
                                   left join divisi c 
                                   on a.iddivisi = c.id
                                   where a.temp_id=$temp_id ")->row_array();

        $detail = $this->db->query("select a.*,b.satuan,c.kode as kode,c.nama as namabarang,concat(c.kode,' - ',c.nama) as barang from 
                                    t_kirimoutletdet a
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

    public function getKirimOutlet()
    {
        // $kondisi = ["a.isdeleted"=>0,"a.iddivisi"=>$this->iddivisi];
        $kondisi = ["a.isdeleted" => 0];
        $start  = $this->uri->segment(3);
        $length = $this->uri->segment(4);


        $this->db->select("a.*,b.bayar,c.text as produksi,c.jenisikan,c.kelkolam,d.name as lokasi");
        $this->db->from("t_kirimoutlet a");
        $this->db->join("m_bayar b", "a.idbayar=b.id", "left");
        $this->db->join("divisi d", "a.idoutlet=d.id", "left");
        $this->db->join("(select a.temp_id as id,b.nama as kelkolam,concat(b.nama,' - ',d.kategori,' - ',c.nama,' - ',a.nobukti) as text,d.kategori as jenisikan from t_produksi a 
                          left join m_kelompokkolam b on a.idkelompokkolam=b.id 
                          left join m_kategoribarang d on a.idkategoribarang=d.id
                          left join m_pekerja c on a.idpegawai=c.id
                          where a.isdeleted=0 ) as c", "a.temp_idproduksi=c.id", "left");
        $this->db->where($kondisi);

        $this->db->limit($length, $start);
        $query = $this->db->get();

        $list = $query->result();
        // $counts = $query->num_rows();
        // return $list;
        // $output = array("list"=>$list,"counts"=>$counts);
        // $output = array("list"=>$list,"counts"=>$counts);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($list));
    }

    public function ajax_listandroid()
    {
        // print_r($_POST);
        $tabel = $this->tabel;
        $column_order = $this->column_order;
        $column_search = $this->column_search;
        $order = $this->order;
        $iddivisi = $this->input->post("iddivisi");
        $this->Model_kirimoutlet->set_variable($tabel, $column_order, $column_search, $order, $iddivisi);
        $list = $this->Model_kirimoutlet->get_datatables();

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
            // "tampilkolom" => array("#", "Action", "Nobukti","Tanggal",
            //"Keterangan","Jml Total Kirim","Jml Harga Kolam","Jml Total Terima","Total Harga Jual"),
            $row["no"] = $no;
            $row["status"] = $dt->status;
            $row["temp_id"] = $dt->temp_id;
            $row["tanggal"] = tglX2Indonesia($dt->tglinvoice);
            //  "tampilkolom" => array("#", "Action", "Nobukti","Tanggal","Keterangan",
            //"Produksi","Jenis Ikan","Kolam","Konsumen","KG Kirim","Nominal Kolam","Kg Terima","Nominal Jual"),
            $row["ket"] = $dt->ket;
            $row["produksi"] = $dt->produksi;
            $row["jenisikan"] = $dt->jenisikan;
            $row["kelkolam"] = $dt->kelkolam;
            $row["lokasi"] = $dt->lokasi;
            $row["qtykirim"] = convMoneyCustom($dt->qtykirim, 0);
            $row["totalpanen"] = convMoneyCustom($dt->totalpanen, 0);
            $row["qtyterima"] = convMoneyCustom($dt->qtyterima, 0);
            $row["totaljual"] = convMoneyCustom($dt->totaljual, 0);

            $data[] = $row;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_kirimoutlet->count_all(),
            "recordsFiltered" => $this->Model_kirimoutlet->count_filtered(),
            "data" => $data,
        );
        //output to json format
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($output));
    }

    public function ajax_listDet()
    {
        $tabelDet = $this->tabelDet;
        $column_orderDet = $this->column_orderDet;
        $column_searchDet = $this->column_searchDet;
        $orderDet = $this->orderDet;
        $temp_id = $this->uri->segment(4);
        $this->Model_kirimoutlet->set_variableDet($tabelDet, $column_orderDet, $column_searchDet, $orderDet, $temp_id);
        $list = $this->Model_kirimoutlet->get_datatablesDet();
        //    echo $this->db->last_query();
        $data = array();
        $no = $_POST['start'];
        $master = $this->master;
        $edtbtn = $master['edtbtn'];
        $edtdis = $master["yEdit"] == "T" ? "disabled" : "";
        $hpsbtn = $master['hpsbtn'];
        $hpsdis = $master["yDelete"] == "T" ? "disabled" : "";

        foreach ($list as $dt) {
            $id = $dt->id;
            $no++;
            $row = array();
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

            $nama = $dt->namabarang;

            //"tampilkolomdet" => array("#", "Action","Ikan","Qty Kirim (KG)", "Harga Kolam","Nominal Kirim","Qty Terima (KG)","Harga Jual","Nominal Jual"),
            $row[] = $no;
            $row[] = "<div class='btn-group' >
                        <button $edtdis data-id='$id' data-toggle='tooltip' title='Edit'
                        class='btn btn-primary btn-xs editdetail' >
                        <i class='fa fa-edit fa-md'></i>
                        </button>

                        <button $hpsdis data-temp_id='$temp_id' data-item='$nama' data-id='$dt->id' data-toggle='tooltip' title='Hapus'
                        class='btn btn-danger btn-xs hapusdetail'>
                        <i class='fa fa-trash fa-md'></i>
                        </button>
                      
                    </div>";

            $row[] = $dt->kolam;
            $row[] = $dt->namabarang;
            $row[] = convMoneyCustom($dt->hargapanen, 0);
            $row[] = convMoneyCustom($dt->qtykirim, 0);
            $row[] = convMoneyCustom($dt->totalhargapanen, 0);
            $row[] = convMoneyCustom($dt->hargajual, 0);
            $row[] = convMoneyCustom($dt->qtyterima, 0);
            $row[] = convMoneyCustom($dt->totalhargajual, 0);

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_kirimoutlet->count_allDet(),
            "recordsFiltered" => $this->Model_kirimoutlet->count_filteredDet(),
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

        $dtx             = $this->db->query("select temp_idproduksi from $tabel where temp_id=$temp_id")->row_array();
        $temp_idproduksi = $dtx["temp_idproduksi"];
        $dataproduksi    = $this->db->query("select * from t_produksi where temp_id=$temp_idproduksi")->row_array();
        $idkategoribarang = $dataproduksi["idkategoribarang"];
        $idkelompokkolam = $dataproduksi["idkelompokkolam"];

        $bulan = date("m");
        $tahun = date("Y");

        $query = "SELECT a.id,a.nama as nama from m_barang a where a.idkategori='$idkategoribarang'";
        $query2 = "SELECT a.id,a.nama as nama from m_kolam a where a.idkelompokkolam='$idkelompokkolam'";

        $ie_detail = array(
            array(
                "nm" => "idkolam", "label" => "Kolam", "maxlength" => 100,
                "jns" => "combocustomquery", "readonly" => false,
                "customquery" =>   $query2,
                "base_kolom" => "nama", "base_tabel" => "m_yt",
                "unik" => "Y", "required" => "Y"
            ),
            array(
                "nm" => "idbarang", "label" => "Ikan", "maxlength" => 100,
                "jns" => "combocustomquery", "readonly" => false,
                "customquery" =>   $query,
                "base_kolom" => "nama", "base_tabel" => "m_yt",
                "unik" => "Y", "required" => "Y"
            ),
            array(
                "nm" => "qtykirim", "label" => "Qty Kirim (KG)", "maxlength" => 13,
                "jns" => "formatmoney", "readonly" => false,
                "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
                "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
                "unik" => "T", "required" => "Y"
            ),
            array(
                "nm" => "hargapanen", "label" => "Harga Kolam", "maxlength" => 20,
                "jns" => "formatmoney", "readonly" => false,
                "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
                "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
                "unik" => "T", "required" => "Y"
            ),
            array(
                "nm" => "qtyterima", "label" => "Qty Terima (KG)", "maxlength" => 13,
                "jns" => "formatmoney", "readonly" => false,
                "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
                "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
                "unik" => "T", "required" => "Y"
            ),
            array(
                "nm" => "hargajual", "label" => "Harga Jual", "maxlength" => 20,
                "jns" => "formatmoney", "readonly" => false,
                "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
                "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
                "unik" => "T", "required" => "Y"
            ),

        );


        $data['items']   = $ie_detail;
        $data["temp_id"] = $this->input->post("temp_id");
        return $this->load->view($this->folderview . '/iEAddDetail', $data);
    }



    public function savehargabeli()
    {

        $hasil = $this->Model_kirimoutlet->savehargabeli();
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
        $data["rec"] = $this->db->query("select * from m_kirimoutlet where id='$id'")->row_array();
        return $this->load->view($this->folderview . '/setsuplier', $data);
    }

    public function saveM7()
    {
        $master = $this->master;
        $items = $this->ie_items;
        $hasil = $this->Model_kirimoutlet->saveM7($master, $items);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveAkses()
    {
        $hasil = $this->Model_kirimoutlet->saveAkses();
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
        $hasil = $this->Model_kirimoutlet->hpsM7($tabelmaster, $syarathapus, $id);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function hapusdetail()
    {

        $master = $this->master;
        $tabeldetail = $this->tabelDet;
        $tabelmaster = $this->tabel;
        $controller = $master["controller"];
        $syarathapus = $master['syarathapusDet'];
        $id = $this->input->post("id");
        $temp_id = $this->input->post("temp_id");
        $hasil = $this->Model_kirimoutlet->hapusdetail($tabeldetail, $tabelmaster, $syarathapus, $id, $temp_id, $controller);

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
                    $kirimoutlet = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($kirimoutlet);
                    if ($banyak == 7) {

                        $type = str_replace("\"", "", $kirimoutlet[2]);
                        $merk = str_replace("\"", "", $kirimoutlet[3]);
                        $satuan = str_replace("\"", "", $kirimoutlet[4]);
                        $kategori = str_replace("\"", "", $kirimoutlet[5]);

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
                    $kirimoutlet = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($kirimoutlet);
                    if ($banyak == 7) {
                        // 0           1,       2        3        4       5          6
                        //"PART_NO","NM_BRG","TY_BRG","MR_BRG","SATUAN","KT_BRG","JML_STOK"
                        $kode = str_replace("\"", "", $kirimoutlet[0]);
                        $nama = str_replace("\"", "", $kirimoutlet[1]);
                        $new["kode"] = $kode;
                        $new["nama"] = $nama;
                        $new["useri"] = $this->session->userdata("username");
                        $new["created"] = date("Y-m-d H:i:s");
                        $new["ytupload"] = "Y";
                        $new["isdeleted"] = 0;

                        $type = str_replace("\"", "", $kirimoutlet[2]);
                        $merk = str_replace("\"", "", $kirimoutlet[3]);
                        $satuan = str_replace("\"", "", $kirimoutlet[4]);
                        $kategori = str_replace("\"", "", $kirimoutlet[5]);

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
                                $this->db->insert("m_kirimoutlet", $new);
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

    public function getStokOutletIkan()
    {
        $iddivisi = $this->input->post("iddivisi");
        $bulan    = date("m");
        $tahun    = date("Y");

        $this->db->select("a.*,b.jenisbarang,c.merk,d.kelompokbarang,ifnull(e.namanya,'') as suplierX,
                          ifnull(i.s_akhir,0) as saldoakhir,
                          ifnull(e.harga,'') as hargabeliX,f.type,g.satuan,h.kategori");
        $this->db->from("m_barang a");
        $this->db->join("m_jenisbarang b", "a.idjenis=b.id", "left");
        $this->db->join("m_merkbarang c", "a.idmerk=c.id", "left");
        $this->db->join("m_kelompokbarang d", "a.idkelompok=d.id", "left");
        $this->db->join("m_typebarang f", "a.idtype=f.id", "left");
        $this->db->join("m_satuanbarang g", "a.idsatuan=g.id", "left");
        $this->db->join("m_kategoribarang h", "a.idkategori=h.id", "left");
        $this->db->join("(select a.*,concat(b.kode,' - ',b.nama) as namanya from
                          hargabelibarang a
                          left join m_suplier b on a.idsuplier=b.id
                          where a.ypakai='Y' ) 
                          e", "e.idbarang=a.id", "left");
        $this->db->join("(select a.* from akum_stok a where a.iddivisi='$iddivisi'
                           ) 
                          i", "i.idbarang=a.id", "left");


        $this->db->where('a.isdeleted', 0);
        $idkelompokikan = getIdKelompokBarang("STOK OUTLET");
        $idtypeikan = getTypeBarangOutlet("SEMBAKO");
        $kondisi = array("d.id" => $idkelompokikan, "f.id <>" => $idtypeikan);
        $this->db->where($kondisi);

        $dataikan = $this->db->get()->result_array();
        $data = [];
        foreach ($dataikan as $d) {
            $nama   = $d["nama"];
            $satuan = $d["satuan"];

            $dtakum = getAkumBarang($d["id"], $iddivisi);
            $query = $this->db->last_query();
            $s_akhir = convMoney($dtakum["s_akhir"]);

            $row = [];
            $row["id"] = $d["id"];
            $row["nama"] = $nama;
            $row["satuan"] = $satuan;
            $row["s_akhir"] = $s_akhir;
            $row["query"] = $query;

            $data[] = $row;
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    public function getStokOutletSembako()
    {
        $iddivisi = $this->input->post("iddivisi");
        $bulan    = date("m");
        $tahun    = date("Y");

        $this->db->select("a.*,b.jenisbarang,c.merk,d.kelompokbarang,ifnull(e.namanya,'') as suplierX,
                          ifnull(i.s_akhir,0) as saldoakhir,
                          ifnull(e.harga,'') as hargabeliX,f.type,g.satuan,h.kategori");
        $this->db->from("m_barang a");
        $this->db->join("m_jenisbarang b", "a.idjenis=b.id", "left");
        $this->db->join("m_merkbarang c", "a.idmerk=c.id", "left");
        $this->db->join("m_kelompokbarang d", "a.idkelompok=d.id", "left");
        $this->db->join("m_typebarang f", "a.idtype=f.id", "left");
        $this->db->join("m_satuanbarang g", "a.idsatuan=g.id", "left");
        $this->db->join("m_kategoribarang h", "a.idkategori=h.id", "left");
        $this->db->join("(select a.*,concat(b.kode,' - ',b.nama) as namanya from
                          hargabelibarang a
                          left join m_suplier b on a.idsuplier=b.id
                          where a.ypakai='Y' ) 
                          e", "e.idbarang=a.id", "left");
        $this->db->join("(select a.* from akum_stok a where a.iddivisi='$iddivisi'
                           ) 
                          i", "i.idbarang=a.id", "left");


        $this->db->where('a.isdeleted', 0);
        $idkelompokikan = getIdKelompokBarang("STOK OUTLET");
        $idtypeikan = getTypeBarangOutlet("SEMBAKO");
        $kondisi = array("d.id" => $idkelompokikan, "f.id" => $idtypeikan);
        $this->db->where($kondisi);

        $dataikan = $this->db->get()->result_array();
        $data = [];
        foreach ($dataikan as $d) {
            $nama   = $d["nama"];
            $satuan = $d["satuan"];

            $dtakum = getAkumBarang($d["id"], $iddivisi);
            $query = $this->db->last_query();
            $s_akhir = convMoney($dtakum["s_akhir"]);

            $row = [];
            $row["id"] = $d["id"];
            $row["nama"] = $nama;
            $row["satuan"] = $satuan;
            $row["s_akhir"] = $s_akhir;
            $row["query"] = $query;

            $data[] = $row;
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    public function getStokOutletSeafood()
    {
        $iddivisi = $this->input->post("iddivisi");
        $bulan    = date("m");
        $tahun    = date("Y");

        $this->db->select("a.*,b.jenisbarang,c.merk,d.kelompokbarang,ifnull(e.namanya,'') as suplierX,
                          ifnull(i.s_akhir,0) as saldoakhir,
                          ifnull(e.harga,'') as hargabeliX,f.type,g.satuan,h.kategori");
        $this->db->from("m_barang a");
        $this->db->join("m_jenisbarang b", "a.idjenis=b.id", "left");
        $this->db->join("m_merkbarang c", "a.idmerk=c.id", "left");
        $this->db->join("m_kelompokbarang d", "a.idkelompok=d.id", "left");
        $this->db->join("m_typebarang f", "a.idtype=f.id", "left");
        $this->db->join("m_satuanbarang g", "a.idsatuan=g.id", "left");
        $this->db->join("m_kategoribarang h", "a.idkategori=h.id", "left");
        $this->db->join("(select a.*,concat(b.kode,' - ',b.nama) as namanya from
                          hargabelibarang a
                          left join m_suplier b on a.idsuplier=b.id
                          where a.ypakai='Y' ) 
                          e", "e.idbarang=a.id", "left");
        $this->db->join("(select a.* from akum_stok a where a.iddivisi='$iddivisi'
                           ) 
                          i", "i.idbarang=a.id", "left");


        $this->db->where('a.isdeleted', 0);
        $idkelompokikan = getIdKelompokBarang("STOK OUTLET");
        $idtypeikan = getTypeBarangOutlet("SEAFOOD");
        $kondisi = array("d.id" => $idkelompokikan, "f.id" => $idtypeikan);
        $this->db->where($kondisi);

        $dataikan = $this->db->get()->result_array();
        $data = [];
        foreach ($dataikan as $d) {
            $nama   = $d["nama"];
            $satuan = $d["satuan"];

            $dtakum = getAkumBarang($d["id"], $iddivisi);
            $query = $this->db->last_query();
            $s_akhir = convMoney($dtakum["s_akhir"]);

            $row = [];
            $row["id"] = $d["id"];
            $row["nama"] = $nama;
            $row["satuan"] = $satuan;
            $row["s_akhir"] = $s_akhir;
            $row["query"] = $query;

            $data[] = $row;
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    public function getDataInputPkm()
    {
        $CI = &get_instance();

        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan   = $this->input->post("bulan");
        $tahun   = $this->input->post("tahun");
        $rows = [];

        if (validToken($token, $iduser)) {

            $kondisi = ["a.isdeleted" => 0, "YEAR(a.created)" => $tahun, "MONTH(a.created)" => $bulan, "a.idsales_asdivisi" => $iduser];
            $CI->db->select("a.*,b.nama as toko");
            $CI->db->from("t_inputpkm a");
            $CI->db->join("m_toko b", "a.idpelanggan=b.id", "left");
            $CI->db->where($kondisi);
            $CI->db->order_by("a.created", "desc");

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];
                $row["id"] = $q->id;
                $row["nobukti"] = $q->nobukti;
                $row["tanggal"] = tglX2Indonesia($q->tglinvoice);
                $row["pelanggan"] = $q->toko;
                $row["temp_id"] = $q->temp_id;
                $row["foto"]     = $q->foto;
                $row["status"] = $q->status;
                $row["ytsdhsetor"] = $q->ytsdhsetor;
                $row["grandtotal"] = convMoneyCustom($q->grandtotal, 0);
                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function saveMasterInputPkm()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            $CI->db->trans_start();
            if ($status_check_in == "Y" && $typeToko == "TOKO") {
                $master = [];
                $tabel = "t_inputpkm";
                $tabeldet = "t_inputpkmdet";

                //cek apakah ada pembelian yang statusnya masih O 
                $dtbefore = $CI->db->query("select * from $tabel where idsales_asdivisi='$iduser' and status='O' and isdeleted=0");
                if ($dtbefore->num_rows() == 0 || $mode == "posting") {

                    if ($action == "add") {
                        // $CI->db->trans_begin();
                        $temp_id       = cek_id();
                        // $CI->db->trans_commit();
                    }

                    $master["tabel"]    = $tabel;
                    $master["tabeldet"] = $tabeldet;
                    $master["controller"] = "Inputpkm";

                    $level  = $infoLog["leveluser"];
                    $idtoko = $infoLog["idtoko"];

                    $master        = $master;
                    $items         = ieMasterinputpkm($level, $idtoko, $iduser);
                    // $mode          = "simpan";
                    $idsales_asdivisi  = $iduser;

                    $this->load->model("hq/Model_inputpkm");
                    $hasil         = $this->Model_inputpkm->savemaster($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko, "android");
                    if ($mode == "simpan") {
                        // echo "-4";
                        $this->Model_inputpkm->loaddetail($master, $temp_id);
                    }
                } else {
                    $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Input Stok status Open, Mohon Selesaikan Dahulu");
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }

            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDetailInputPkm()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $temp_id = $this->input->post("temp_id");
        $rows = [];

        if (validToken($token, $iduser)) {


            $CI->db->select("a.*,a.nama as description,h.status");
            $CI->db->from("t_inputpkmdet a");
            $CI->db->join("m_masterpkm b", "a.idpkm=b.id", "left");
            $CI->db->join("t_inputpkm h", "a.temp_id=h.temp_id", "left");


            $kondisi = ["a.temp_id" => $temp_id, "a.isdeleted" => "0"];
            $CI->db->where($kondisi);

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];
                $row["id"]       = $q->id;
                $row["temp_id"]  = $q->temp_id;
                $row["idpkm"]    = $q->idpkm;
                $row["description"]   = $q->description;
                $row["qty"]      = convMoneyCustom($q->qty, 0);
                // $row["idremark"] = $q->idremark;
                // $row["remark"]   = $q->remark;
                // $row["harga"]   = convMoneyCustom($q->harga,0);
                // $row["total"]   = convMoneyCustom($q->total,0);

                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function hapusDataInputPkm()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "Y" && $typeToko == "TOKO") {
                $tabelmaster      = "t_inputstok";
                $tabeldetail      = "t_inputstokdet";
                $syarathapus      = [];
                $id               = $this->input->post("id");

                $this->load->model("hq/Model_inputstok");
                $hasil = $this->Model_inputstok->hpsM7($tabelmaster, $syarathapus, $id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveDetailInputPkm()
    {

        $CI       = &get_instance();
        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $action   = $this->input->post("action");
        $idm7     = $this->input->post("idM7");
        $mode     = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in == "Y" && $typeToko == "TOKO") {
                $master = [];
                $tabel = "t_inputpkm";
                $tabeldet = "t_inputpkmdet";

                $master["tabel"]    = $tabel;
                $master["tabeldet"] = $tabeldet;
                $master["controller"] = "Inputpkm";

                $master        = $master;
                $items         = ieDetailinputPkm();
                $mode          = "simpan";

                $this->load->model("hq/Model_inputpkm");
                $hasil         = $this->Model_inputpkm->savedetail($master, $items, $temp_id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    //Stok Awal
    public function getDataStokAwal()
    {
        $CI = &get_instance();

        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan   = $this->input->post("bulan");
        $tahun   = $this->input->post("tahun");
        $rows = [];

        if (validToken($token, $iduser)) {

            $kondisi = ["a.isdeleted" => 0, "YEAR(a.created)" => $tahun, "MONTH(a.created)" => $bulan, "a.idsales_asdivisi" => $iduser];
            $CI->db->select("a.*,b.nama as toko");
            $CI->db->from("t_stokawalspg a");
            $CI->db->join("m_toko b", "a.idpelanggan=b.id", "left");
            $CI->db->where($kondisi);
            $CI->db->order_by("a.created", "desc");

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];
                $row["id"] = $q->id;
                $row["nobukti"] = $q->nobukti;
                $row["tanggal"] = tglX2Indonesia($q->tglinvoice);
                $row["pelanggan"] = $q->toko;
                $row["temp_id"] = $q->temp_id;
                $row["temp_idcheckin"] = $q->temp_idcheckin;
                $row["foto"]     = $q->foto;
                $row["status"] = $q->status;
                $row["ytsdhsetor"] = $q->ytsdhsetor;
                $row["grandtotal"] = convMoneyCustom($q->grandtotal, 0);
                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function getDataStokAwalBackdate()
    {
        $CI = &get_instance();

        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan   = $this->input->post("bulan");
        $tahun   = $this->input->post("tahun");
        $rows = [];

        if (validToken($token, $iduser)) {

            $kondisi = ["a.isdeleted" => 0, "YEAR(a.created)" => $tahun, "MONTH(a.created)" => $bulan, "a.idsales_asdivisi" => $iduser, "a.ytBackdate" => "Y"];
            $CI->db->select("a.*,b.nama as toko");
            $CI->db->from("t_stokawalspg a");
            $CI->db->join("m_toko b", "a.idpelanggan=b.id", "left");
            $CI->db->where($kondisi);
            $CI->db->order_by("a.created", "desc");

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];
                $row["id"] = $q->id;
                $row["nobukti"] = $q->nobukti;
                $row["tanggal"] = tglX2Indonesia($q->tglinvoice);
                $row["pelanggan"] = $q->toko;
                $row["temp_id"] = $q->temp_id;
                $row["temp_idcheckin"] = $q->temp_idcheckin;
                $row["foto"]     = $q->foto;
                $row["status"] = $q->status;
                $row["ytsdhsetor"] = $q->ytsdhsetor;
                $row["grandtotal"] = convMoneyCustom($q->grandtotal, 0);
                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function saveMasterStokAwal()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];

        $Sukses = "Y";
        $Pesan = "";

        if (validToken($token, $iduser)) {
            $CI->db->trans_start();
            if ($status_check_in == "Y") {
                $master = [];
                $tabel = "t_stokawalspg";
                $tabeldet = "t_stokspgdet";

                //cek apakah ada pembelian yang statusnya masih O 
                $dtbefore = $CI->db->query("select * from $tabel where idsales_asdivisi='$iduser' and status='O' and isdeleted=0");
                if ($dtbefore->num_rows() == 0 || $mode == "posting") {

                    if ($action == "add") {
                        // $CI->db->trans_begin();
                        $cek1 = cekInputanStok($temp_idcheckin, "stokawal");
                        $Sukses = $cek1["Sukses"];
                        $Pesan = $cek1["Pesan"];
                        $temp_id = $cek1["temp_id"];
                        // $CI->db->trans_commit();
                    }

                    if ($Sukses == "Y") {
                        $master["tabel"]    = $tabel;
                        $master["tabeldet"] = $tabeldet;
                        $master["controller"] = "Stokawal";

                        $level  = $infoLog["leveluser"];
                        $idtoko = $infoLog["idtoko"];

                        $master        = $master;
                        $items         = ieMasterStokAwal($level, $idtoko, $iduser);
                        // $mode          = "simpan";
                        $idsales_asdivisi  = $iduser;

                        $this->load->model("hq/Model_stokawal");
                        $hasil         = $this->Model_stokawal->savemaster($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko, "android");
                        if ($mode == "simpan") {
                            // echo "-4";
                            // $this->Model_stokawal->loaddetail($master,$temp_id);
                        }
                        $Pesan = "Berhasil";
                    } else {
                        $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan);
                    }
                } else {
                    $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Input Stok status Open, Mohon Selesaikan Dahulu");
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }

            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function saveMasterStokAwalBackdate()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = $this->input->post("temp_idcheckin");
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        // $status_check_in = $infoLog["status_check_in"];

        $Sukses = "Y";
        $Pesan = "";

        if (validToken($token, $iduser)) {
            $CI->db->trans_start();
            // if ($status_check_in == "T") {
            $master = [];
            $tabel = "t_stokawalspg";
            $tabeldet = "t_stokspgdet";

            //cek apakah ada pembelian yang statusnya masih O 
            $dtbefore = $CI->db->query("select * from $tabel where idsales_asdivisi='$iduser' and status='O' and isdeleted=0");
            if ($dtbefore->num_rows() == 0 || $mode == "posting") {

                if ($action == "add") {
                    // $CI->db->trans_begin();
                    $cek1 = cekInputanStok($temp_idcheckin, "stokawal");
                    $Sukses = $cek1["Sukses"];
                    $Pesan = $cek1["Pesan"];
                    $temp_id = $cek1["temp_id"];
                    // $CI->db->trans_commit();
                }

                if ($Sukses == "Y") {
                    $master["tabel"]    = $tabel;
                    $master["tabeldet"] = $tabeldet;
                    $master["controller"] = "Stokawal";

                    $level  = $infoLog["leveluser"];
                    $idtoko = $infoLog["idtoko"];

                    $master        = $master;
                    $items         = ieMasterStokAwal($level, $idtoko, $iduser);
                    // $mode          = "simpan";
                    $idsales_asdivisi  = $iduser;

                    $this->load->model("hq/Model_stokawal");
                    $hasil         = $this->Model_stokawal->saveMasterStokAwalBackdate($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko, "android");
                    if ($mode == "simpan") {
                        // echo "-4";
                        // $this->Model_stokawal->loaddetail($master,$temp_id);
                    }
                    $Pesan = "Berhasil";
                } else {
                    $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan, "data" => []);
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Input Stok status Open, Mohon Selesaikan Dahulu", "data" => []);
            }
            // } else {
            //     $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            // }

            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses", "data" => []);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDetailStokAwal()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $temp_id = $this->input->post("temp_id");
        $rows = [];

        if (validToken($token, $iduser)) {


            $CI->db->select("a.*,h.status,b.nama as produk");
            $CI->db->from("t_stokspgdet a");
            $CI->db->join("m_barang b", "a.idbarang=b.id", "left");
            $CI->db->join("t_stokawalspg h", "a.temp_id=h.temp_id", "left");


            $kondisi = ["a.temp_id" => $temp_id, "a.isdeleted" => "0"];
            $CI->db->where($kondisi);

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];
                $row["id"]       = $q->id;
                $row["temp_id"]  = $q->temp_id;
                $row["produk"]   = $q->produk;
                $row["stokawal"] = $q->stokawal;
                $row["idbarang"] = $q->idbarang;
                $row["harga"]    = !empty($q->harga) ? convMoneyCustom($q->harga,0) :0;
                $row["idM7"] = $q->id;


                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function hapusDataStokAwal()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "Y") {
                $tabelmaster      = "t_stokawalspg";
                $tabeldetail      = "t_stokspgdet";
                $syarathapus      = [];
                $id               = $this->input->post("id");

                $this->load->model("hq/Model_stokawal");
                $hasil = $this->Model_stokawal->hpsM7($tabelmaster, $syarathapus, $id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function hapusDataStokAwalBackdate()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $tabelmaster      = "t_stokawalspg";
        $tabeldetail      = "t_stokspgdet";
        $id               = $this->input->post("id");
        // $cek = $this->db->query("select temp_idcheckin, temp_id from $tabelmaster where id = '$id'")->row_array();

        // $temp_idcheckin  = $cek['temp_idcheckin'];
        // $temp_id  = $cek['temp_id'];



        if (validToken($token, $iduser)) {

            $syarathapus      = [];

            $this->load->model("hq/Model_stokawal");
            $hasil = $this->Model_stokawal->hpsM7Backdate($tabelmaster, $syarathapus, $id, $iduser);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveDetailStokAwal()
    {

        $CI       = &get_instance();
        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $action   = $this->input->post("action");
        $idm7     = $this->input->post("idM7");
        $mode     = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in == "Y") {
                $master = [];
                $tabel = "t_stokawalspg";
                $tabeldet = "t_stokspgdet";

                $master["tabel"]    = $tabel;
                $master["tabeldet"] = $tabeldet;
                $master["controller"] = "Stokawal";
                $master["temp_idcheckin"] = $temp_idcheckin;

                $master        = $master;
                $items         = ieDetailStokAwal();
                $mode          = "simpan";

                $this->load->model("hq/Model_stokawal");
                $hasil         = $this->Model_stokawal->savedetail($master, $items, $temp_id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function saveDetailStokAwalBackdate()
    {

        $CI       = &get_instance();
        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $action   = $this->input->post("action");
        $idm7     = $this->input->post("idM7");
        $mode     = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = $this->input->post('temp_idcheckin');
        // $infoLog         = infoLog($temp_idcheckin, $iduser);
        // $status_check_in = $infoLog["status_check_in"];
        // $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {

            $master = [];
            $tabel = "t_stokawalspg";
            $tabeldet = "t_stokspgdet";

            $master["tabel"]    = $tabel;
            $master["tabeldet"] = $tabeldet;
            $master["controller"] = "Stokawal";
            $master["temp_idcheckin"] = $temp_idcheckin;

            $master        = $master;
            $items         = ieDetailStokAwal();
            $mode          = "simpan";

            $this->load->model("hq/Model_stokawal");
            $hasil         = $this->Model_stokawal->savedetailBackdate($master, $items, $temp_id, $iduser);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
        }


        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }


    //Barang Datang
    public function getDataBarangDatang()
    {
        $CI = &get_instance();

        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan   = $this->input->post("bulan");
        $tahun   = $this->input->post("tahun");
        $rows = [];

        if (validToken($token, $iduser)) {

            $kondisi = ["a.isdeleted" => 0, "YEAR(a.created)" => $tahun, "MONTH(a.created)" => $bulan, "a.idsales_asdivisi" => $iduser];
            $CI->db->select("a.*,b.nama as toko");
            $CI->db->from("t_stokbarangdatangspg a");
            $CI->db->join("m_toko b", "a.idpelanggan=b.id", "left");
            $CI->db->where($kondisi);
            $CI->db->order_by("a.created", "desc");

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];
                $row["id"] = $q->id;
                $row["nobukti"] = $q->nobukti;
                $row["tanggal"] = tglX2Indonesia($q->tglinvoice);
                $row["pelanggan"] = $q->toko;
                $row["temp_id"] = $q->temp_id;
                $row["foto"]     = $q->foto;
                $row["status"] = $q->status;
                $row["ytsdhsetor"] = $q->ytsdhsetor;
                $row["grandtotal"] = convMoneyCustom($q->grandtotal, 0);
                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function getDataBarangDatangBackdate()
    {
        $CI = &get_instance();

        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan   = $this->input->post("bulan");
        $tahun   = $this->input->post("tahun");
        $rows = [];

        if (validToken($token, $iduser)) {

            $kondisi = ["a.isdeleted" => 0, "YEAR(a.created)" => $tahun, "MONTH(a.created)" => $bulan, "a.idsales_asdivisi" => $iduser, "a.ytbackdate" => "Y"];
            $CI->db->select("a.*,b.nama as toko");
            $CI->db->from("t_stokbarangdatangspg a");
            $CI->db->join("m_toko b", "a.idpelanggan=b.id", "left");
            $CI->db->where($kondisi);
            $CI->db->order_by("a.created", "desc");

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];
                $row["id"] = $q->id;
                $row["nobukti"] = $q->nobukti;
                $row["tanggal"] = tglX2Indonesia($q->tglinvoice);
                $row["pelanggan"] = $q->toko;
                $row["temp_id"] = $q->temp_id;
                $row["foto"]     = $q->foto;
                $row["status"] = $q->status;
                $row["ytsdhsetor"] = $q->ytsdhsetor;
                $row["grandtotal"] = convMoneyCustom($q->grandtotal, 0);
                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function saveMasterBarangDatang()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];

        $Sukses = "Y";
        $Pesan = "";

        if (validToken($token, $iduser)) {
            $CI->db->trans_start();
            if ($status_check_in == "Y") {
                $master = [];
                $tabel = "t_stokbarangdatangspg";
                $tabeldet = "t_stokspgdet";

                //cek apakah ada pembelian yang statusnya masih O 
                $dtbefore = $CI->db->query("select * from $tabel where idsales_asdivisi='$iduser' and status='O' and isdeleted=0");
                if ($dtbefore->num_rows() == 0 || $mode == "posting") {

                    if ($action == "add") {
                        // $CI->db->trans_begin();
                        $cek1 = cekInputanStok($temp_idcheckin, "barangdatang");
                        $Sukses = $cek1["Sukses"];
                        $Pesan = $cek1["Pesan"];
                        $temp_id = $cek1["temp_id"];
                        // $CI->db->trans_commit();
                    }

                    if ($Sukses == "Y") {
                        $master["tabel"]    = $tabel;
                        $master["tabeldet"] = $tabeldet;
                        $master["controller"] = "Barangdatang";

                        $level  = $infoLog["leveluser"];
                        $idtoko = $infoLog["idtoko"];

                        $master        = $master;
                        $items         = ieMasterBarangDatang($level, $idtoko, $iduser);
                        // $mode          = "simpan";
                        $idsales_asdivisi  = $iduser;

                        $this->load->model("hq/Model_barangdatang");
                        $hasil         = $this->Model_barangdatang->savemaster($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko, "android");
                        if ($mode == "simpan") {
                            // echo "-4";
                            // $this->Model_barangdatang->loaddetail($master,$temp_id);
                        }
                        $Pesan = "Berhasil";
                    } else {
                        $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan);
                    }
                } else {
                    $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Input Stok status Open, Mohon Selesaikan Dahulu");
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }

            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function saveMasterBarangDatangBackdate()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = $this->input->post("temp_idcheckin");
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        // $status_check_in = $infoLog["status_check_in"];

        $Sukses = "Y";
        $Pesan = "";

        if (validToken($token, $iduser)) {
            $CI->db->trans_start();

            $master = [];
            $tabel = "t_stokbarangdatangspg";
            $tabeldet = "t_stokspgdet";

            //cek apakah ada pembelian yang statusnya masih O 
            $dtbefore = $CI->db->query("select * from $tabel where idsales_asdivisi='$iduser' and status='O' and isdeleted=0");
            if ($dtbefore->num_rows() == 0 || $mode == "posting") {

                if ($action == "add") {
                    // $CI->db->trans_begin();
                    $cek1 = cekInputanStok($temp_idcheckin, "barangdatang");
                    $Sukses = $cek1["Sukses"];
                    $Pesan = $cek1["Pesan"];
                    $temp_id = $cek1["temp_id"];
                    // $CI->db->trans_commit();
                }

                if ($Sukses == "Y") {
                    $master["tabel"]    = $tabel;
                    $master["tabeldet"] = $tabeldet;
                    $master["controller"] = "Barangdatang";

                    $level  = $infoLog["leveluser"];
                    $idtoko = $infoLog["idtoko"];

                    $master        = $master;
                    $items         = ieMasterBarangDatang($level, $idtoko, $iduser);
                    // $mode          = "simpan";
                    $idsales_asdivisi  = $iduser;

                    $this->load->model("hq/Model_barangdatang");
                    $hasil         = $this->Model_barangdatang->savemasterbackdate($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko, "android");
                    if ($mode == "simpan") {
                        // echo "-4";
                        // $this->Model_barangdatang->loaddetail($master,$temp_id);
                    }
                    $Pesan = "Berhasil";
                } else {
                    $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan);
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Input Stok status Open, Mohon Selesaikan Dahulu");
            }

            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDetailBarangDatang()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $temp_id = $this->input->post("temp_id");
        $rows = [];

        if (validToken($token, $iduser)) {


            $CI->db->select("a.*,ifnull(a.barangdatang,0) as barangdatangconv,h.status,b.nama as produk");
            $CI->db->from("t_stokspgdet a");
            $CI->db->join("m_barang b", "a.idbarang=b.id", "left");
            $CI->db->join("t_stokbarangdatangspg h", "a.temp_id=h.temp_id", "left");


            $kondisi = ["a.temp_id" => $temp_id, "a.isdeleted" => "0"];
            $CI->db->where($kondisi);

            $que = $CI->db->get()->result();

            // echo $this->db->last_query();




            foreach ($que as $q) {
                $row = [];
                $row["id"]       = $q->id;
                $row["temp_id"]  = $q->temp_id;
                $row["produk"]   = $q->produk;
                $row["barangdatang"] = $q->barangdatangconv;
                $row["idbarang"] = $q->idbarang;
                $row["idM7"] = $q->id;


                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function hapusDataBarangDatang()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "Y") {
                $tabelmaster      = "t_stokbarangdatangspg";
                $tabeldetail      = "t_stokspgdet";
                $syarathapus      = [];
                $id               = $this->input->post("id");

                $this->load->model("hq/Model_barangdatang");
                $hasil = $this->Model_barangdatang->hpsM7($tabelmaster, $syarathapus, $id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }


    public function saveDetailBarangDatang()
    {

        $CI       = &get_instance();
        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $action   = $this->input->post("action");
        $idm7     = $this->input->post("idM7");
        $mode     = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in == "Y") {
                $master = [];
                $tabel = "t_stokbarangdatangspg";
                $tabeldet = "t_stokspgdet";

                $master["tabel"]    = $tabel;
                $master["tabeldet"] = $tabeldet;
                $master["controller"] = "Stokawal";

                $master        = $master;
                $items         = ieDetailBarangDatang();
                $mode          = "simpan";

                $this->load->model("hq/Model_barangdatang");
                $hasil         = $this->Model_barangdatang->savedetail($master, $items, $temp_id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function saveDetailBarangDatangBackdate()
    {

        $CI       = &get_instance();
        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $action   = $this->input->post("action");
        $idm7     = $this->input->post("idM7");
        $mode     = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        // $temp_idcheckin  = $this->input->post('temp_idcheckin');
        // $infoLog         = infoLog($temp_idcheckin, $iduser);
        // $status_check_in = $infoLog["status_check_in"];
        // $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {

            $master = [];
            $tabel = "t_stokbarangdatangspg";
            $tabeldet = "t_stokspgdet";

            $master["tabel"]    = $tabel;
            $master["tabeldet"] = $tabeldet;
            $master["controller"] = "Stokawal";
            // $master["temp_idcheckin"] = $temp_idcheckin;


            $master        = $master;
            $items         = ieDetailBarangDatang();
            $mode          = "simpan";

            $this->load->model("hq/Model_barangdatang");
            $hasil         = $this->Model_barangdatang->savedetailbackdate($master, $items, $temp_id, $iduser);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    //Retur Barang
    public function getDataReturBarang()
    {
        $CI = &get_instance();

        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan   = $this->input->post("bulan");
        $tahun   = $this->input->post("tahun");
        $rows = [];

        if (validToken($token, $iduser)) {

            $kondisi = ["a.isdeleted" => 0, "YEAR(a.created)" => $tahun, "MONTH(a.created)" => $bulan, "a.idsales_asdivisi" => $iduser];
            $CI->db->select("a.*,b.nama as toko");
            $CI->db->from("t_stokreturbarangspg a");
            $CI->db->join("m_toko b", "a.idpelanggan=b.id", "left");
            $CI->db->where($kondisi);
            $CI->db->order_by("a.created", "desc");

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];
                $row["id"] = $q->id;
                $row["nobukti"] = $q->nobukti;
                $row["tanggal"] = tglX2Indonesia($q->tglinvoice);
                $row["pelanggan"] = $q->toko;
                $row["temp_id"] = $q->temp_id;
                $row["foto"]     = $q->foto;
                $row["status"] = $q->status;
                $row["ytsdhsetor"] = $q->ytsdhsetor;
                $row["grandtotal"] = convMoneyCustom($q->grandtotal, 0);
                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function getDataReturBarangBackdate()
    {
        $CI = &get_instance();

        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan   = $this->input->post("bulan");
        $tahun   = $this->input->post("tahun");
        $rows = [];

        if (validToken($token, $iduser)) {

            $kondisi = ["a.isdeleted" => 0, "YEAR(a.created)" => $tahun, "MONTH(a.created)" => $bulan, "a.idsales_asdivisi" => $iduser, "a.ytbackdate" => "Y"];
            $CI->db->select("a.*,b.nama as toko");
            $CI->db->from("t_stokreturbarangspg a");
            $CI->db->join("m_toko b", "a.idpelanggan=b.id", "left");
            $CI->db->where($kondisi);
            $CI->db->order_by("a.created", "desc");

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];
                $row["id"] = $q->id;
                $row["nobukti"] = $q->nobukti;
                $row["tanggal"] = tglX2Indonesia($q->tglinvoice);
                $row["pelanggan"] = $q->toko;
                $row["temp_id"] = $q->temp_id;
                $row["foto"]     = $q->foto;
                $row["status"] = $q->status;
                $row["ytsdhsetor"] = $q->ytsdhsetor;
                $row["grandtotal"] = convMoneyCustom($q->grandtotal, 0);
                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function saveMasterReturBarang()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];

        $Sukses = "Y";
        $Pesan = "";

        if (validToken($token, $iduser)) {
            $CI->db->trans_start();
            if ($status_check_in == "Y") {
                $master = [];
                $tabel = "t_stokreturbarangspg";
                $tabeldet = "t_stokspgdet";

                //cek apakah ada pembelian yang statusnya masih O 
                $dtbefore = $CI->db->query("select * from $tabel where idsales_asdivisi='$iduser' and status='O' and isdeleted=0");
                if ($dtbefore->num_rows() == 0 || $mode == "posting") {

                    if ($action == "add") {
                        // $CI->db->trans_begin();
                        $cek1 = cekInputanStok($temp_idcheckin, "returbarang");
                        $Sukses = $cek1["Sukses"];
                        $Pesan = $cek1["Pesan"];
                        $temp_id = $cek1["temp_id"];
                        // $CI->db->trans_commit();
                    }

                    if ($Sukses == "Y") {
                        $master["tabel"]    = $tabel;
                        $master["tabeldet"] = $tabeldet;
                        $master["controller"] = "Returbarang";

                        $level  = $infoLog["leveluser"];
                        $idtoko = $infoLog["idtoko"];

                        $master        = $master;
                        $items         = ieMasterReturBarang($level, $idtoko, $iduser);
                        // $mode          = "simpan";
                        $idsales_asdivisi  = $iduser;

                        $this->load->model("hq/Model_returbarang");
                        $hasil         = $this->Model_returbarang->savemaster($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko, "android");
                        if ($mode == "simpan") {
                            // echo "-4";
                            // $this->Model_returbarang->loaddetail($master,$temp_id);
                        }
                        $Pesan = "Berhasil";
                    } else {
                        $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan);
                    }
                } else {
                    $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Input Stok status Open, Mohon Selesaikan Dahulu");
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }

            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function saveMasterReturBarangBackdate()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = $this->input->post("temp_idcheckin");
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        // $status_check_in = $infoLog["status_check_in"];

        $Sukses = "Y";
        $Pesan = "";

        if (validToken($token, $iduser)) {
            $CI->db->trans_start();

            $master = [];
            $tabel = "t_stokreturbarangspg";
            $tabeldet = "t_stokspgdet";

            //cek apakah ada pembelian yang statusnya masih O 
            $dtbefore = $CI->db->query("select * from $tabel where idsales_asdivisi='$iduser' and status='O' and isdeleted=0");
            if ($dtbefore->num_rows() == 0 || $mode == "posting") {

                if ($action == "add") {
                    // $CI->db->trans_begin();
                    $cek1 = cekInputanStok($temp_idcheckin, "returbarang");
                    $Sukses = $cek1["Sukses"];
                    $Pesan = $cek1["Pesan"];
                    $temp_id = $cek1["temp_id"];
                    // $CI->db->trans_commit();
                }

                if ($Sukses == "Y") {
                    $master["tabel"]    = $tabel;
                    $master["tabeldet"] = $tabeldet;
                    $master["controller"] = "Returbarang";

                    $level  = $infoLog["leveluser"];
                    $idtoko = $infoLog["idtoko"];

                    $master        = $master;
                    $items         = ieMasterReturBarang($level, $idtoko, $iduser);
                    // $mode          = "simpan";
                    $idsales_asdivisi  = $iduser;

                    $this->load->model("hq/Model_returbarang");
                    $hasil         = $this->Model_returbarang->savemasterbackdate($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko, "android");
                    if ($mode == "simpan") {
                        // echo "-4";
                        // $this->Model_returbarang->loaddetail($master,$temp_id);
                    }
                    $Pesan = "Berhasil";
                } else {
                    $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan);
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Input Stok status Open, Mohon Selesaikan Dahulu");
            }
            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDetailReturBarang()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $temp_id = $this->input->post("temp_id");
        $rows = [];

        if (validToken($token, $iduser)) {


            $CI->db->select("a.*,ifnull(a.returbarang,0) as returbarangconv,h.status,b.nama as produk");
            $CI->db->from("t_stokspgdet a");
            $CI->db->join("m_barang b", "a.idbarang=b.id", "left");
            $CI->db->join("t_stokreturbarangspg h", "a.temp_id=h.temp_id", "left");


            $kondisi = ["a.temp_id" => $temp_id, "a.isdeleted" => "0"];
            $CI->db->where($kondisi);

            $que = $CI->db->get()->result();

            // echo $this->db->last_query();




            foreach ($que as $q) {
                $row = [];
                $row["id"]       = $q->id;
                $row["temp_id"]  = $q->temp_id;
                $row["temp_idcheckin"]  = $q->temp_idcheckin;
                $row["produk"]   = $q->produk;
                $row["returbarang"] = $q->returbarangconv;
                $row["idbarang"] = $q->idbarang;
                $row["idM7"] = $q->id;


                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function hapusDataReturBarang()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "Y") {
                $tabelmaster      = "t_stokreturbarangspg";
                $tabeldetail      = "t_stokspgdet";
                $syarathapus      = [];
                $id               = $this->input->post("id");

                $this->load->model("hq/Model_returbarang");
                $hasil = $this->Model_returbarang->hpsM7($tabelmaster, $syarathapus, $id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function hapusDataReturBarangBackdate()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");
        $temp_idcheckin  = $this->input->post("temp_idcheckin");



        if (validToken($token, $iduser)) {

            $tabelmaster      = "t_stokreturbarangspg";
            $tabeldetail      = "t_stokspgdet";
            $syarathapus      = [];
            $id               = $this->input->post("id");

            $this->load->model("hq/Model_returbarang");
            $hasil = $this->Model_returbarang->hpsM7($tabelmaster, $syarathapus, $id, $iduser);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveDetailReturBarang()
    {

        $CI       = &get_instance();
        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $action   = $this->input->post("action");
        $idm7     = $this->input->post("idM7");
        $mode     = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in == "Y") {
                $master = [];
                $tabel = "t_stokreturbarangspg";
                $tabeldet = "t_stokspgdet";

                $master["tabel"]    = $tabel;
                $master["tabeldet"] = $tabeldet;
                $master["controller"] = "Stokawal";

                $master        = $master;
                $items         = ieDetailReturBarang();
                $mode          = "simpan";

                $this->load->model("hq/Model_returbarang");
                $hasil         = $this->Model_returbarang->savedetail($master, $items, $temp_id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function saveDetailReturBarangBackdate()
    {

        $CI       = &get_instance();
        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $action   = $this->input->post("action");
        $idm7     = $this->input->post("idM7");
        $mode     = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");
        // $temp_idcheckin  = $this->input->post("temp_idcheckin");


        // $infoLog         = infoLog($temp_idcheckin, $iduser);
        // $status_check_in = $infoLog["status_check_in"];
        // $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {

            $master = [];
            $tabel = "t_stokreturbarangspg";
            $tabeldet = "t_stokspgdet";

            $master["tabel"]    = $tabel;
            $master["tabeldet"] = $tabeldet;
            $master["controller"] = "Returbarang";
            // $master["temp_idcheckin"] = $temp_idcheckin;


            $master        = $master;
            $items         = ieDetailReturBarang();
            $mode          = "simpan";

            $this->load->model("hq/Model_returbarang");
            $hasil         = $this->Model_returbarang->savedetailbackdate($master, $items, $temp_id, $iduser);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    //Retur Barang
    public function getDataSaldoAkhir()
    {
        $CI = &get_instance();

        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan   = $this->input->post("bulan");
        $tahun   = $this->input->post("tahun");
        $rows = [];

        if (validToken($token, $iduser)) {

            $kondisi = ["a.isdeleted" => 0, "YEAR(a.created)" => $tahun, "MONTH(a.created)" => $bulan, "a.idsales_asdivisi" => $iduser];
            $CI->db->select("a.*,b.nama as toko");
            $CI->db->from("t_stoksaldoakhirspg a");
            $CI->db->join("m_toko b", "a.idpelanggan=b.id", "left");
            $CI->db->where($kondisi);
            $CI->db->order_by("a.created", "desc");

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];
                $row["id"] = $q->id;
                $row["nobukti"] = $q->nobukti;
                $row["tanggal"] = tglX2Indonesia($q->tglinvoice);
                $row["pelanggan"] = $q->toko;
                $row["temp_id"] = $q->temp_id;
                $row["foto"]     = $q->foto;
                $row["status"] = $q->status;
                $row["ytsdhsetor"] = $q->ytsdhsetor;
                $row["grandtotal"] = convMoneyCustom($q->grandtotal, 0);
                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function saveMasterSaldoAkhir()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];

        $Sukses = "Y";
        $Pesan = "";

        if (validToken($token, $iduser)) {
            $CI->db->trans_start();
            if ($status_check_in == "Y") {
                $master = [];
                $tabel = "t_stoksaldoakhirspg";
                $tabeldet = "t_stokspgdet";

                //cek apakah ada pembelian yang statusnya masih O 
                $dtbefore = $CI->db->query("select * from $tabel where idsales_asdivisi='$iduser' and status='O' and isdeleted=0");
                if ($dtbefore->num_rows() == 0 || $mode == "posting") {

                    if ($action == "add") {
                        // $CI->db->trans_begin();
                        $cek1 = cekInputanStok($temp_idcheckin, "saldoakhir");
                        //   print_r($cek1);
                        $Sukses = $cek1["Sukses"];
                        $Pesan = $cek1["Pesan"];
                        $temp_id = $cek1["temp_id"];
                        // $CI->db->trans_commit();
                    }

                    if ($Sukses == "Y") {
                        $master["tabel"]    = $tabel;
                        $master["tabeldet"] = $tabeldet;
                        $master["controller"] = "Saldoakhir";

                        $level  = $infoLog["leveluser"];
                        $idtoko = $infoLog["idtoko"];

                        $master        = $master;
                        $items         = ieMasterSaldoAkhir($level, $idtoko, $iduser);
                        // $mode          = "simpan";
                        $idsales_asdivisi  = $iduser;

                        $this->load->model("hq/Model_saldoakhir");
                        $hasil         = $this->Model_saldoakhir->savemaster($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko, "android");
                        if ($mode == "simpan") {
                            // echo "-4";
                            // $this->Model_saldoakhir->loaddetail($master,$temp_id);
                        }
                        $Pesan = "Berhasil";
                    } else {
                        $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan);
                    }
                } else {
                    $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Input Stok status Open, Mohon Selesaikan Dahulu");
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }

            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function saveMasterSaldoAkhirBackdate()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");
        // $ytbackdate  = $this->input->post("ytbackdate");

        $temp_idcheckin  = $this->input->post("temp_idcheckin");
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];

        $Sukses = "Y";
        $Pesan = "";

        if (validToken($token, $iduser)) {
            $CI->db->trans_start();

            $master = [];
            $tabel = "t_stoksaldoakhirspg";
            $tabeldet = "t_stokspgdet";

            //cek apakah ada pembelian yang statusnya masih O 
            $dtbefore = $CI->db->query("select * from $tabel where idsales_asdivisi='$iduser' and status='O' and isdeleted=0");
            if ($dtbefore->num_rows() == 0 || $mode == "posting") {

                if ($action == "add") {
                    // $CI->db->trans_begin();
                    $cek1 = cekInputanStok($temp_idcheckin, "saldoakhir");
                    //   print_r($cek1);
                    $Sukses = $cek1["Sukses"];
                    $Pesan = $cek1["Pesan"];
                    $temp_id = $cek1["temp_id"];
                    // $CI->db->trans_commit();
                }

                if ($Sukses == "Y") {
                    $master["tabel"]    = $tabel;
                    $master["tabeldet"] = $tabeldet;
                    $master["controller"] = "Saldoakhir";

                    $level  = $infoLog["leveluser"];
                    $idtoko = $infoLog["idtoko"];

                    $master        = $master;
                    $items         = ieMasterSaldoAkhir($level, $idtoko, $iduser);
                    // $mode          = "simpan";
                    $idsales_asdivisi  = $iduser;

                    $this->load->model("hq/Model_saldoakhir");
                    $hasil         = $this->Model_saldoakhir->saveMasterSaldoAkhirBackdate($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko, "android");
                    if ($mode == "simpan") {
                        // echo "-4";
                        // $this->Model_saldoakhir->loaddetail($master,$temp_id);
                    }
                    $Pesan = "Berhasil";
                } else {
                    $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan);
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Input Stok status Open, Mohon Selesaikan Dahulu");
            }
            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDataStokAkhir()
    {
        $CI = &get_instance();

        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan   = $this->input->post("bulan");
        $tahun   = $this->input->post("tahun");
        $rows = [];

        if (validToken($token, $iduser)) {

            $kondisi = ["a.isdeleted" => 0, "YEAR(a.created)" => $tahun, "MONTH(a.created)" => $bulan, "a.idsales_asdivisi" => $iduser];
            $CI->db->select("a.*,b.nama as toko, c.stokakhir as stokakhir, d.nama as barang");
            $CI->db->from("t_stokawalspg a");
            $CI->db->join("m_toko b", "a.idpelanggan=b.id", "left");
            $CI->db->join("t_stokspgdet c", "a.temp_id=c.temp_id", "left");
            $CI->db->join("m_barang d", "c.idbarang=d.id", "left");
            $CI->db->where($kondisi);
            $CI->db->order_by("a.created", "desc");

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];
                $row["id"] = $q->id;
                $row["nobukti"] = $q->nobukti;
                $row["tanggal"] = tglX2Indonesia($q->tglinvoice);
                $row["pelanggan"] = $q->toko;
                $row["temp_id"] = $q->temp_id;
                $row["foto"]     = $q->foto;
                $row["stokakhir"]     = $q->stokakhir;
                $row["barang"]     = $q->barang;
                $row["status"] = $q->status;
                $row["ytsdhsetor"] = $q->ytsdhsetor;
                $row["grandtotal"] = convMoneyCustom($q->grandtotal, 0);
                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function getDataPenjualanSales()
    {
        $CI = &get_instance();

        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan   = $this->input->post("bulan");
        $tahun   = $this->input->post("tahun");
        $rows = [];

        if (validToken($token, $iduser)) {

            $kondisi = ["a.isdeleted" => 0, "YEAR(a.created)" => $tahun, "MONTH(a.created)" => $bulan, "a.idsales_asdivisi" => $iduser];
            $CI->db->select("a.*,b.nama as toko, c.stokakhir as stokakhir, d.nama as barang");
            $CI->db->from("t_stokawalspg a");
            $CI->db->join("m_toko b", "a.idpelanggan=b.id", "left");
            $CI->db->join("t_stokspgdet c", "a.temp_id=c.temp_id", "left");
            $CI->db->join("m_barang d", "c.idbarang=d.id", "left");
            $CI->db->where($kondisi);
            $CI->db->order_by("a.created", "desc");

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];
                $row["id"] = $q->id;
                $row["nobukti"] = $q->nobukti;
                $row["tanggal"] = tglX2Indonesia($q->tglinvoice);
                $row["pelanggan"] = $q->toko;
                $row["temp_id"] = $q->temp_id;
                $row["foto"]     = $q->foto;
                $row["stokakhir"]     = $q->stokakhir;
                $row["barang"]     = $q->barang;
                $row["status"] = $q->status;
                $row["ytsdhsetor"] = $q->ytsdhsetor;
                $row["grandtotal"] = convMoneyCustom($q->grandtotal, 0);
                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function getDataReportPenjualanSales()
    {
        $CI = &get_instance();

        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan   = $this->input->post("bulan");
        $tahun   = $this->input->post("tahun");
        $rows = [];

        if (validToken($token, $iduser)) {

            $kondisi = ["a.isdeleted" => 0, "YEAR(a.created)" => $tahun, "MONTH(a.created)" => $bulan, "a.idsales_asdivisi" => $iduser];
            $CI->db->select("a.*,b.nama as toko, c.penjualan as penjualan, d.nama as barang");
            $CI->db->from("t_stokawalspg a");
            $CI->db->join("m_toko b", "a.idpelanggan=b.id", "left");
            $CI->db->join("t_stokspgdet c", "a.temp_id=c.temp_id", "left");
            $CI->db->join("m_barang d", "c.idbarang=d.id", "left");
            $CI->db->where($kondisi);
            $CI->db->order_by("a.created", "desc");

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];
                $row["id"] = $q->id;
                $row["nobukti"] = $q->nobukti;
                $row["tanggal"] = tglX2Indonesia($q->tglinvoice);
                $row["pelanggan"] = $q->toko;
                $row["temp_id"] = $q->temp_id;
                $row["foto"]     = $q->foto;
                $row["penjualan"]     = $q->penjualan;
                $row["barang"]     = $q->barang;
                $row["status"] = $q->status;
                $row["ytsdhsetor"] = $q->ytsdhsetor;
                $row["grandtotal"] = convMoneyCustom($q->grandtotal, 0);
                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function getDetailSaldoAkhir()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $temp_id = $this->input->post("temp_id");
        $rows = [];

        if (validToken($token, $iduser)) {


            $CI->db->select("a.*,ifnull(a.stokakhir,0) as stokakhirconv,h.status,b.nama as produk");
            $CI->db->from("t_stokspgdet a");
            $CI->db->join("m_barang b", "a.idbarang=b.id", "left");
            $CI->db->join("t_stoksaldoakhirspg h", "a.temp_id=h.temp_id", "left");


            $kondisi = ["a.temp_id" => $temp_id, "a.isdeleted" => "0","h.isdeleted"=>"0"];
            $CI->db->where($kondisi);

            $que = $CI->db->get()->result();

            // echo $this->db->last_query();




            foreach ($que as $q) {
                $row = [];
                $row["id"]       = $q->id;
                $row["temp_id"]  = $q->temp_id;
                $row["produk"]   = $q->produk;
                $row["stokakhir"] = $q->stokakhirconv;
                $row["idbarang"] = $q->idbarang;
                $row["idM7"] = $q->id;


                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function hapusDataSaldoAkhir()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "Y") {
                $tabelmaster      = "t_stoksaldoakhirspg";
                $tabeldetail      = "t_stokspgdet";
                $syarathapus      = [];
                $id               = $this->input->post("id");
                $temp_id          = $this->input->post("temp_id");


                $this->load->model("hq/Model_saldoakhir");
                $hasil = $this->Model_saldoakhir->hpsM7($tabelmaster, $tabeldetail, $syarathapus, $id, $temp_id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function hapusDataSaldoAkhirBackdate()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            $tabelmaster      = "t_stoksaldoakhirspg";
            $tabeldetail      = "t_stokspgdet";
            $syarathapus      = [];
            $id               = $this->input->post("id");

            $this->load->model("hq/Model_saldoakhir");
            $hasil = $this->Model_saldoakhir->hpsM7($tabelmaster, $syarathapus, $id, $iduser);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveDetailSaldoAkhir()
    {

        $CI       = &get_instance();
        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $action   = $this->input->post("action");
        $idm7     = $this->input->post("idM7");
        $mode     = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in == "Y") {
                $master = [];
                $tabel = "t_stoksaldoakhirspg";
                $tabeldet = "t_stokspgdet";

                $master["tabel"]    = $tabel;
                $master["tabeldet"] = $tabeldet;
                $master["controller"] = "Stokakhir";

                $master        = $master;
                $items         = ieDetailSaldoAkhir();
                $mode          = "simpan";

                $this->load->model("hq/Model_saldoakhir");
                $hasil         = $this->Model_saldoakhir->savedetail($master, $items, $temp_id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function saveDetailSaldoAkhirBackdate()
    {

        $CI       = &get_instance();
        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $action   = $this->input->post("action");
        $idm7     = $this->input->post("idM7");
        $mode     = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = $this->input->post('temp_idcheckin');
        // $infoLog         = infoLog($temp_idcheckin, $iduser);
        // $status_check_in = $infoLog["status_check_in"];
        // $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {

            $master = [];
            $tabel = "t_stoksaldoakhirspg";
            $tabeldet = "t_stokspgdet";

            $master["tabel"]    = $tabel;
            $master["tabeldet"] = $tabeldet;
            $master["controller"] = "SaldoAkhir";
            $master["temp_idcheckin"] = $temp_idcheckin;

            $master        = $master;
            $items         = ieDetailSaldoAkhir();
            $mode          = "simpan";

            $this->load->model("hq/Model_saldoakhir");
            $hasil         = $this->Model_saldoakhir->savedetailbackdate($master, $items, $temp_id, $iduser);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDetailInputHargaKompetitor()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $temp_id = $this->input->post("temp_id");
        $rows = [];

        if (validToken($token, $iduser)) {


            $CI->db->select("a.*,concat(b.kode,' # ',b.nama) as namabarang,ifnull(e.harga,'0') as hargabeli,c.satuan,h.status,d.nama as jenisproduk");
            $CI->db->from("t_inputhargakompetitordet a");
            $CI->db->join("m_produkkompetitor b", "a.idbarang=b.id", "left");
            $CI->db->join("t_inputhargakalbe h", "a.temp_id=h.temp_id", "left");
            $CI->db->join("m_satuanbarang c", "b.idsatuan=c.id", "left");
            $CI->db->join("m_jenisproduk d", "a.idjenisproduk=d.id", "left");

            $CI->db->join("(select a.*,concat(b.kode,' - ',b.nama) as namanya from
                              hargabelibarang a
                              left join m_suplier b on a.idsuplier=b.id
                              where a.ypakai='Y' ) 
                              e", "e.idbarang=a.idbarang ", "left");
            $kondisi = ["a.temp_id" => $temp_id, "a.isdeleted" => "0"];
            $CI->db->where($kondisi);

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];

                $row["id"]      = $q->id;
                $row["barang"]  = $q->namabarang;
                $row["qty"]     = convMoneyCustom($q->qty, 0);
                $row["harga"]   = convMoneyCustom($q->harga, 0);
                $row["total"]   = convMoneyCustom($q->total, 0);
                $row["jenisproduk"]   =$q->jenisproduk;

                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDetailInputHargaKalbe()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $temp_id = $this->input->post("temp_id");
        $rows = [];

        if (validToken($token, $iduser)) {


            $CI->db->select("a.*,concat(b.kode,' # ',b.nama) as namabarang,ifnull(e.harga,'0') as hargabeli,c.satuan,h.status,d.nama as jenisproduk");
            $CI->db->from("t_inputhargakalbedet a");
            $CI->db->join("m_barang b", "a.idbarang=b.id", "left");
            $CI->db->join("t_inputhargakalbe h", "a.temp_id=h.temp_id", "left");
            $CI->db->join("m_satuanbarang c", "b.idsatuan=c.id", "left");
            $CI->db->join("m_jenisproduk d", "a.idjenisproduk=d.id", "left");

            $CI->db->join("(select a.*,concat(b.kode,' - ',b.nama) as namanya from
                              hargabelibarang a
                              left join m_suplier b on a.idsuplier=b.id
                              where a.ypakai='Y' ) 
                              e", "e.idbarang=a.idbarang ", "left");
            $kondisi = ["a.temp_id" => $temp_id, "a.isdeleted" => "0"];
            $CI->db->where($kondisi);

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];

                $row["id"]      = $q->id;
                $row["barang"]  = $q->namabarang;
                $row["qty"]     = convMoneyCustom($q->qty, 0);
                $row["harga"]   = convMoneyCustom($q->harga, 0);
                $row["total"]   = convMoneyCustom($q->total, 0);
                $row["jenisproduk"]   =$q->jenisproduk;

                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDetailInputPO()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $temp_id = $this->input->post("temp_id");
        $rows = [];

        if (validToken($token, $iduser)) {


            $CI->db->select("a.*,concat(b.kode,' # ',b.nama) as namabarang,ifnull(e.harga,'0') as hargabeli,c.satuan,h.status");
            $CI->db->from("t_inputpodet a");
            $CI->db->join("m_barang b", "a.idbarang=b.id", "left");
            $CI->db->join("t_inputpo h", "a.temp_id=h.temp_id", "left");
            $CI->db->join("m_satuanbarang c", "b.idsatuan=c.id", "left");

            $CI->db->join("(select a.*,concat(b.kode,' - ',b.nama) as namanya from
                              hargabelibarang a
                              left join m_suplier b on a.idsuplier=b.id
                              where a.ypakai='Y' ) 
                              e", "e.idbarang=a.idbarang ", "left");
            $kondisi = ["a.temp_id" => $temp_id, "a.isdeleted" => "0"];
            $CI->db->where($kondisi);

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];

                $row["id"]      = $q->id;
                $row["barang"]  = $q->namabarang;
                $row["qty"]     = convMoneyCustom($q->qty, 0);
                $row["harga"]   = convMoneyCustom($q->harga, 0);
                $row["total"]   = convMoneyCustom($q->total, 0);

                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function hapusDataInputPO()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "Y" && $typeToko == "TOKO") {
                $tabelmaster      = "t_inputpo";
                $tabeldetail      = "t_inputpodet";
                $syarathapus      = [];
                $id               = $this->input->post("id");

                $this->load->model("hq/Model_inputpo");
                $hasil = $this->Model_inputpo->hpsM7($tabelmaster, $syarathapus, $id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
        ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function hapusDataInputHargaKompetitor()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "Y" && $typeToko == "TOKO") {
                $tabelmaster      = "t_inputhargakompetitor";
                $tabeldetail      = "t_inputhargakompetitordet";
                $syarathapus      = [];
                $id               = $this->input->post("id");

                $this->load->model("hq/Model_inputhargakompetitor");
                $hasil = $this->Model_inputhargakompetitor->hpsM7($tabelmaster, $syarathapus, $id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
        ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function hapusDataInputHargaKalbe()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "Y" && $typeToko == "TOKO") {
                $tabelmaster      = "t_inputhargakalbe";
                $tabeldetail      = "t_inputhargakalbedet";
                $syarathapus      = [];
                $id               = $this->input->post("id");

                $this->load->model("hq/Model_inputhargakalbe");
                $hasil = $this->Model_inputhargakalbe->hpsM7($tabelmaster, $syarathapus, $id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
        ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function hapusDetailInputPO()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "Y" && $typeToko == "TOKO") {
                $tabelmaster      = "t_inputpo";
                $tabeldetail      = "t_inputpodet";
                $syarathapus      = [];
                $id               = $this->input->post("id");
                $temp_id          = $this->input->post("temp_id");

                $this->load->model("hq/Model_inputpo");
                $hasil = $this->Model_inputpo->hapusdetail($tabeldetail, $tabelmaster, $syarathapus, $id, $temp_id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Distributor");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    
    public function saveDetailInputHargaKompetitor()
    {

        $CI       = &get_instance();
        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $action   = $this->input->post("action");
        $idm7     = $this->input->post("idM7");
        $mode     = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in == "Y" && $typeToko == "TOKO") {
                $master = [];
                $tabel = "t_inputhargakompetitor";
                $tabeldet = "t_inputhargakompetitordet";

                $master["tabel"]    = $tabel;
                $master["tabeldet"] = $tabeldet;
                $master["controller"] = "Inputhargakompetitor";

                $master        = $master;
                $items         = ieDetailinputHargaKompetitor();
                $mode          = "simpan";

                $this->load->model("hq/Model_inputhargakompetitor");
                $hasil         = $this->Model_inputhargakompetitor->savedetail($master, $items, $temp_id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Distributor");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveDetailInputHargaKalbe()
    {

        $CI       = &get_instance();
        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $action   = $this->input->post("action");
        $idm7     = $this->input->post("idM7");
        $mode     = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in == "Y" && $typeToko == "TOKO") {
                $master = [];
                $tabel = "t_inputhargakalbe";
                $tabeldet = "t_inputhargakalbedet";

                $master["tabel"]    = $tabel;
                $master["tabeldet"] = $tabeldet;
                $master["controller"] = "Inputhargakalbe";

                $master        = $master;
                $items         = ieDetailinputHargaKalbe();
                $mode          = "simpan";

                $this->load->model("hq/Model_inputhargakalbe");
                $hasil         = $this->Model_inputhargakalbe->savedetail($master, $items, $temp_id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Distributor");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveDetailInputPO()
    {

        $CI       = &get_instance();
        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $action   = $this->input->post("action");
        $idm7     = $this->input->post("idM7");
        $mode     = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in == "Y" && $typeToko == "TOKO") {
                $master = [];
                $tabel = "t_inputpo";
                $tabeldet = "t_inputpodet";

                $master["tabel"]    = $tabel;
                $master["tabeldet"] = $tabeldet;
                $master["controller"] = "Inputpo";

                $master        = $master;
                $items         = ieDetailinputpo();
                $mode          = "simpan";

                $this->load->model("hq/Model_inputpo");
                $hasil         = $this->Model_inputpo->savedetail($master, $items, $temp_id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Distributor");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveMasterInputHargaKompetitor()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            $CI->db->trans_start();
            if ($status_check_in == "Y" && $typeToko == "TOKO") {
                $master = [];
                $tabel = "t_inputhargakompetitor";
                $tabeldet = "t_inputhargakompetitordet";

                //cek apakah ada pembelian yang statusnya masih O 
                $dtbefore = $CI->db->query("select * from $tabel where idsales_asdivisi='$iduser' and status='O' and isdeleted=0");
                if ($dtbefore->num_rows() == 0 || $mode == "posting") {

                    if ($action == "add") {
                        $temp_id       = cek_id();
                    }

                    $master["tabel"]    = $tabel;
                    $master["tabeldet"] = $tabeldet;

                    $level  = $infoLog["leveluser"];
                    $idtoko = $infoLog["idtoko"];

                    $master        = $master;
                    $items         = ieMasterinputHargaKompetitor($level, $idtoko, $iduser);
                    // $mode          = "simpan";
                    $idsales_asdivisi  = $iduser;

                    $this->load->model("hq/Model_inputhargakompetitor");
                    $hasil         = $this->Model_inputhargakompetitor->savemaster($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko, "android");
                } else {
                    $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Input Harga Produk Kompetitor status Open, Mohon Selesaikan Dahulu");
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }

            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveMasterInputHargaKalbe()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            $CI->db->trans_start();
            if ($status_check_in == "Y" && $typeToko == "TOKO") {
                $master = [];
                $tabel = "t_inputhargakalbe";
                $tabeldet = "t_inputhargakalbedet";

                //cek apakah ada pembelian yang statusnya masih O 
                $dtbefore = $CI->db->query("select * from $tabel where idsales_asdivisi='$iduser' and status='O' and isdeleted=0");
                if ($dtbefore->num_rows() == 0 || $mode == "posting") {

                    if ($action == "add") {
                        $temp_id       = cek_id();
                    }

                    $master["tabel"]    = $tabel;
                    $master["tabeldet"] = $tabeldet;

                    $level  = $infoLog["leveluser"];
                    $idtoko = $infoLog["idtoko"];

                    $master        = $master;
                    $items         = ieMasterinputHargaKalbe($level, $idtoko, $iduser);
                    // $mode          = "simpan";
                    $idsales_asdivisi  = $iduser;

                    $this->load->model("hq/Model_inputhargakalbe");
                    $hasil         = $this->Model_inputhargakalbe->savemaster($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko, "android");
                } else {
                    $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Input Harga Produk Kalbe status Open, Mohon Selesaikan Dahulu");
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }

            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveMasterInputPO()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            $CI->db->trans_start();
            if ($status_check_in == "Y" && $typeToko == "TOKO") {
                $master = [];
                $tabel = "t_inputpo";
                $tabeldet = "t_inputpodet";

                //cek apakah ada pembelian yang statusnya masih O 
                $dtbefore = $CI->db->query("select * from $tabel where idsales_asdivisi='$iduser' and status='O' and isdeleted=0");
                if ($dtbefore->num_rows() == 0 || $mode == "posting") {

                    if ($action == "add") {
                        $temp_id       = cek_id();
                    }

                    $master["tabel"]    = $tabel;
                    $master["tabeldet"] = $tabeldet;

                    $level  = $infoLog["leveluser"];
                    $idtoko = $infoLog["idtoko"];

                    $master        = $master;
                    $items         = ieMasterinputpo($level, $idtoko, $iduser);
                    // $mode          = "simpan";
                    $idsales_asdivisi  = $iduser;

                    $this->load->model("hq/Model_inputpo");
                    $hasil         = $this->Model_inputpo->savemaster($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko, "android");
                } else {
                    $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Input PO status Open, Mohon Selesaikan Dahulu");
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }

            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDataInputHargaKompetitor()
    {
        $CI = &get_instance();

        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan   = $this->input->post("bulan");
        $tahun   = $this->input->post("tahun");
        $rows = [];

        if (validToken($token, $iduser)) {

            $kondisi = ["a.isdeleted" => 0, "YEAR(a.created)" => $tahun, "MONTH(a.created)" => $bulan, "a.idsales_asdivisi" => $iduser];
            $CI->db->select("a.*,b.nama as toko");
            $CI->db->from("t_inputhargakompetitor a");
            $CI->db->join("m_toko b", "a.idpelanggan=b.id", "left");
            $CI->db->where($kondisi);
            $CI->db->order_by("a.created", "desc");

            $que = $CI->db->get()->result();

            foreach ($que as $q) {
                $row = [];
                $row["id"] = $q->id;
                $row["nobukti"] = $q->nobukti;
                $row["tanggal"] = tglX2Indonesia($q->tglinvoice);
                $row["pelanggan"] = $q->toko;
                $row["temp_id"] = $q->temp_id;
                $row["foto"]     = $q->foto;
                $row["status"] = $q->status;
                $row["ytsdhsetor"] = $q->ytsdhsetor;
                $row["grandtotal"] = convMoneyCustom($q->grandtotal, 0);
                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDataInputHargaKalbe()
    {
        $CI = &get_instance();

        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan   = $this->input->post("bulan");
        $tahun   = $this->input->post("tahun");
        $rows = [];

        if (validToken($token, $iduser)) {

            $kondisi = ["a.isdeleted" => 0, "YEAR(a.created)" => $tahun, "MONTH(a.created)" => $bulan, "a.idsales_asdivisi" => $iduser];
            $CI->db->select("a.*,b.nama as toko");
            $CI->db->from("t_inputhargakalbe a");
            $CI->db->join("m_toko b", "a.idpelanggan=b.id", "left");
            $CI->db->where($kondisi);
            $CI->db->order_by("a.created", "desc");

            $que = $CI->db->get()->result();

            foreach ($que as $q) {
                $row = [];
                $row["id"] = $q->id;
                $row["nobukti"] = $q->nobukti;
                $row["tanggal"] = tglX2Indonesia($q->tglinvoice);
                $row["pelanggan"] = $q->toko;
                $row["temp_id"] = $q->temp_id;
                $row["foto"]     = $q->foto;
                $row["status"] = $q->status;
                $row["ytsdhsetor"] = $q->ytsdhsetor;
                $row["grandtotal"] = convMoneyCustom($q->grandtotal, 0);
                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDataInputPO()
    {
        $CI = &get_instance();

        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan   = $this->input->post("bulan");
        $tahun   = $this->input->post("tahun");
        $rows = [];

        if (validToken($token, $iduser)) {

            $kondisi = ["a.isdeleted" => 0, "YEAR(a.created)" => $tahun, "MONTH(a.created)" => $bulan, "a.idsales_asdivisi" => $iduser];
            $CI->db->select("a.*,b.nama as toko");
            $CI->db->from("t_inputpo a");
            $CI->db->join("m_toko b", "a.idpelanggan=b.id", "left");
            $CI->db->where($kondisi);
            $CI->db->order_by("a.created", "desc");

            $que = $CI->db->get()->result();

            foreach ($que as $q) {
                $row = [];
                $row["id"] = $q->id;
                $row["nobukti"] = $q->nobukti;
                $row["tanggal"] = tglX2Indonesia($q->tglinvoice);
                $row["pelanggan"] = $q->toko;
                $row["temp_id"] = $q->temp_id;
                $row["foto"]     = $q->foto;
                $row["status"] = $q->status;
                $row["ytsdhsetor"] = $q->ytsdhsetor;
                $row["grandtotal"] = convMoneyCustom($q->grandtotal, 0);
                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDetailInputPenjualanSales()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $temp_id = $this->input->post("temp_id");
        $rows = [];

        if (validToken($token, $iduser)) {


            $CI->db->select("a.*,concat(b.kode,' # ',b.nama) as namabarang,ifnull(e.harga,'0') as hargabeli,c.satuan,h.status");
            $CI->db->from("t_inputpenjualansalesdet a");
            $CI->db->join("m_barang b", "a.idbarang=b.id", "left");
            $CI->db->join("t_inputpenjualansales h", "a.temp_id=h.temp_id", "left");
            $CI->db->join("m_satuanbarang c", "b.idsatuan=c.id", "left");

            $CI->db->join("(select a.*,concat(b.kode,' - ',b.nama) as namanya from
                              hargabelibarang a
                              left join m_suplier b on a.idsuplier=b.id
                              where a.ypakai='Y' ) 
                              e", "e.idbarang=a.idbarang ", "left");
            $kondisi = ["a.temp_id" => $temp_id, "a.isdeleted" => "0"];
            $CI->db->where($kondisi);

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];

                $row["id"]      = $q->id;
                $row["barang"]  = $q->namabarang;
                $row["qty"]     = convMoneyCustom($q->qty, 0);
                $row["harga"]   = convMoneyCustom($q->harga, 0);
                $row["total"]   = convMoneyCustom($q->total, 0);

                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function hapusDataInputPenjualanSales()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "Y" && $typeToko == "TOKO") {
                $tabelmaster      = "t_inputpenjualansales";
                $tabeldetail      = "t_inputpenjualansalesdet";
                $syarathapus      = [];
                $id               = $this->input->post("id");

                $this->load->model("hq/Model_inputpenjualansales");
                $hasil = $this->Model_inputpenjualansales->hpsM7($tabelmaster, $syarathapus, $id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function hapusDetailInputPenjualanSales()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "Y" && $typeToko == "TOKO") {
                $tabelmaster      = "t_inputpenjualansales";
                $tabeldetail      = "t_inputpenjualansalesdet";
                $syarathapus      = [];
                $id               = $this->input->post("id");
                $temp_id          = $this->input->post("temp_id");

                $this->load->model("hq/Model_inputpenjualansales");
                $hasil = $this->Model_inputpenjualansales->hapusdetail($tabeldetail, $tabelmaster, $syarathapus, $id, $temp_id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Distributor");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveDetailInputPenjualanSales()
    {

        $CI       = &get_instance();
        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $action   = $this->input->post("action");
        $idm7     = $this->input->post("idM7");
        $mode     = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in == "Y" && $typeToko == "TOKO") {
                $master = [];
                $tabel = "t_inputpenjualansales";
                $tabeldet = "t_inputpenjualansalesdet";

                $master["tabel"]    = $tabel;
                $master["tabeldet"] = $tabeldet;
                $master["controller"] = "Inputpenjualansales";
                $master["temp_idcheckin"] = $temp_idcheckin;

                $master        = $master;
                $items         = ieDetailinputpenjualansales();
                $mode          = "simpan";

                $this->load->model("hq/Model_inputpenjualansales");
                $hasil         = $this->Model_inputpenjualansales->savedetail($master, $items, $temp_id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Distributor");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function saveMasterInputPenjualanSales()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            $CI->db->trans_start();
            if ($status_check_in == "Y" && $typeToko == "TOKO") {
                $master = [];
                $tabel = "t_inputpenjualansales";
                $tabeldet = "t_inputpenjualansalesdet";

                //cek apakah ada pembelian yang statusnya masih O 
                $dtbefore = $CI->db->query("select * from $tabel where idsales_asdivisi='$iduser' and status='O' and isdeleted=0");
                if ($dtbefore->num_rows() == 0 || $mode == "posting") {

                    if ($action == "add") {
                        $temp_id       = cek_id();
                    }

                    $master["tabel"]    = $tabel;
                    $master["tabeldet"] = $tabeldet;

                    $level  = $infoLog["leveluser"];
                    $idtoko = $infoLog["idtoko"];

                    $master        = $master;
                    $items         = ieMasterinputpenjualansales($level, $idtoko, $iduser);
                    // $mode          = "simpan";
                    $idsales_asdivisi  = $iduser;

                    $this->load->model("hq/Model_inputpenjualansales");
                    $hasil         = $this->Model_inputpenjualansales->savemaster($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko, "android");
                } else {
                    $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Input PO status Open, Mohon Selesaikan Dahulu");
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }

            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDataInputPenjualanSales()
    {
        $CI = &get_instance();

        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan   = $this->input->post("bulan");
        $tahun   = $this->input->post("tahun");
        $rows = [];

        if (validToken($token, $iduser)) {

            $kondisi = ["a.isdeleted" => 0, "YEAR(a.created)" => $tahun, "MONTH(a.created)" => $bulan, "a.idsales_asdivisi" => $iduser];
            $CI->db->select("a.*,b.nama as toko");
            $CI->db->from("t_inputpenjualansales a");
            $CI->db->join("m_toko b", "a.idpelanggan=b.id", "left");
            $CI->db->where($kondisi);
            $CI->db->order_by("a.created", "desc");

            $que = $CI->db->get()->result();

            foreach ($que as $q) {
                $row = [];
                $row["id"] = $q->id;
                $row["nobukti"] = $q->nobukti;
                $row["tanggal"] = tglX2Indonesia($q->tglinvoice);
                $row["pelanggan"] = $q->toko;
                $row["temp_id"] = $q->temp_id;
                $row["foto"]     = $q->foto;
                $row["status"] = $q->status;
                $row["ytsdhsetor"] = $q->ytsdhsetor;
                $row["grandtotal"] = convMoneyCustom($q->grandtotal, 0);
                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    //  end penjualan sales

    //for Update Harga
    public function getDataUpdateHarga()
    {
        $CI = &get_instance();

        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan   = $this->input->post("bulan");
        $tahun   = $this->input->post("tahun");
        $rows = [];

        if (validToken($token, $iduser)) {

            $kondisi = ["a.isdeleted" => 0, "YEAR(a.created)" => $tahun, "MONTH(a.created)" => $bulan, "a.idsales_asdivisi" => $iduser];
            $CI->db->select("a.*,b.nama as toko");
            $CI->db->from("t_updateharga a");
            $CI->db->join("m_toko b", "a.idpelanggan=b.id", "left");
            $CI->db->where($kondisi);
            $CI->db->order_by("a.created", "desc");

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];
                $row["id"] = $q->id;
                $row["nobukti"] = $q->nobukti;
                $row["tanggal"] = tglX2Indonesia($q->tglinvoice);
                $row["pelanggan"] = $q->toko;
                $row["temp_id"] = $q->temp_id;
                $row["foto"]     = $q->foto;
                $row["status"] = $q->status;
                $row["ytsdhsetor"] = $q->ytsdhsetor;
                $row["grandtotal"] = convMoneyCustom($q->grandtotal, 0);
                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function saveMasterUpdateHarga()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            $CI->db->trans_start();
            if ($status_check_in == "Y" && $typeToko == "TOKO") {
                $master = [];
                $tabel = "t_updateharga";
                $tabeldet = "t_updatehargadet";

                //cek apakah ada pembelian yang statusnya masih O 
                $dtbefore = $CI->db->query("select * from $tabel where idsales_asdivisi='$iduser' and status='O' and isdeleted=0");
                if ($dtbefore->num_rows() == 0 || $mode == "posting") {

                    if ($action == "add") {
                        // $CI->db->trans_begin();
                        $temp_id       = cek_id();
                        // $CI->db->trans_commit();
                    }

                    $master["tabel"]    = $tabel;
                    $master["tabeldet"] = $tabeldet;
                    $master["controller"] = "Updateharga";

                    $level  = $infoLog["leveluser"];
                    $idtoko = $infoLog["idtoko"];

                    $master        = $master;
                    $items         = ieMasterupdateharga($level, $idtoko, $iduser);
                    // $mode          = "simpan";
                    $idsales_asdivisi  = $iduser;

                    $this->load->model("hq/Model_updateharga");
                    $hasil         = $this->Model_updateharga->savemaster($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko, "android");
                    if ($mode == "simpan") {
                        // echo "-4";
                        $this->Model_updateharga->loaddetail($master, $temp_id);
                    }
                } else {
                    $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Input Stok status Open, Mohon Selesaikan Dahulu");
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }

            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDetailUpdateHarga()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $temp_id = $this->input->post("temp_id");
        $rows = [];

        if (validToken($token, $iduser)) {




            $CI->db->select("a.*,b.nama as namabarang,h.status");
            $CI->db->from("t_updatehargadet a");
            $CI->db->join("m_barang b", "a.idbarang=b.id", "left");
            $CI->db->join("t_updateharga h", "a.temp_id=h.temp_id", "left");


            $kondisi = ["a.temp_id" => $temp_id, "a.isdeleted" => "0"];
            $CI->db->where($kondisi);

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];
                $row["id"]       = $q->id;
                $row["temp_id"]  = $q->temp_id;
                $row["namabarang"] = $q->namabarang;
                $row["hargarbp"] = convMoneyCustom($q->hargarbp, 0);
                $row["hargacbp"] = convMoneyCustom($q->hargacbp, 0);
                $row["competitor1"] = $q->competitor1;
                $row["hargacbp_competitor1"] = convMoneyCustom($q->hargacbp_competitor1, 0);
                $row["competitor2"] = $q->competitor2;
                $row["hargacbp_competitor2"] = convMoneyCustom($q->hargacbp_competitor2, 0);
                $row["competitor3"] = $q->competitor3;
                $row["hargacbp_competitor3"] = convMoneyCustom($q->hargacbp_competitor3, 0);
                $row["competitor4"] = $q->competitor4;
                $row["hargacbp_competitor4"] = convMoneyCustom($q->hargacbp_competitor4, 0);


                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function hapusDataUpdateHarga()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "Y" && $typeToko == "TOKO") {
                $tabelmaster      = "t_inputstok";
                $tabeldetail      = "t_inputstokdet";
                $syarathapus      = [];
                $id               = $this->input->post("id");

                $this->load->model("hq/Model_inputstok");
                $hasil = $this->Model_inputstok->hpsM7($tabelmaster, $syarathapus, $id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveDetailUpdateHarga()
    {

        $CI       = &get_instance();
        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $action   = $this->input->post("action");
        $idm7     = $this->input->post("idM7");
        $mode     = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in == "Y") {
                $master = [];
                $tabel = "t_updateharga";
                $tabeldet = "t_updatehargadet";

                $master["tabel"]    = $tabel;
                $master["tabeldet"] = $tabeldet;
                $master["id_name"] = "idM7";
                $master["controller"] = "Updateharga";

                $master        = $master;
                $items         = ieDetailUpdateHarga();
                $mode          = "simpan";

                $this->load->model("hq/Model_updateharga");
                $hasil         = $this->Model_updateharga->savedetail($master, $items, $temp_id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    //End Update Harga

    //INPUT IJIN 
    public function getDataInputIjin()
    {
        $CI = &get_instance();

        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan   = $this->input->post("bulan");
        $tahun   = $this->input->post("tahun");
        $rows = [];

        if (validToken($token, $iduser)) {

            $kondisi = ["a.isdeleted" => 0, "YEAR(a.created)" => $tahun, "MONTH(a.created)" => $bulan, "a.idsales_asdivisi" => $iduser];
            $CI->db->select("a.*,ifnull(a.foto,'') as foto ,ifnull(a.ket,'') as ket ,ifnull(b.nama,'') as ijin");
            $CI->db->from("t_inputijin a");
            $CI->db->join("m_ijin b", "a.idijin=b.id", "left");
            $CI->db->where($kondisi);
            $CI->db->order_by("a.created", "desc");

            $que = $CI->db->get()->result();

            foreach ($que as $q) {
                $row = [];
                $row["id"]     = $q->id;
                $row["nobukti"] = $q->nobukti;
                $row["tglinvoice"] = tglX2Indonesia($q->tglinvoice);
                $row["ijin"]    = ($q->ijin == "null") ? "" : $q->ijin;
                $row["idijin"]  = $q->idijin;
                $row["ket"]     = ($q->ket == "null") ? "" : $q->ket;
                $row["temp_id"] = $q->temp_id;
                $row["foto"]    = ($q->foto == "null") ? "" : $q->foto;
                $row["status"]  = $q->status;
                $rows[]         = $row;
            }

            //hitung akumulasi ijin dalam 1 tahun 
            $jmlsakit = $this->db->query("select id from t_inputijin where idsales_asdivisi='$iduser' and idijin=1 and isdeleted=0 and status='C' and year(tglinvoice)='$tahun'")->num_rows();
            $jmlcuti  = $this->db->query("select id from t_inputijin where idsales_asdivisi='$iduser' and idijin=2 and isdeleted=0 and status='C' and year(tglinvoice)='$tahun'")->num_rows();
            $jmlijin  = $this->db->query("select id from t_inputijin where idsales_asdivisi='$iduser' and idijin=3 and isdeleted=0 and status='C' and year(tglinvoice)='$tahun'")->num_rows();
            $jmloff  = $this->db->query("select id from t_inputijin where idsales_asdivisi='$iduser' and idijin=4 and isdeleted=0 and status='C' and year(tglinvoice)='$tahun'")->num_rows();

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows, "jmlsakit" => "$jmlsakit", "jmlcuti" => "$jmlcuti", "jmlijin" => "$jmlijin","jmloff" => "$jmloff");
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveMasterInputIjin()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            $CI->db->trans_start();
            if ($status_check_in == "T") {
                $master = [];
                $tabel = "t_inputijin";
                // $tabeldet = "t_inputpenjualansalesdet";

                //cek apakah ada pembelian yang statusnya masih O 
                $kondisi = ($action == "add") ? " idsales_asdivisi='$iduser' " : " idsales_asdivisi='$iduser' and temp_id<>$temp_id ";
                $dtbefore = $CI->db->query("select * from $tabel where $kondisi and status='O' and isdeleted=0");
                if ($dtbefore->num_rows() == 0 || $mode == "posting") {

                    if ($action == "add") {
                        $temp_id       = cek_id();
                    }

                    $master["tabel"]    = $tabel;
                    $master["tabeldet"] = "";

                    $level  = $infoLog["leveluser"];

                    $master        = $master;
                    $items         = ieMasterInputIjin($level, $iduser);
                    // $mode          = "simpan";
                    $idsales_asdivisi  = $iduser;

                    $this->load->model("hq/Model_inputijin");
                    $hasil         = $this->Model_inputijin->savemaster($master, $items, $mode, $idsales_asdivisi, $temp_id, "android");
                } else {
                    $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Ijin status Open, Mohon Selesaikan Dahulu");
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Masih Check In");
            }

            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function updateMasterInputIjin()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];

        if (validToken($token, $iduser)) {
            $CI->db->trans_start();
            if ($status_check_in == "T") {
                $master = [];
                $tabel = "t_inputijin";
                // $tabeldet = "t_inputpenjualansalesdet";

                //cek apakah ada pembelian yang statusnya masih O 
                $kondisi = ($action == "add") ? " idsales_asdivisi='$iduser' " : " idsales_asdivisi='$iduser' and temp_id<>$temp_id ";
                $dtbefore = $CI->db->query("select * from $tabel where $kondisi and status='O' and isdeleted=0");
                if ($dtbefore->num_rows() == 0 || $mode == "posting") {

                    $data["idijin"] = $this->input->post("idijin");
                    $data["ket"] = $this->input->post("ket");
                    $data["status"] = "C";
                    if (empty($_FILES)) {
                        $data["foto"] = "";
                    } else {
                        foreach ($_FILES as $file) {
                            $target_dir = "assets/images/lampiran/";
                            $idcombine  =  "ijin_" . $temp_id . "_" . date("YmdHis");
                            $foto = $idcombine . '.png';
                            $target_file = $target_dir . $foto; // basename($file["name"]);
                            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

                            // Check if image file is a actual image or fake image
                            $check = getimagesize($file["tmp_name"]);
                            if ($check !== false) {
                                //   echo "- step2";
                                if (move_uploaded_file($file["tmp_name"], $target_file)) {
                                    $data["foto"]  = $foto;
                                    //   $message = "The file " . htmlspecialchars(basename($file["name"])) . " has been uploaded.";
                                } else {
                                    //   $message = "Sorry, there was an error uploading your file.";
                                }
                            } else {
                                // $message = "File is not an image.";
                            }
                        }
                    }


                    $this->db->where("temp_id", $temp_id);
                    $this->db->update("$tabel", $data);

                    $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil");
                } else {
                    $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Ijin status Open, Mohon Selesaikan Dahulu");
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Masih Check In");
            }

            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function postingMasterInputIjin()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];

        if (validToken($token, $iduser)) {
            $Sukses = "Y";
            $Pesan = "";
            $CI->db->trans_start();
            if ($status_check_in == "T") {
                $master = [];
                $tabel = "t_inputijin";
                // $tabeldet = "t_inputpenjualansalesdet";

                //cek apakah ada pembelian yang statusnya masih O 
                $kondisi = ($action == "add") ? " idsales_asdivisi='$iduser' " : " idsales_asdivisi='$iduser' and temp_id<>$temp_id ";
                $dtbefore = $CI->db->query("select * from $tabel where $kondisi and status='O' and isdeleted=0");
                if ($dtbefore->num_rows() == 0 || $mode == "posting") {


                    //cek apakah data sdh terisi ? 
                    $databukti = $this->db->query("select * from $tabel where temp_id=$temp_id and isdeleted=0");
                    if ($databukti->num_rows() > 0) {
                        $dtbukti = $databukti->row_array();
                        $idijin = $dtbukti["idijin"];
                        $foto = $dtbukti["foto"];
                        $ket = $dtbukti["ket"];

                        if ($Sukses == "Y") {
                            if ($idijin == "") {
                                $Sukses = "T";
                                $Pesan = "Jenis Ijin tidak boleh Kosong";
                            }
                        }


                        $data = "";
                        $this->db->where("temp_id", $temp_id);
                        $this->db->update("$tabel", $data);

                        $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan);
                    } else {
                        $hasil = array("Sukses" => "T", "Pesan" => "Data Tidak Ada/ Sdh Dihapus");
                    }
                } else {
                    $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Ijin status Open, Mohon Selesaikan Dahulu");
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Masih Check In");
            }

            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }


    public function hapusDataInputIjin()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "T") {
                $tabelmaster      = "t_inputijin";
                $tabeldetail      = "t_inputpenjualansalesdet";
                $syarathapus      = [];
                $id               = $this->input->post("id");

                $this->load->model("hq/Model_inputijin");
                $hasil = $this->Model_inputijin->hpsM7($tabelmaster, $syarathapus, $id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDataPenjualanHarian()
    {
        $CI = &get_instance();

        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan   = $this->input->post("bulan");
        $tahun   = $this->input->post("tahun");
        $rows = [];

        if (validToken($token, $iduser)) {

            $kondisi = ["a.isdeleted" => 0, "YEAR(a.created)" => $tahun, "MONTH(a.created)" => $bulan, "a.idsales_asdivisi" => $iduser];
            $CI->db->select("a.*,b.nama as toko");
            $CI->db->from("t_penjualanharian a");
            $CI->db->join("m_toko b", "a.idpelanggan=b.id", "left");
            $CI->db->where($kondisi);
            $CI->db->order_by("a.created", "desc");

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];
                $row["id"] = $q->id;
                $row["nobukti"] = $q->nobukti;
                $row["tanggal"] = tglX2Indonesia($q->tglinvoice);
                $row["pelanggan"] = $q->toko;
                $row["temp_id"] = $q->temp_id;
                $row["temp_idcheckin"] = $q->temp_idcheckin;
                $row["foto"]     = $q->foto;
                $row["status"] = $q->status;
                $row["ytsdhsetor"] = $q->ytsdhsetor;
                $row["grandtotal"] = convMoneyCustom($q->grandtotal, 0);
                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveMasterPenjualanHarian()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];

        $Sukses = "Y";
        $Pesan = "";

        if (validToken($token, $iduser)) {
            $CI->db->trans_start();
            if ($status_check_in == "Y") {
                $master = [];
                $tabel = "t_penjualanharian";
                $tabeldet = "t_penjualanhariandet";

                //cek apakah ada pembelian yang statusnya masih O 
                $dtbefore = $CI->db->query("select * from $tabel where idsales_asdivisi='$iduser' and status='O' and isdeleted=0");
                if ($dtbefore->num_rows() == 0 || $mode == "posting") {

                    if ($action == "add") {
                        $cek1 = cekInputanAndroid($temp_idcheckin, $tabel,"penjualanharian","Penjualan Hari Ini");
                        $Sukses = $cek1["Sukses"];
                        $Pesan = $cek1["Pesan"];
                        $temp_id = $cek1["temp_id"];
                    }

                    if ($Sukses == "Y") {
                        $master["tabel"]    = $tabel;
                        $master["tabeldet"] = $tabeldet;
                        $master["controller"] = "Penjualanharian";

                        $level  = $infoLog["leveluser"];
                        $idtoko = $infoLog["idtoko"];

                        $master        = $master;
                        $items         = ieMasterpenjualanharian($level, $idtoko, $iduser);
                        // $mode          = "simpan";
                        $idsales_asdivisi  = $iduser;

                        $this->load->model("hq/Model_penjualanharian");
                        $hasil         = $this->Model_penjualanharian->savemaster($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko, "android");
                        if ($mode == "simpan") {
                            // echo "-4";
                            // $this->Model_stokawal->loaddetail($master,$temp_id);
                        }
                        $Pesan = "Berhasil";
                    } else {
                        $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan);
                    }
                } else {
                    $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Input Penjualan Hari Ini status Open, Mohon Selesaikan Dahulu");
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }

            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDetailPenjualanHarian()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $temp_id = $this->input->post("temp_id");
        $rows = [];

        if (validToken($token, $iduser)) {


            $CI->db->select("a.*,h.status,b.nama as produk");
            $CI->db->from("t_penjualanhariandet a");
            $CI->db->join("m_barang b", "a.idbarang=b.id", "left");
            $CI->db->join("t_penjualanharian h", "a.temp_id=h.temp_id", "left");


            $kondisi = ["a.temp_id" => $temp_id, "a.isdeleted" => "0"];
            $CI->db->where($kondisi);

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];
                $row["id"]       = $q->id;
                $row["temp_id"]  = $q->temp_id;
                $row["produk"]   = $q->produk;
                $row["penjualan"] = $q->penjualan;
                $row["idbarang"] = $q->idbarang;
                // $row["harga"]    = !empty($q->harga) ? convMoneyCustom($q->harga,0) :0;
                $row["idM7"] = $q->id;


                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveDetailPenjualanHarian()
    {

        $CI       = &get_instance();
        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $action   = $this->input->post("action");
        $idm7     = $this->input->post("idM7");
        $mode     = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in == "Y") {
                $master = [];
                $tabel = "t_penjualanharian";
                $tabeldet = "t_penjualanhariandet";

                $master["tabel"]    = $tabel;
                $master["tabeldet"] = $tabeldet;
                $master["controller"] = "Stokawal";
                $master["temp_idcheckin"] = $temp_idcheckin;

                $master        = $master;
                $items         = ieDetailpenjualanharian();
                $mode          = "simpan";

                $this->load->model("hq/Model_penjualanharian");
                $hasil         = $this->Model_penjualanharian->savedetail($master, $items, $temp_id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function hapusDataPenjualanHarian()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "Y") {
                $tabelmaster      = "t_penjualanharian";
                $syarathapus      = [];
                $id               = $this->input->post("id");

                $this->load->model("hq/Model_penjualanharian");
                $hasil = $this->Model_penjualanharian->hpsM7($tabelmaster, $syarathapus, $id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDataOos()
    {
        $CI = &get_instance();

        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan   = $this->input->post("bulan");
        $tahun   = $this->input->post("tahun");
        $rows = [];

        if (validToken($token, $iduser)) {

            $kondisi = ["a.isdeleted" => 0, "YEAR(a.created)" => $tahun, "MONTH(a.created)" => $bulan, "a.idsales_asdivisi" => $iduser];
            $CI->db->select("a.*,b.nama as toko");
            $CI->db->from("t_oos a");
            $CI->db->join("m_toko b", "a.idpelanggan=b.id", "left");
            $CI->db->where($kondisi);
            $CI->db->order_by("a.created", "desc");

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];
                $row["id"] = $q->id;
                $row["nobukti"] = $q->nobukti;
                $row["tanggal"] = tglX2Indonesia($q->tglinvoice);
                $row["pelanggan"] = $q->toko;
                $row["temp_id"] = $q->temp_id;
                $row["temp_idcheckin"] = $q->temp_idcheckin;
                $row["foto"]     = $q->foto;
                $row["status"] = $q->status;
                $row["ytsdhsetor"] = $q->ytsdhsetor;
                $row["grandtotal"] = convMoneyCustom($q->grandtotal, 0);
                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveMasterOos()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];

        $Sukses = "Y";
        $Pesan = "";

        if (validToken($token, $iduser)) {
            $CI->db->trans_start();
            if ($status_check_in == "Y") {
                $master = [];
                $tabel = "t_oos";
                $tabeldet = "t_oosdet";

                //cek apakah ada pembelian yang statusnya masih O 
                $dtbefore = $CI->db->query("select * from $tabel where idsales_asdivisi='$iduser' and status='O' and isdeleted=0");
                if ($dtbefore->num_rows() == 0 || $mode == "posting") {

                    if ($action == "add") {
                        $cek1 = cekInputanAndroid($temp_idcheckin, $tabel,"oos","OOS");
                        $Sukses = $cek1["Sukses"];
                        $Pesan = $cek1["Pesan"];
                        $temp_id = $cek1["temp_id"];
                    }

                    if ($Sukses == "Y") {
                        $master["tabel"]    = $tabel;
                        $master["tabeldet"] = $tabeldet;
                        $master["controller"] = "Oos";

                        $level  = $infoLog["leveluser"];
                        $idtoko = $infoLog["idtoko"];

                        $master        = $master;
                        $items         = ieMasteroos($level, $idtoko, $iduser);
                        // $mode          = "simpan";
                        $idsales_asdivisi  = $iduser;

                        $this->load->model("hq/Model_oos");
                        $hasil         = $this->Model_oos->savemaster($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko, "android");
                        if ($mode == "simpan") {
                            // echo "-4";
                            // $this->Model_stokawal->loaddetail($master,$temp_id);
                        }
                        $Pesan = "Berhasil";
                    } else {
                        $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan);
                    }
                } else {
                    $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Input OOS status Open, Mohon Selesaikan Dahulu");
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }

            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDetailOos()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $temp_id = $this->input->post("temp_id");
        $rows = [];

        if (validToken($token, $iduser)) {


            $CI->db->select("a.*,h.status,b.nama as produk,i.nama as issue");
            $CI->db->from("t_oosdet a");
            $CI->db->join("m_barang b", "a.idbarang=b.id", "left");
            $CI->db->join("t_oos h", "a.temp_id=h.temp_id", "left");
            $CI->db->join("m_issue i", "a.idissue=i.id", "left");


            $kondisi = ["a.temp_id" => $temp_id, "a.isdeleted" => "0"];
            $CI->db->where($kondisi);

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];
                $row["id"]       = $q->id;
                $row["temp_id"]  = $q->temp_id;
                $row["produk"]   = $q->produk;
                $row["stokakhir"] = $q->stokakhir;
                $row["idbarang"] = $q->idbarang;
                $row["issue"] = $q->issue ?? "";
                $row["ket"] = $q->ket?? "";
                $row["idissue"]    = $q->idissue;
                $row["idM7"] = $q->id;


                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveDetailOos()
    {

        $CI       = &get_instance();
        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $action   = $this->input->post("action");
        $idm7     = $this->input->post("idM7");
        $mode     = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in == "Y") {
                $master = [];
                $tabel = "t_oos";
                $tabeldet = "t_oosdet";

                $master["tabel"]    = $tabel;
                $master["tabeldet"] = $tabeldet;
                $master["controller"] = "Oos";
                $master["temp_idcheckin"] = $temp_idcheckin;

                $master        = $master;
                $items         = ieDetailoos();
                $mode          = "simpan";

                $this->load->model("hq/Model_oos");
                $hasil         = $this->Model_oos->savedetail($master, $items, $temp_id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function hapusDataOos()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "Y") {
                $tabelmaster      = "t_oos";
                $syarathapus      = [];
                $id               = $this->input->post("id");

                $this->load->model("hq/Model_oos");
                $hasil = $this->Model_oos->hpsM7($tabelmaster, $syarathapus, $id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }


    public function getDataProdukExpired()
    {
        $CI = &get_instance();

        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan   = $this->input->post("bulan");
        $tahun   = $this->input->post("tahun");
        $rows = [];

        if (validToken($token, $iduser)) {

            $kondisi = ["a.isdeleted" => 0, "YEAR(a.created)" => $tahun, "MONTH(a.created)" => $bulan, "a.idsales_asdivisi" => $iduser];
            $CI->db->select("a.*,b.nama as toko");
            $CI->db->from("t_produkexpired a");
            $CI->db->join("m_toko b", "a.idpelanggan=b.id", "left");
            $CI->db->where($kondisi);
            $CI->db->order_by("a.created", "desc");

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];
                $row["id"] = $q->id;
                $row["nobukti"] = $q->nobukti;
                $row["tanggal"] = tglX2Indonesia($q->tglinvoice);
                $row["pelanggan"] = $q->toko;
                $row["temp_id"] = $q->temp_id;
                $row["temp_idcheckin"] = $q->temp_idcheckin;
                $row["foto"]     = $q->foto;
                $row["status"] = $q->status;
                $row["ytsdhsetor"] = $q->ytsdhsetor;
                $row["grandtotal"] = convMoneyCustom($q->grandtotal, 0);
                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveMasterProdukExpired()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];

        $Sukses = "Y";
        $Pesan = "";

        if (validToken($token, $iduser)) {
            $CI->db->trans_start();
            if ($status_check_in == "Y") {
                $master = [];
                $tabel = "t_produkexpired";
                $tabeldet = "t_produkexpireddet";

                //cek apakah ada pembelian yang statusnya masih O 
                $dtbefore = $CI->db->query("select * from $tabel where idsales_asdivisi='$iduser' and status='O' and isdeleted=0");
                if ($dtbefore->num_rows() == 0 || $mode == "posting") {

                    if ($action == "add") {
                        $cek1 = cekInputanAndroid($temp_idcheckin, $tabel,"produkexpired","Produk Expired");
                        $Sukses = $cek1["Sukses"];
                        $Pesan = $cek1["Pesan"];
                        $temp_id = $cek1["temp_id"];
                    }

                    if ($Sukses == "Y") {
                        $master["tabel"]    = $tabel;
                        $master["tabeldet"] = $tabeldet;
                        $master["controller"] = "Produkexpired";

                        $level  = $infoLog["leveluser"];
                        $idtoko = $infoLog["idtoko"];

                        $master        = $master;
                        $items         = ieMasterprodukexpired($level, $idtoko, $iduser);
                        // $mode          = "simpan";
                        $idsales_asdivisi  = $iduser;

                        $this->load->model("hq/Model_produkexpired");
                        $hasil         = $this->Model_produkexpired->savemaster($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko, "android");
                        if ($mode == "simpan") {
                            // echo "-4";
                            // $this->Model_stokawal->loaddetail($master,$temp_id);
                        }
                        $Pesan = "Berhasil";
                    } else {
                        $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan);
                    }
                } else {
                    $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Input Produk Expired status Open, Mohon Selesaikan Dahulu");
                }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }

            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDetailProdukExpired()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $temp_id = $this->input->post("temp_id");
        $rows = [];

        if (validToken($token, $iduser)) {


            $CI->db->select("a.*,h.status,b.nama as produk");
            $CI->db->from("t_produkexpireddet a");
            $CI->db->join("m_barang b", "a.idbarang=b.id", "left");
            $CI->db->join("t_produkexpired h", "a.temp_id=h.temp_id", "left");


            $kondisi = ["a.temp_id" => $temp_id, "a.isdeleted" => "0"];
            $CI->db->where($kondisi);

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];
                $row["id"]       = $q->id;
                $row["temp_id"]  = $q->temp_id;
                $row["produk"]   = $q->produk;
                $row["stokakhir"] = $q->stokakhir;
                $row["idbarang"] = $q->idbarang;
                $row["tglexpired"] = tglX2Indonesia($q->tglexpired) ??"";
                $row["idM7"] = $q->id;


                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveDetailProdukExpired()
    {

        $CI       = &get_instance();
        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $action   = $this->input->post("action");
        $idm7     = $this->input->post("idM7");
        $mode     = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in == "Y") {
                $master = [];
                $tabel = "t_produkexpired";
                $tabeldet = "t_produkexpireddet";

                $master["tabel"]    = $tabel;
                $master["tabeldet"] = $tabeldet;
                $master["controller"] = "Produkexpired";
                $master["temp_idcheckin"] = $temp_idcheckin;

                $master        = $master;
                $items         = ieDetailprodukexpired();
                $mode          = "simpan";

                $this->load->model("hq/Model_produkexpired");
                $hasil         = $this->Model_produkexpired->savedetail($master, $items, $temp_id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function hapusDataProdukExpired()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "Y") {
                $tabelmaster      = "t_produkexpired";
                $syarathapus      = [];
                $id               = $this->input->post("id");

                $this->load->model("hq/Model_produkexpired");
                $hasil = $this->Model_produkexpired->hpsM7($tabelmaster, $syarathapus, $id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getMasterJenisInputPromo()
    {
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $rows = [];


        if (validToken($token, $iduser)) {
            $CI = &get_instance();
            $data = $CI->db->query("select id,nama from m_jenisinputpromo where isdeleted=0 order by created asc")->result();

            foreach ($data as $dt) {
                $row = [];
                $id = $dt->id;
                $row["id"] = $dt->id;
                $row["nama"] = $dt->nama;
                //get foto
                $dtf = $CI->db->query("select foto from t_inputpromodet where temp_id=$temp_id and idjenisphoto='$id'");
                if ($dtf->num_rows() == 0) {
                    $foto = "";
                    $yt = false;
                } else {
                    $xy = $dtf->row_array();
                    $foto = base_url() . "assets/images/lampiran/" . $xy["foto"];
                    $yt = true;
                }

                $row["foto"] = $foto;
                $row["temp_id"] = $temp_id;
                $row["yt"] = $yt;
                $rows[] = $row;
            }
            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getieDetailSubInputPromo()
    {
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");

        $ie = [];


        if (validToken($token, $iduser)) {
            $CI = &get_instance();
            $ie =   ieDetailSubFotoActivitySMD();

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $ie);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses", "rows" => $ie);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDataInputPromo()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $bulan = $this->input->post("bulan");
        $tahun = $this->input->post("tahun");
        $rows = [];

        if (validToken($token, $iduser)) {

            $t = tglAwalAkhir($bulan, $tahun);
            $ta = $t["awal"];
            $tb = $t["akhir"];


            //"a.created>="=>$ta,"a.created<="=>$tb

            $kondisi = ["a.isdeleted" => 0, "a.created>=" => $ta, "a.created<=" => $tb, "a.idsales_asdivisi" => $iduser];
            $CI->db->select("a.*,b.nama as toko,
                            concat(c.nama,' - ',c.namaproduk,' # ',c.mekanismepromosi) as namapromo");
            $CI->db->from("t_inputpromo a");
            $CI->db->join("m_toko b", "a.idpelanggan=b.id", "left");
            $CI->db->join("m_jadwalpromo c", "a.idpromo=c.id", "left");
            // $CI->db->join("m_kelompokbarang d", "a.idkelompokbarang=d.id", "left");

            $CI->db->where($kondisi);
            $CI->db->order_by("a.created", "desc");

            $que = $CI->db->get()->result();




            foreach ($que as $q) {
                $row = [];
                $row["id"]    = $q->id;
                $row["nobukti"]    = $q->nobukti;
                $row["tanggal"]    = tglX2Indonesia($q->tglinvoice);
                $row["temp_id"]    = $q->temp_id;
                $row["status"]     = $q->status;
                // $row["foto"]     = $q->foto;
                $row["toko"] = $q->toko;
                $row["harganormal"] = convMoneyCustom($q->harganormal??0,0);
                $row["hargapromo"] = convMoneyCustom($q->hargapromo??0,0);
                $row["idpromo"] = $q->idpromo;
                $row["namapromo"] = $q->namapromo;
                $row["dokumentasi"] = $q->dokumentasi;
                $row["mailer"] = $q->mailer;
                $row["digitalmailer"] = $q->digitalmailer;
                $row["ovo"] = $q->ovo;
                $row["pricelist"] = $q->pricelist;
                $row["posm"] = $q->posm;
                $row["display"] = $q->display;
                $row["oos"] = $q->oos;
                $row["ytmekanisme"] = $q->ytmekanisme;
                $row["ytperiode"] = $q->ytperiode;
                $row["posmyt"] = $q->posmyt;
                $row["ytprodukterpasang"] = $q->ytprodukterpasang;
                $row["namayt"] = ($q->ytmekanisme == 1) ? "YA" : "TIDAK" ;
                $row["namaytperiode"] = ($q->ytperiode == 1) ? "YA" : "TIDAK" ;
                $row["namaposmyt"] = ($q->posmyt == 1) ? "YA" : "TIDAK" ;
                $row["namaytprodukterpasang"] = ($q->ytprodukterpasang == 1) ? "YA" : "TIDAK" ;
                $row["ket"] = $q->ket;
                $row["idkelompokbarang"] = "";
                $row["kelompokbarang"] = "";
                $row["jmlstok"] = "0";
                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveMasterInputPromo()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $action  = $this->input->post("action");
        $mode    = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");
        $hargapromo  = $this->input->post("hargapromo");
        $harganormal  = $this->input->post("harganormal");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];
        $idtoko = $infoLog["idtoko"];

        if (validToken($token, $iduser)) {
            $CI->db->trans_start();
            if ($status_check_in == "Y" && $typeToko == "TOKO") {
                $master = [];
                $tabel = "t_inputpromo";
                $tabeldet = "t_inputpromodet";
                // $namaToko = getNamaToko($idtoko);
                    // $cekInputMas = $this->db->query("select * from $tabel where idsales_asdivisi='$iduser' and date(modified)=curdate() and status='C' and idpelanggan='$idtoko'")->num_rows();
                    // if($cekInputMas > 0){
                    //     $hasil = array("Sukses"=>"T","Pesan"=>"Hari ini Anda sudah melakukan input promo di Toko $namaToko");
                    // }else{

                        //cek apakah ada pembelian yang statusnya masih O 
                        $dtbefore = $CI->db->query("select * from $tabel where idsales_asdivisi='$iduser' and status='O' and isdeleted=0");
                        if ($dtbefore->num_rows() == 0 || $mode == "posting") {

                            if ($action == "add") {
                                // $CI->db->trans_begin();
                                $temp_id       = cek_id();
                                // $CI->db->trans_commit();
                            }

                            $master["tabel"]    = $tabel;
                            $master["tabeldet"] = $tabeldet;
                            $master["harganormal"] = $harganormal;
                            $master["hargapromo"] = $hargapromo;

                            $level  = $infoLog["leveluser"];
                            $idtoko = $infoLog["idtoko"];

                            $master        = $master;
                            $items         = ieMasterfotoactivitysmd($level, $idtoko, $iduser);
                            // $mode          = "simpan";
                            $idsales_asdivisi  = $iduser;

                            $this->load->model("hq/Model_inputpromo");
                            $hasil         = $this->Model_inputpromo->savemaster($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko);
                        } else {
                            $hasil = array("Sukses" => "T", "Pesan" => "Masih Ada Nobukti Input Promo status Open, Mohon Selesaikan Dahulu");
                        }
                    // }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Distributor");
            }

            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function hapusDataInputPromo()
    {

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko        = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in   == "Y" && $typeToko == "TOKO") {
                $tabelmaster      = "t_inputpromo";
                $tabeldetail      = "t_inputpromodet";
                $syarathapus      = [];
                $id               = $this->input->post("id");

                $this->load->model("hq/Model_inputpromo");
                $hasil = $this->Model_inputpromo->hpsM7($tabelmaster, $syarathapus, $id, $iduser);
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getDetailSubInputPromo()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $temp_id = $this->input->post("temp_id");
        $idjenisphoto = $this->input->post("idjenisphoto");

        $rows = [];

        if (validToken($token, $iduser)) {


            $this->db->select("a.ket,a.id,a.temp_id,a.idjenisphoto,ifnull(a.foto,'') as foto,ifnull(a.remark,'') as remark,ifnull(a.lokasi,'') as lokasi,c.status");
            $this->db->from("t_inputpromodet a");
            $this->db->join("t_inputpromo c", "a.temp_id=c.temp_id", "left");
            $kondisi = ["a.isdeleted" => "0", "c.isdeleted" => 0, "a.temp_id" => $temp_id, "a.idjenisphoto" => $idjenisphoto];
            $CI->db->where($kondisi);

            $que = $CI->db->get()->result();


            foreach ($que as $q) {
                $row = [];
                $row["id"]           = $q->id;
                $row["temp_id"]      = $q->temp_id;
                $row["idjenisphoto"] = $q->idjenisphoto;
                $row["foto"]         = $q->foto;
                $row["ket"]     = $q->ket;
                $row["remark"]       = $q->remark;
                $row["lokasi"]       = $q->lokasi;
                // $row["harga"]   = convMoneyCustom($q->harga,0);
                // $row["total"]   = convMoneyCustom($q->total,0);

                $rows[] = $row;
            }

            $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "rows" => $rows);
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.", "rows" => $rows);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveDetailInputPromoDet()
    {

        $CI       = &get_instance();
        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $action   = $this->input->post("action");
        $idm7     = $this->input->post("idM7");
        $mode     = $this->input->post("mode");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            if ($status_check_in == "Y" && $typeToko == "TOKO") {
                $master = [];
                $tabel = "t_inputpromo";
                $tabeldet = "t_inputpromodet";

                $master["tabel"]    = $tabel;
                $master["tabeldet"] = $tabeldet;
                $master["controller"] = "Inputpromo";

                $master        = $master;
                $items         = ieDetailSubInputPromo();
                $mode          = "simpan";

                $this->load->model("hq/Model_inputpromo");
                $hasil         = $this->Model_inputpromo->savedetail($master, $items, $temp_id, "android");
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Toko");
            }
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function uploadFotoInputPromo(){

        $token        = $this->input->post("token");
        $iduser       = $this->input->post("iduser");
        $temp_id      = $this->input->post("temp_id");
        $idjenisphoto = $this->input->post("idjenisphoto");

        if(validToken($token,$iduser)){
            $hasil = uploadFotoInputPromo($temp_id,$idjenisphoto);
        }else{
            $hasil = array("Sukses"=>"T","Pesan"=>"User Anda login melalui device lain, Silakan Log Out (di Menu Profil) dan Log In Kembali.");
        }

        $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($hasil));
    }

    public function postingInputPromo()
    {
        $CI = &get_instance();
        $token   = $this->input->post("token");
        $iduser  = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin, $iduser);
        $status_check_in = $infoLog["status_check_in"];
        $typeToko = $infoLog["typeToko"];

        if (validToken($token, $iduser)) {
            $CI->db->trans_start();
            if ($status_check_in == "Y" && $typeToko == "TOKO") {
                $tabel = "t_inputpromo";
                  $cek = $this->db->query("select count(*) as jml from $tabel where temp_id='$temp_id' and idpromo <> ''")->row_array();
                  if($cek["jml"] > 0){
                    $update["status"] = "C";
                    $this->db->where("temp_id",$temp_id);
                    $this->db->update("$tabel",$update);

                    $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil");
                  }else{
                    $hasil = array("Sukses" => "T", "Pesan" => "Gagal Posting, Blm ada detail Input Promo");
                  }
            } else {
                $hasil = array("Sukses" => "T", "Pesan" => "Anda Belum Check In atau Check In Distributor");
            }

            $CI->db->trans_complete();
        } else {
            $hasil = array("Sukses" => "T", "Pesan" => "Anda tidak memiliki Akses");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));

    }


    public function saveFoto(){

        $token    = $this->input->post("token");
        $iduser   = $this->input->post("iduser");
        $temp_id  = $this->input->post("temp_id");

        if(validToken($token,$iduser)){
            
        $hasil= saveInputFoto($temp_id);
            

        }else{
            $hasil = array("Sukses"=>"T","Pesan"=>"Anda tidak memiliki Akses");
        }

        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));

    }
}
