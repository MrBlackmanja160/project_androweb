<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_fotoactivitysmd extends CI_Model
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

    var $tabelDetSub;
    var $column_orderDetSub;
    var $column_searchDetSub;
    var $orderDetSub;
    var $temp_idSub;
    var $idjenisphoto;

    function set_variable($tabel, $column_order, $column_search, $order)
    {
        $this->tabel         = $tabel;
        $this->column_order  = $column_order;
        $this->column_search = $column_search;
        $this->order         = $order;
    }

    function set_variableDet($tabelDet, $column_orderDet, $column_searchDet, $orderDet, $temp_id)
    {
        $this->tabelDet         = $tabelDet;
        $this->column_orderDet  = $column_orderDet;
        $this->column_searchDet = $column_searchDet;
        $this->orderDet         = $orderDet;
        $this->temp_id          = $temp_id;
    }

    function set_variableDetSub($tabelDetSub,$idjenisphoto,$temp_idSub, $column_orderDetSub, $column_searchDetSub, $orderDetSub)
    {
        $this->tabelDetSub         = $tabelDetSub;
        $this->column_orderDetSub  = $column_orderDetSub;
        $this->column_searchDetSub = $column_searchDetSub;
        $this->orderDetSub         = $orderDetSub;
        $this->temp_idSub          = $temp_idSub;
        $this->idjenisphoto        = $idjenisphoto;
    }

    private function _get_datatables_query()
    {
        //it set manually
        $level = $this->session->userdata("level");

        if ($level == "SUPER ADMIN") {
            $kondisi = ["a.isdeleted" => 0];
        } elseif ($level == "MOTORIS" || $level=="SMD") {
            $idsales_asdivisi = $this->session->userdata("idsales_asdivisi");
            $kondisi = ["a.isdeleted" => 0, "a.idsales_asdivisi" => $idsales_asdivisi];
        }

        $this->db->select("a.*,b.nama as toko");
        $this->db->from($this->tabel);
        $this->db->join("m_toko b", "a.idpelanggan=b.id", "left");
        $this->db->where($kondisi);
        $i = 0;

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

        $team_info = getTeam($idjabatan, $iduser);
        $kode_level = getKodeLevel($idlevel);
        $idregional = $team_info["idregional"];
        $idarea = $team_info["idarea"];

        switch ($kode_level) {
            case "RS":
                $this->db->where("a.idregional", $idregional);
                break;
            case "AS":
                $this->db->where("a.idarea", $idarea);
                break;
            case "TL":
                $this->db->where("a.idteamleader", $iduser);
                break;
        }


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
        } else if (isset($this->order)) {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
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
        $this->db->select("a.*,b.foto,b.qty,'".$this->temp_id."' as temp_idtransaksi,c.nama as lokasidisplay,d.nama as brand,e.nama as produk");
        $this->db->from("m_fotoactivitysmd a");
        $this->db->join("t_fotoactivitysmddet b","a.id=b.idjenisphoto","left");
        $this->db->join("m_lokasidisplay c","b.idlokasi=c.id","left");
        $this->db->join("m_brand d","b.idbrand=d.id","left");
        $this->db->join("m_barang e","b.idproduk=e.id","left");
        $kondisi = ["a.isdeleted" => "0","b.temp_id"=>$this->temp_id];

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

    private function _get_datatables_queryDetSub()
    {

        //it set manually
        $this->db->select("a.*,c.status");
        $this->db->from($this->tabelDetSub);
        $this->db->join("t_fotoactivitysmd c","a.temp_id=c.temp_id","left");
        $kondisi = ["a.isdeleted" => "0","a.temp_id"=>$this->temp_idSub,"a.idjenisphoto"=>$this->idjenisphoto];

        $this->db->where($kondisi);
        $i = 0;


        foreach ($this->column_searchDetSub as $item) // loop column 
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

                if (count($this->column_searchDetSub) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }

        // if (isset($_POST['order'])) // here order processing
        // {
        //     $this->db->order_by($this->column_orderDetSub[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        // } else if (isset($this->orderDetSub)) {
        //     $order = $this->orderDetSub;
        //     $this->db->order_by(key($order), $order[key($order)]);
        // }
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

    function get_datatablesDetSub()
    {
        $this->_get_datatables_queryDetSub();
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }

    function count_filteredDetSub()
    {
        $this->_get_datatables_queryDetSub();
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_allDetSub()
    {
        $this->db->from($this->tabelDetSub);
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
                $idsup   = $k["id"];
                $namasup = $k["nama"];
                $harga   = isset($_POST["harga_$idsup"]) ? $this->input->post("harga_$idsup") : "0";
                $harga   = ($harga == "") ? "0" : $harga;
                $ypakai  = "T";

                if ($idsuplieryangdipakai == $idsup) {
                    if ($harga == "0" || $harga == "") {
                        $Sukses = "T";
                        $Pesan  = "Harga Beli untuk Suplier yang dipakai tidak boleh Kosong/Nol";
                        break;
                    }
                    $ypakai = "Y";
                }

                $new["idbarang"]  = $idbarang;
                $new["idsuplier"] = $idsup;
                $new["harga"]     = $harga;
                $new["ypakai"]    = $ypakai;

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
        $tabel        = $master['tabeldet'];
        $tabelmaster  = $master['tabel'];

        $action     = $this->input->post("action");
        $temp_id    = $this->input->post("temp_id");
        // $id_name    = $master["id_name"];
        $id         = $this->input->post("idM7");
        $Sukses     = "Y";
        $Pesan      = "";
        $total      = 0;
        $pajak      = 0;
        $grandtotal = 0;
        $grandakhir = 0;
        $potongan   = 0;
        $terbilang  = "";

        $data       = []; //array data insert/update
        $fieldunik  = []; //array for cek unik data
        $qty        = null;
        $harga      = null;

        $iduser = $this->input->post("iduser");
        $dtuser = getInfoUser($iduser);
        $user = $dtuser["user"];

        foreach ($items as $k) { //menginisialisasi value per colom dan cek unik data
            $field          = $k['nm'];
            $value          = $this->input->post("$field");
            $jenis          = $k['jns'];
            $nilai          = valtodb($jenis, $value);
            $data["$field"] = $nilai;
            $unik           = $k['unik'];
            $label          = $k['label'];

            if ($field == "qty") {
                $qty = $nilai;
            } elseif ($field == "harga") {
                $harga = $nilai;
            }

            if ($unik == "Y") {
                $dt['kolom'] = $field;
                $dt['label'] = $label; //fungsinya buat nanti show
                $dt['value'] = $this->input->post("$field");
                $fieldunik[]   = $dt;
            }
        }

        $idbarang   = $this->input->post("idbarang");


        //hitung total
        $total = floatval($qty) * floatval($harga);

        $data["total"] = $total;
        $data["harga"] = $harga;



        if ($action == "add") {
            $data['isdeleted']  = 0;
            $data['useri']      = $iduser;
            $data['iduseri']    = $user;
            $data['created']    = date('Y-m-d H:i:s');
            $data["temp_id"]    = $temp_id;
        } elseif ($action == "edit") {
            $data['usere']      = $user;
            $data['idusere']    = $iduser;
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
                if ($kolom == "idbarang") {
                    $dt = getHargaBeli($value);
                    $item = $dt["namabarang"];
                } else {
                    $item = $value;
                }
                $Pesan  = ($Sukses == "T") ? "$label : $item Sudah ada didalam Detail" : "";
                if ($Sukses == "T") {
                    break;
                }
            }
        }



        if ($Sukses == "Y") {
            //eksekusi

            $idbarang = $this->input->post("idbarang");
            $kk = $this->db->query("select idsatuan from m_barang where id='$idbarang'")->row_array();
            $data["idsatuan"] = $kk["idsatuan"];
            if ($action == "add") {
                $this->db->set('id', 'UUID()', FALSE);
                $this->db->insert("$tabel", $data);
            } elseif ($action == "edit") {
                $this->db->where("id", $id);
                $this->db->update("$tabel", $data);
            }

            $c1 = $this->db->query("select ytpajak,ifnull(potonganpembelian,0) as pot from $tabelmaster where temp_id=$temp_id");
            $cp = $c1->num_rows();
            if ($cp == 0) {
                $ytpajak = "T";
                $potongan = 0;
            } else {
                $kj = $c1->row_array();
                $ytpajak = $kj["ytpajak"];
                $potongan = $kj["pot"];
            }

            //buat perulanangan perkalian lagi 
            $this->db->query("update $tabel set total = qty * harga where temp_id=$temp_id and isdeleted=0");


            $su      = $this->db->query("select ifnull(sum(total),0) as total from $tabel where temp_id=$temp_id and isdeleted=0");
            if ($su->num_rows() > 0) {
                $suk   = $su->row_array();
                $total = $suk["total"];
            }

            //total               -> jadi persediaan 
            //potongan            -> pendapatan 
            //totalbayarsblmpajak -> total-potongan 
            //pajak               = 10* totalbayarsebelumpajak 
            //totalsetelahpajak   = totalbayarsebelumpajak + pajak 

            //urutannya = total, potongan, grandtotal, pajak, grandakhir

            $new["total"] = $total;
            $new["potonganpembelian"] = $potongan;
            $grandtotal = $total - $potongan;

            if ($ytpajak == "Y") {
                $pajak = (10 / 100) * $grandtotal;
            } else {
                $pajak = 0;
            }

            $new["grandtotal"] = $grandtotal;
            $new["pajak"]      = $pajak;
            $grandakhir  = $grandtotal + $pajak;
            $new["grandakhir"] = $grandakhir;
            $terbilang         = terbilang($grandakhir);

            $dmaster           = $c1->row_array();
            $potongan          = $dmaster["pot"];
            $grandakhir        = $grandtotal  - $potongan;
            $new["grandakhir"] = $grandakhir;

            ///batas

            $this->db->where(array("temp_id" => $temp_id, "isdeleted" => "0"));
            $this->db->update("$tabelmaster", $new);

            $Pesan = "Berhasil";
        }

        $hasil    = array(
            'Sukses'    => $Sukses,
            'Pesan'     => $Pesan,
            "data"      => array(
                "transaksi"   => "PembelianProduk",
                "total"       => convMoney($total),
                "pajak"       => convMoney($pajak),
                "grandtotal"  => convMoney($grandtotal),
                "grandakhir"  => convMoney($grandakhir),
                "terbilang"   => $terbilang
            ),
            "disablemaster" =>  [
                "transaksi" => $master["controller"],
                "content" => [["id" => "idsuplier", "enable" => "Y"]]
            ]
        );
        return $hasil;
    }

    //TODO simpan tabel master -> t_pembelian
    function savemaster($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko, $photos = [])
    {
        // $this->db->trans_begin();;
        $tabel       = $master['tabel'];
        $tabeldetail = $master["tabeldet"];

        $temp_idcheckin  = checkStatusLog($idsales_asdivisi);
        $infoLog         = infoLog($temp_idcheckin,$idsales_asdivisi);

        // TODO chek actionnya edit atau add
        $cek         = $this->db->query("select id,temp_id,status,nobukti from $tabel where temp_id=$temp_id");
        $ada = $cek->num_rows();
        if ($ada > 0) {
            $dtbuk = $cek->row_array();
            $status = $dtbuk["status"];
        } else {
            $status = "O";
        }

        $grandtotal  = 0;
        $grandakhir  = 0;
        $total = 0;
        $pajak = 0;
        $idmaster = "";

        /*
        "total"       => convMoney($total),
                                                "pajak"       => convMoney($pajak),
                                                "grandtotal"  => convMoney($grandtotal),

        */

        if ($ada == 0) { // TODO jika belum ada datanya maka action add
            $action = "add";
            $id = "";
            $nobukti            = getNobuktiNewSales("FS", $idsales_asdivisi, $tabel);
            $status             = "O";
        } else { // TODO jika ada datanya maka action edit
            $action = "edit";
            $kd = $cek->row_array();
            $id = $kd["id"];
            $nobukti = $kd["nobukti"];
            $status = $kd["status"];
        }


        $data      = []; //TODO array data insert/update
        $fieldunik = []; //TODO array for cek unik data
        foreach ($items as $k) { //TODO menginisialisasi value per colom dan cek unik data dari ie_item yg ada di controller
            $field          = $k['nm'];
            $value          = $this->input->post("$field");
            $jenis          = $k['jns'];
            $data["$field"] = valtodb($jenis, $value);
            $unik           = $k['unik'];
            $label          = $k['label'];
            if ($unik == "Y") { // TODO jika unik 'Y' dan ada file unik maka dimasukan ke array $fieldunik
                $dt['kolom'] = $field;
                $dt['label'] = $label; //TODO fungsinya buat nanti show nama yang unik atau tidak boleh sama ketika diinput kembali
                $dt['value'] = $this->input->post("$field");
                $fieldunik[]   = $dt;
            }
        }

        $data["idpelanggan"] = $idtoko;


        if ($action == "add") {
            //kodebukti = HS
            //idproyek = 
            //TODO setting kolom default
            // $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from $tabel where isdeleted=0")->row_array();
            // $data["num"]        = $k["maxnum"]; // TODO digunakan untuk mengurutkan data
            $data["iddivisi"]   = ""; // $this->input->post("iddivisi");
            $data["nobukti"]    = $nobukti;
            $data['isdeleted']  = 0;
            $data['useri']      = $infoLog["nama"];
            $data['iduseri']    = $infoLog["idsales_asdivisi"];
            $data['created']    = date('Y-m-d H:i:s');
            $data["status"]     = "O";
            $data["temp_id"]    = $temp_id;
            $data["tglinvoice"] = date("Y-m-d");

            //TODO PENTING!!


            $data["idsales_asdivisi"] = $idsales_asdivisi;
            $data["temp_idcheckin"] = $temp_idcheckin;

            $dtuser           = $this->db->query("select a.*,b.nama as jabatan from m_user a left join m_jabatan b on a.idjabatan=b.id where a.id='$idsales_asdivisi'")->row_array();
            $data["nama"]      = $dtuser["namadepan"] . " " . $dtuser["namabelakang"];
            $data["jabatan"]   = $dtuser["jabatan"];
            $idjabatan         = $dtuser["idjabatan"];
            $data["idjabatan"] = $idjabatan;

            $datateam = getTeam($idjabatan, $idsales_asdivisi);

            $data["idjabatan"] = $datateam["idjabatan"];
            $data["jabatan"] = $datateam["jabatan"];
            $data["idteamleader"] = $datateam["idteamleader"];
            $data["teamleader"] = $datateam["teamleader"];
            $data["idarea"] = $datateam["idarea"];
            $data["area"] = $datateam["area"];
            $data["areasalesmanager"] = $datateam["areasalesmanager"];
            $data["idregional"] = $datateam["idregional"];
            $data["regional"] = $datateam["regional"];
            $data["regionalsalesmanager"] = $datateam["regionalsalesmanager"];

            //get Team Level
            $idjabatanteamlevel = $dtuser["idjabatanteamlevel"];
            $datateamlevel = getTeamLevel($idjabatanteamlevel, $idsales_asdivisi);
            $data["idteamlevel1"]           = $datateamlevel["idteamlevel1"];
            $data["teamlevel1"]             = $datateamlevel["teamlevel1"];
            $data["teamlevel1manager"]      = $datateamlevel["teamlevel1manager"];
            $data["idteamlevel1manager"]    = $datateamlevel["idteamlevel1manager"];
            $data["idteamlevel2"]           = $datateamlevel["idteamlevel2"];
            $data["teamlevel2"]             = $datateamlevel["teamlevel2"];
            $data["teamlevel2manager"]      = $datateamlevel["teamlevel2manager"];
            $data["idteamlevel2manager"]    = $datateamlevel["idteamlevel2manager"];
            $data["idteamlevel3"]           = $datateamlevel["idteamlevel3"];
            $data["teamlevel3"]             = $datateamlevel["teamlevel3"];
            $data["teamlevel3manager"]      = $datateamlevel["teamlevel3manager"];
            $data["idteamlevel3manager"]    = $datateamlevel["idteamlevel3manager"];
            $data["idteamlevel4"]           = $datateamlevel["idteamlevel4"];
            $data["teamlevel4"]             = $datateamlevel["teamlevel4"];
            $data["teamlevel4manager"]      = $datateamlevel["teamlevel4manager"];
            $data["idteamlevel4manager"]    = $datateamlevel["idteamlevel4manager"];
            $data["idjabatanteamlevel"]     = $datateamlevel["idjabatanteamlevel"];
            $data["jabatanteamlevel"]       = $datateamlevel["jabatanteamlevel"];

            //grandtotal = 0 
            $grandtotal = 0;
            $potonganpembelian = valtodb("angka", $this->input->post("potonganpembelian"));
            $grandakhir = $grandtotal - $potonganpembelian;
            $data["grandakhir"] = $grandakhir;
        } elseif ($action == "edit") {
            $data['usere']      = $infoLog["nama"];
            $data['idusere']    = $infoLog["idsales_asdivisi"];
            $data['modified']   = date('Y-m-d H:i:s');
        }

        $Sukses  = "Y";
        $Pesan   = "";

        if ($action == "edit" && $status != "O") {
            $Sukses = "T";
            $Pesan  = "Status bukan O, Gagal Edit";
        }

        //TODO cek apakah masih ada status returpembelian yang statusnya O

        $yy = $this->db->query("select * from t_returpembelian where status='O' and isdeleted=0")->num_rows();
        if ($yy > 0) {
            $Sukses = "T";
            $Pesan  = "Masih ada Bukti Retur Pembelian Status O, Mohon Selesaikan dahulu";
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

        if ($action == "edit") {
            //cek status 
            $st = $this->db->query("select status from $tabel where temp_id=$temp_id")->row_array();
            $statusinput = $st["status"];
            if ($statusinput != "O") {
                $Sukses = "T";
                $Pesan  = "Pembelian Produk sudah diposting, Reload Halaman";
            }
        }

        // print_r($data);

        if ($Sukses == "Y") {
            //eksekusi
            if ($action == "add") {
                $this->db->set('id', 'UUID()', FALSE);
                $this->db->insert("$tabel", $data);
            } elseif ($action == "edit") {
                unset($data["tglinvoice"]);
                unset($data["nobukti"]);

                unset($data["status"]);
                unset($data["idsales_asdivisi"]);
                $data["idpelanggan"] = $idtoko;

                $this->db->where("id", $id);
                $this->db->update("$tabel", $data);
                //  print_r($data);
            }

            //cek sum detail, dan kemudian update..

            $su  = $this->db->query("select ifnull(sum(total),0) as total from $tabeldetail where temp_id=$temp_id and isdeleted=0");
            $total = 0;
            if ($su->num_rows() > 0) {
                $suk   = $su->row_array();
                $total = $suk["total"];
            }

            $potonganpembelian = valtodb("angka", $this->input->post("potonganpembelian"));
            $ytpajak           = (isset($_POST["ytpajak"])) ? "Y" : "T";


            $new["total"] = $total;
            // $new["potonganpembelian"] = $potonganpembelian;
            $grandtotal = $total - $potonganpembelian;

            if ($ytpajak == "Y") {
                $pajak = (10 / 100) * $grandtotal;
            } else {
                $pajak = 0;
            }

            $new["grandtotal"] = $grandtotal;
            $new["pajak"]      = $pajak;
            $grandakhir        = $grandtotal + $pajak;
            $new["grandakhir"] = $grandakhir;
            $new["ytpajak"]    = $ytpajak;


            //bayar sudah bayar 
            $databukti1 = $this->db->query("select *,YEAR(tglinvoice) as tahun,MONTH(tglinvoice) as bulan from $tabel where temp_id=$temp_id")->row_array();


            $idmaster = $databukti1["id"];

            $new["sdhbayar"] = $grandakhir;
            $new["blmbayar"] = "";
            $new["bulan"] = $databukti1["bulan"];
            $new["tahun"] = $databukti1["tahun"];

            $this->db->where(array("temp_id" => $temp_id, "isdeleted" => "0"));
            $this->db->update("$tabel", $new);

            $ky = $this->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0");
            // $cek1 = $this->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0 and idjenisphoto='58a26318-66b3-11ec-9db5-001c4211794e'");
            // $cek2 = $this->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0 and idjenisphoto='5c081ad4-66b3-11ec-9db5-001c4211794e'");

            if ($mode == "posting") {

                if ($ky->num_rows() == 0) {
                    $Sukses = "T";
                    $Pesan = "Gagal Posting, Belum ada Detail";
                // }elseif($cek1->num_rows() == 0){
                //     $Sukses = "T";
                //     $Pesan = "Gagal Posting, Anda Belum Input Foto Before";
                // }elseif($cek2->num_rows() == 0){
                //     $Sukses = "T";
                //     $Pesan = "Gagal Posting, Anda Belum Input Foto After";
                }else{
                    $status = "C";
                    $this->db->query("update $tabel set status='C' where temp_id=$temp_id");
                    $Pesan = "Berhasil";
                }
               
               
            } else {
                $Pesan = "Berhasil";
            }
        }

        // $this->db->trans_commit();


        $terbilang = "Rp " . number_format($grandtotal, 2, ",", ".") . " == " . terbilang($grandtotal) . " ==";

        $hasil    = array(
            'Sukses'    => $Sukses,
            'Pesan'     => $Pesan,
            "Nobukti"   => $nobukti,
            "Status"    => $status,
            "Mode"      => $mode,
            "temp_id"   => $temp_id,
            "idmaster"  => $idmaster,
            "data"      => array(
                "transaksi"   => "Pembelian",
                "total"       => convMoney($total),
                "pajak"       => convMoney($pajak),
                "grandtotal"  => convMoney($grandtotal),
                "grandakhir"  => convMoney($grandakhir),
                "terbilang"   => $terbilang
            )
        );
        return $hasil;
    }

    function saveSubOLD($master, $items, $temp_id,$from)
    {
        $tabel       = "t_fotoactivitysmddet";// $master['tabel'];
        $idjenisphoto = $this->input->post("idjenisphoto");
        $id = $this->input->post("id");

        $cek         = $this->db->query("select id,temp_id from $tabel where id='$id'");
        $ada = $cek->num_rows();

        $grandtotal  = 0;
        $grandakhir  = 0;
        $total = 0;
        $pajak = 0;

        if ($ada == 0) { // TODO jika belum ada datanya maka action add
            $action = "add";
            $id = "";
        } else { // TODO jika ada datanya maka action edit
            $action = "edit";
            $kd = $cek->row_array();
            $id = $kd["id"];
        }


        $data      = []; //TODO array data insert/update
        $fieldunik = []; //TODO array for cek unik data
        foreach ($items as $k) { //TODO menginisialisasi value per colom dan cek unik data dari ie_item yg ada di controller
            $field          = $k['nm'];
            $value          = $this->input->post("$field");
            $jenis          = $k['jns'];
            $data["$field"] = valtodb($jenis, $value);
            $unik           = $k['unik'];
            $label          = $k['label'];
            if ($unik == "Y") { // TODO jika unik 'Y' dan ada file unik maka dimasukan ke array $fieldunik
                $dt['kolom'] = $field;
                $dt['label'] = $label; //TODO fungsinya buat nanti show nama yang unik atau tidak boleh sama ketika diinput kembali
                $dt['value'] = $this->input->post("$field");
                $fieldunik[]   = $dt;
            }
        }



        if ($action == "add") {
            //kodebukti = HS
            //idproyek = 
            //TODO setting kolom default
            $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from $tabel where isdeleted=0")->row_array();
            $data["num"]        = $k["maxnum"]; // TODO digunakan untuk mengurutkan data
            $data['isdeleted']  = 0;
            $data['created']    = date('Y-m-d H:i:s');
            $data["status"]     = "O";
            $data["temp_id"]    = $temp_id;
            $data["idjenisphoto"]    = $idjenisphoto;

        } elseif ($action == "edit") {
            $data['usere']    = $this->input->post("username");
            $data['idusere']  = $this->input->post("iduser");
            $data['modified'] = date('Y-m-d H:i:s');

            // --- prevent overwrite untuk field tertentu ---
            if (empty($data["foto"])) {
                unset($data["foto"]);
            }
            if (empty($data["foto_rak_ndb"])) {
                unset($data["foto_rak_ndb"]); // jangan timpa dengan kosong
            }
            if (empty($data["keterangan_rak_ndb"]) || $data["keterangan_rak_ndb"] == "-") {
                unset($data["keterangan_rak_ndb"]); // jangan timpa dengan kosong atau "-"
            }
        }


        $Sukses  = "Y";
        $Pesan   = "";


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

        if($from=="android"){

            //simpan foto !!
            if (empty($_FILES)) {
                $foto = "";
            } else {
                //   echo " - now";
                foreach ($_FILES as $file) {
                    $target_dir = "assets/images/lampiran/";
                    $idcombine  =  "ft_smd".$temp_id."_".date("YmdHis");
                    $foto = $idcombine . '.png';
                    $target_file = $target_dir . $foto; // basename($file["name"]);
    
                    // Check if image file is a actual image or fake image
                    $check = getimagesize($file["tmp_name"]);
                    if ($check !== false) {
                        if (move_uploaded_file($file["tmp_name"], $target_file)) {
                            $data["foto"]  = $foto;
                        } else {
                            //   $message = "Sorry, there was an error uploading your file.";
                        }
                    } else {
                        // $message = "File is not an image.";
                    }
                }
            }
        }


        if($action == "add"){
            if($foto == ""){
                $Sukses = "T";
                $Pesan = "Foto masih kosong";
            }
        }
       


        if ($Sukses == "Y") {
            //eksekusi
            if ($action == "add") {
                $this->db->insert("$tabel", $data);
            } elseif ($action == "edit") {
                if($data["foto"] == ""){
                    unset($data["foto"]);
                }

                $this->db->where("id", $id);
                $this->db->update("$tabel", $data);
            }

            $Pesan = "Berhasil";
            
            
        }

        $hasil    = array(
            'Sukses'    => $Sukses,
            'Pesan'     => $Pesan,
            "temp_id"   => $temp_id,
            "data"      => array(
                "transaksi"   => "Pembelian",
                "total"       => convMoney($total),
                "pajak"       => convMoney($pajak),
                "grandtotal"  => convMoney($grandtotal),
                "grandakhir"  => convMoney($grandakhir),
            )
        );
        return $hasil;
    }

function saveSub($master, $items, $temp_id, $from)
{
    $tabel        = "t_fotoactivitysmddet";
    $idjenisphoto = $this->input->post("idjenisphoto");
    $id           = $this->input->post("id");

    $cek  = $this->db->query("select id,temp_id from $tabel where id='$id'");
    $ada  = $cek->num_rows();

    $grandtotal = 0;
    $grandakhir = 0;
    $total      = 0;
    $pajak      = 0;

    if ($ada == 0) {
        $action = "add";
        $id     = "";
    } else {
        $action = "edit";
        $kd     = $cek->row_array();
        $id     = $kd["id"];
    }

    $data      = [];
    $fieldunik = [];
    foreach ($items as $k) {
        $field          = $k['nm'];
        $value          = $this->input->post("$field");
        $jenis          = $k['jns'];
        $data["$field"] = valtodb($jenis, $value);
        $unik           = $k['unik'];
        $label          = $k['label'];
        if ($unik == "Y") {
            $dt['kolom'] = $field;
            $dt['label'] = $label;
            $dt['value'] = $this->input->post("$field");
            $fieldunik[] = $dt;
        }
    }

    if ($action == "add") {
        $data['isdeleted']    = 0;
        $data['created']      = date('Y-m-d H:i:s');
        $data["status"]       = "O";
        $data["temp_id"]      = $temp_id;
        $data["idjenisphoto"] = $idjenisphoto;
    } elseif ($action == "edit") {
        $data['usere']    = $this->input->post("username");
        $data['idusere']  = $this->input->post("iduser");
        $data['modified'] = date('Y-m-d H:i:s');
    }

    // Mapping Jenis NDS → Kelompok NDS 
$idjenisnds_post = $this->input->post("idjenisnds");
if (!empty($idjenisnds_post)) {
    $rowJenis = $this->db
        ->select('idkelompoknds')
        ->where('id', $idjenisnds_post)
        ->get('m_jenisnds')
        ->row();
    if ($rowJenis) {
        $data['idjenisnds']    = $idjenisnds_post;
        $data['idkelompoknds'] = $rowJenis->idkelompoknds;
    }
}
    $Sukses = "Y";
    $Pesan  = "";

    if ($Sukses == "Y") {
        foreach ($fieldunik as $e) {
            $kolom   = $e['kolom'];
            $label   = $e['label'];
            $value   = $e['value'];
            $kondisi = ($action == "add") ? "" : " and id<>'$id'";
            $ada     = $this->db->query("select $kolom from $tabel where $kolom='$value' and isdeleted=0 $kondisi")->num_rows();
            if ($ada > 0) {
                $Sukses = "T";
                $Pesan  = "$label : $value Sudah digunakan";
                break;
            }
        }
    }

    if ($from == "android") {
        if (!empty($_FILES)) {
            foreach ($_FILES as $file) {
                $target_dir  = "assets/images/lampiran/";
                $idcombine   = "ft_smd".$temp_id."_".date("YmdHis");
                $foto        = $idcombine . '.png';
                $target_file = $target_dir . $foto;

                if (is_uploaded_file($file["tmp_name"]) && getimagesize($file["tmp_name"]) !== false && file_exists($file["tmp_name"])) {
                    $command = "mv " . escapeshellarg($file["tmp_name"]) . " " . escapeshellarg($target_file) . " > /dev/null 2>&1 && chmod 644 " . escapeshellarg($target_file) . " > /dev/null 2>&1 &";
                    shell_exec($command);
                    $data["foto"] = $foto;
                    $Pesan        = "Berhasil";
                } else {
                    $Sukses = "T";
                    $Pesan  = "File is not a valid uploaded image.";
                }
            }
        }
    }

    if ($Sukses == "Y") {
        if ($action == "add") {
            $this->db->insert("$tabel", $data);
        } elseif ($action == "edit") {
            if (empty($data["foto"])) {
                unset($data["foto"]);
            }
            $this->db->where("id", $id);
            $this->db->update("$tabel", $data);
        }
        $Pesan = "Berhasil";
    }

    return [
        'Sukses'  => $Sukses,
        'Pesan'   => $Pesan,
        "temp_id" => $temp_id,
        "data"    => [
            "transaksi"   => "Pembelian",
            "total"       => convMoney($total),
            "pajak"       => convMoney($pajak),
            "grandtotal"  => convMoney($grandtotal),
            "grandakhir"  => convMoney($grandakhir),
        ]
    ];
}

public function saveSubV2($master, $items, $temp_id, $from)
{
    // inisialisasi
    $tabel        = "t_fotoactivitysmddet";
    $idjenisphoto = $this->input->post("idjenisphoto");
    $id           = $this->input->post("id");

    // cek data existing
    $cek = $this->db->select("id, temp_id, foto_rak_ndb, keterangan_rak_ndb")
                    ->from($tabel)
                    ->where("id", $id)
                    ->get();
    $ada    = $cek->num_rows();
    $action = ($ada == 0) ? "add" : "edit";
    if ($ada > 0) {
        $rowExisting = $cek->row_array();
        $id          = $rowExisting["id"];
    }

    $data      = [];
    $fieldunik = [];
    $Sukses    = "Y";
    $Pesan     = "";

    // mapping field dari form
    foreach ($items as $k) {
        $field        = $k['nm'];
        $value        = $this->input->post($field);
        $jenis        = $k['jns'];
        $data[$field] = valtodb($jenis, $value);

        // simpan hanya basename untuk file foto
        if (in_array($field, ["foto", "foto_rak_ndb"])) {
            if (!empty($data[$field]) && (strpos($data[$field], '/') !== false || strpos($data[$field], '\\') !== false)) {
                $data[$field] = basename($data[$field]);
            }
        }

        // cek field unik (bila ada)
        if (!empty($k['unik']) && $k['unik'] === "Y") {
            $fieldunik[] = [
                'kolom' => $field,
                'label' => $k['label'],
                'value' => $value,
            ];
        }
    }

    // konsolidasi input foto/keterangan rak (generic / before / after)
    $fr_generic = $this->input->post('foto_rak_ndb');
    $kr_generic = $this->input->post('keterangan_rak_ndb');
    $fr_before  = $this->input->post('foto_rak_ndb_before');
    $kr_before  = $this->input->post('keterangan_rak_ndb_before');
    $fr_after   = $this->input->post('foto_rak_ndb_after');
    $kr_after   = $this->input->post('keterangan_rak_ndb_after');

    $foto_rak_final = $fr_generic;
    if ($foto_rak_final === null || $foto_rak_final === '') {
        $foto_rak_final = ($fr_before !== null && $fr_before !== '') ? $fr_before : $fr_after;
    }
    $ket_rak_final = $kr_generic;
    if ($ket_rak_final === null || $ket_rak_final === '') {
        $ket_rak_final = ($kr_before !== null && $kr_before !== '') ? $kr_before : $kr_after;
    }

    if ($foto_rak_final !== null) {
        $foto_rak_final = (strpos($foto_rak_final, '/') !== false || strpos($foto_rak_final, '\\') !== false)
            ? basename($foto_rak_final)
            : $foto_rak_final;
        $data['foto_rak_ndb'] = $foto_rak_final;
    }
    if ($ket_rak_final !== null) {
        $data['keterangan_rak_ndb'] = $ket_rak_final;
    }

    // menyembunyikan field before/after jika kondisi tidak terpenuhi
    unset(
        $data['foto_rak_ndb_before'],
        $data['keterangan_rak_ndb_before'],
        $data['foto_rak_ndb_after'],
        $data['keterangan_rak_ndb_after']
    );

    // set default audit column
    if ($action == "add") {
        $data['isdeleted']    = 0;
        $data['created']      = date('Y-m-d H:i:s');
        $data["status"]       = "O";
        $data["temp_id"]      = $temp_id;
        $data["idjenisphoto"] = $idjenisphoto;
    } else {
        $data['usere']    = $this->input->post("username");
        $data['idusere']  = $this->input->post("iduser");
        $data['modified'] = date('Y-m-d H:i:s');
        if (!empty($idjenisphoto)) {
            $data["idjenisphoto"] = $idjenisphoto;
        }
    }

    // sinkron idkelompoknds dari idjenisnds (jika di-post)
    $idjenisnds_post = $this->input->post("idjenisnds");
    if (!empty($idjenisnds_post)) {
        $rowJenis = $this->db->select('idkelompoknds')
                             ->from('m_jenisnds')
                             ->where('id', $idjenisnds_post)
                             ->get()->row();
        if ($rowJenis) {
            $data['idjenisnds']    = $idjenisnds_post;
            $data['idkelompoknds'] = $rowJenis->idkelompoknds;
        }
    }

    // validasi field unik (bila ada)
    if ($Sukses == "Y" && !empty($fieldunik)) {
        foreach ($fieldunik as $e) {
            $kolom   = $e['kolom'];
            $label   = $e['label'];
            $value   = $e['value'];
            $this->db->from($tabel)
                     ->where($kolom, $value)
                     ->where('isdeleted', 0);
            if ($action == "edit") $this->db->where('id <>', $id);
            $exists = $this->db->count_all_results();
            if ($exists > 0) {
                $Sukses = "T";
                $Pesan  = "$label : $value Sudah digunakan";
                break;
            }
        }
    }

    // validasi qty vs keterangan
    $qty          = isset($data["qty"]) && $data["qty"] !== "" ? (int)$data["qty"] : 0;
    $idketerangan = isset($data["idketerangan"]) ? trim($data["idketerangan"]) : "";

    if ($Sukses == "Y" && $qty === 0 && $idketerangan === "") {
        $Sukses = "T";
        $Pesan  = "Stok 0 harus mengisi keterangan";
    }
    if ($Sukses == "Y" && $qty > 0) {
        $data["idketerangan"] = ""; // stok > 0, keterangan dikosongkan
    }

    $ndsNeedsRak = false;
    if (!empty($idjenisnds_post)) {
        $rowCodes = $this->db->select("
                            UPPER(REPLACE(k.nama,' ','_')) AS parent_code,
                            UPPER(REPLACE(j.nama,' ','_')) AS jenis_code
                        ", false)
                        ->from('m_jenisnds j')
                        ->join('m_kelompoknds k', 'k.id=j.idkelompoknds', 'left')
                        ->where('j.id', $idjenisnds_post)
                        ->get()->row();
        if ($rowCodes) {
            $ndsNeedsRak = ($rowCodes->parent_code === 'RAK_NDB' && $rowCodes->jenis_code === 'ADA_RAK_NDB');
        }
    }

    // validasi wajib foto/keterangan Rak NDB bila required
    if ($Sukses == "Y") {
        if ($ndsNeedsRak) {
            $finalFotoRak = isset($data["foto_rak_ndb"]) ? trim($data["foto_rak_ndb"]) : "";
            $finalKetRak  = isset($data["keterangan_rak_ndb"]) ? trim($data["keterangan_rak_ndb"]) : "";

            // mode edit: jangan timpa data lama dengan null
            if ($action === "edit") {
                if ($finalFotoRak === "" && !empty($rowExisting["foto_rak_ndb"])) {
                    unset($data["foto_rak_ndb"]);
                    $finalFotoRak = $rowExisting["foto_rak_ndb"];
                }
                if ($finalKetRak === "" && !empty($rowExisting["keterangan_rak_ndb"])) {
                    unset($data["keterangan_rak_ndb"]);
                    $finalKetRak = $rowExisting["keterangan_rak_ndb"];
                }
            }

            if ($finalFotoRak === "" || $finalKetRak === "") {
                $Sukses = "T";
                $Pesan  = "Foto Rak NDB dan Keterangan Rak NDB wajib diisi.";
            }
        } else {
            // kondisi hidden → jangan simpan field rak ndb
            unset($data["foto_rak_ndb"], $data["keterangan_rak_ndb"]);
        }
    }

    if ($Sukses == "Y") {
        if ($action == "add") {
            $this->db->insert($tabel, $data);
            $Pesan = "Berhasil tambah data";
        } else {
            if (array_key_exists("foto", $data) && $data["foto"] === "") {
                unset($data["foto"]);
            }
            $this->db->where("id", $id)->update($tabel, $data);
            $Pesan = "Berhasil update data";
        }
    }

    // hasil akhir
    return [
        'Sukses'  => $Sukses,
        'Pesan'   => $Pesan,
        "temp_id" => $temp_id,
        "data"    => [
            "transaksi"   => "Pembelian",
            "total"       => convMoney(0),
            "pajak"       => convMoney(0),
            "grandtotal"  => convMoney(0),
            "grandakhir"  => convMoney(0),
        ]
    ];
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

    public function loaddetail($master, $temp_id)
    {
        // echo "-6, temp_id $temp_id";
        $this->db->trans_begin();;
        $Sukses = "Y";
        $Pesan = "";

        $tabeldet       = $master['tabeldet'];
        $tabelmaster = $master['tabel'];

        $databukti = $this->db->query("select * from $tabelmaster where temp_id=$temp_id")->row_array();

        $idsales_asdivisi = $databukti["idsales_asdivisi"];

        $total          = 0;
        $pajak          = 0;
        $grandtotal     = 0;
        $grandakhir     = 0;
        $service_charge = 0;
        $inputbayar     = 0;
        $totaljasaorang = 0;
        $kembalian      = 0;
        $dpp            = 0;
        $terbilang      = "";
        $last           = "";

        $g = $this->db->query("select * from $tabelmaster where temp_id=$temp_id  and isdeleted=0")->row_array();
        $idsales_asdivisi = $g["idsales_asdivisi"];
        //cek ada penjualan yang blm close?
        $cek1 = $this->db->query("select * from t_penjualanproduk where status='O' and isdeleted=0 and idsales_asdivisi='$idsales_asdivisi'")->num_rows();
        // echo "aaa =";
        if ($cek1 > 0) {
            $Sukses = "T";
            $Pesan  = "Gagal, Masih ada penjualan status O";
        }
        // echo "bb";
        $cek2 = $this->db->query("select * from t_pengembalianproduk where status='O' and isdeleted=0 and idsales_asdivisi='$idsales_asdivisi' and temp_id<>$temp_id")->num_rows();
        if ($cek2 > 0) {
            $Sukses = "T";
            $Pesan  = "Gagal, Masih ada Pengembalian Stok status O";
        }
        if ($Sukses == "Y") {
            //cek stok yang masih ada 

            // echo "woyooo";
            $product = $this->db->query("select * from m_barang where isdeleted=0")->result_array();
            //hapus detail inputan 
            $this->db->query("delete from t_pengembalianprodukdet where temp_id=$temp_id");
            $bulan = date("m");
            $tahun = date("Y");

            foreach ($product as $p) {
                // echo "manuk ke <br>";
                $idbarang = $p["id"];
                $stokB = $this->db->query("select ifnull(s_akhir,0) as s_akhir from stok_bulanan 
                                          where idbarang='$idbarang' and s_akhir>0 and 
                                          iddivisi='$idsales_asdivisi' and bulan='$bulan' and tahun='$tahun'");


                if ($stokB->num_rows() > 0) {
                    //insert kan ke detail 
                    //  echo "msuk here!!";
                    $harga =      getHargaRata2($idbarang, $idsales_asdivisi, $bulan, $tahun);

                    $idsatuan = getSatuanBarang($idbarang);
                    $adastok = $stokB->row_array();

                    $qty = $adastok["s_akhir"];
                    $total = $harga * $qty;

                    $ins = [];
                    $ins["isdeleted"] = 0;
                    $ins["created"]  = date("Y-m-d H:i:s");
                    $ins["temp_id"]  = $temp_id;
                    $ins["idbarang"] = $idbarang;
                    $ins["idsatuan"] = $idsatuan;
                    $ins["harga"]    = $harga;
                    $ins["qty"]      = $adastok["s_akhir"];
                    $ins["total"]    = $total;


                    $this->db->set('id', 'UUID()', FALSE);
                    $this->db->insert("$tabeldet", $ins);
                }
                //cek di s
            }

            $su      = $this->db->query("select ifnull(sum(total),0) as total from $tabeldet where temp_id=$temp_id and isdeleted=0");
            if ($su->num_rows() > 0) {
                $suk   = $su->row_array();
                $total = $suk["total"];
            }


            $new["total"] = $total;
            $new["grandakhir"] = $total;
            $terbilang         = terbilang($grandakhir);

            $this->db->where(array("temp_id" => $temp_id, "isdeleted" => "0"));
            $this->db->update("$tabelmaster", $new);

            $Pesan = "Berhasil";
        }

        $this->db->trans_commit();
        $hasil = array(
            'Sukses' => $Sukses,
            'Pesan' => $Pesan,
            "nourut" => $last,
            "kodebarcode" => "",
            "data" => array(
                "transaksi" => "barangjasa",
                "total" => convMoneyCustom($total, 0),
                "dpp" => convMoneyCustom($dpp, 0),
                "service_charge" => convMoneyCustom($service_charge, 0),
                "pajak" => convMoneyCustom($pajak, 0),
                "grandtotal" => "",
                "grandakhir" => "",
                "inputbayar" => convMoneyCustom($inputbayar, 0),
                "totaljasaorang" => convMoneyCustom($totaljasaorang, 0),
                "kembalian" => convMoneyCustom($kembalian, 0),
                "terbilang" => $terbilang,
            ),
            "disablemaster" => [
                "transaksi" => $master["controller"],
                "content" => [["id" => "idpelanggan", "enable" => "T"]],
            ],
        );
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

        $idbayar = $this->input->post("idbayar"); // $databukti["idbayar"];//$CI->input->post("idbayar");
        $idakunbayar = $this->input->post("idakunbayar"); // $databukti["idbayar"];//$CI->input->post("idbayar");

        $bayar   = cekBayar($idbayar);
        if ($bayar == "TUNAI") {
            if ($idakunbayar == "") {
                $Sukses = "T";
                $Pesan  = "Pembayaran Tunai, Mohon Isikan Akun Bayar Tunainya";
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

        //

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

    function hpsM7($tabelmaster, $syarathapus, $id, $iduser)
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
            $this->db->update("$tabelmaster", array("isdeleted" => "1", "iduserd" => $iduser, "deleted" => date("Y-m-d H:i:s")));
            $Pesan = "Berhasil";
        }
        $this->db->trans_commit();
        return array('Sukses' => $Sukses, "Pesan" => $Pesan);
    }

    function hapusdetail($tabeldetail, $tabelmaster, $syarathapus, $id, $temp_id, $iduser)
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

            $dtuser          = getInfoUser(($iduser));
            $data["userd"]   = $dtuser["user"];
            $data["iduserd"] = $iduser;
            $data["deleted"] = date("Y-m-d H:i:s");

            $this->db->update("$tabeldetail", $data);


            $total = 0;
            $pajak = 0;
            $grandtotal = 0;

            $c1 = $this->db->query("select ytpajak,ifnull(potonganpembelian,0) as pot from $tabelmaster where temp_id=$temp_id");
            $cp = $c1->num_rows();
            if ($cp == 0) {
                $ytpajak = "T";
                $potongan = 0;
            } else {
                $kj = $c1->row_array();
                $ytpajak = $kj["ytpajak"];
                $potongan = $kj["pot"];
            }


            $su      = $this->db->query("select ifnull(sum(total),0) as total from $tabeldetail where temp_id=$temp_id and isdeleted=0");
            if ($su->num_rows() > 0) {
                $suk   = $su->row_array();
                $total = $suk["total"];
            }

            //total               -> jadi persediaan 
            //potongan            -> pendapatan 
            //totalbayarsblmpajak -> total-potongan 
            //pajak               = 10* totalbayarsebelumpajak 
            //totalsetelahpajak   = totalbayarsebelumpajak + pajak 

            //urutannya = total, potongan, grandtotal, pajak, grandakhir

            $new["total"] = $total;
            $new["potonganpembelian"] = $potongan;
            $grandtotal = $total - $potongan;

            if ($ytpajak == "Y") {
                $pajak = (10 / 100) * $grandtotal;
            } else {
                $pajak = 0;
            }

            $new["grandtotal"] = $grandtotal;
            $new["pajak"]      = $pajak;
            $grandakhir  = $grandtotal + $pajak;
            $new["grandakhir"] = $grandakhir;
            $terbilang         = terbilang($grandakhir);

            $dmaster           = $c1->row_array();
            $potongan          = $dmaster["pot"];
            $grandakhir        = $grandtotal  - $potongan;
            $new["grandakhir"] = $grandakhir;

            ///batas

            $this->db->where(array("temp_id" => $temp_id, "isdeleted" => "0"));
            $this->db->update("$tabelmaster", $new);

            $Pesan = "Berhasil";

            $hasil    = array(
                'Sukses'    => $Sukses,
                'Pesan'     => $Pesan,
                "data"      => array(
                    "transaksi"   => "Pembelian",
                    "total"       => convMoney($total),
                    "pajak"       => convMoney($pajak),
                    "grandtotal"  => convMoney($grandtotal),
                    "grandakhir"  => convMoney($grandakhir),
                    "terbilang"   => $terbilang
                ),
                "disablemaster" =>  [
                    "transaksi" => "Pembelian",
                    "content" => [["id" => "idsuplier", "enable" => "Y"]]
                ]
            );
        }
        $this->db->trans_commit();
        return $hasil;
    }

    function hapusdetailsub2($tabeldetail, $id)
    {
        //cek syarat hapus dulu.
        $Sukses = "Y";
        $this->db->trans_begin();

        if ($Sukses == "Y") {
            $this->db->where("id", $id);
            $data["isdeleted"] = "1";

            $dtuser          = getInfoUser($this->session->userdata("iduser"));
            $data["userd"]   = $dtuser["user"];
            $data["iduserd"] = $dtuser["id"];
            $data["deleted"] = date("Y-m-d H:i:s");

            $this->db->update("$tabeldetail", $data);
           

            $Pesan = "Berhasil";

            $hasil    = array(
                'Sukses'    => $Sukses,
                'Pesan'     => $Pesan,
                "data"      => array(
                    "transaksi"   => "Pembelian",
                    "total"       => "",//convMoney($total),
                    "pajak"       => "",//convMoney($pajak),
                    "grandtotal"  => "",//convMoney($grandtotal),
                    "grandakhir"  => "",//convMoney($grandakhir),
                    "terbilang"   => "",//$terbilang
                ),
                "disablemaster" =>  [
                    "transaksi" => "Pembelian",
                    "content" => [["id" => "idsuplier", "enable" => "Y"]]
                ]
            );
        }
        $this->db->trans_commit();
        return $hasil;
    }

    function checkMasterExist ($temp_id) {
        $this->db->from("t_fotoactivitysmd");
        $this->db->where("temp_id", $temp_id);
        $q = $this->db->get("");
        return $q->num_rows() > 0;
    }

    function checkMasterClosed ($temp_id) {
        $this->db->from("t_fotoactivitysmd");
        $this->db->where("temp_id", $temp_id);
        $q = $this->db->get("")->row();
        if (!empty($q)) {
            return $q->status == "C";
        }
        return false;
    }

    function getFotoDetail ($temp_id, $idjenisphoto) {
        $this->db->from("t_fotoactivitysmddet");
        $this->db->where("temp_id", $temp_id);
        $this->db->where("idjenisphoto", $idjenisphoto);
        $q = $this->db->get("");
        return $q->row();
    }

    function saveFotoDetail($temp_id, $idjenisphoto, $foto)
    {
        $this->db->trans_begin();;
        $this->db->where("temp_id", $temp_id);
        $this->db->where("idjenisphoto", $idjenisphoto);
        $exist = $this->db->get('t_fotoactivitysmddet')->num_rows() > 0;

        if ($exist) {
            // Update
            $this->db->where("temp_id", $temp_id);
            $this->db->where("idjenisphoto", $idjenisphoto);
            $this->db->update("t_fotoactivitysmddet", [
                "foto" => $foto,
            ]);
        } else {
            // Insert
            $this->db->set('id', 'UUID()', FALSE);
            $this->db->insert("t_fotoactivitysmddet", [
                "isdeleted" => "0",
                "temp_id" => $temp_id,
                "idjenisphoto" => $idjenisphoto,
                "foto" => $foto,
            ]);
        }
        $this->db->trans_commit();;
    }
}
