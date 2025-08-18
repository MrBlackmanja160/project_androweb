<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_laporanactivitypromo extends CI_Model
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
            a.id,
            a.tglinvoice,
            a.regional,
            a.area,
            a.teamleader,
            a.nama,
            a.temp_id,
            a.harganormal,
            a.hargapromo,
            a.gap,
            a.cr,
            a.pricelist,
            a.mailer,
            a.posm,
            a.display,
            a.dokumentasi,
            a.digitalmailer,
            a.ovo,
            a.ytmekanisme,
            a.ytperiode,
            a.posmyt,
            a.ytprodukterpasang,
            a.ket,
            b.nama as toko,
            b.kode as kodetoko,
            c.nama as account,
            d.nama as dctoko,
            e.nama as kelurahan,
            f.nama as kecamatan,
            g.nama as kabupaten,
            h.nama as provinsi,
            i.nama as namapromo,
            i.mekanismepromosi as mekanisme,
            i.tglawal,
            i.tglakhir,
            i.namaproduk,
            a.idpelanggan,
            a.idkelompokbarang
           
        ")
            ->from("t_inputpromo a")
            ->join("m_toko b", "a.idpelanggan = b.id","left")
            ->join("m_grouptoko c", "b.idgrouptoko = c.id","left")
            ->join("m_dctoko d", "b.iddctoko = d.id","left")
            ->join("m_kelurahan e", "b.idkelurahan = e.id","left")
            ->join("m_kecamatan f", "b.idkecamatan = f.id","left")
            ->join("m_kabupaten g", "b.idkabupaten = g.id","left")
            ->join("m_provinsi h", "b.idprovinsi = h.id","left")
            ->join("m_jadwalpromo i", "a.idpromo = i.id","left")
            // ->join("m_chanel j", "b.idchanel = j.id","left")
            ->where("a.tglinvoice BETWEEN '" . $this->filter["datefrom"] . "' AND '" . $this->filter["dateto"] . "'")
            ->where("a.isdeleted", "0")
            ->where("a.status", "C");
        
        // if (!empty($this->filter["idjenisphoto"])) {
        //     $this->db->where("a.idjenisphoto", $this->filter["idjenisphoto"]);
        // }

        // Filters
        if ($this->filter["opsitampil"] == "team") {
            if (!empty($this->filter['idregional'])) {
                $this->db->where_in("a.idregional", $this->filter['idregional']);
            }
            if (!empty($this->filter['idarea'])) {
                $this->db->where_in("a.idarea", $this->filter['idarea']);
            }
            if (!empty($this->filter['idteamleader'])) {
                $this->db->where_in("a.idteamleader", $this->filter['idteamleader']);
            }
            if (!empty($this->filter['idsales'])) {
                $this->db->where_in("a.idsales_asdivisi", $this->filter['idsales']);
            }
            if (!empty($this->filter['idpelanggan'])) {
                $this->db->where_in("a.idpelanggan", $this->filter['idpelanggan']);
            }
            if (!empty($this->filter['idpromo'])) {
                $this->db->where_in("a.idpromo", $this->filter['idpromo']);
            }
        } elseif ($this->filter["opsitampil"] == "wilayah") {
            if (!empty($this->filter['idprovinsi'])) {
                $this->db->where("b.idprovinsi", $this->filter['idprovinsi']);
            }
            if (!empty($this->filter['idkabupaten'])) {
                $this->db->where("b.idkabupaten", $this->filter['idkabupaten']);
            }
            if (!empty($this->filter['idkecamatan'])) {
                $this->db->where("b.idkecamatan", $this->filter['idkecamatan']);
            }
            if (!empty($this->filter['idkelurahan'])) {
                $this->db->where("b.idkelurahan", $this->filter['idkelurahan']);
            }
        }

        // menambahkan baru
        if($this->filter["idaccount"]){
            if (!empty($this->filter['idaccount'])) {
                $this->db->where_in("b.idgrouptoko", $this->filter['idaccount']);
            }
        }
        if($this->filter["iddc"]){
            if (!empty($this->filter['iddc'])) {
                $this->db->where_in("b.iddctoko", $this->filter['iddc']);
            }
        }
        // if($this->filter["idchanel"]){
        //     if (!empty($this->filter['idchanel'])) {
        //         $this->db->where_in("b.idchanel", $this->filter['idchanel']);
        //     }
        // }
        // if ($this->filter["idring"]) {
        //     if ($this->filter['idring'] == "Y") {
        //         $idtokoRingsatu = getTokoRing();
        //         $this->db->where_in("b.id", $idtokoRingsatu);
        //     }
        // }

          // User specific
          $iduser = $this->session->iduser;
          $idlevel = $this->session->idlevel;
          $idjabatan = $this->session->idjabatan;
          
          // $iduser = "b1b8d41c-6bd1-11ec-96cd-c2ce4f8dd103";
          // $idlevel = "c957cd8f-54ea-11ec-9e4f-001c4211794e";
          // $idjabatan = "3";
  
          // $iduser = "886604b7-6b9d-11ec-96cd-c2ce4f8dd103";
          // $idlevel = "d0b758f5-54ea-11ec-9e4f-001c4211794e";
          // $idjabatan = "4";
  
          // $iduser = "6a220969-6baf-11ec-96cd-c2ce4f8dd103";
          // $idlevel = "d662473c-54ea-11ec-9e4f-001c4211794e";
          // $idjabatan = "5";
  
        // $team_info = getTeam($idjabatan, $iduser);
        // $kode_level = getKodeLevel($idlevel);
        // $ismaster = getIsmaster($iduser);
        // $idregional = $team_info["idregional"];
        // $idarea = $team_info["idarea"];

        // switch ($kode_level) {
        //     case "RS":
        //         $this->db->where("a.idregional", $idregional);
        //         break;
        //     case "AS":
        //         $this->db->where("a.idarea", $idarea);
        //         break;
        //     case "TL":
        //          if($ismaster == "Y"){
        //              $idareanya = getIdarea($iduser);
        //              $this->db->where_in("a.idarea", $idareanya);
        //          }else{
        //              $this->db->where("a.idteamleader", $iduser);
        //          }
        //         break;
        //     case "NK":
        //     case "SK":
        //     case "SO":
        //     case "KO":
        //     case "AP":
        //     case "SV":
        //         $wilayahKam = getwilayahKam($iduser);
        //         if(!empty($wilayahKam["arr_idarea"])){
        //             $this->db->where_in("a.idarea", $wilayahKam["arr_idarea"]);
        //         }
        //         if(!empty($wilayahKam["arr_idchanel"])){
        //             $this->db->where_in("b.idchanel", $wilayahKam["arr_idchanel"]);
        //         }
        //         if(!empty($wilayahKam["arr_idtype"])){
        //             $this->db->where_in("b.idtypetoko", $wilayahKam["arr_idtype"]);
        //         }
        //         break;
             
        // }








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
                a.created,
                a.regional,
                a.area,
                a.teamleader,
                a.nama,
                b.nama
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
        $this->db
            ->select("a.id, a.nama as text")
            ->from("m_regional a")
            ->where([
                "a.isdeleted" => 0,
            ]);

        // Search
        if (isset($filter["q"])) {
            $this->db->like("a.nama", $filter["q"]);
        }

        // $q = $this->db->get()->result();

        // return $q;
        $q = $this->db->get()->result();
        return $q;
    }
    
    function getVarian($filter)
    {
        $this->db
            ->select("a.id, a.namaproduk as text")
            ->from("m_jadwalpromo a")
            ->where([
                "a.isdeleted" => 0,
                "a.tglawal >=" => $filter["datefrom"],
                "a.tglakhir <=" => $filter["dateto"]
            ]);

            if (isset($filter["idaccount"])) {
                $this->db->where_in("a.idgrouptoko", $filter['idaccount']);
            }

        // Search
        if (isset($filter["q"])) {
            $this->db->like("a.namaproduk", $filter["q"]);
        }

        // $q = $this->db->get()->result();

        // return $q;
        $q = $this->db->get()->result();
        return $q;
    }
    
    function getToko($filter)
    {
        $iduser = $this->session->iduser;
        $idlevel = $this->session->idlevel;
        $kode_level = getKodeLevel($idlevel);

        $this->db
            ->select("a.id, a.nama as text")
            ->from("m_toko a")
            ->join("m_grouptoko b", "a.idgrouptoko = b.id", "left") 
            // ->join("m_subchanel c","b.idsubchanel = c.id","left")
            // ->join("m_chanel d","c.idchanel = d.id","left")
            ->where(["a.isdeleted" => 0]);

        // Filter berdasarkan idgrouptoko
        if (isset($filter["idaccount"])) {
            $this->db->where_in("b.id", $filter['idaccount']);
        }

        // Filter berdasarkan idchanel
        // if (isset($filter["idchanel"])) {
        //     $this->db->where_in("d.id", $filter['idchanel']);
        // }
        
        // Filter berdasarkan ring1
        // if (isset($filter["idring"]) && $filter["idring"] == "Y") {
        //     $this->db->where("a.ytringsatu", "Y");
        // }

        // switch ($kode_level) {
        //     case "NK":
        //     case "SK":
        //     case "SO":
        //     case "KO":
        //     case "AP":
        //     case "KM":
        //     case "SV":
        //         $wilayahKam = getwilayahKam($iduser);
        //         if(!empty($wilayahKam["arr_idtype"])){
        //             $this->db->where_in("a.idtypetoko",$wilayahKam["arr_idtype"]);
        //         }
               
        //         break;
        // }

        // Filter pencarian berdasarkan nama toko
        if (isset($filter["q"])) {
            $this->db->like("a.nama", $filter["q"]);
        }

        $q = $this->db->get()->result();
        return $q;
    }

    function getArea($filter)
    {
        $iduser = $this->session->iduser;
        $idlevel = $this->session->idlevel;
        $kode_level = getKodeLevel($idlevel);

        $this->db
            ->select("c.id, c.nama AS text")
            ->from("m_regionaldet a")
            ->join("m_regional b", "b.temp_id=a.temp_id","left")
            ->join("m_area c", "c.id=a.idarea","left")
            ->where([
                "a.isdeleted" => 0,
                "c.isdeleted" => 0,
            ]);

       

        // Search
        if(isset($filter['idregional']) && $filter['idregional']!="ALL")
        {
            $this->db->where_in("b.id", $filter["idregional"]);
        }

        // switch ($kode_level) {
        //     case "NK":
        //     case "SK":
        //     case "SO":
        //     case "KO":
        //     case "AP":
        //     case "KM":
        //     case "SV":
        //         $wilayahKam = getwilayahKam($iduser);
        //         if(!empty($wilayahKam["arr_idarea"])){
        //             $this->db->where_in("c.id",$wilayahKam["arr_idarea"]);
        //         }
               
        //         break;
        // }

        if (isset($filter["q"])) {
            $this->db->like("c.nama", $filter["q"]);
        }

        // $this->db->group_by("a.idarea");
        $q = $this->db->get()->result();
        return $q;
        
    }

    function getTeamLeader($filter)
    {
       
        
        $this->db
            ->select("a.idteamleader AS id, CONCAT(b.namadepan, ' ', b.namabelakang) AS text")
            ->from("m_areateamdet a")
            ->join("m_area c", "a.temp_id = c.temp_id","left")
            ->join("m_user b", "a.idteamleader = b.id","left")
            // ->join("m_user c", "c.id = b.id")
            // ->where("a.tglinvoice BETWEEN '" . $filter["datefrom"] . "' AND '" . $filter["dateto"] . "'")
            ->where([
                "a.isdeleted" => 0,
            ]);

            if(isset($filter['idarea']) && $filter['idarea']!="ALL")
            {
                $this->db->where_in("c.id", $filter["idarea"]);
            }

       

        // Search
        if (isset($filter["q"])) {
            $this->db->group_start();
            $this->db->like("b.namadepan", $filter["q"]);
            $this->db->or_like("b.namabelakang", $filter["q"]);
            $this->db->group_end();
        }

        // $this->db->group_by("a.idteamleader");

        // $q = $this->db->get()->result();
        // return $q;
        $q = $this->db->get()->result();
        return $q;
    }

    function getSales($filter)
    {
        $this->db
            ->select("b.id, CONCAT(b.namadepan, ' ', b.namabelakang) AS text")
            ->from("m_teamleaderdet a")
            ->join("m_teamleader c", "a.temp_id = c.temp_id","left")
            ->join("m_user b", "a.idsales = b.id","left")
            ->where([
                "a.isdeleted" => 0,
                "b.isdeleted" => 0
            ]);

            if(isset($filter["idteamleader"])){
                $this->db->where_in("c.idteamleader",$filter["idteamleader"]);
            }
          

       
        // Search
        if (isset($filter["q"])) {
            $this->db->group_start();
            $this->db->like("b.namadepan", $filter["q"]);
            $this->db->or_like("b.namabelakang", $filter["q"]);
            $this->db->group_end();
        }

        // $q = $this->db->get()->result();
        // return $q;
        $q = $this->db->get()->result();
        return $q;
    }
    

    // start here
    function getAccount($filter)
    {
        $iduser = $this->session->iduser;
        $idlevel = $this->session->idlevel;
        $kode_level = getKodeLevel($idlevel);

        $this->db
        ->select("a.id, a.nama AS text")
        ->from("m_grouptoko a")
        // ->join("m_subchanel b","a.idsubchanel = b.id","left")
        // ->join("m_chanel c","b.idchanel = c.id","left")
        // ->join("m_typetoko d","a.id = d.idaccount","left")
        ->where(["a.isdeleted" => 0]);

        // if (isset($filter["idchanel"])) {
        //     $this->db->where_in("c.id", $filter['idchanel']);
        // }

        // switch ($kode_level) {
        //     case "NK":
        //     case "SK":
        //     case "SO":
        //     case "KO":
        //     case "AP":
        //     case "KM":
        //     case "SV":
        //         $wilayahKam = getwilayahKam($iduser);
        //         if(!empty($wilayahKam["arr_idchanel"])){
        //             $this->db->where_in("c.id",$wilayahKam["arr_idchanel"]);
        //         }
        //         if(!empty($wilayahKam["arr_idtype"])){
        //             $this->db->where_in("d.id",$wilayahKam["arr_idtype"]);
        //         }
        //         break;
        // }

        // Search
        if (isset($filter["q"])) {
            $this->db->like("a.nama", $filter["q"]);
        }

        $q = $this->db->get()->result();
        return $q;
    }
    function getChanel($filter)
    {
        $iduser = $this->session->iduser;
        $idlevel = $this->session->idlevel;
        $kode_level = getKodeLevel($idlevel);

        $this->db
        ->select("a.id, a.nama AS text")
        ->from("m_chanel a")
        ->where(["a.isdeleted" => 0]);

        // switch ($kode_level) {
        //     case "NK":
        //     case "SK":
        //     case "SO":
        //     case "KO":
        //     case "AP":
        //     case "KM":
        //     case "SV":
        //         $wilayahKam = getwilayahKam($iduser);
        //         if(!empty($wilayahKam["arr_idchanel"])){
        //             $this->db->where_in("a.id",$wilayahKam["arr_idchanel"]);
        //         }
        //         break;
        // }

        // Search
        if (isset($filter["q"])) {
            $this->db->like("a.nama", $filter["q"]);
        }


        $q = $this->db->get()->result();
        return $q;
    }

    function getDc($filter)
    {
        $this->db
        ->select("a.id, a.nama AS text")
        ->from("m_dctoko a")
        ->where(["a.isdeleted" => 0]);

        // Search
        if (isset($filter["q"])) {
            $this->db->like("a.nama", $filter["q"]);
        }


        $q = $this->db->get()->result();
        return $q;
    }
}
