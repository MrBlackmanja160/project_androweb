<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_bayarjasaorang extends CI_Model
{
    public $tabel;
    public $column_order;
    public $column_search;
    public $order;

    public $tabelDet;
    public $column_orderDet;
    public $column_searchDet;
    public $orderDet;
    public $temp_id;

    public function set_variable($tabel, $column_order, $column_search, $order)
    {
        $this->tabel = $tabel;
        $this->column_order = $column_order;
        $this->column_search = $column_search;
        $this->order = $order;
    }

    public function set_variableDet($tabelDet, $column_orderDet, $column_searchDet, $orderDet, $temp_id)
    {
        $this->tabelDet = $tabelDet;
        $this->column_orderDet = $column_orderDet;
        $this->column_searchDet = $column_searchDet;
        $this->orderDet = $orderDet;
        $this->temp_id = $temp_id;
    }

    private function _get_datatables_query()
    {

        //it set manually
        $iddivisi = $this->session->userdata("iddivisi");
        $kondisi = ["a.isdeleted" => 0, "a.iddivisi" => $iddivisi];
        $this->db->select("a.*");
        $this->db->from($this->tabel);
        $this->db->where($kondisi);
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
                {
                    $this->db->group_end();
                }
                //close bracket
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

    public function get_datatables()
    {
        $this->_get_datatables_query();
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }

        $query = $this->db->get();
        return $query->result();
    }

    public function count_filtered()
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
        $this->db->select("a.*");
        $this->db->from($this->tabelDet);
        $kondisi = ["a.temp_id" => $this->temp_id, "a.isdeleted" => "0"];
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
                {
                    $this->db->group_end();
                }
                //close bracket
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

    public function get_datatablesDet()
    {
        $this->_get_datatables_queryDet();
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }

        $query = $this->db->get();
        return $query->result();
    }

    public function count_filteredDet()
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

    public function savehargabeli()
    {
        $this->db->trans_begin();;
        $idbarang = $this->input->post("idbarang");
        $idsuplieryangdipakai = isset($_POST["suplieryangdipakai"]) ? $this->input->post("suplieryangdipakai") : "Tidak Ada";
        //  echo "ini yang dipakai".$this->input->post("suplieryangdipakai");
        $Sukses = "Y";
        $Pesan = "T";

        if ($idsuplieryangdipakai == "Tidak Ada") {
            $Sukses = "T";
            $Pesan = "Tidak ada Suplier yang dipilih";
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
                        $Pesan = "Harga Beli untuk Suplier yang dipakai tidak boleh Kosong/Nol";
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
                    $this->db->set('id', 'UUID()', false);
                    $this->db->insert("hargabelibarang", $new);
                } else {
                    $this->db->where(array("idsuplier" => $idsup, "idbarang" => $idbarang));
                    $this->db->update("hargabelibarang", $new);
                }
            }
        }

        $this->db->trans_commit();
        $hasil = array('Sukses' => $Sukses, 'Pesan' => $Pesan);
        return $hasil;
    }

    public function savedetail($master, $items)
    {
        $this->db->trans_begin();;
        $tabel = $master['tabeldet'];
        $tabelmaster = $master['tabel'];
        $iddivisi = $this->session->userdata("iddivisi");
        $action = $this->input->post("action");
        $temp_id = $this->input->post("temp_id");
        $id_name = $master["id_name"];
        $id = $this->input->post("$id_name");
        $Sukses = "Y";
        $Pesan = "";
        $total = 0;
        $pajak = 0;
        $grandtotal = 0;
        $terbilang = "";

        $data = []; //array data insert/update
        $fieldunik = []; //array for cek unik data
        $qty = null;
        $harga = null;

        foreach ($items as $k) { //menginisialisasi value per colom dan cek unik data
            $field = $k['nm'];
            $value = $this->input->post("$field");
            $jenis = $k['jns'];
            $nilai = valtodb($jenis, $value);
            $data["$field"] = $nilai;
            $unik = $k['unik'];
            $label = $k['label'];

            if ($field == "qty") {
                $qty = $nilai;
            } elseif ($field == "harga") {
                //  $harga = $nilai;
            }

            if ($unik == "Y") {
                $dt['kolom'] = $field;
                $dt['label'] = $label; //fungsinya buat nanti show
                $dt['value'] = $this->input->post("$field");
                $fieldunik[] = $dt;
            }
        }

        $idbarang = $this->input->post("idbarang");
        // $dtharga    = getHargaBeli($idbarang);
        $harga = $this->input->post("harga"); //$dtharga["harga"];
        //  $namabarang = $dtharga["namabarang"];

        /*
        if($harga=="0.00"){
        $Sukses = "T";
        $Pesan  = "Harga Beli : $namabarang > belum disetting, Konfirm Administrator HQ";
        }
         */

        //hitung total
        $total = $qty * $harga;
        $data["total"] = $total;
        $data["harga"] = $harga;

        if ($action == "add") {
            $data['isdeleted'] = 0;
            $data['useri'] = $this->session->userdata("username");
            $data['iduseri'] = $this->session->userdata("iduser");
            $data['created'] = date('Y-m-d H:i:s');
            $data["temp_id"] = $temp_id;
        } elseif ($action == "edit") {
            $data['usere'] = $this->session->userdata("username");
            $data['idusere'] = $this->session->userdata("iduser");
            $data['modified'] = date('Y-m-d H:i:s');
        }

        if ($Sukses == "Y") {
            foreach ($fieldunik as $e) { //inisialisasi data valid ,
                $kolom = $e['kolom'];
                $label = $e['label'];
                $value = $e['value'];

                $kondisi = ($action == "add") ? "" : " and id<>'$id'";
                $ada = $this->db->query("select $kolom from $tabel where $kolom='$value' and temp_id=$temp_id and isdeleted=0 $kondisi")->num_rows();

                $Sukses = ($ada > 0) ? "T" : "Y";
                if ($kolom == "idbarang") {
                    $dt = getHargaBeli($value);
                    $item = $dt["namabarang"];

                } else {
                    $item = $value;
                }
                $Pesan = ($Sukses == "T") ? "$label : $item Sudah ada didalam Detail" : "";
                if ($Sukses == "T") {
                    break;
                }
            }
        }

        if ($Sukses == "Y") {
            //eksekusi
            if ($action == "add") {
                $this->db->set('id', 'UUID()', false);
                $this->db->insert("$tabel", $data);
            } elseif ($action == "edit") {
                $this->db->where("id", $id);
                $this->db->update("$tabel", $data);
            }

            $c1 = $this->db->query("select ytpajak from $tabelmaster where temp_id=$temp_id");
            $cp = $c1->num_rows();
            if ($cp == 0) {
                $ytpajak = "T";
            } else {
                $kj = $c1->row_array();
                $ytpajak = $kj["ytpajak"];
            }

            $su = $this->db->query("select ifnull(sum(total),0) as total from $tabel where temp_id=$temp_id and isdeleted=0");
            if ($su->num_rows() > 0) {
                $suk = $su->row_array();
                $total = $suk["total"];
            }

            if ($ytpajak == "Y") {
                $pajak = (10 / 100) * $total;
            }

            $grandtotal = $total + $pajak;
            $new["pajak"] = $pajak;
            $new["total"] = $total;
            $new["grandtotal"] = $grandtotal;
            $terbilang = terbilang($grandtotal);

            ///batas

            $this->db->where(array("temp_id" => $temp_id, "isdeleted" => "0"));
            $this->db->update("$tabelmaster", $new);

            $Pesan = "Berhasil";
        }

        $this->db->trans_commit();
        $hasil = array('Sukses' => $Sukses,
            'Pesan' => $Pesan,
            "data" => array("transaksi" => "storepesanbaru",
                "total" => convMoney($total),
                "pajak" => convMoney($pajak),
                "grandtotal" => convMoney($grandtotal),
                "terbilang" => $terbilang,
            ),
            "disablemaster" => ["transaksi" => $master["controller"],
                "content" => [["id" => "idsuplier", "enable" => "Y"]],
            ],
        );
        return $hasil;

    }

    public function savemaster($master, $items, $mode)
    {
        $this->db->trans_begin();;
        $tabel = $master['tabel'];
        $tabeldetail = $master["tabeldet"];
        $iddivisi = $this->session->userdata("iddivisi");
        $temp_id = $this->input->post("temp_id");
        $cek = $this->db->query("select id,temp_id from $tabel where temp_id=$temp_id");
        $ada = $cek->num_rows();
        $status = $this->input->post("status");
        $total = 0;
        $pajak = 0;
        $grandtotal = 0;
        $blmbayar = 0;
        $adadetail = 0;
        $sdhbayar = 0;
        $idjasaorang = $this->input->post("idjasaorang");

        // $idsuplier = $this->input->post("idsuplier");
        $Sukses = "Y";
        $Pesan = "";

        if ($ada == 0) {
            $action = "add";
            $ce2 = $this->db->query("select * from $tabel where idjasaorang='$idjasaorang' and isdeleted=0 and status='O'")->num_rows();
            if ($ce2 > 0) {
                $Sukses = "T";
                $Pesan = "Suplier masih diinput Status O di Bukti Lain";
                $nobukti = "";
            } else {
                $id = "";
                $nobukti = getNobuktiNew("BJ", $iddivisi);
                $status = "O";
            }
        } else {
            $action = "edit";
            $kd = $cek->row_array();
            $id = $kd["id"];
            $nobukti = $this->input->post("nobukti");
            $status = $this->input->post("status");
        }

        if ($Sukses == "Y") {
            $data = []; //array data insert/update
            $fieldunik = []; //array for cek unik data
            foreach ($items as $k) { //menginisialisasi value per colom dan cek unik data
                $field = $k['nm'];
                $value = $this->input->post("$field");
                $jenis = $k['jns'];
                $data["$field"] = valtodb($jenis, $value);
                $unik = $k['unik'];
                $label = $k['label'];
                if ($unik == "Y") {
                    $dt['kolom'] = $field;
                    $dt['label'] = $label; //fungsinya buat nanti show
                    $dt['value'] = $this->input->post("$field");
                    $fieldunik[] = $dt;
                }
            }

            if ($action == "add") {
                //kodebukti = HS
                //idproyek =
                // $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from $tabel where isdeleted=0")->row_array();
                // $data["num"]        = $k["maxnum"];
                $data["iddivisi"] = $iddivisi;
                $data["nobukti"] = $nobukti;
                $data['isdeleted'] = 0;
                $data['useri'] = $this->session->userdata("username");
                $data['iduseri'] = $this->session->userdata("iduser");
                $data['created'] = date('Y-m-d H:i:s');
                $data["status"] = "O";
                $data["temp_id"] = $temp_id;
                $data["tglinvoice"] = date("Y-m-d");
            } elseif ($action == "edit") {
                $data['usere'] = $this->session->userdata("username");
                $data['idusere'] = $this->session->userdata("iduser");
                $data['modified'] = date('Y-m-d H:i:s');
            }
        }

        if ($Sukses == "Y") {

            if ($action == "edit" && $status != "O") {
                $Sukses = "T";
                $Pesan = "Status bukan O, Gagal Edit";
            }
        }

        if ($Sukses == "Y") {
            foreach ($fieldunik as $e) { //inisialisasi data valid ,
                $kolom = $e['kolom'];
                $label = $e['label'];
                $value = $e['value'];

                $kondisi = ($action == "add") ? "" : " and id<>'$id'";
                $ada = $this->db->query("select $kolom from $tabel where $kolom='$value' and isdeleted=0 $kondisi")->num_rows();

                $Sukses = ($ada > 0) ? "T" : "Y";
                $Pesan = ($Sukses == "T") ? "$label : $value Sudah digunakan" : "";
                if ($Sukses == "T") {
                    break;
                }
            }
        }

        if ($Sukses == "Y") {

            //insert detail pembayaran hutang
            //1. cek pembelian dengan suplier tersebut yang blmbayarnya lebih dari 0
            //2. masukkan ke detail det_pembayaran
            //3. Nobukti, Tanggal, Keterangan , Total, PPN, Grand Total, Sudah Bayar , Belum Bayar ,
            //4. Buat Total yang dibawahnya
            //   echo "ini mode $mode";
            if (($mode == "simpan" && $action == "add") || $mode == "reload") {
                $bbyr = $this->db->query("select a.*,b.nobukti,b.tglinvoice from t_penjualandet a left join t_penjualan b on a.temp_id=b.temp_id
                                        where a.jenisitem='lc' and b.status <> 'O' and a.sdhbayarjasaorang='O' and a.idbarang='$idjasaorang'
                                        and a.isdeleted=0 order by num asc");
                            //    echo $this->db->last_query();         
                $this->db->query("delete from $tabeldetail where temp_id=$temp_id");
                $adadetail = $bbyr->num_rows();

                foreach ($bbyr->result_array() as $b) {
                    $dt = [];
                    $dt["temp_id"] = $temp_id;
                    $dt["status"] = "O";
                    $dt["nobukti"] = $b["nobukti"];
                    $dt["iddetail"] = $b["id"];
                    $dt["tglinvoice"] = $b["tglinvoice"];
                    $dt["idbarang"] = $b["idbarang"];
                    $dt["qty"] = $b["qty"];
                    $dt["hpp"] = $b["hpp"];
                    $total       = floatval($b["qty"]) * floatval($b["hpp"]);
                    $dt["total"] = $total;
                    $dt["useri"] = $this->session->userdata("username");
                    $dt["created"] = date("Y-m-d H:i:s");
                    $dt["isdeleted"] = 0;

                    $this->db->set('id', 'UUID()', false);
                    $this->db->insert("$tabeldetail", $dt);

                }

            }

            //eksekusi
            if ($action == "add") {
                $this->db->set('id', 'UUID()', false);
                $this->db->insert("$tabel", $data);
            } elseif ($action == "edit") {
                unset($data["tglinvoice"]);
                $this->db->where("id", $id);
                $this->db->update("$tabel", $data);
            }

            //cek sum detail, dan kemudian update..

            $total = 0;
          
            $su = $this->db->query("select ifnull(sum(total),0) as total
                                    from $tabeldetail where temp_id=$temp_id and isdeleted=0");
            if ($su->num_rows() > 0) {
                $suk = $su->row_array();
                $total = $suk["total"];
            } else {
                $total = 0;
            }

            $new["total"] = $total;
            $this->db->where(array("temp_id" => $temp_id, "isdeleted" => "0"));
            $this->db->update("$tabel", $new);

            if ($mode == "posting") {
                //cek sdh ada detail belum.
                $ky        = $this->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0 ");
                $databukti = $this->db->query("select *,YEAR(tglinvoice) as tahun,MONTH(tglinvoice) as bulan from $tabel where temp_id=$temp_id")->row_array();

                // echo "ini nilabayar $nilaibayar";

                if ($ky->num_rows() == 0) {
                    $Sukses = "T";
                    $Pesan = "Gagal Posting, Belum ada Detail";
                } else{
                    $dtbayar = $ky->result_array();

                    $forbb["nobukti"]    = $databukti["nobukti"];
                    $forbb["iddivisi"]   = $databukti["iddivisi"];
                    $forbb["user"]       = $this->session->userdata("username");
                    $forbb["isdeleted"]  = 0;
                    $forbb["created"]    = date("Y-m-d H:i:s");
                    $forbb["temp_id"]    = $databukti["temp_id"];
                    $forbb["controller"] = $master["controller"];
                    $forbb["scope"]      = $master["scope"];
                    $forbb["tglposting"] = $databukti["tglvaluta"]; // date("Y-m-d");
                    $forbb["mode"]       = $mode;

                    $idakunbayar = $databukti["idakun"];

                    foreach ($dtbayar as $by) {
                        $iddet      = $by["id"];
                        $total      = $by["total"];
                        $idbarang   = $by["idbarang"];
                        $db         = SGShowOne("$idbarang");
                        $namabarang = $db["justbarang"];

                        $nobukti    = $by["nobukti"];
                        $qty        = convMoneyCustom($by["qty"],0);
                        $harga      = convMoneyCustom($by["hpp"],0);
                        $total      = $by["total"];
                        $iddetail   = $by["iddetail"];
                        $tglinvoice = tglX2Indonesia($by["tglinvoice"]);

                        $ket        = "Bayar Jasa $namabarang, Bukti $nobukti Tgl $tglinvoice";
                        
                        $bbbayar            = $forbb;
                        $bbbayar["idakun"]  = $idakunbayar;
                        $bbbayar["dk"]      = "2"; // 1=Debet , 2 = Kredit
                        $bbbayar["nominal"] = $total;
                        $bbbayar["uraian"]  = $ket;
                        insertBukuBesar($bbbayar);

                        $bbhutangbon            = $forbb;
                        $bbhutangbon["idakun"]  = getAkunBB("hutangjasaorang");
                        $bbhutangbon["dk"]      = "1"; // 1=Debet , 2 = Kredit
                        $bbhutangbon["nominal"] = $total;
                        $bbhutangbon["uraian"]  = $ket;
                        insertBukuBesar($bbhutangbon);

                        $this->db->query("update t_penjualandet set sdhbayarjasaorang='C' where id='$iddetail'");
                        //skrg yang log
                        $dtz = $this->db->query("select * from t_penjualandet where id='$iddetail'")->row_array();

                        $log_kitchen["idbarang"]    = $idbarang;
                        $log_kitchen["iddetail"]    = $iddetail;
                        $log_kitchen["ytpaket"]     = $dtz["ytpaket"];

                        $ytpaket                    = $dtz["ytpaket"];
                        $idpaket                    = $dtz["idpaket"];

                        if($ytpaket=="Y"){
                            $tr = PaketShowOne($idpaket);
                            $namapaket = $tr["nama"];
                        }else{
                            $namapaket = "";
                        }

                        $logjasaorang["idjasaorang"] = $idbarang;
                        $logjasaorang["iddetail"]    = $iddetail;
                        $logjasaorang["ytpaket"]     = $ytpaket;
                        $logjasaorang["namapaket"]   = $namapaket;
                        $logjasaorang["nobukti"]     = $databukti["nobukti"];;
                        $logjasaorang["tgl"]         = $databukti["tglinvoice"];
                        $logjasaorang["qty"]         = $by["qty"];
                        $logjasaorang["hpp"]         = $by["hpp"];
                        $logjasaorang["total"]       = $total;
                        $logjasaorang["hjual"]       = $dtz["harga"];
                        $logjasaorang["totaljual"]   = $dtz["total"];
                        $logjasaorang["iddivisi"]    = $databukti["iddivisi"];
                        $logjasaorang["created"]     = date("Y-m-d H:i:s");
                        $logjasaorang["useri"]       = $databukti["useri"];
                        $logjasaorang["temp_id"]     = $databukti["temp_id"];
                        $logjasaorang["controller"]  = $master["controller"];
                        $logjasaorang["scope"]       = $master["scope"];
                        $logjasaorang["dk"]          = "1";
                        $logjasaorang["ket"]         = $ket;

                        $this->db->insert("log_jasaorang",$logjasaorang);

                        $bulan = $databukti["bulan"];
                        $tahun = $databukti["tahun"];
                        updateJasaOrangBulanan($idbarang,$iddivisi,$bulan,$tahun);

                    }

                    $this->db->query("update $tabel set status='C' where temp_id=$temp_id");
                    $this->db->query("update $tabeldetail set status='C' where temp_id=$temp_id");

                  
                    $status = "C";
                    $Pesan = "BerhasilPosting";
                }

            } else {
                $Pesan = "Berhasil";
            }

        }

        $this->db->trans_commit();

        $terbilang = "Rp " . number_format($blmbayar, 2, ",", ".") . " == " . terbilang($blmbayar) . " ==";

        $hasil = array('Sukses' => $Sukses,
            'Pesan' => $Pesan,
            "Nobukti" => $nobukti,
            "Status" => $status,
            "Mode" => $mode,
            "adadetail" => $adadetail,
            "data" => array("transaksi" => "storepesanbaru",
                "total" => convMoney($total),
                "pajak" => convMoney($pajak),
                "grandtotal" => convMoney($grandtotal),
               
                "terbilang" => $terbilang,
            ),
        );
        return $hasil;

    }

    public function saveAkses()
    {
        $idlevel = $this->input->post("idlevel");
        $scope = $this->input->post("scope");
        $menu = $this->db->query("select id,menu,level as menulevel from menu where scope='$scope' order by id asc")->result_array();
        foreach ($menu as $m) {
            $idmenu = $m["id"];
            $data = array(
                "idlevel" => $idlevel,
                "idmenu" => $idmenu,
                "menu" => $m["menu"],
                "menulevel" => $m["menulevel"],
                "akses" => isset($_POST["akses_$idmenu"]) ? "Y" : "T",
                "add" => isset($_POST["add_$idmenu"]) ? "Y" : "T",
                "edit" => isset($_POST["edit_$idmenu"]) ? "Y" : "T",
                "delete" => isset($_POST["delete_$idmenu"]) ? "Y" : "T",
                "print" => isset($_POST["print_$idmenu"]) ? "Y" : "T",
            );
            $cek = $this->db->query("select id from detailakses where idlevel='$idlevel' and idmenu='$idmenu'")->num_rows();
            if ($cek == 0) {
                $this->db->set('id', 'UUID()', false);
                $this->db->insert("detailakses", $data);
            } else {
                $this->db->where(array("idlevel" => $idlevel, "idmenu" => $idmenu));
                $this->db->update("detailakses", $data);
            }
        }
        $hasil = array('Sukses' => "Y", 'Pesan' => "Berhasil");
        return $hasil;

    }

    public function saveM7($master, $items)
    {
        $this->db->trans_begin();;
        $id_name = $master['id_name']; //mendapatkan name element id
        $id = $this->input->post("$id_name");
        $action = $this->input->post('action');
        $tabel = $master['tabel'];
        $data = []; //array data insert/update
        $fieldunik = []; //array for cek unik data
        foreach ($items as $k) { //menginisialisasi value per colom dan cek unik data
            $field = $k['nm'];
            $value = $this->input->post("$field");
            $jenis = $k['jns'];
            if ($jenis == "checkbox") {
                $data["$field"] = isset($_POST["$field"]) ? "Y" : "T";
            } else {
                $data["$field"] = valtodb($jenis, $value);
            }

            $unik = $k['unik'];
            $label = $k['label'];
            if ($unik == "Y") {
                $dt['kolom'] = $field;
                $dt['label'] = $label; //fungsinya buat nanti show
                $dt['value'] = $this->input->post("$field");
                $fieldunik[] = $dt;
            }
        }

        if ($action == "add") {
            //cek last
            $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from $tabel where isdeleted=0")->row_array();
            $data["num"] = $k["maxnum"];
            $data['isdeleted'] = 0;
            $data['useri'] = $this->session->userdata("username");
            $data['iduseri'] = $this->session->userdata("iduser");
            $data['created'] = date('Y-m-d H:i:s');
        } elseif ($action == "edit") {
            $data['usere'] = $this->session->userdata("username");
            $data['idusere'] = $this->session->userdata("iduser");
            $data['modified'] = date('Y-m-d H:i:s');
        }
        $Sukses = "Y";
        $Pesan = "";

        foreach ($fieldunik as $e) { //inisialisasi data valid ,
            $kolom = $e['kolom'];
            $label = $e['label'];
            $value = $e['value'];

            $kondisi = ($action == "add") ? "" : " and id<>'$id'";
            $ada = $this->db->query("select $kolom from $tabel where $kolom='$value' and isdeleted=0 $kondisi")->num_rows();

            $Sukses = ($ada > 0) ? "T" : "Y";
            $Pesan = ($Sukses == "T") ? "$label : $value Sudah digunakan" : "";
            if ($Sukses == "T") {
                break;
            }

        }

        if ($Sukses == "Y") {
            //eksekusi
            if ($action == "add") {
                $this->db->set('id', 'UUID()', false);
                $this->db->insert("$tabel", $data);
            } elseif ($action == "edit") {
                $this->db->where("id", $id);
                $this->db->update("$tabel", $data);
            }

            $Pesan = "Berhasil";
        }

        $this->db->trans_commit();
        $hasil = array('Sukses' => $Sukses, 'Pesan' => $Pesan);
        return $hasil;

    }

    public function hpsM7($tabelmaster, $syarathapus, $id)
    {
        //cek syarat hapus dulu.
        $Sukses = "Y";
        $this->db->trans_begin();;

        foreach ($syarathapus as $s) {
            $tabel = $s['tabel'];
            $relasikolom = $s['relasikolom'];
            $pesan_gagal = $s['pesan_gagal'];
            $ada = $this->db->query("select $relasikolom from $tabel where $relasikolom='$id' and isdeleted=0")->num_rows();
            if ($ada > 0) {
                $Sukses = "T";
                $Pesan = $pesan_gagal;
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

    public function hapusdetail($tabeldetail, $tabelmaster, $syarathapus, $id, $temp_id, $controller)
    {
        //cek syarat hapus dulu.
        $Sukses = "Y";
        $this->db->trans_begin();;
        foreach ($syarathapus as $s) {
            $tabel = $s['tabel'];
            $relasikolom = $s['relasikolom'];
            $pesan_gagal = $s['pesan_gagal'];
            $ada = $this->db->query("select $relasikolom from $tabel where $relasikolom='$id' and hps=0")->num_rows();
            if ($ada > 0) {
                $Sukses = "T";
                $Pesan = $pesan_gagal;
                $hasil = array('Sukses' => $Sukses,
                    'Pesan' => $Pesan);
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

            $total      = 0;

            $su = $this->db->query("select ifnull(sum(total),0) as total
                                    from $tabeldetail where 
                                    temp_id=$temp_id and isdeleted=0");

            if ($su->num_rows() > 0) {
                $suk = $su->row_array();
                $total = $suk["total"];
               
            }

           
            $new["total"] = $total;
          
          

            $this->db->where(array("temp_id" => $temp_id, "isdeleted" => "0"));
            $this->db->update("$tabelmaster", $new);

            $yz = $this->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0")->num_rows();
            if ($yz == 0) {
                $disable = "Y";
            } else {
                $disable = "T";
            }

            $hasil = array('Sukses' => "Y",
                'Pesan' => "Berhasil",
                "disablemaster" => ["transaksi" => $controller,
                    "content" => [["id" => "idsuplier", "enable" => $disable]],
                ],
                "data" => array("transaksi" => "storepesanbaru",
                    "total" => convMoney($total),
                   
                ),
            );

        }
        $this->db->trans_commit();
        return $hasil;
    }
}
