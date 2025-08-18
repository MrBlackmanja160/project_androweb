<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_saldoakhir extends CI_Model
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

    private function _get_datatables_query()
    {

        //it set manually
        $level = $this->session->userdata("level");


        if ($level == "SUPER ADMIN") {
            $kondisi = ["a.isdeleted" => 0];
        } elseif ($level == "MOTORIS") {
            $idsales_asdivisi = $this->session->userdata("idsales_asdivisi");
            $kondisi = ["a.isdeleted" => 0, "a.idsales_asdivisi" => $idsales_asdivisi];
        } else {
            $idsales_asdivisi = $this->session->userdata("idsales_asdivisi");
            $kondisi = ["a.isdeleted" => 0, "a.idsales_asdivisi" => $idsales_asdivisi];
        }



        $this->db->select("a.*,b.nama as toko");
        $this->db->from($this->tabel);
        $this->db->join("m_toko b", "a.idpelanggan=b.id", "left");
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
        $this->db->select("a.*,concat(b.kode,' # ',b.nama) as namabarang,c.satuan");
        $this->db->from($this->tabelDet);
        $this->db->join("m_barang b", "a.idbarang=b.id", "left");
        $this->db->join("m_satuanbarang c", "b.idsatuan=c.id", "left");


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

    public function savedetail($master, $items, $temp_id, $iduser)
    {
        $this->db->trans_begin();;
        $Sukses = "Y";
        $Pesan = "";

        $tabel = $master['tabeldet'];
        $tabelmaster = $master['tabel'];

        $databukti = $this->db->query("select * from $tabelmaster where temp_id=$temp_id")->row_array();
        $data = []; //array data insert/update
        $fieldunik = []; //array for cek unik data

        foreach ($items as $k) { //menginisialisasi value per colom dan cek unik data

            $field = $k['nm'];
            $value = $this->input->post("$field");
            $jenis = $k['jns'];
            if ($k["readonly"] == "") {
                $nilai = valtodb($jenis, $value);
                $data["$field"] = $nilai;
                $unik = $k['unik'];
                $label = $k['label'];

                if ($unik == "Y") {
                    $dt['kolom'] = $field;
                    $dt['label'] = $label; //fungsinya buat nanti show
                    $dt['value'] = $this->input->post("$field");

                    $fieldunik[] = $dt;
                }
            }
        }

        $stokakhir = valtodb("money", $this->input->post("stokakhir"));
        $id = $this->input->post("idM7");
        $g = $this->db->query("select * from $tabel where temp_id=$temp_id  and id='$id' and isdeleted=0");



        if ($g->num_rows() == 0) {
            $action = "add";
        } else {
            $sy = $g->row_array();
            $id = $sy["id"];
            $action = "edit";
        }

        $data["stokakhir"] = $stokakhir;
        if ($Sukses == "Y") {
            if ($action == "add") {
            } elseif ($action == "edit") {
                $dtuser = getInfoUser($iduser);
                $data['idusere'] = $iduser;
                $data['usere'] = $dtuser["user"];
                $data['modified'] = date('Y-m-d H:i:s');
            }
        }

        $data['stokawal'] = $sy['stokawal'];
        $data['barangdatang'] = $sy['barangdatang'];
        $jmlstok = $data['stokawal'] + $data['barangdatang'];

        if ($Sukses == "Y") {
            if ($jmlstok < $stokakhir) {
                $Sukses = "T";
                $Pesan = "Gagal, Input Stok akhir mengakibatkan penjualan minus
Jumlah Stok = $jmlstok
Akan Input Stok Akhir = $stokakhir";
            } else {
                if ($action == "add") {
                    $this->db->set('id', 'UUID()', false);
                    $this->db->insert("$tabel", $data);
                } elseif ($action == "edit") {

                    // $this->db->where("id", $id);
                    // $this->db->update("$tabel", $data);

                    // $sy = $g->row_array();
                    // $temp_idcheckin = $sy["temp_idcheckin"];

                    // //hitung Penjualan 
                    // hitungPenjualan($id);
                    $jenisrevisi = ($this->input->post("jenis") != null) ? $this->input->post("jenis") : "";

                    if ($jenisrevisi == "revisi") {


                        // echo "dihitung penjualannya gaes";
                        // hitungPenjualanrevisi($id);
                        // $jenisRevisi = "stokAwal";
                        // rekalkulasiStokSPG($id, $jenisRevisi, $stokawal);


                        /*
                    1. Cek Stok SPG Saat Before 
                    2. Ubah Stok Awal Before menjadi Stok Awal Skrg 
                    3. Hitung Saldo Stok = Stok Awal Skrg + Barang Datang + Retur Barang
                    4. Compare Saldo Stok dengan Jml Penjualan 
                    5. Jika Saldo Stok < Jml Penjualan -> Warning 
                    6. Jika Saldo Stok >= Jml Penjualan -> Lanjut
                    7. Update Stok SPG Det
                    */
                        $dt1 = $this->db->query("select * from $tabel where id='$id'")->row_array();
                        $ckbarangdatang = $dt1['barangdatang'];
                        $ckstokawal = $dt1['stokawal'];
                        // $cksaldoakhir = $dt1['stokakhir'];

                        $totalstoksementara = $ckstokawal + $ckbarangdatang;

                        if ($stokakhir > $totalstoksementara) {
                            $Sukses = "T";
                            $Pesan = "Gagal, Stok Akhir Melebihi Stok Awal + Barang Datang";
                        } else {
                            $saldoPenjualanSetelahRevisi = $totalstoksementara - $stokakhir;

                            $upd['stokakhir'] = $stokakhir;
                            $upd['penjualan'] = $saldoPenjualanSetelahRevisi;

                            $this->db->where("id", $id);
                            $this->db->update("$tabel", $upd);
                        }
                    } else {
                        // hitungStokAkhir("stokawal",$stokawal,)
                        $this->db->where("id", $id);
                        $this->db->update("$tabel", $data);
                        $Pesan = "Berhasil";
                    }
                }
            }
            // $Pesan = "Berhasil";
        }

        $this->db->trans_commit();
        $hasil = array(
            'Sukses' => $Sukses,
            'Pesan' => $Pesan,
            "nourut" => "",
            "kodebarcode" => "",
            "data" => array(
                "transaksi" => "InputStok",
                "total" => "",
                "dpp" => "",
                "service_charge" => "",
                "pajak" => "",
                "grandtotal" => "",
                "grandakhir" => "",
                "inputbayar" => "",
                "totaljasaorang" => "",
                "kembalian" => "",
                "terbilang" => "",
            ),
            "disablemaster" => [
                "transaksi" => $master["controller"],
                "content" => [["id" => "idpelanggan", "enable" => "T"]],
            ],
        );
        return $hasil;
    }
    public function savedetailbackdate($master, $items, $temp_id, $iduser)
    {
        $this->db->trans_begin();;
        $Sukses = "Y";
        $Pesan = "";

        $tabel = $master['tabeldet'];
        $tabelmaster = $master['tabel'];

        $databukti = $this->db->query("select * from $tabelmaster where temp_id=$temp_id")->row_array();
        $data = []; //array data insert/update
        $fieldunik = []; //array for cek unik data

        foreach ($items as $k) { //menginisialisasi value per colom dan cek unik data

            $field = $k['nm'];
            $value = $this->input->post("$field");
            $jenis = $k['jns'];
            if ($k["readonly"] == "") {
                $nilai = valtodb($jenis, $value);
                $data["$field"] = $nilai;
                $unik = $k['unik'];
                $label = $k['label'];

                if ($unik == "Y") {
                    $dt['kolom'] = $field;
                    $dt['label'] = $label; //fungsinya buat nanti show
                    $dt['value'] = $this->input->post("$field");

                    $fieldunik[] = $dt;
                }
            }
        }

        $stokakhir = valtodb("money", $this->input->post("stokakhir"));
        $id = $this->input->post("idM7");
        $g = $this->db->query("select * from $tabel where temp_id=$temp_id  and id='$id' and isdeleted=0");


        if ($g->num_rows() == 0) {
            $action = "add";
        } else {
            $sy = $g->row_array();
            $id = $sy["id"];
            $action = "edit";
        }

        $data["stokakhir"] = $stokakhir;
        if ($Sukses == "Y") {
            if ($action == "add") {
            } elseif ($action == "edit") {
                $dtuser = getInfoUser($iduser);
                $data['idusere'] = $iduser;
                $data['usere'] = $dtuser["user"];
                $data['modified'] = date('Y-m-d H:i:s');
            }
        }

        $data['stokawal'] = $sy['stokawal'];
        $data['barangdatang'] = $sy['barangdatang'];
        $jmlstok = $data['stokawal'] + $data['barangdatang'];

        if ($Sukses == "Y") {
            if ($jmlstok < $stokakhir) {
                $Sukses = "T";
                $Pesan = "Gagal, Input Stok akhir mengakibatkan penjualan minus
Jumlah Stok = $jmlstok
Akan Input Stok Akhir = $stokakhir";
            } else {
                if ($action == "add") {
                    $this->db->set('id', 'UUID()', false);
                    $this->db->insert("$tabel", $data);
                } elseif ($action == "edit") {
                    $this->db->where("id", $id);
                    $this->db->update("$tabel", $data);

                    $sy = $g->row_array();
                    $temp_idcheckin = $sy["temp_idcheckin"];

                    //hitung Penjualan 
                    hitungPenjualan($id);
                }
                $Pesan = "Berhasil";
            }
        }

        $this->db->trans_commit();
        $hasil = array(
            'Sukses' => $Sukses,
            'Pesan' => $Pesan,
            "nourut" => "",
            "kodebarcode" => "",
            "data" => array(
                "transaksi" => "InputStok",
                "total" => "",
                "dpp" => "",
                "service_charge" => "",
                "pajak" => "",
                "grandtotal" => "",
                "grandakhir" => "",
                "inputbayar" => "",
                "totaljasaorang" => "",
                "kembalian" => "",
                "terbilang" => "",
            ),
            "disablemaster" => [
                "transaksi" => $master["controller"],
                "content" => [["id" => "idpelanggan", "enable" => "T"]],
            ],
        );
        return $hasil;
    }

    function savedetail_old($master, $items)
    {
        $this->db->trans_begin();
        $tabel        = $master['tabeldet'];
        $tabelmaster  = $master['tabel'];
        $tabelacuan   = "m_barang";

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
            }

            if ($unik == "Y") {
                $dt['kolom'] = $field;
                $dt['label'] = $label; //fungsinya buat nanti show
                $dt['value'] = $this->input->post("$field");
                $fieldunik[]   = $dt;
            }
        }

        $idbarang   = $this->input->post("idbarang");


        $harga = getHargaJualProduk($idbarang);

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

        //cek ketersediaan barang

        $ketentuan_input = getKetentuanInput();
        $ytmultisatuan = $ketentuan_input["ytmultisatuan"];

        $u = $this->db->query("select idsatuan from $tabelacuan where id='$idbarang'")->row_array();

        if ($ytmultisatuan == "Y" && $action == "add") {
            $iddetail = $id;
            $ceksdhada = $this->db->query("select * from $tabel where id='$iddetail'");
            if ($ceksdhada->num_rows() == 1) {
                $x = $ceksdhada->row_array();
                $idsatuaninput = $x["idsatuan"];
            } else {
                $idsatuaninput = $this->input->post("idsatuan");
            }
        } elseif ($ytmultisatuan == "Y" && $action == "edit") {
            $iddetail = $id;
            $ceksdhada = $this->db->query("select * from $tabel where id='$iddetail'");
            $x = $ceksdhada->row_array();
            $idsatuaninput = $x["idsatuan"];
        } else {
            $idsatuaninput = $u["idsatuan"];
        }

        $databuktimaster = $this->db->query("select * from $tabelmaster where temp_id=$temp_id")->row_array();
        $idsales_asdivisi = $databuktimaster["idsales_asdivisi"];

        $qtyinput = $qty;

        $xx = $this->db->query("select b.nobukti, a.* from $tabel a left join $tabelmaster b on a.temp_id=b.temp_id
         where a.isdeleted=0 and a.idbarang='$idbarang' and a.status='O'
                            and b.isdeleted=0 and a.temp_id<>$temp_id")->result_array();

        $yy = getAkumBarang($idbarang, $idsales_asdivisi);
        $dtbarang = barangShowOne($idbarang);
        $namabarang = $dtbarang["barang"];

        $qtysedanginput = 0;
        foreach ($xx as $x) {
            $idbarang = $x["idbarang"];
            if (JENISAPLIKASI == "TOKOBESI") {
                $idsatuansdginput = $x["idsatuan"];
            } else {
                $u = $this->db->query("select idsatuan from $tabelacuan where id='$idbarang'")->row_array();
                $idsatuansdginput = $u["idsatuan"];
            }

            $qtysdginput = $x["qty"];

            $qtysedanginput += convInputan($idbarang, $idsatuaninput, $idsatuansdginput, $qtysdginput);
        }

        $stokready = $yy["s_akhir"];
        $stokreadyconvert = ConvInputanReady($idbarang, $stokready, $idsatuaninput);

        // $sisa = floatval($stokreadyconvert) - floatval($qtysedanginput) - floatval($qtyinput);
        $sisa = $stokreadyconvert - $qtysedanginput - $qtyinput;
        // echo "sisanya adalah $sisa";

        if ($sisa < 0) {
            $ux = $this->db->query("select satuan from m_satuanbarang where id='$idsatuaninput'")->row_array();
            $satuannya = $ux["satuan"];
            $Sukses = "T";
            $Pesan = "Sisa Stok $namabarang Tidak mencukupi, Saldo Akhir = $stokreadyconvert $satuannya, Sedang Input = $qtysedanginput, Akan Input = $qtyinput";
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

            $c1 = $this->db->query("select ytpajak,ifnull(potonganpenjualan,0) as pot from $tabelmaster where temp_id=$temp_id");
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
            $new["potonganpenjualan"] = $potongan;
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



        $this->db->trans_commit();
        $hasil    = array(
            'Sukses'    => $Sukses,
            'Pesan'     => $Pesan,
            "data"      => array(
                "transaksi"   => "Produk",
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
    function savemaster($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko, $from = NULL)
    {
        $tabel       = $master['tabel'];
        $tabeldetail = $master["tabeldet"];

        $temp_idcheckin  = checkStatusLog($idsales_asdivisi);
        $infoLog         = infoLog($temp_idcheckin, $idsales_asdivisi);

        // TODO chek actionnya edit atau add
        $cek         = $this->db->query("select id,temp_id,status,nobukti from $tabel where temp_id=$temp_id and isdeleted=0");
        // echo $this->db->last_query();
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

        if ($ada == 0) { // TODO jika belum ada datanya maka action add
            $action = "add";
            $id = "";
            $nobukti            = getNobuktiNewSales("SK", $idsales_asdivisi, $tabel);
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

        if ($from == "android") {
            unset($data["foto"]);
        }

        if ($action == "add") {
            //kodebukti = HS
            //idproyek = 
            //TODO setting kolom default
            $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from $tabel where isdeleted=0")->row_array();
            $data["num"]        = $k["maxnum"]; // TODO digunakan untuk mengurutkan data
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
            $potonganpenjualan = valtodb("angka", $this->input->post("potonganpenjualan"));
            $grandakhir = $grandtotal - $potonganpenjualan;
            $data["grandakhir"] = $grandakhir;

            //idbayar
            $data["idbayar"] = getIdBayar("TUNAI");
        } elseif ($action == "edit") {
            $data['usere']      = $infoLog["nama"];
            $data['idusere']    = $infoLog["idsales_asdivisi"];
            $data['modified']   = date('Y-m-d H:i:s');
        }

        $Sukses  = "Y";
        $Pesan   = "";

        if ($action == "edit" && $status != "O") {
            // echo "action $action, status $status";
            $Sukses = "T";
            $Pesan  = "Status bukan O, Gagal Edit";
        }

        //TODO cek apakah masih ada status returpembelian yang statusnya O

        if ($action == "add") {
            $yy = $this->db->query("select * from t_stoksaldoakhirspg where isdeleted=0 and temp_idcheckin=$temp_idcheckin")->num_rows();
            if ($yy > 0) {
                $Sukses = "T";
                $Pesan  = "Gagal, Sdh Ada Inputan Stok Barang Datang Untuk Kunjungan ini. 1x Kunjungan hanya bisa melakukan 1x input Stok Awal";
            }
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
                $data["idpelanggan"] = $idtoko;
                $this->db->set('id', 'UUID()', FALSE);
                $this->db->insert("$tabel", $data);
            } elseif ($action == "edit") {
                unset($data["tglinvoice"]);
                unset($data["nobukti"]);

                unset($data["status"]);
                unset($data["idsales_asdivisi"]);
                unset($data["idpelanggan"]);

                $this->db->where("id", $id);
                $this->db->update("$tabel", $data);
            }

            // //cek sum detail, dan kemudian update..

            // $su  = $this->db->query("select ifnull(sum(total),0) as total from $tabeldetail where temp_id=$temp_id and isdeleted=0");
            // $total = 0;
            // if ($su->num_rows() > 0) {
            //     $suk   = $su->row_array();
            //     $total = $suk["total"];
            // }

            // if ($mode == "simpan") {
            //     //cek all produk
            //     $allproduks = $this->db->query("select id from m_barang where isdeleted=0 order by nama asc")->result_array();
            //     $no = 0;
            //     foreach ($allproduks as $a) {
            //         $no++;

            //         $dt                   = [];
            //         $dt["temp_id"]        = $temp_id;
            //         // $dt["hargarbp"]       = $a["hargajual"];
            //         // $dt["hargacbp"]       = $a["hargajualcbp"];
            //         $dt["temp_id"]        = $temp_id;
            //         $dt["temp_idcheckin"] = $temp_idcheckin;
            //         $dt["idtoko"]         = $infoLog["idtoko"];
            //         $dt["idbarang"]       = $a["id"];
            //         $dt["idsales_asdivisi"] = $idsales_asdivisi;
            //         $dt["isdeleted"]       = 0;

            //         $kond = $dt;

            //         $dt["stokawal"]        = 0;
            //         $dt["barangdatang"]    = 0;
            //         $dt["stokakhir"]       = 0;
            //         $dt["penjualan"]       = 0;

            //         $this->db->where($kond);
            //         $ada =  $this->db->get("$tabeldetail")->num_rows();

            //         if ($ada == 0) {

            //             $this->db->set('id', 'UUID()', false);
            //             $this->db->insert("$tabeldetail", $dt);
            //         }
            //     }
            // }




            //cek sum detail, dan kemudian update..




            $ky = $this->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0 ");
            if ($mode == "posting") {
                //   echo "masuk {Posting -1";

                if ($ky->num_rows() == 0) {
                    $Sukses = "T";
                    $Pesan = "Gagal Posting, Belum ada Detail";
                } else {


                    if ($Sukses == "Y") {


                        //update detail 

                        foreach ($ky->result_array() as $k) {

                            $stokakhir = $k["stokakhir"];
                            $id       = $k["id"];
                            $jenis = "stokAkhir";


                            $recal = rekalkulasiStokSPG($id, $jenis, $stokakhir);

                            $data["stokawal"] = $recal["stokawal"];
                            $data["barangdatang"] = $recal["barangdatang"];
                            $data["stokakhir"] = $recal["stokakhir"];
                            $data["penjualan"] = $recal["penjualan"];

                            // $this->db->where("id", $id);
                            // $this->db->update("$tabeldetail", $data);
                        }


                        $this->db->query("update $tabel set status='C' where temp_id=$temp_id");
                        $status = "C";
                        $Sukses = "Y";
                        $Pesan  = "Berhasil";
                    }
                }
            } else {
                $Pesan = "Berhasil";
            }

            // if ($mode == "posting") {
            //     if ($ky->num_rows() == 0) {
            //         $Sukses = "T";
            //         $Pesan = "Gagal Posting, Belum ada Detail";
            //     } else {
            //         if ($Sukses == "Y") {
            //             foreach($ky->result_array() as $k){
            //                 $iddetail = $k["id"];
            //                 $result = hitungPenjualan($iddetail);
            //                 $Sukses = $result["Sukses"];
            //                 $Pesan = $result["Pesan"];
            //                 if($Sukses=="T"){
            //                     break;
            //                 }
            //             }

            //             if($Sukses == "Y"){
            //                 $this->db->query("update $tabel set status='C' where temp_id=$temp_id");
            //                 $status = "C";
            //                 $Sukses = "Y";
            //                 $Pesan  = "Berhasil";

            //             }


            //         }
            //     }
            // } else {
            //     $Pesan = "Berhasil";
            // }
        }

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
    function saveMasterSaldoAkhirBackdate($master, $items, $mode, $idsales_asdivisi, $temp_id, $idtoko, $from = NULL)
    {
        $tabel       = $master['tabel'];
        $tabeldetail = $master["tabeldet"];

        $temp_idcheckin  = $this->input->post('temp_idcheckin');
        $ytbackdate  = $this->input->post('ytbackdate');
        $infoLog         = infoLog($temp_idcheckin, $idsales_asdivisi, $ytbackdate);
        $kk2 = $this->db->query("select nama from m_toko where id='$idtoko'")->row_array();
        $pelanggan = $kk2["nama"];

        // TODO chek actionnya edit atau add
        $cek         = $this->db->query("select id,temp_id,status,nobukti from $tabel where temp_id=$temp_id and isdeleted=0");
        // echo $this->db->last_query();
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

        if ($ada == 0) { // TODO jika belum ada datanya maka action add
            $action = "add";
            $id = "";
            $nobukti            = getNobuktiNewSales("SK", $idsales_asdivisi, $tabel);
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

        if ($from == "android") {
            unset($data["foto"]);
        }

        $createdBackdate = new DateTime("$infoLog[time_check_in]");
        $created = $createdBackdate->modify('+2 minutes')->format("Y-m-d H:i:s");

        if ($action == "add") {
            //kodebukti = HS
            //idproyek = 
            //TODO setting kolom default
            $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from $tabel where isdeleted=0")->row_array();
            $data["num"]        = $k["maxnum"]; // TODO digunakan untuk mengurutkan data
            $data["iddivisi"]   = ""; // $this->input->post("iddivisi");
            $data["nobukti"]    = $nobukti;
            $data['isdeleted']  = 0;
            $data['useri']      = $infoLog["nama"];
            $data['iduseri']    = $infoLog["idsales_asdivisi"];
            $data['created']    = $created;
            $data["status"]     = "O";
            $data["ytbackdate"]     = "Y";
            $data["temp_id"]    = $temp_id;
            $data["tglinvoice"] = $infoLog["date_check_in"];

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
            $potonganpenjualan = valtodb("angka", $this->input->post("potonganpenjualan"));
            $grandakhir = $grandtotal - $potonganpenjualan;
            $data["grandakhir"] = $grandakhir;

            //idbayar
            $data["idbayar"] = getIdBayar("TUNAI");
        } elseif ($action == "edit") {
            $data['usere']      = $infoLog["nama"];
            $data['idusere']    = $infoLog["idsales_asdivisi"];
            $data['modified']   = date('Y-m-d H:i:s');
        }

        $Sukses  = "Y";
        $Pesan   = "";

        if ($action == "edit" && $status != "O") {
            // echo "action $action, status $status";
            $Sukses = "T";
            $Pesan  = "Status bukan O, Gagal Edit";
        }

        //TODO cek apakah masih ada status returpembelian yang statusnya O

        if ($action == "add") {
            $yy = $this->db->query("select * from t_stoksaldoakhirspg where isdeleted=0 and temp_idcheckin=$temp_idcheckin")->num_rows();
            if ($yy > 0) {
                $Sukses = "T";
                $Pesan  = "Gagal, Sdh Ada Inputan Stok Barang Datang Untuk Kunjungan ini. 1x Kunjungan hanya bisa melakukan 1x input Stok Awal";
            }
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
                $data["idpelanggan"] = $idtoko;
                $this->db->set('id', 'UUID()', FALSE);
                $this->db->insert("$tabel", $data);
            } elseif ($action == "edit") {
                unset($data["tglinvoice"]);
                unset($data["nobukti"]);

                unset($data["status"]);
                unset($data["idsales_asdivisi"]);
                unset($data["idpelanggan"]);

                $this->db->where("id", $id);
                $this->db->update("$tabel", $data);
            }

            // //cek sum detail, dan kemudian update..

            // $su  = $this->db->query("select ifnull(sum(total),0) as total from $tabeldetail where temp_id=$temp_id and isdeleted=0");
            // $total = 0;
            // if ($su->num_rows() > 0) {
            //     $suk   = $su->row_array();
            //     $total = $suk["total"];
            // }

            if ($mode == "simpan") {
                //cek all produk
                $allproduks = $this->db->query("select id from m_barang where isdeleted=0 order by nama asc")->result_array();
                $no = 0;
                foreach ($allproduks as $a) {
                    $no++;

                    $dt                   = [];
                    // $dt["temp_id"]        = $temp_id;
                    // $dt["hargarbp"]       = $a["hargajual"];
                    // $dt["hargacbp"]       = $a["hargajualcbp"];
                    $dt["temp_id"]        = $temp_id;
                    $dt["temp_idcheckin"] = $temp_idcheckin;
                    $dt["idtoko"]         = $infoLog["idtoko"];
                    $dt["idbarang"]       = $a["id"];
                    $dt["idsales_asdivisi"] = $idsales_asdivisi;
                    $dt["isdeleted"]       = 0;

                    $kond = $dt;

                    $dt["stokawal"]        = 0;
                    $dt["barangdatang"]    = 0;
                    $dt["stokakhir"]       = 0;
                    $dt["penjualan"]       = 0;

                    $this->db->where($kond);
                    $ada =  $this->db->get("$tabeldetail")->num_rows();

                    if ($ada == 0) {

                        $this->db->set('id', 'UUID()', false);
                        $this->db->insert("$tabeldetail", $dt);
                    }
                }
            }




            //cek sum detail, dan kemudian update..




            $ky = $this->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0 ");
            if ($mode == "posting") {
                //   echo "masuk {Posting -1";

                if ($ky->num_rows() == 0) {
                    $Sukses = "T";
                    $Pesan = "Gagal Posting, Belum ada Detail";
                } else {


                    if ($Sukses == "Y") {


                        //update detail 

                        foreach ($ky->result_array() as $k) {

                            $stokakhir = $k["stokakhir"];
                            $id       = $k["id"];
                            $temp_idcheckin = $k['temp_idcheckin'];
                            $jenis = "stokAkhir";


                            $recal = rekalkulasiStokSPG($id, $jenis, $stokakhir);

                            $data["stokawal"] = $recal["stokawal"];
                            $data["barangdatang"] = $recal["barangdatang"];
                            $data["stokakhir"] = $recal["stokakhir"];
                            $data["penjualan"] = $recal["penjualan"];

                            $this->db->where("id", $id);
                            $this->db->update("$tabeldetail", $data);
                        }


                        $this->db->query("update $tabel set status='C' where temp_id=$temp_id");
                        $status = "C";
                        $Sukses = "Y";
                        $Pesan  = "Berhasil";
                    }
                }
            } else {
                $Pesan = "Berhasil";
            }

            // if ($mode == "posting") {
            //     if ($ky->num_rows() == 0) {
            //         $Sukses = "T";
            //         $Pesan = "Gagal Posting, Belum ada Detail";
            //     } else {
            //         if ($Sukses == "Y") {
            //             foreach($ky->result_array() as $k){
            //                 $iddetail = $k["id"];
            //                 $result = hitungPenjualan($iddetail);
            //                 $Sukses = $result["Sukses"];
            //                 $Pesan = $result["Pesan"];
            //                 if($Sukses=="T"){
            //                     break;
            //                 }
            //             }

            //             if($Sukses == "Y"){
            //                 $this->db->query("update $tabel set status='C' where temp_id=$temp_id");
            //                 $status = "C";
            //                 $Sukses = "Y";
            //                 $Pesan  = "Berhasil";

            //             }


            //         }
            //     }
            // } else {
            //     $Pesan = "Berhasil";
            // }
        }

        $terbilang = "Rp " . number_format($grandtotal, 2, ",", ".") . " == " . terbilang($grandtotal) . " ==";

        $hasil    = array(
            'Sukses'    => $Sukses,
            'Pesan'     => $Pesan,
            "tanggal"   => $infoLog["date_check_in"],
            "pelanggan" => $pelanggan,
            "Nobukti"   => $nobukti,
            "Status"    => $status,
            "Mode"      => $mode,
            "temp_id"   => $temp_id,
            "temp_idcheckin"   => $temp_idcheckin,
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

        $cek2 = $this->db->query("select * from $tabelmaster where status='O' and isdeleted=0 and idsales_asdivisi='$idsales_asdivisi' and temp_id<>$temp_id")->num_rows();
        if ($cek2 > 0) {
            $Sukses = "T";
            $Pesan  = "Gagal, Masih ada Input Stok status O";
        }
        if ($Sukses == "Y") {
            //cek stok yang masih ada 

            // echo "woyooo";
            // echo "masuk detail"
            $product = $this->db->query("select b.idbarang as id, a.nama as text from jabatan_stok b left join m_barang a on b.idbarang=a.id where b.isdeleted=0 and b.idjabatan=8")->result_array();
            //hapus detail inputan 
            $this->db->query("delete from $tabeldet where temp_id=$temp_id");


            foreach ($product as $p) {
                // echo "manuk ke <br>";
                $idbarang = $p["id"];
                $idsatuan = getSatuanBarang($idbarang);


                $ins = [];
                $ins["isdeleted"] = 0;
                $ins["created"]  = date("Y-m-d H:i:s");
                $ins["temp_id"]  = $temp_id;
                $ins["idbarang"] = $idbarang;
                $ins["idsatuan"] = $idsatuan;
                // $ins["idsatuan"] = $idsatuan;
                // $ins["harga"]    = $harga;
                // $ins["qty"]      = 0;

                $this->db->set('id', 'UUID()', FALSE);
                $this->db->insert("$tabeldet", $ins);

                // echo "ini masuk <br>";


                //cek di s
            }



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

    function hpsM7($tabelmaster, $tabeldetail,$syarathapus, $id, $temp_id, $iduser)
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
            $this->db->where("id",$id);
            $data["isdeleted"] = "1";
            
            $dtuser          = getInfoUser(($iduser));
            $data["userd"]   = $dtuser["user"];
            $data["iduserd"] = $iduser;
            $data["deleted"] = date("Y-m-d H:i:s");

            $this->db->update("$tabeldetail",$data);
            

            //  $total = 0;
            //  $pajak = 0;
            //  $grandtotal = 0;

            //  $c1 = $this->db->query("select ytpajak,ifnull(potonganpenjualan,0) as pot from $tabelmaster where temp_id=$temp_id");
            //  $cp = $c1->num_rows();
            //  if($cp==0){
            //      $ytpajak = "T";
            //      $potongan = 0;
            //  }else{
            //      $kj = $c1->row_array();
            //      $ytpajak = $kj["ytpajak"];
            //      $potongan = $kj["pot"];
            //  }

            
            //  $su      = $this->db->query("select ifnull(sum(total),0) as total from $tabeldetail where temp_id=$temp_id and isdeleted=0");
            //  if($su->num_rows()>0){
            //      $suk   = $su->row_array();
            //      $total = $suk["total"];
            //  }

             //total               -> jadi persediaan 
             //potongan            -> pendapatan 
             //totalbayarsblmpajak -> total-potongan 
             //pajak               = 10* totalbayarsebelumpajak 
             //totalsetelahpajak   = totalbayarsebelumpajak + pajak 

             //urutannya = total, potongan, grandtotal, pajak, grandakhir

            //  $new["total"] = $total;
            //  $new["potonganpenjualan"] = $potongan;
            //  $grandtotal = $total - $potongan; 

            //  if($ytpajak=="Y"){
            //    $pajak = (10/100) * $grandtotal;
            //  }else{
            //    $pajak = 0;
            //  }

            //  $new["grandtotal"] = $grandtotal;
            //  $new["pajak"]      = $pajak;
            //  $grandakhir  = $grandtotal + $pajak;
            //  $new["grandakhir"] = $grandakhir;
            //  $terbilang         = terbilang($grandakhir);

            //  $dmaster           = $c1->row_array();
            //  $potongan          = $dmaster["pot"];
            //  $grandakhir        = $grandtotal  - $potongan;
            //  $new["grandakhir"] = $grandakhir;
            
             ///batas

            //  $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
            //  $this->db->update("$tabelmaster",$new);
             
        //      $Pesan = "Berhasil";

        //      $hasil    = array('Sukses'    => $Sukses,
        //      'Pesan'     => $Pesan,
        //      "data"      => array( "transaksi"   => "Pembelian",
        //                            "total"       => convMoney($total),
        //                            "pajak"       => convMoney($pajak),
        //                            "grandtotal"  => convMoney($grandtotal),
        //                            "grandakhir"  => convMoney($grandakhir),
        //                            "terbilang"   => $terbilang
        //                          ),
        //     "disablemaster" =>  ["transaksi"=>"Pembelian",
        //                           "content" => [["id"=>"idsuplier","enable"=>"Y"]]
        //                                            ]
        //    );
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

            $c1 = $this->db->query("select ytpajak,ifnull(potonganpenjualan,0) as pot from $tabelmaster where temp_id=$temp_id");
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
            $new["potonganpenjualan"] = $potongan;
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
}
