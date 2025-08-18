<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_mapsalesself extends CI_Model
{
    var $tabel;
    var $column_order;
    var $column_search;
    var $order;

    var $tabelDet;
    var $column_orderDet;
    var $column_searchDet;
    var $orderDet;
    var $temp_id;
    var $filter;

    function set_variable($tabel, $column_order, $column_search, $order, $filter)
    {
        $this->tabel         = $tabel;
        $this->column_order  = $column_order;
        $this->column_search = $column_search;
        $this->order         = $order;
        $this->filter        = $filter;
    }

    function set_variableDet($tabelDet, $column_orderDet, $column_searchDet, $orderDet, $temp_id)
    {
        $this->tabelDet         = $tabelDet;
        $this->column_orderDet  = $column_orderDet;
        $this->column_searchDet = $column_searchDet;
        $this->orderDet         = $orderDet;
        $this->temp_id          = $temp_id;
    }

    private function _get_datatables_query()
    {
        $this->db->select("
            a.*,
           
            c.nama as toko,
            d.nama as kelurahan,
            e.nama as kecamatan,
            f.nama as kabupaten,
            g.nama as provinsi,
            
        ")
            ->from($this->tabel)
            ->join("m_toko c", "a.idtoko = c.id")
            ->join("m_kelurahan d", "c.idkelurahan = d.id")
            ->join("m_kecamatan e", "c.idkecamatan = e.id")
            ->join("m_kabupaten f", "c.idkabupaten = f.id")
            ->join("m_provinsi g", "c.idprovinsi = g.id")
            ->where("a.date_check_in BETWEEN '" . $this->filter["datefrom"] . "' AND '" . $this->filter["dateto"] . "'")
            ->where("a.isdeleted", "0");
        // ->where("b.isdeleted", "0");

        // Filters
        if ($this->filter["opsitampil"] == "team") {
            if (!empty($this->filter['idregional'])) {
                $this->db->where("a.idregional", $this->filter['idregional']);
            }
            if (!empty($this->filter['idarea'])) {
                $this->db->where("a.idarea", $this->filter['idarea']);
            }
            if (!empty($this->filter['idteamleader'])) {
                $this->db->where("a.idteamleader", $this->filter['idteamleader']);
            }
            if (!empty($this->filter['idsales'])) {
                $this->db->where("a.idsales_asdivisi", $this->filter['idsales']);
            }
        } elseif ($this->filter["opsitampil"] == "wilayah") {
            if (!empty($this->filter['idprovinsi'])) {
                $this->db->where("c.idprovinsi", $this->filter['idprovinsi']);
            }
            if (!empty($this->filter['idkabupaten'])) {
                $this->db->where("c.idkabupaten", $this->filter['idkabupaten']);
            }
            if (!empty($this->filter['idkecamatan'])) {
                $this->db->where("c.idkecamatan", $this->filter['idkecamatan']);
            }
            if (!empty($this->filter['idkelurahan'])) {
                $this->db->where("c.idkelurahan", $this->filter['idkelurahan']);
            }
        }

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

        if (isset($_POST['order'])) // here order processing
        {
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else {
            $this->db->order_by("
                a.time_check_in,
                a.regional,
                a.area,
                a.teamleader,
                a.nama
            ");
        }
        // else if (isset($this->order)) {
        //     // $order = $this->order;
        //     // $this->db->order_by(key($order), $order[key($order)]);
        //     $this->db->order_by("
        //         b.regional,
        //         b.area,
        //         b.teamleader,
        //         b.nama,
        //         c.nama
        //     ");
        // }
    }

    function get_datatables()
    {
        $this->_get_datatables_query();
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }

    function get_datatables_excel()
    {
        $this->_get_datatables_query();
        // if ($_POST['length'] != -1)
        //     $this->db->limit($_POST['length'], $_POST['start']);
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





    //---------for detail 

    private function _get_datatables_queryDet()
    {

        //it set manually
        // $this->db->select("a.*,concat(b.kode,' # ',b.nama) as namabarang,ifnull(e.harga,'0') as hargabeli,c.satuan");
        // $this->db->from($this->tabelDet);
        // $this->db->join("m_barang b","a.idbarang=b.id","left");
        // $this->db->join("m_satuanbarang c","b.idsatuan=c.id","left");
        // $this->db->join("(select a.*,concat(b.kode,' - ',b.nama) as namanya from
        //                   hargabelibarang a
        //                   left join m_suplier b on a.idsuplier=b.id
        //                   where a.ypakai='Y' ) 
        //                   e","e.idbarang=a.idbarang ","left");
        // $kondisi = ["a.temp_id"=>$this->temp_id,"a.isdeleted"=>"0"];                  
        // $this->db->where($kondisi);
        // $i = 0;

        $kondisi = array("a.isdeleted" => "0", "a.temp_id" => $this->temp_id);

        $this->db->select("a.*,CONCAT(d.nokat, c.urut, '.', b.noakun,' - ',b.akun) AS nomor");
        $this->db->from($this->tabelDet);
        $this->db->join("m_akun b", "a.idsubakun=b.id", "left");
        $this->db->join("m_urutbb c", "c.id=b.idurut", "left");
        $this->db->join("m_kategoribb d", "d.id=c.idkat", "left");
        $this->db->where($kondisi);
        $i = 0;


        foreach ($this->column_searchDet as $item) // loop column 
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

                if (count($this->column_searchDet) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }

        if (isset($_POST['order'])) // here order processing
        {
            $this->db->order_by($this->column_orderDet[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else if (isset($this->orderDet)) {
            $order = $this->orderDet;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    function get_datatablesDet()
    {
        $this->_get_datatables_queryDet();
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }

    function count_filteredDet()
    {
        $this->_get_datatables_queryDet();
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_allDet()
    {
        $this->db->from($this->tabelDet);
        return $this->db->count_all_results();
    }

    //------bisa komputer belum.... 

    function savehargabeli()
    {
        $this->db->trans_begin();;
        $idbarang = $this->input->post("idbarang");
        $idsuplieryangdipakai = isset($_POST["suplieryangdipakai"]) ? $this->input->post("suplieryangdipakai") : "Tidak Ada";
        //  echo "ini yang dipakai".$this->input->post("suplieryangdipakai");
        $Sukses = "Y";
        $Pesan  = "T";

        if ($idsuplieryangdipakai == "Tidak Ada") {
            $Sukses = "T";
            $Pesan  = "Tidak ada Suplier yang dipilih";
        }

        if ($Sukses == "Y") {
            //Perulangan setiap suplier
            $kk = $this->db->query("select * from m_suplier where isdeleted=0")->result_array();
            foreach ($kk as $k) {
                $idsup = $k["id"];
                $namasup = $k["nama"];
                $harga = isset($_POST["harga_$idsup"]) ? $this->input->post("harga_$idsup") : "0";
                $harga = ($harga == "") ? "0" : $harga;
                //     echo $namasup."harga nya ".$harga; 
                $ypakai = "T";

                if ($idsuplieryangdipakai == $idsup) {
                    if ($harga == "0" || $harga == "") {
                        $Sukses = "T";
                        $Pesan  = "Harga Beli untuk Suplier yang dipakai tidak boleh Kosong/Nol";
                        break;
                    }
                    $ypakai = "Y";
                }
                $new["idbarang"] = $idbarang;
                $new["idsuplier"] = $idsup;
                $new["harga"] = $harga;
                $new["ypakai"] = $ypakai;

                $cek = $this->db->query("select id from hargabelibarang where idsuplier='$idsup' and idbarang='$idbarang'")->num_rows();
                if ($cek == 0) {
                    $this->db->set('id', 'UUID()', FALSE);
                    $this->db->insert("hargabelibarang", $new);
                } else {
                    $this->db->where(array("idsuplier" => $idsup, "idbarang" => $idbarang));
                    $this->db->update("hargabelibarang", $new);
                }
            }
        }

        $this->db->trans_commit();
        $hasil    = array('Sukses' => $Sukses, 'Pesan' => $Pesan);
        return $hasil;
    }


    function savedetail($master, $items)
    {
        $this->db->trans_begin();;
        $tabel        = $master['tabeldet'];
        $tabelmaster  = $master['tabel'];
        $iddivisi  = $this->session->userdata("iddivisi");
        $action    = $this->input->post("action");
        $temp_id   = $this->input->post("temp_id");
        $id_name   = $master["id_name"];
        $id        = $this->input->post("$id_name");
        $Sukses  = "Y";
        $Pesan   = "";
        $grandtotal = 0;
        $terbilang = "";

        $data      = []; //array data insert/update
        $fieldunik = []; //array for cek unik data
        $qty = null;
        $harga = null;

        foreach ($items as $k) { //menginisialisasi value per colom dan cek unik data
            $field          = $k['nm'];
            $value          = $this->input->post("$field");
            $jenis          = $k['jns'];
            $nilai          = valtodb($jenis, $value);
            $data["$field"] = $nilai;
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
            $data['iduseri']    = $this->session->userdata("iduser");
            $data['created']    = date('Y-m-d H:i:s');
            $data["temp_id"]    = $temp_id;
        } elseif ($action == "edit") {
            $data['usere']      = $this->session->userdata("username");
            $data['idusere']    = $this->session->userdata("iduser");
            $data['modified']   = date('Y-m-d H:i:s');
        }



        if ($Sukses == "Y") {
            foreach ($fieldunik as $e) { //inisialisasi data valid , 
                $kolom  = $e['kolom'];
                $label  = $e['label'];
                $value  = $e['value'];

                $kondisi = ($action == "add") ? "" : " and id<>'$id'";
                $ada    = $this->db->query("select $kolom from $tabel where $kolom='$value' and temp_id=$temp_id and isdeleted=0 $kondisi")->num_rows();

                $Sukses = ($ada > 0) ? "T" : "Y";

                $Pesan  = ($Sukses == "T") ? "Sudah ada didalam Detail" : "";
                if ($Sukses == "T") {
                    break;
                }
            }
        }



        if ($Sukses == "Y") {
            //eksekusi

            if ($action == "add") {
                $this->db->set('id', 'UUID()', FALSE);
                $this->db->insert("$tabel", $data);
            } elseif ($action == "edit") {
                $this->db->where("id", $id);
                $this->db->update("$tabel", $data);
            }




            $su      = $this->db->query("select ifnull(sum(grandtotal),0) as grandtotal from $tabel where temp_id=$temp_id and isdeleted=0");
            if ($su->num_rows() > 0) {
                $suk   = $su->row_array();
                $grandtotal = $suk["grandtotal"];
            }



            $new["grandtotal"] = $grandtotal;
            $terbilang = terbilang($grandtotal);

            ///batas

            $this->db->where(array("temp_id" => $temp_id, "isdeleted" => "0"));
            $this->db->update("$tabelmaster", $new);

            $Pesan = "Berhasil";
        }



        $this->db->trans_commit();
        $hasil    = array(
            'Sukses'    => $Sukses,
            'Pesan'     => $Pesan,
            "data"      => array(
                "transaksi"   => "kaskeluar",
                "grandtotal"  => convMoney($grandtotal),
                "terbilang"   => $terbilang
            ),
            "disablemaster" =>  [
                "transaksi" => $master["controller"],
                "content" => []
            ]
        );
        return $hasil;
    }

    function savemaster($master, $items, $mode)
    {
        $this->db->trans_begin();;
        $tabel       = $master['tabel'];
        $tabeldetail = $master["tabeldet"];
        $iddivisi    = $this->session->userdata("iddivisi");
        $temp_id     = $this->input->post("temp_id");
        $cek         = $this->db->query("select id,temp_id from $tabel where temp_id=$temp_id");
        $ada = $cek->num_rows();
        $status = $this->input->post("status");
        $grandtotal  = 0;

        if ($ada == 0) {
            $action = "add";
            $id = "";
            $nobukti            = getNobuktiNew("KK", $iddivisi);
            $status             = "O";
        } else {
            $action = "edit";
            $kd = $cek->row_array();
            $id = $kd["id"];
            $nobukti = $this->input->post("nobukti");
            $status  = $this->input->post("status");
        }


        $data      = []; //array data insert/update
        $fieldunik = []; //array for cek unik data
        foreach ($items as $k) { //menginisialisasi value per colom dan cek unik data
            $field          = $k['nm'];
            $value          = $this->input->post("$field");
            $jenis          = $k['jns'];
            $data["$field"] = valtodb($jenis, $value);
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
            //kodebukti = HS
            //idproyek = 
            $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from $tabel where isdeleted=0")->row_array();
            $data["num"]        = $k["maxnum"];
            $data["iddivisi"]   = $iddivisi;
            $data["nobukti"]    = $nobukti;
            $data['isdeleted']        = 0;
            $data['useri']      = $this->session->userdata("username");
            $data['iduseri']    = $this->session->userdata("iduser");
            $data['created']    = date('Y-m-d H:i:s');
            $data["status"]     = "O";
            $data["temp_id"]    = $temp_id;
            $data["tglinvoice"] = date("Y-m-d");
        } elseif ($action == "edit") {
            $data['usere']      = $this->session->userdata("username");
            $data['idusere']    = $this->session->userdata("iduser");
            $data['modified']   = date('Y-m-d H:i:s');
        }
        $Sukses  = "Y";
        $Pesan   = "";

        if ($action == "edit" && $status != "O") {
            $Sukses = "T";
            $Pesan  = "Status bukan O, Gagal Edit";
        }

        if ($Sukses == "Y") {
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
        }

        if ($Sukses == "Y") {
            //eksekusi
            if ($action == "add") {
                $this->db->set('id', 'UUID()', FALSE);
                $this->db->insert("$tabel", $data);
            } elseif ($action == "edit") {
                unset($data["tglinvoice"]);
                $this->db->where("id", $id);
                $this->db->update("$tabel", $data);
            }

            //cek sum detail, dan kemudian update..
            $total = 0;
            $pajak = 0;
            $su      = $this->db->query("select ifnull(sum(grandtotal),0) as grandtotal from $tabeldetail where temp_id=$temp_id and isdeleted=0");
            if ($su->num_rows() > 0) {
                $suk   = $su->row_array();
                $total = $suk["grandtotal"];
            }

            $new["grandtotal"] = $total;


            $this->db->where(array("temp_id" => $temp_id, "isdeleted" => "0"));
            $this->db->update("$tabel", $new);

            if ($mode == "posting") {
                $databukti = $this->db->query("select * from $tabel where temp_id=$temp_id")->row_array();
                //cek sdh ada detail belum.
                $ky = $this->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0 ");
                if ($ky->num_rows() == 0) {
                    $Sukses = "T";
                    $Pesan = "Gagal Posting, Belum ada Detail";
                } else {

                    $forbb["nobukti"]       = $databukti["nobukti"];
                    $forbb["iddivisi"]      = $databukti["iddivisi"];
                    $forbb["user"]          = $this->session->userdata("username");
                    $forbb["isdeleted"]     = 0;
                    $forbb["created"]       = date("Y-m-d H:i:s");
                    $forbb["temp_id"]       = $databukti["temp_id"];
                    $forbb["controller"]    = $master["controller"];
                    $forbb["scope"]         = $master["scope"];
                    $forbb["tglposting"]    = date("Y-m-d");

                    $kas                 = $forbb;
                    $kas["idakun"]       = $databukti["idakun"];
                    $kas["dk"]           = "2";
                    $kas["nominal"]      = $databukti["grandtotal"];
                    $kas["uraian"]       = $databukti["ket"];
                    insertBukuBesar($kas);

                    $dtdetail = $this->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0")->result_array();

                    foreach ($dtdetail as $dl) {
                        $detbiaya = [];
                        $detbiaya = $forbb;
                        $idsubakun = $dl["idsubakun"];
                        $nominal = $dl["grandtotal"];
                        $ket = $dl["ket"];

                        $detbiaya["idakun"]    = $idsubakun;
                        $detbiaya["dk"]           = "1";
                        $detbiaya["nominal"]      = $nominal;
                        $detbiaya["uraian"]       = $ket;
                        insertBukuBesar($detbiaya);
                    }

                    postStatus("$tabel", $temp_id, "status", "C");
                    $Pesan = "Berhasil";
                    $Status = "C";
                }
            } else {
                $Pesan = "Berhasil";
            }
        }

        $this->db->trans_commit();
        // $terbilang = terbilang($totaldebet);


        $terbilang = "Rp " . number_format($grandtotal, 2, ",", ".") . " == " . terbilang($grandtotal) . " ==";

        $hasil    = array(
            'Sukses'    => $Sukses,
            'Pesan'     => $Pesan,
            "Nobukti"   => $nobukti,
            "Status"    => $status,
            "Mode"      => $mode,

        );
        return $hasil;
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


    function saveM7($master, $items)
    {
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
            if ($jenis == "checkbox") {
                $data["$field"] = isset($_POST["$field"]) ? "Y" : "T";
            } else {
                $data["$field"] = valtodb($jenis, $value);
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
            //cek last 
            // $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from $tabel where isdeleted=0")->row_array();
            // $data["num"]        = $k["maxnum"]; 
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

        if ($Sukses == "Y") {
            //eksekusi
            if ($action == "add") {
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

    function hapusdetail($tabeldetail, $tabelmaster, $syarathapus, $id, $temp_id, $controller)
    {
        //cek syarat hapus dulu.
        $Sukses = "Y";
        $this->db->trans_begin();;

        foreach ($syarathapus as $s) {
            $tabel       = $s['tabel'];
            $relasikolom = $s['relasikolom'];
            $pesan_gagal = $s['pesan_gagal'];
            $ada = $this->db->query("select $relasikolom from $tabel where $relasikolom='$id' and hps=0")->num_rows();
            if ($ada > 0) {
                $Sukses   = "T";
                $Pesan    = $pesan_gagal;
                $hasil    = array(
                    'Sukses' => $Sukses,
                    'Pesan'  => $Pesan
                );
                break;
            }
        }

        if ($Sukses == "Y") {
            $this->db->where("id", $id);
            $data["isdeleted"] = "1";
            $data["userd"] = $this->session->userdata("username");
            $data["iduserd"] = $this->session->userdata("iduser");
            $data["deleted"] = date("Y-m-d H:i:s");

            $this->db->update("$tabeldetail", $data);


            $grandtotal = 0;




            $su      = $this->db->query("select ifnull(sum(grandtotal),0) as grandtotal from $tabeldetail where temp_id=$temp_id and isdeleted=0")->row_array();


            $grandtotal        = $su["grandtotal"];
            $new["grandtotal"] = $grandtotal;
            $terbilang = terbilang($grandtotal);

            $this->db->where(array("temp_id" => $temp_id, "isdeleted" => "0"));
            $this->db->update("$tabelmaster", $new);

            $yz = $this->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0")->num_rows();
            if ($yz == 0) {
                $disable = "Y";
            } else {
                $disable = "T";
            }

            $hasil    = array(
                'Sukses'    => "Y",
                'Pesan'     => "Berhasil",
                "disablemaster" =>  [
                    "transaksi" => $controller,
                    "content" => [["id" => "idsuplier", "enable" => $disable]]
                ],
                "data"      => array(
                    "transaksi"   => "kaskeluar",
                    "grandtotal"  => convMoney($grandtotal),
                    "terbilang"   => $terbilang
                )
            );
        }
        $this->db->trans_commit();
        return $hasil;
    }

    // ------------------
    // BOKI
    // ------------------

    function getRegional($filter)
    {
        // ------------------
        // Q1
        // ------------------
        $this->db->select("'0' as id, '--Semua--' as text");
        $q1 = $this->db->get_compiled_select();

        // ------------------
        // Q2
        // ------------------
        $this->db
            ->select("a.idregional AS id, b.nama as text")
            ->from("t_penjualanproduk a")
            ->join("m_regional b", "a.idregional = b.id")
            // ->where("a.tglinvoice BETWEEN '" . $filter["datefrom"] . "' AND '" . $filter["dateto"] . "'")
            ->where([
                "a.isdeleted" => 0,
            ]);

        // Search
        if (isset($filter["q"])) {
            $this->db->like("nama", $filter["q"]);
        }

        $this->db->group_by("a.idregional");
        $q2 = $this->db->get_compiled_select();

        // ------------------
        // Union
        // ------------------
        $union = $this->db->query($q1 . " UNION " . $q2);

        $q = $union->result();
        return $q;
    }

    function getArea($filter)
    {
        $this->db
            ->select("a.idarea AS id, b.nama AS text")
            ->from("t_penjualanproduk a")
            ->join("m_area b", "a.idarea = b.id")
            // ->where("a.tglinvoice BETWEEN '" . $filter["datefrom"] . "' AND '" . $filter["dateto"] . "'")
            ->where([
                "a.isdeleted" => 0,
                "a.idregional" => $filter["idregional"],
            ]);

        // Search
        if (isset($filter["q"])) {
            $this->db->like("b.nama", $filter["q"]);
        }

        $this->db->group_by("a.idarea");

        $q = $this->db->get()->result();
        return $q;
    }

    function getTeamLeader($filter)
    {
        $this->db
            ->select("a.idteamleader AS id, CONCAT(b.namadepan, ' ', b.namabelakang) AS text")
            ->from("t_penjualanproduk a")
            ->join("m_user b", "a.idteamleader = b.id")
            // ->where("a.tglinvoice BETWEEN '" . $filter["datefrom"] . "' AND '" . $filter["dateto"] . "'")
            ->where([
                "a.isdeleted" => 0,
                "a.idarea" => $filter["idarea"],
            ]);

        // Search
        if (isset($filter["q"])) {
            $this->db->group_start();
            $this->db->like("b.namadepan", $filter["q"]);
            $this->db->or_like("b.namabelakang", $filter["q"]);
            $this->db->group_end();
        }

        $this->db->group_by("a.idteamleader");

        $q = $this->db->get()->result();
        return $q;
    }

    function getSales($filter)
    {
        $this->db
            ->select("a.id, CONCAT(a.namadepan, ' ', a.namabelakang,' - ',d.namadepan,' ',d.namabelakang) AS text")
            ->from("m_user a")
            ->join("m_teamleaderdet b", "a.id = b.idsales")
            ->join("m_teamleader c", "b.temp_id = c.temp_id")
            ->join("m_user d", "c.idteamleader = d.id");
        // ->where("a.tglinvoice BETWEEN '" . $filter["datefrom"] . "' AND '" . $filter["dateto"] . "'")
        if ($filter["idteamleader"] == "none") {
            $this->db->where([
                "a.isdeleted" => 0,
            ]);
        } else {
            $this->db->where([
                "a.isdeleted" => 0,
                "a.idteamleader" => $filter["idteamleader"],
            ]);
        }


        // Search
        if (isset($filter["q"])) {
            $this->db->group_start();
            $this->db->like("a.namadepan", $filter["q"]);
            $this->db->or_like("a.namabelakang", $filter["q"]);
            $this->db->group_end();
        }

        // $this->db->group_by("a.idsales_asdivisi");

        $q = $this->db->get()->result();
        return $q;
    }

    function getDataActivity($datatype = "toko")
    {
        $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");
        $this->db->select("
            a.idtoko,
            c.nama as toko,
            c.alamat,
            c.lat as lat_toko,
            c.lng as lng_toko,
            d.nama as kelurahan,
            e.nama as kecamatan,
            f.nama as kabupaten,
            g.nama as provinsi,
            h.nama as typelokasi,
            i.jmlpenjualan,
        ")
            ->from($this->tabel)
            ->join("m_toko c", "a.idtoko = c.id", "left")
            ->join("m_kelurahan d", "c.idkelurahan = d.id", "left")
            ->join("m_kecamatan e", "c.idkecamatan = e.id", "left")
            ->join("m_kabupaten f", "c.idkabupaten = f.id", "left")
            ->join("m_provinsi g", "c.idprovinsi = g.id", "left")
            ->join("m_typelokasi h", "c.idtypelokasi = h.id", "left")
            ->join("(select idpelanggan, ifnull(count(id), 0) as jmlpenjualan from t_penjualanproduk where status = 'C' and !isdeleted group by idpelanggan) i", "a.idtoko = i.idpelanggan", "left")
            ->where("a.date_check_in BETWEEN '" . $this->filter["datefrom"] . "' AND '" . $this->filter["dateto"] . "'")
            ->where([
                "a.isdeleted" => "0",
                "a.status !=" => "O",
                "c.idtypelokasi" => "1",
            ]);

        // Filters
        if ($this->filter["opsitampil"] == "team") {
            if (!empty($this->filter['idregional'])) {
                $this->db->where("a.idregional", $this->filter['idregional']);
            }
            if (!empty($this->filter['idarea'])) {
                $this->db->where("a.idarea", $this->filter['idarea']);
            }
            if (!empty($this->filter['idteamleader'])) {
                $this->db->where("a.idteamleader", $this->filter['idteamleader']);
            }
            if (!empty($this->filter['idsales'])) {
                $this->db->where("a.idsales_asdivisi", $this->filter['idsales']);
            }
        } elseif ($this->filter["opsitampil"] == "wilayah") {
            if (!empty($this->filter['idprovinsi'])) {
                $this->db->where("c.idprovinsi", $this->filter['idprovinsi']);
            }
            if (!empty($this->filter['idkabupaten'])) {
                $this->db->where("c.idkabupaten", $this->filter['idkabupaten']);
            }
            if (!empty($this->filter['idkecamatan'])) {
                $this->db->where("c.idkecamatan", $this->filter['idkecamatan']);
            }
            if (!empty($this->filter['idkelurahan'])) {
                $this->db->where("c.idkelurahan", $this->filter['idkelurahan']);
            }
        }

        // Group
        switch ($datatype) {
            case "sales":
                $this->db->group_by("a.idsales_asdivisi");
                return $this->db->get()->num_rows();
                break;
            case "kunjungan":
                return $this->db->get()->num_rows();
                break;
            case "kunjunganbytoko":
                $this->db->where("a.idtoko", $this->filter['idtoko']);
                return $this->db->get()->num_rows();
                break;
            default:
                $this->db->group_by("a.idtoko");
                $this->db->order_by("i.jmlpenjualan", "ASC");
                return $this->db->get()->result();
                break;
        }
    }

    function getDetailActivity()
    {
        $this->db->select("
            a.temp_id,
            a.tglinvoice,
            a.nama,
            b.foto_check_in,
            b.foto_check_out,
        ")
            ->from("t_penjualanproduk a")
            ->join("m_log b", "a.temp_idcheckin = b.temp_id", "left")
            ->where("a.tglinvoice BETWEEN '" . $this->filter["datefrom"] . "' AND '" . $this->filter["dateto"] . "'")
            ->where("a.isdeleted", "0")
            ->where("a.idpelanggan", $this->filter["idtoko"]);
        return $this->db->get()->result();
    }

    function getDetailActivityPenjualanDet()
    {
        $this->db->select("
            b.nama,
            a.qty,
            a.harga,
            a.total,
        ")
            ->from("t_penjualanprodukdet a")
            ->join("m_barang b", "a.idbarang = b.id", "left")
            ->where("a.isdeleted", "0")
            ->where("a.temp_id", $this->filter["tempid"]);
        return $this->db->get()->result();
    }
}
