<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_penjualanoutlet extends CI_Model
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
        $this->db->select("a.*,d.bayar,e.namalengkap");
        $this->db->from($this->tabel);
        $this->db->join("m_bayar d", "a.idbayar=d.id", "left");
        $this->db->join("m_pelanggan e", "a.idpelanggan=e.id", "left");

        $ketentuaninput = getKetentuanInput();
        $ytgunakantutup = $ketentuaninput["ytgunakantutup"];
        $tahuntutup = $ketentuaninput["tahuntutup"];
        $bulantutup = $ketentuaninput["bulantutup"];

        if($ytgunakantutup=="Y"){
            $kondisi["YEAR(a.tglinvoice)"] = $tahuntutup;
            $kondisi["MONTH(a.tglinvoice)"] = $bulantutup;
        } 

        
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

    public function get_datatablesandroid()
    {
        $this->_get_datatables_query();
        // if ($_POST['length'] != -1) {
        //     $this->db->limit($_POST['length'], $_POST['start']);
        // }

        $query = $this->db->get();
        return $query->result_array();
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
        $this->db->select("a.*,format(a.qty,0) as qty, concat(b.kode,' # ',b.nama) as namabarang,
                               concat(d.kode,' # ',d.nama) as namaroom,
                               concat(e.kode,' # ',e.nama) as namakitchen,
                               concat(f.kode,' # ',f.nama) as namaguide,
                               concat(g.nobukti,' # ',g.nama) as namapaket,
                               c.satuan");
        $this->db->from($this->tabelDet);
        $this->db->join("m_barang b", "a.idbarang=b.id", "left");
        $this->db->join("m_rooms d", "a.idbarang=d.id", "left");
        $this->db->join("m_itemkitchen e", "a.idbarang=e.id", "left");
        $this->db->join("m_guideservice f", "a.idbarang=f.id", "left");
        $this->db->join("t_paket g", "a.idbarang=g.id", "left");
        $this->db->join("m_satuanbarang c", "a.idsatuan=c.id", "left");

        $kondisi = ["a.temp_id" => $this->temp_id, "a.isdeleted" => "0", "a.ytpaket<>" => "Y"];
        
        $this->db->where($kondisi);
        $i = 0;

        foreach ($this->column_searchDet as $item) // loop column
        {
            if(ISSET($_POST['search']['value'])){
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

            }
            
            $i++;
        }

        // if(isset($_POST['order'])) // here order processing
        // {
        //     $this->db->order_by($this->column_orderDet[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        // }
        // else if(isset($this->orderDet))
        // {
        //     $order = $this->orderDet;
        //     $this->db->order_by(key($order), $order[key($order)]);
        // }

        // $this->db->order_by("a.jenisitem","asc");
        $this->db->order_by("a.num", "asc");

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
    public function get_datatablesDetAndroid()
    {
        $this->_get_datatables_queryDet();
      

        $query = $this->db->get();
        return $query->result_array();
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
        $idpelangganyangdipakai = isset($_POST["suplieryangdipakai"]) ? $this->input->post("suplieryangdipakai") : "Tidak Ada";
        //  echo "ini yang dipakai".$this->input->post("suplieryangdipakai");
        $Sukses = "Y";
        $Pesan = "T";

        if ($idpelangganyangdipakai == "Tidak Ada") {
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

                if ($idpelangganyangdipakai == $idsup) {
                    if ($harga == "0" || $harga == "") {
                        $Sukses = "T";
                        $Pesan = "Harga Beli untuk Suplier yang dipakai tidak boleh Kosong/Nol";
                        break;
                    }
                    $ypakai = "Y";
                }
                $new["idbarang"] = $idbarang;
                $new["idpelanggan"] = $idsup;
                $new["harga"] = $harga;
                $new["ypakai"] = $ypakai;

                $cek = $this->db->query("select id from hargabelibarang where idpelanggan='$idsup' and idbarang='$idbarang'")->num_rows();
                if ($cek == 0) {
                    $this->db->set('id', 'UUID()', false);
                    $this->db->insert("hargabelibarang", $new);
                } else {
                    $this->db->where(array("idpelanggan" => $idsup, "idbarang" => $idbarang));
                    $this->db->update("hargabelibarang", $new);
                }
            }
        }

        $this->db->trans_commit();
        $hasil = array('Sukses' => $Sukses, 'Pesan' => $Pesan);
        return $hasil;
    }

    public function savedetailroom($master, $items, $dtpaket)
    {
        $this->db->trans_begin();;
        $Sukses = "Y";
        $Pesan = "";
        $jenisitem = "room";
        $tabelacuan = "m_rooms";

        $tabel = $master['tabeldet'];
        $tabelmaster = $master['tabel'];
        $iddivisi = $this->session->userdata("iddivisi");
        $action = $this->input->post("action");
        $temp_id = $this->input->post("temp_id");
        $id_name = $master["id_name"];
        $id = $this->input->post("$id_name");

        $total = 0;
        $pajak = 0;
        $grandtotal = 0;
        $grandakhir = 0;
        $service_charge = 0;
         $inputbayar = 0;
        $totaljasaorang = 0;
        $kembalian = 0;
        $dpp = 0;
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
            }

            if ($unik == "Y") {
                $dt['kolom'] = $field;
                $dt['label'] = $label; //fungsinya buat nanti show
                $dt['value'] = $this->input->post("$field");
                $fieldunik[] = $dt;
            }
        }

        $idbarang = $this->input->post("idbarang");
        $u = $this->db->query("select idsatuan from $tabelacuan where id='$idbarang'")->row_array();
        $idsatuaninput = $u["idsatuan"];
        //cek waktu

        if ($action == "add") {
            $waktutransaksi = $this->config->item("moment_transaction");
            $data["masawaktu"] = $waktutransaksi;
        } else {
            $w = $this->db->query("select masawaktu from $tabel where id='$id'")->row_array();
            $waktutransaksi = $w["masawaktu"];
        }

        //cek harga
        $ch = $this->db->query("select * from $tabelacuan where id='$idbarang'")->row_array();
        if(COMPANY_ID=="BLESSCAFE"){
            if ($waktutransaksi == "siang") {
                $harga = $ch["hjual"];
            } else {
                $harga = $ch["hjualmalem"];
            }

        }else{
            $harga = $ch["hjual"];
        }
        

        $dtbarang = RoomShowOne($idbarang);
        $namabarang = $dtbarang["barang"];
        // echo "nama barang $namabarang";
        $idkategori = $dtbarang["idkategori"];
        $idtype = $dtbarang["idtype"];
        $data["idkategori"] = $idkategori;
        $data["idtype"] = $idtype;
        $justbarang = $dtbarang["justbarang"];

        if ($Sukses == "Y") {
            if ($harga == "" || $harga == "0.00") {
                $Sukses = "T";
                $Pesan = "Harga Jual $justbarang - $waktutransaksi belum disetting";
            }
        }

        $qty = valtodb("money", $this->input->post("qty"));

        // $idsatuan    = $this->input->post("idsatuan");
        if ($Sukses == "Y") {

            //hitung total
            $total = floatval($qty) * floatval($harga);
            $data["total"] = $total;
            $data["harga"] = $harga;
            $data["hpp"] = 0;
            $data["idsatuan"] = $idsatuaninput;

            //setting new
            $data["ytpaket"] = "T";
            $data["idpaket"] = "";
            $data["jenisitem"] = $jenisitem;
            //end of setting new

            if ($action == "add") {
                $data["status"] = "O";
                $data['isdeleted'] = 0;
                $data['useri'] = $this->session->userdata("username");
                $data['iduseri'] = $this->session->userdata("iduser");
                $data['created'] = date('Y-m-d H:i:s');
                $data["temp_id"] = $temp_id;
                // add last number
                $kk = $this->db->query("select count(*) as now from $tabel where temp_id=$temp_id and ytpaket='T'")->row_array();
                $last = $kk["now"] + 1;
                $data["nourut"] = $last;
            } elseif ($action == "edit") {
                $data['usere'] = $this->session->userdata("username");
                $data['idusere'] = $this->session->userdata("iduser");
                $data['modified'] = date('Y-m-d H:i:s');
            }

            //cek ketersediaan stok

        }

        if ($Sukses == "Y") {
            foreach ($fieldunik as $e) { //inisialisasi data valid ,
                $kolom = $e['kolom'];
                $label = $e['label'];
                $value = $e['value'];

                $kondisi = ($action == "add") ? "and jenisitem<>'$jenis'" : "and jenisitem<>'$jenis' and id<>'$id'";
                $ada = $this->db->query("select $kolom from $tabel where $kolom='$value' and temp_id=$temp_id and isdeleted=0 $kondisi")->num_rows();

                $Sukses = ($ada > 0) ? "T" : "Y";
                if ($kolom == "idbarang") {
                    $dt = getInfoRoom($value);
                    $item = $dt["kode"] . "-" . $dt["nama"];

                } else {
                    $item = $value;
                }
                $Pesan = ($Sukses == "T") ? "$label : $item Sudah ada didalam Detail" : "";
                if ($Sukses == "T") {
                    break;
                }
            }
        }

        //cek sedang diinput dibukti lain tidak
        // if ($Sukses == "Y") {
        //     $kondisi = ($action == "add") ? "" : " and a.id<>'$id' and a.temp_id<>$temp_id";

        //     $cek = $this->db->query("select a.*,b.nobukti from $tabel a left join $tabelmaster b on a.temp_id=b.temp_id where b.status='O'
        //                              and a.isdeleted=0 and b.isdeleted=0 and a.jenisitem='room'
        //                              and a.idbarang='$idbarang' $kondisi");
        //     //  echo $this->db->last_query();
        //     if ($cek->num_rows() > 0) {
        //         $ds = $cek->row_array();
        //         $nobuktipakai = $ds["nobukti"];
        //         $Sukses = "T";
        //         $Pesan = "Room : $justbarang masih digunakan di bukti $nobuktipakai";
        //     }
        // }

        if ($Sukses == "Y") {
            //eksekusi
            if ($action == "add") {
                $this->db->set('id', 'UUID()', false);
                $this->db->insert("$tabel", $data);
            } elseif ($action == "edit") {
                $this->db->where("id", $id);
                $this->db->update("$tabel", $data);
            }

            //setting dpp,potongan,ongkoskirim,pajak,grandtotal
            $rekapTotal = rekapTotalPenjualan($tabelmaster, $tabel, $temp_id);

            $total = $rekapTotal["total"];
            $dpp = $rekapTotal["dpp"];
            $potonganpenjualan = $rekapTotal["potonganpenjualan"];
            $service_charge = $rekapTotal["service_charge"];
            $pajak = $rekapTotal["pajak"];
            $grandtotal = $rekapTotal["grandtotal"];
            $ongkoskirim = $rekapTotal["ongkoskirim"];
            $grandakhir = $rekapTotal["grandakhir"];
            $inputbayar = $rekapTotal["inputbayar"];
            $totaljasaorang = $rekapTotal["totaljasaorang"];
            $kembalian = $rekapTotal["kembalian"];
            $terbilang = $rekapTotal["terbilang"];

            $Pesan = "Berhasil";
        }

        $this->db->trans_commit();
        $hasil = array('Sukses' => $Sukses,
            'Pesan' => $Pesan,
            "data" => array("transaksi" => "barangjasa",
                "total" => convMoneyCustom($total, 0),
                "dpp" => convMoneyCustom($dpp, 0),
                "service_charge" => convMoneyCustom($service_charge, 0),
                "pajak" => convMoneyCustom($pajak, 0),
                "grandtotal" => convMoneyCustom($grandtotal, 0),
                "grandakhir" => convMoneyCustom($grandakhir, 0),
                "inputbayar" => convMoneyCustom($inputbayar, 0),
                "totaljasaorang" => convMoneyCustom($totaljasaorang, 0),
                "kembalian" => convMoneyCustom($kembalian, 0),
                "terbilang" => $terbilang,
            ),
            "disablemaster" => ["transaksi" => $master["controller"],
                "content" => [["id" => "idpelanggan", "enable" => "T"]],
            ],
        );
        return $hasil;

    }

    public function savedetail($master, $items, $dtpaket,$iddivisi)
    {
        $this->db->trans_begin();;
        $Sukses = "Y";
        $Pesan = "";
        $jenisitem = "barang";
        $tabelacuan = "m_barang";

        // print_r($items);

        $tabel = $master['tabeldet'];
        $tabelmaster = $master['tabel'];
        $temp_id = $this->input->post("temp_id");
        $id_name = $master["id_name"];
        $id = $this->input->post("$id_name");
        $kodebarcode = isset($_POST["kodebarcode"]) ? $_POST["kodebarcode"] : "";
        $bedabarcode = isset($_POST["bedabarcode"]) ? $_POST["bedabarcode"] : "";

        $total = 0;
        $pajak = 0;
        $grandtotal = 0;
        $grandakhir = 0;
        $service_charge = 0;
         $inputbayar = 0;
        $totaljasaorang = 0;
        $kembalian = 0;
        $dpp = 0;
        $terbilang = "";
        $last = "";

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
            }

            if ($unik == "Y") {
                $dt['kolom'] = $field;
                $dt['label'] = $label; //fungsinya buat nanti show
                if ($field == "idbarang") {
                    if ($nilai == "") {
                        $kodebarcode = $this->input->post("kodebarcode");
                        $idbarang = getIdBarangByBarcode($kodebarcode);
                        $nilai = $idbarang;
                        $dt['value'] = $nilai;
                    } else {
                        $dt['value'] = $this->input->post("$field");
                    }

                } else {
                    $dt['value'] = $this->input->post("$field");
                }

                $fieldunik[] = $dt;
            }
        }

        $idbarang = $this->input->post("idbarang");

        if ($idbarang == "") {
            $kodebarcode = $this->input->post("kodebarcode");
            $idbarang = getIdBarangByBarcode($kodebarcode);
            $data["idbarang"] = $idbarang;

        }

        $all = $this->db->query("select a.*,c.id as idtypeharga,
                                c.type from $tabelmaster a
                                left join m_pelanggan b
                                on a.idpelanggan=b.id
                                left join m_typeharga c
                                on b.idjenis=c.id
                                where a.temp_id=$temp_id")->row_array();

        // echo $this->db->last_query();

        $idtypeharga = $all["idtypeharga"];
        $typeharga = $all["type"];

        $u = $this->db->query("select idsatuan from $tabelacuan where id='$idbarang'")->row_array();

        // $iddivisi = $this->session->userdata("iddivisi");
        $yy = getAkumBarang($idbarang, $iddivisi);
        $dtbarang = barangShowOne($idbarang);
        $namabarang = $dtbarang["barang"];
        $idkategori = $dtbarang["idkategori"];

        $idkelompokikanproduksi =  getIdKelompokBarang("IKAN PRODUKSI");
        $cek = $this->db->query("select * from m_barang 
                                 where idkelompok='$idkelompokikanproduksi' 
                                 and idikanoutlet = '$idbarang'")->num_rows();
        $ytproduksi = "";
        if($cek>0){
             $ytproduksi = "Y";
        }else{
            $ytproduksi = "T";
        }

        $idtype = $dtbarang["idtype"];
        $data["idkategori"] = $idkategori;

        $data["ytproduksi"] = $ytproduksi;
        //cek stok produksi atau stok non produksi 
        $data["idtype"] = $idtype;
        

        $qty = valtodb("money", $this->input->post("qty"));
        $g = $this->db->query("select * from $tabel where temp_id=$temp_id and ytpaket='T' and idbarang='$idbarang' and jenisitem='$jenisitem' and isdeleted=0");

        if ($g->num_rows() == 0) {
            $action = "add";
        } else {
            $sy = $g->row_array();
            $id = $sy["id"];
            $action = "edit";
            if ($bedabarcode == "ya") {
                $qty = floatval($sy["qty"]) + floatval(1);
                $qty = valtodb("money", $qty);
            }
        }

        $ketentuan_input = getKetentuanInput();
        $ytmultisatuan = $ketentuan_input["ytmultisatuan"];

       

        if ($ytmultisatuan == "Y" && $action=="add") {
            $iddetail = $id;
            $ceksdhada = $this->db->query("select * from $tabel where id='$iddetail'");
            if($ceksdhada->num_rows()==1){
                 $x = $ceksdhada->row_array();
                 $idsatuaninput = $x["idsatuan"];
            }else{
                $idsatuaninput = $this->input->post("idsatuan");
            }
            
        }elseif ($ytmultisatuan == "Y" && $action=="edit") {
            $iddetail = $id;
            $ceksdhada = $this->db->query("select * from $tabel where id='$iddetail'");
            $x = $ceksdhada->row_array();
            $idsatuaninput = $x["idsatuan"];
           
        } else {
            $idsatuaninput = $u["idsatuan"];
        }

        // echo "ini idsatuan input $idsatuaninput";


        if ($bedabarcode == "manual") {
            $action = $this->input->post("action");
            $qty = valtodb("money", $this->input->post("qty"));
        }

        $data["qty"] = $qty;

        // echo "ini idbarang $idbarang,
        //       typeharga $idtypeharga, 
        //       satuaninput $idsatuaninput
        //       ";
        $harga = getHargaJual($idbarang, $idtypeharga, $idsatuaninput);
        // echo "harga $harga
        //       ";

        $satuan = getInfoSatuan($idsatuaninput);


        if ($Sukses == "Y") {
            if ($harga == "" || $harga == "0.00") {
                $Sukses = "T";
                $Pesan = "Harga Jual $justbarang Untuk $typeharga atau dengan $satuan belum disetting";
            }
        }
        // $idsatuan    = $this->input->post("idsatuan");
        if ($Sukses == "Y") {

            //hitung total
            $total = floatval($qty) * floatval($harga);
            $data["total"] = $total;
            $data["harga"] = $harga;

            //setting new
            $data["ytpaket"] = "T";
            $data["idpaket"] = "";
            $data["jenisitem"] = $jenisitem;
            //end of setting new

            //action diketahui jika jenisitem,idbarang dan temp_id ada = edit, jika tidak ada maka add

            if ($action == "add") {
                $data["status"] = "O";
                $data['isdeleted'] = 0;
                $data['useri'] = $master["user"];
                $data['iduseri'] = $master["iduser"];
                $data['created'] = date('Y-m-d H:i:s');
                $data["temp_id"] = $temp_id;
                // add last number
                $kk = $this->db->query("select count(*) as now from $tabel where temp_id=$temp_id and ytpaket='T'")->row_array();
                $last = $kk["now"] + 1;
                $data["nourut"] = $last;
            } elseif ($action == "edit") {
                $data['usere'] = $master["user"];
                $data['idusere'] = $master["iduser"];
                $data['modified'] = date('Y-m-d H:i:s');

                $kk = $this->db->query("select nourut from $tabel where id='$id'")->row_array();
                $last = $kk["nourut"];

            }

            //cek ketersediaan stok

            $qtyinput = $qty;

            $xx = $this->db->query("select b.nobukti, a.* from $tabel a left join $tabelmaster b on a.temp_id=b.temp_id where a.isdeleted=0 and a.idbarang='$idbarang' and a.status='O'
                                and b.isdeleted=0 and a.temp_id<>$temp_id")->result_array();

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
            $sisa =$stokreadyconvert -$qtysedanginput -$qtyinput;
            // echo "sisanya adalah $sisa";

            if ($sisa < 0) {
                $ux = $this->db->query("select satuan from m_satuanbarang where id='$idsatuaninput'")->row_array();
                $satuannya = $ux["satuan"];
                $Sukses = "T";
                $Pesan = "Sisa Stok $namabarang Tidak mencukupi, Saldo Akhir = $stokreadyconvert $satuannya, Sedang Input = $qtysedanginput, Akan Input = $qtyinput";
            }
        }

        if ($Sukses == "Y") {
            foreach ($fieldunik as $e) { //inisialisasi data valid ,
                $kolom = $e['kolom'];
                $label = $e['label'];
                $value = $e['value'];

                $kondisi = ($action == "add") ? "and jenisitem<>'$jenis' and ytpaket<>'Y'" : " and jenisitem<>'$jenis' and id<>'$id'  and ytpaket<>'Y'";
                $ada = $this->db->query("select $kolom from $tabel where $kolom='$value' and temp_id=$temp_id and isdeleted=0 $kondisi")->num_rows();

                $Sukses = ($ada > 0) ? "T" : "Y";
                if ($kolom == "idbarang") {
                    $dt = getInfoBarang($value);
                    $item = $dt["kode"] . "-" . $dt["nama"];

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
            $data["idsatuan"] = $idsatuaninput;
            if ($action == "add") {
                $this->db->set('id', 'UUID()', false);
                $this->db->insert("$tabel", $data);
            } elseif ($action == "edit") {
                $this->db->where("id", $id);
                $this->db->update("$tabel", $data);
            }

             //buat perulanangan perkalian lagi 
             $this->db->query("update $tabel set total = qty * harga where temp_id=$temp_id and isdeleted=0");

            //   echo $this->db->last_query();

            $rekapTotal = rekapTotalPenjualan($tabelmaster, $tabel, $temp_id);

            $total = $rekapTotal["total"];
            $dpp = $rekapTotal["dpp"];
            $potonganpenjualan = $rekapTotal["potonganpenjualan"];
            $service_charge = $rekapTotal["service_charge"];
            $pajak = $rekapTotal["pajak"];
            $grandtotal = $rekapTotal["grandtotal"];
            $ongkoskirim = $rekapTotal["ongkoskirim"];
            $grandakhir = $rekapTotal["grandakhir"];
            $inputbayar = $rekapTotal["inputbayar"];
            $totaljasaorang = $rekapTotal["totaljasaorang"];
            $kembalian = $rekapTotal["kembalian"];
            $terbilang = $rekapTotal["terbilang"];

            $Pesan = "Berhasil";
        }

        $this->db->trans_commit();
        $hasil = array('Sukses' => $Sukses,
            'Pesan' => $Pesan,
            "nourut" => $last,
            "kodebarcode" => $kodebarcode,
            "data" => array("transaksi" => "barangjasa",
                "total" => convMoneyCustom($total, 0),
                "dpp" => convMoneyCustom($dpp, 0),
                "service_charge" => convMoneyCustom($service_charge, 0),
                "pajak" => convMoneyCustom($pajak, 0),
                "grandtotal" => convMoneyCustom($grandtotal, 0),
                "grandakhir" => convMoneyCustom($grandakhir, 0),
                "inputbayar" => convMoneyCustom($inputbayar, 0),
                "totaljasaorang" => convMoneyCustom($totaljasaorang, 0),
                "kembalian" => convMoneyCustom($kembalian, 0),
                "terbilang" => $terbilang,
            ),
            "disablemaster" => ["transaksi" => $master["controller"],
                "content" => [["id" => "idpelanggan", "enable" => "T"]],
            ],
        );
        return $hasil;

    }
    public function savedetailkitchen($master, $items, $dtpaket)
    {
        $this->db->trans_begin();;
        $Sukses = "Y";
        $Pesan = "";
        $jenisitem = "kitchen";
        $tabelacuan = "m_itemkitchen";

        $tabel = $master['tabeldet'];
        $tabelmaster = $master['tabel'];
        $iddivisi = $this->session->userdata("iddivisi");
        $action = $this->input->post("action");
        $temp_id = $this->input->post("temp_id");
        $id_name = $master["id_name"];
        $id = $this->input->post("$id_name");

        $total = 0;
        $pajak = 0;
        $grandtotal = 0;
        $grandakhir = 0;
        $service_charge = 0;
         $inputbayar = 0;
        $totaljasaorang = 0;
        $kembalian = 0;
        $dpp = 0;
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
            }

            if ($unik == "Y") {
                $dt['kolom'] = $field;
                $dt['label'] = $label; //fungsinya buat nanti show
                $dt['value'] = $this->input->post("$field");
                $fieldunik[] = $dt;
            }
        }

        $idbarang = $this->input->post("idbarang");
        $u = $this->db->query("select idsatuan from $tabelacuan where id='$idbarang'")->row_array();

        $iddivisi = $this->session->userdata("iddivisi");
        $yy = getAkumBarang($idbarang, $iddivisi);
        $dtbarang = itemKitchenShowOne($idbarang);
        $namabarang = $dtbarang["barang"];
        $idkategori = $dtbarang["idkategori"];
        $idtype = $dtbarang["idtype"];
        $data["idkategori"] = $idkategori;
        $data["idtype"] = $idtype;

        $justbarang = $dtbarang["justbarang"];

        if (JENISAPLIKASI == "TOKOBESI") {
            $idsatuaninput = $this->input->post("idsatuan");
        } else {
            $idsatuaninput = $u["idsatuan"];
        }

        $dtharga = getHargaJualKitchen($idbarang);

        $harga = $dtharga["hjual"];
        $hpp = $dtharga["hpp"];
        $qty = valtodb("money", $this->input->post("qty"));

        if ($Sukses == "Y") {
            if ($harga == "" || $harga == "0.00") {
                $Sukses = "T";
                $Pesan = "Harga Jual $justbarang Untuk belum disetting";
            }
        }
        // $idsatuan    = $this->input->post("idsatuan");
        if ($Sukses == "Y") {

            //hitung total
            $total = floatval($qty) * floatval($harga);
            $data["total"] = $total;
            $data["harga"] = $harga;
            $data["hpp"] = $hpp;

            //setting new
            $data["ytpaket"] = "T";
            $data["idpaket"] = "";
            $data["jenisitem"] = $jenisitem;
            //end of setting new

            if ($action == "add") {
                $data["status"] = "O";
                $data['isdeleted'] = 0;
                $data['useri'] = $this->session->userdata("username");
                $data['iduseri'] = $this->session->userdata("iduser");
                $data['created'] = date('Y-m-d H:i:s');
                $data["temp_id"] = $temp_id;
                // add last number
                $kk = $this->db->query("select count(*) as now from $tabel where temp_id=$temp_id and ytpaket='T'")->row_array();
                $last = $kk["now"] + 1;
                $data["nourut"] = $last;
            } elseif ($action == "edit") {
                $data['usere'] = $this->session->userdata("username");
                $data['idusere'] = $this->session->userdata("iduser");
                $data['modified'] = date('Y-m-d H:i:s');
            }
            //cek ketersediaan stok
        }

        if ($Sukses == "Y") {
            foreach ($fieldunik as $e) { //inisialisasi data valid ,
                $kolom = $e['kolom'];
                $label = $e['label'];
                $value = $e['value'];

                $kondisi = ($action == "add") ? "and jenisitem<>'$jenis'  and ytpaket<>'Y'" : " and jenisitem<>'$jenis' and id<>'$id'  and ytpaket<>'Y'";
                $ada = $this->db->query("select $kolom from $tabel where $kolom='$value' and temp_id=$temp_id and isdeleted=0 $kondisi")->num_rows();

                $Sukses = ($ada > 0) ? "T" : "Y";
                if ($kolom == "idbarang") {
                    $dt = getInfoKitchen($value);
                    $item = $dt["kode"] . "-" . $dt["nama"];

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
            $data["idsatuan"] = $idsatuaninput;
            if ($action == "add") {
                $this->db->set('id', 'UUID()', false);
                $this->db->insert("$tabel", $data);
            } elseif ($action == "edit") {
                $this->db->where("id", $id);
                $this->db->update("$tabel", $data);
            }

            $rekapTotal = rekapTotalPenjualan($tabelmaster, $tabel, $temp_id);

            $total = $rekapTotal["total"];
            $dpp = $rekapTotal["dpp"];
            $potonganpenjualan = $rekapTotal["potonganpenjualan"];
            $service_charge = $rekapTotal["service_charge"];
            $pajak = $rekapTotal["pajak"];
            $grandtotal = $rekapTotal["grandtotal"];
            $ongkoskirim = $rekapTotal["ongkoskirim"];
            $grandakhir = $rekapTotal["grandakhir"];
            $inputbayar = $rekapTotal["inputbayar"];
            $totaljasaorang = $rekapTotal["totaljasaorang"];
            $kembalian = $rekapTotal["kembalian"];
            $terbilang = $rekapTotal["terbilang"];

            $Pesan = "Berhasil";
        }

        $this->db->trans_commit();
        $hasil = array('Sukses' => $Sukses,
            'Pesan' => $Pesan,
            "data" => array("transaksi" => "barangjasa",
                "total" => convMoneyCustom($total, 0),
                "dpp" => convMoneyCustom($dpp, 0),
                "service_charge" => convMoneyCustom($service_charge, 0),
                "pajak" => convMoneyCustom($pajak, 0),
                "grandtotal" => convMoneyCustom($grandtotal, 0),
                "grandakhir" => convMoneyCustom($grandakhir, 0),
                "inputbayar" => convMoneyCustom($inputbayar, 0),
                "totaljasaorang" => convMoneyCustom($totaljasaorang, 0),
                "kembalian" => convMoneyCustom($kembalian, 0),
                "terbilang" => $terbilang,
            ),
            "disablemaster" => ["transaksi" => $master["controller"],
                "content" => [["id" => "idpelanggan", "enable" => "T"]],
            ],
        );
        return $hasil;

    }

    public function savedetaillc($master, $items, $dtpaket)
    {
        $this->db->trans_begin();;
        $Sukses = "Y";
        $Pesan = "";
        $jenisitem = "lc";
        $tabelacuan = "m_guideservice";

        $tabel = $master['tabeldet'];
        $tabelmaster = $master['tabel'];
        $iddivisi = $this->session->userdata("iddivisi");
        $action = $this->input->post("action");
        $temp_id = $this->input->post("temp_id");
        $id_name = $master["id_name"];
        $id = $this->input->post("$id_name");

        $total = 0;
        $pajak = 0;
        $grandtotal = 0;
        $grandakhir = 0;
        $service_charge = 0;
         $inputbayar = 0;
        $totaljasaorang = 0;
        $kembalian = 0;

        $dpp = 0;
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
            }

            if ($unik == "Y") {
                $dt['kolom'] = $field;
                $dt['label'] = $label; //fungsinya buat nanti show
                $dt['value'] = $this->input->post("$field");
                $fieldunik[] = $dt;
            }
        }

        $idbarang = $this->input->post("idbarang");
        $u = $this->db->query("select idsatuan from $tabelacuan where id='$idbarang'")->row_array();

        $iddivisi = $this->session->userdata("iddivisi");
        $yy = getAkumBarang($idbarang, $iddivisi);
        $dtbarang = SGShowOne($idbarang);
        $namabarang = $dtbarang["barang"];
        $idkategori = $dtbarang["idkategori"];
        $idtype = $dtbarang["idtype"];
        $data["idkategori"] = $idkategori;
        $data["idtype"] = $idtype;
        $justbarang = $dtbarang["justbarang"];

        if (JENISAPLIKASI == "TOKOBESI") {
            $idsatuaninput = $this->input->post("idsatuan");
        } else {
            $idsatuaninput = $u["idsatuan"];
        }

        $dtharga = getHargaJualLC($idbarang);
        // print_r($dtharga);
        $harga = $dtharga["hjual"];
        $hpp = $dtharga["hpp"];
        $qty = valtodb("money", $this->input->post("qty"));

        // echo "ini harganya $harga";
        if ($Sukses == "Y") {
            if ($harga == "" || $harga == "0.00") {
                $Sukses = "T";
                $Pesan = "Harga Jual $justbarang Untuk belum disetting";
            }
        }
        // $idsatuan    = $this->input->post("idsatuan");
        if ($Sukses == "Y") {

            //hitung total
            $total = floatval($qty) * floatval($harga);
            $data["total"] = $total;
            $data["harga"] = $harga;
            $data["hpp"] = $hpp;

            //setting new
            $data["ytpaket"] = "T";
            $data["idpaket"] = "";
            $data["jenisitem"] = $jenisitem;
            //end of setting new

            if ($action == "add") {
                $data["status"] = "O";
                $data['isdeleted'] = 0;
                $data['useri'] = $this->session->userdata("username");
                $data['iduseri'] = $this->session->userdata("iduser");
                $data['created'] = date('Y-m-d H:i:s');
                $data["temp_id"] = $temp_id;
                // add last number
                $kk = $this->db->query("select count(*) as now from $tabel where temp_id=$temp_id and ytpaket='T'")->row_array();
                $last = $kk["now"] + 1;
                $data["nourut"] = $last;
            } elseif ($action == "edit") {
                $data['usere'] = $this->session->userdata("username");
                $data['idusere'] = $this->session->userdata("iduser");
                $data['modified'] = date('Y-m-d H:i:s');
            }
            //cek ketersediaan stok
        }

        if ($Sukses == "Y") {
            foreach ($fieldunik as $e) { //inisialisasi data valid ,
                $kolom = $e['kolom'];
                $label = $e['label'];
                $value = $e['value'];

                $kondisi = ($action == "add") ? "" : "and id<>'$id'";
                $ada = $this->db->query("select $kolom from $tabel where $kolom='$value' and temp_id=$temp_id and isdeleted=0 $kondisi")->num_rows();

                $Sukses = ($ada > 0) ? "T" : "Y";
                if ($kolom == "idbarang") {
                    $dt = getinfoLC($value);
                    $item = $dt["kode"] . "-" . $dt["nama"];
                    break;  //khusus lC dilewati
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
            $data["idsatuan"] = $idsatuaninput;
            if ($action == "add") {
                $this->db->set('id', 'UUID()', false);
                $this->db->insert("$tabel", $data);
            } elseif ($action == "edit") {
                $this->db->where("id", $id);
                $this->db->update("$tabel", $data);
            }

            $rekapTotal = rekapTotalPenjualan($tabelmaster, $tabel, $temp_id);

            $total = $rekapTotal["total"];
            $dpp = $rekapTotal["dpp"];
            $potonganpenjualan = $rekapTotal["potonganpenjualan"];
            $service_charge = $rekapTotal["service_charge"];
            $pajak = $rekapTotal["pajak"];
            $grandtotal = $rekapTotal["grandtotal"];
            $ongkoskirim = $rekapTotal["ongkoskirim"];
            $grandakhir = $rekapTotal["grandakhir"];
            $inputbayar = $rekapTotal["inputbayar"];
            $totaljasaorang = $rekapTotal["totaljasaorang"];
            $kembalian = $rekapTotal["kembalian"];
            $terbilang = $rekapTotal["terbilang"];

            $Pesan = "Berhasil";

        }

        $this->db->trans_commit();
        $hasil = array('Sukses' => $Sukses,
            'Pesan' => $Pesan,
            "data" => array("transaksi" => "barangjasa",
                "total" => convMoneyCustom($total, 0),
                "dpp" => convMoneyCustom($dpp, 0),
                "service_charge" => convMoneyCustom($service_charge, 0),
                "pajak" => convMoneyCustom($pajak, 0),
                "grandtotal" => convMoneyCustom($grandtotal, 0),
                "grandakhir" => convMoneyCustom($grandakhir, 0),
                "inputbayar" => convMoneyCustom($inputbayar, 0),
                "totaljasaorang" => convMoneyCustom($totaljasaorang, 0),
                "kembalian" => convMoneyCustom($kembalian, 0),
                "terbilang" => $terbilang,
            ),
            "disablemaster" => ["transaksi" => $master["controller"],
                "content" => [["id" => "idpelanggan", "enable" => "T"]],
            ],
        );
        return $hasil;

    }

    public function saverekappaket($master, $alldetail, $dtpaket)
    {
        $this->db->trans_begin();;
        $Sukses = "Y";
        $Pesan = "";
        // $jenisitem = "lc";
        $tabelacuan = "t_paket";

        $total = 0;
        $pajak = 0;
        $grandtotal = 0;
        $grandakhir = 0;
        $service_charge = 0;
         $inputbayar = 0;
        $totaljasaorang = 0;
        $kembalian = 0;
        $dpp = 0;
        $terbilang = "";

        $tabel = $master['tabeldet'];
        $tabelmaster = $master['tabel'];
        $iddivisi = $this->session->userdata("iddivisi");
        $action = $this->input->post("action");
        $temp_id = $this->input->post("temp_id");
        $id_name = $master["id_name"];
        $id = $this->input->post("$id_name");

        $idpaket = $this->input->post("idpaket");

        $cek = $this->db->query("select a.id,a.temp_id,a.idsaat,b.nama  from $tabelacuan a left join m_saat b on a.idsaat=b.id where a.id='$idpaket'")->row_array();
        $saatnow = $this->config->item("moment_transaction");
        $idpaket = $cek["id"];

        $saatpaket = $cek["nama"];
        if ($saatpaket == "ALLDAY") {
            $Sukses = "Y";
        } elseif ($saatpaket == "SIANG") {
            if ($saatnow == "siang") {
                $Sukses = "Y";
            } else {
                $Sukses = "T";
                $Pesan = "Paket Untuk Siang Hari, Tidak dapat digunakan saat ini.";
            }
        } elseif ($saatpaket == "MALAM") {
            if ($saatnow == "malam") {
                $Sukses = "Y";
            } else {
                $Sukses = "T";
                $Pesan = "Paket Untuk Malam Hari, Tidak dapat digunakan saat ini.";
            }
        }

        if ($Sukses == "Y") {
            $temp_id_paket = $cek["temp_id"];
            $detailpaket = $this->db->query("select * from t_paketdet where temp_id=$temp_id_paket and isdeleted=0");

            $cekurut = $this->db->query("select * from $tabel where temp_id=$temp_id and isdeleted=0 and ytpaket='Y' group by idpaket");

            $jml = $cekurut->num_rows();
            $urutpaket = $jml + 1;
            // echo "jumlah $jml , urutpaket $urutpaket - ";

            foreach ($detailpaket->result_array() as $dp) {
                $iddetailpaket = $dp["id"];
                $idkategori = $dp["idkategori"]; //untuk menentukan
                $jenisitem = getJenisItem($idkategori);
                $qty = $dp["qty"];
                $harga = $dp["harga"];
                $idbarang = $dp["idbarang"];
                $ytopsional = $dp["ytopsional"];
                $idkategori = $dp["idkategori"];
                $idtype = $dp["idtype"];

                //cek ada berapa paket di detail

                $dtpaket = array("ytpaket" => "Y",
                    "idpaket" => $idpaket,
                    "urutpaket" => $urutpaket,
                    "iddetailpaket" => $iddetailpaket,
                    "idkategori" => $idkategori,
                    "idtype" => $idtype,
                    "idbarang" => $idbarang,
                    "qty" => $qty,
                    "harga" => $harga,
                    "ytopsional" => $ytopsional,
                    "action" => "add", //ini nanti bisa lewat post untuk yang edit
                );

                if ($jenisitem == "barang") {
                    $this->savepaketdetail($master, $dtpaket);
                } elseif ($jenisitem == "kitchen") {
                    $this->savepaketdetailkitchen($master, $dtpaket);
                } elseif ($jenisitem == "room") {
                    $this->savepaketdetailroom($master, $dtpaket);
                } elseif ($jenisitem == "lc") {
                    $items = $alldetail["ielc"];
                    $this->savepaketdetaillc($master, $dtpaket, $items);
                }

            }

            $rekapTotal = rekapTotalPenjualan($tabelmaster, $tabel, $temp_id);

            $total = $rekapTotal["total"];
            $dpp = $rekapTotal["dpp"];
            $potonganpenjualan = $rekapTotal["potonganpenjualan"];
            $service_charge = $rekapTotal["service_charge"];
            $pajak = $rekapTotal["pajak"];
            $grandtotal = $rekapTotal["grandtotal"];
            $ongkoskirim = $rekapTotal["ongkoskirim"];
            $grandakhir = $rekapTotal["grandakhir"];
            $inputbayar = $rekapTotal["inputbayar"];
            $totaljasaorang = $rekapTotal["totaljasaorang"];
            $kembalian = $rekapTotal["kembalian"];
            $terbilang = $rekapTotal["terbilang"];

        }

        $this->db->trans_commit();
        $hasil = array('Sukses' => $Sukses,
            'Pesan' => $Pesan,
            "data" => array("transaksi" => "barangjasa",
                "total" => convMoneyCustom($total, 0),
                "dpp" => convMoneyCustom($dpp, 0),
                "service_charge" => convMoneyCustom($service_charge, 0),
                "pajak" => convMoneyCustom($pajak, 0),
                "grandtotal" => convMoneyCustom($grandtotal, 0),
                "grandakhir" => convMoneyCustom($grandakhir, 0),
                "inputbayar" => convMoneyCustom($inputbayar, 0),
                "totaljasaorang" => convMoneyCustom($totaljasaorang, 0),
                "kembalian" => convMoneyCustom($kembalian, 0),
                "terbilang" => $terbilang,
            ),
            "disablemaster" => ["transaksi" => $master["controller"],
                "content" => [["id" => "idpelanggan", "enable" => "T"]],
            ],
        );

        return $hasil;
    }
    public function savepaketdetailkitchen($master, $dtpaket)
    {
        $this->db->trans_begin();;
        $Sukses = "Y";
        $Pesan = "";
        $jenisitem = "kitchen";
        $tabelacuan = "m_itemkitchen";

        $tabel = $master['tabeldet'];
        $tabelmaster = $master['tabel'];
        $iddivisi = $this->session->userdata("iddivisi");

        $action = $dtpaket["action"]; // $this->input->post("action");
        $statusaddpaket = ($action == "add") ? true : false;

        $temp_id = $this->input->post("temp_id");
        $id_name = $master["id_name"];
        $id = $this->input->post("$id_name");

        $total = 0;
        $pajak = 0;
        $grandtotal = 0;
        $grandakhir = 0;
        $service_charge = 0;
         $inputbayar = 0;
        $totaljasaorang = 0;
        $kembalian = 0;
        $dpp = 0;
        $terbilang = "";

        $data = []; //array data insert/update
        $fieldunik = []; //array for cek unik data

        $data["stoknotready"] = "T";
        $data["hargabelumset"] = "T";
        $data["sdhadadidetail"] = "T";
        $data["adadibuktilain"] = "T";

        $data["ketstoknotready"] = "";
        $data["kethargabelumset"] = "";
        $data["ketsdhadadetail"] = "";
        $data["ketadadibuktilain"] = "";

        $idbarang = $dtpaket["idbarang"];

        if ($idbarang == "") {
            $data["stoknotready"] = "Y";
            $data["ketstoknotready"] = "Opsi Barang Kitchen Belum diinput";
        }

        $qty = $dtpaket["qty"];
        $harga = $dtpaket["harga"];
        $u = $this->db->query("select idsatuan from $tabelacuan where id='$idbarang'")->row_array();

        $yy = getAkumBarang($idbarang, $iddivisi);
        $dtbarang = itemKitchenShowOne($idbarang);
        $namabarang = $dtbarang["barang"];
        $idkategori = $dtbarang["idkategori"];
        $idtype = $dtbarang["idtype"];
        $data["idkategori"] = $idkategori;
        $data["idtype"] = $idtype;
        $justbarang = $dtbarang["justbarang"];
        $idsatuaninput = $u["idsatuan"];

        $dtharga = getHargaJualKitchen($idbarang);

        $hpp = $dtharga["hpp"];

        if ($Sukses == "Y") {
            if ($harga == "" || $harga == "0.00") {
                $Pesan = "Harga Jual $justbarang di Paket belum disetting";
                $data["hargabelumset"] = "Y";
                $data["kethargabelumset"] = $Pesan;

                if ($action == "edit") {
                    $Sukses = "T";
                }
                // $Sukses = "T";

            }
        }
        // $idsatuan    = $this->input->post("idsatuan");
        if ($Sukses == "Y") {

            //hitung total
            $total = floatval($qty) * floatval($harga);
            $data["total"] = $total;
            $data["idsatuan"] = $idsatuaninput;
            $data["qty"] = $qty;
            $data["harga"] = $harga;
            $data["hpp"] = $hpp;

            //setting new
            $data["ytpaket"] = $dtpaket["ytpaket"];
            $data["idbarang"] = $dtpaket["idbarang"];
            $data["ytopsional"] = $dtpaket["ytopsional"];
            $data["idpaket"] = $dtpaket["idpaket"];
            $data["iddetailpaket"] = $dtpaket["iddetailpaket"];
            $data["idkategori"] = $dtpaket["idkategori"];
            $data["idtype"] = $dtpaket["idtype"];
            $data["jenisitem"] = $jenisitem;
            //end of setting new

            if ($action == "add") {
                $data["urutpaket"] = $dtpaket["urutpaket"];
                $data["status"] = "O";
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
            //cek ketersediaan stok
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
                    $dt = getInfoKitchen($value);
                    $item = $dt["kode"] . "-" . $dt["nama"];

                } else {
                    $item = $value;
                }
                $Pesan = ($Sukses == "T") ? "$label : $item Sudah ada didalam Detail" : "";
                $data["stoknotready"] = "Y";
                $data["ketstoknotready"] = $Pesan;

                if ($action == "edit") {
                    $Sukses = "T";
                    break;
                }

                // if($Sukses=="T"){
                //    break;
                // }
            }
        }

        if ($Sukses == "Y") {
            //eksekusi
            $data["idsatuan"] = $idsatuaninput;
            if ($action == "add") {
                $this->db->set('id', 'UUID()', false);
                $this->db->insert("$tabel", $data);
            } elseif ($action == "edit") {
                $this->db->where("id", $id);
                $this->db->update("$tabel", $data);
            }

            $rekapTotal = rekapTotalPenjualan($tabelmaster, $tabel, $temp_id);

            $total = $rekapTotal["total"];
            $dpp = $rekapTotal["dpp"];
            $potonganpenjualan = $rekapTotal["potonganpenjualan"];
            $service_charge = $rekapTotal["service_charge"];
            $pajak = $rekapTotal["pajak"];
            $grandtotal = $rekapTotal["grandtotal"];
            $ongkoskirim = $rekapTotal["ongkoskirim"];
            $grandakhir = $rekapTotal["grandakhir"];
            $inputbayar = $rekapTotal["inputbayar"];
            $totaljasaorang = $rekapTotal["totaljasaorang"];
            $kembalian = $rekapTotal["kembalian"];
            $terbilang = $rekapTotal["terbilang"];

            $Pesan = "Berhasil";
        }

        $this->db->trans_commit();
        $hasil = array('Sukses' => $Sukses,
            'Pesan' => $Pesan,
            "data" => array("transaksi" => "barangjasa",
                "total" => convMoneyCustom($total, 0),
                "dpp" => convMoneyCustom($dpp, 0),
                "service_charge" => convMoneyCustom($service_charge, 0),
                "pajak" => convMoneyCustom($pajak, 0),
                "grandtotal" => convMoneyCustom($grandtotal, 0),
                "grandakhir" => convMoneyCustom($grandakhir, 0),
                "inputbayar" => convMoneyCustom($inputbayar, 0),
                "totaljasaorang" => convMoneyCustom($totaljasaorang, 0),
                "kembalian" => convMoneyCustom($kembalian, 0),
                "terbilang" => $terbilang,
            ),
            "disablemaster" => ["transaksi" => $master["controller"],
                "content" => [["id" => "idpelanggan", "enable" => "T"]],
            ],
        );
        return $hasil;

    }
    public function savepaketdetailroom($master, $dtpaket)
    {
        $this->db->trans_begin();;
        $Sukses = "Y";
        $Pesan = "";
        $jenisitem = "room";
        $tabelacuan = "m_rooms";

        $tabel = $master['tabeldet'];
        $tabelmaster = $master['tabel'];
        $iddivisi = $this->session->userdata("iddivisi");

        $action = $dtpaket["action"]; // $this->input->post("action");
        $statusaddpaket = ($action == "add") ? true : false;

        $temp_id = $this->input->post("temp_id");
        $id_name = $master["id_name"];
        $id = $this->input->post("$id_name");

        $total = 0;
        $pajak = 0;
        $grandtotal = 0;
        $grandakhir = 0;
        $service_charge = 0;
         $inputbayar = 0;
        $totaljasaorang = 0;
        $kembalian = 0;
        $dpp = 0;
        $terbilang = "";

        $data = []; //array data insert/update
        $fieldunik = []; //array for cek unik data

        $data["stoknotready"] = "T";
        $data["hargabelumset"] = "T";
        $data["sdhadadidetail"] = "T";
        $data["adadibuktilain"] = "T";

        $data["ketstoknotready"] = "";
        $data["kethargabelumset"] = "";
        $data["ketsdhadadetail"] = "";
        $data["ketadadibuktilain"] = "";

        $idbarang = $dtpaket["idbarang"];

        if ($idbarang == "" || $idbarang == "kosong") {
            $data["stoknotready"] = "Y";
            $data["ketstoknotready"] = "Opsi Room Belum diinput";

            $idbarang = "";
        }

        $qty = $dtpaket["qty"];
        $harga = $dtpaket["harga"];
        $u = $this->db->query("select idsatuan from $tabelacuan where id='$idbarang'")->row_array();

        $idsatuaninput = $u["idsatuan"];
        //cek waktu

        if ($action == "add") {
            $waktutransaksi = $this->config->item("moment_transaction");
            $data["masawaktu"] = $waktutransaksi;
        } else {
            $w = $this->db->query("select masawaktu from $tabel where id='$id'")->row_array();
            $waktutransaksi = $w["masawaktu"];
        }

        $dtbarang = RoomShowOne($idbarang);
        $namabarang = $dtbarang["barang"];
        $idkategori = $dtbarang["idkategori"];
        $idtype = $dtbarang["idtype"];
        $data["idkategori"] = $idkategori;
        $data["idtype"] = $idtype;
        $justbarang = $dtbarang["justbarang"];

        if ($Sukses == "Y") {
            if ($harga == "" || $harga == "0.00") {
                // $Sukses = "T";
                $Pesan = "Harga Jual $justbarang - dipaket belum disetting";
                $data["hargabelumset"] = "Y";
                $data["kethargabelumset"] = $Pesan;
                if ($action == "edit") {
                    $Sukses = "T";

                }
            }
        }

        // $idsatuan    = $this->input->post("idsatuan");
        if ($Sukses == "Y") {

            //hitung total
            $total = floatval($qty) * floatval($harga);
            $data["total"] = $total;
            $data["idsatuan"] = $idsatuaninput;
            $data["qty"] = $qty;
            $data["harga"] = $harga;
            $data["hpp"] = 0;

            //setting new
            $data["ytpaket"] = $dtpaket["ytpaket"];
            $data["idbarang"] = $dtpaket["idbarang"];
            $data["ytopsional"] = $dtpaket["ytopsional"];
            $data["idpaket"] = $dtpaket["idpaket"];
            $data["iddetailpaket"] = $dtpaket["iddetailpaket"];
            $data["idkategori"] = $dtpaket["idkategori"];
            $data["idtype"] = $dtpaket["idtype"];
            $data["jenisitem"] = $jenisitem;
            //end of setting new

            if ($action == "add") {
                $data["urutpaket"] = $dtpaket["urutpaket"];
                $data["status"] = "O";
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

            //cek ketersediaan stok

        }

        if ($Sukses == "Y") {
            foreach ($fieldunik as $e) { //inisialisasi data valid ,
                $kolom = $e['kolom'];
                $label = $e['label'];
                $value = $e['value'];

                $kondisi = ($action == "add") ? "" : "and id<>'$id'";
                $ada = $this->db->query("select $kolom from $tabel where $kolom='$value' and temp_id=$temp_id and isdeleted=0 $kondisi")->num_rows();

                $Sukses = ($ada > 0) ? "T" : "Y";
                if ($kolom == "idbarang") {
                    $dt = getInfoRoom($value);
                    $item = $dt["kode"] . "-" . $dt["nama"];

                } else {
                    $item = $value;
                }
                $Pesan = ($Sukses == "T") ? "$label : $item Sudah ada didalam Detail" : "";
                if ($ada > 0) {
                    $data["stoknotready"] = "Y";
                    $data["ketstoknotready"] = $Pesan;
                    if ($action == "edit") {
                        $Sukses = "T";
                        break;
                    }
                    break;
                }
            }
        }

        //cek sedang diinput dibukti lain tidak
        if ($Sukses == "Y") {
            $kondisi = ($action == "add") ? "" : " and a.id<>'$id'";

            $cek = $this->db->query("select a.*,b.nobukti from $tabel a left join $tabelmaster b on a.temp_id=b.temp_id where b.status='O'
                                     and a.isdeleted=0 and b.isdeleted=0 and a.jenisitem='room'
                                     and a.idbarang='$idbarang' $kondisi");
            //  echo $this->db->last_query();
            if ($cek->num_rows() > 0) {
                $ds = $cek->row_array();
                $nobuktipakai = $ds["nobukti"];

                $Pesan = "Room : $justbarang masih digunakan di bukti $nobuktipakai";
                $data["stoknotready"] = "Y";
                $data["ketstoknotready"] = $Pesan;

                if ($action == "edit") {
                    $Sukses = "T";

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

            //setting dpp,potongan,ongkoskirim,pajak,grandtotal
            $rekapTotal = rekapTotalPenjualan($tabelmaster, $tabel, $temp_id);

            $total = $rekapTotal["total"];
            $dpp = $rekapTotal["dpp"];
            $potonganpenjualan = $rekapTotal["potonganpenjualan"];
            $service_charge = $rekapTotal["service_charge"];
            $pajak = $rekapTotal["pajak"];
            $grandtotal = $rekapTotal["grandtotal"];
            $ongkoskirim = $rekapTotal["ongkoskirim"];
            $grandakhir = $rekapTotal["grandakhir"];
            $inputbayar = $rekapTotal["inputbayar"];
            $totaljasaorang = $rekapTotal["totaljasaorang"];
            $kembalian = $rekapTotal["kembalian"];
            $terbilang = $rekapTotal["terbilang"];

            $Pesan = "Berhasil";
        }

        $this->db->trans_commit();
        $hasil = array('Sukses' => $Sukses,
            'Pesan' => $Pesan,
            "data" => array("transaksi" => "barangjasa",
                "total" => convMoneyCustom($total, 0),
                "dpp" => convMoneyCustom($dpp, 0),
                "service_charge" => convMoneyCustom($service_charge, 0),
                "pajak" => convMoneyCustom($pajak, 0),
                "grandtotal" => convMoneyCustom($grandtotal, 0),
                "grandakhir" => convMoneyCustom($grandakhir, 0),
                "inputbayar" => convMoneyCustom($inputbayar, 0),
                "totaljasaorang" => convMoneyCustom($totaljasaorang, 0),
                "kembalian" => convMoneyCustom($kembalian, 0),
                "terbilang" => $terbilang,
            ),
            "disablemaster" => ["transaksi" => $master["controller"],
                "content" => [["id" => "idpelanggan", "enable" => "T"]],
            ],
        );
        return $hasil;

    }
    public function savepaketdetaillc($master, $dtpaket, $items)
    {
        $this->db->trans_begin();;
        $Sukses = "Y";
        $Pesan = "";
        $jenisitem = "lc";
        $tabelacuan = "m_guideservice";

        $tabel = $master['tabeldet'];
        $tabelmaster = $master['tabel'];
        $iddivisi = $this->session->userdata("iddivisi");

        $action = $dtpaket["action"]; // $this->input->post("action");
        $statusaddpaket = ($action == "add") ? true : false;

        $temp_id = $this->input->post("temp_id");
        $id_name = $master["id_name"];
        $id = $this->input->post("$id_name");

        $total = 0;
        $pajak = 0;
        $grandtotal = 0;
        $grandakhir = 0;
        $service_charge = 0;
         $inputbayar = 0;
        $totaljasaorang = 0;
        $kembalian = 0;
        $dpp = 0;
        $terbilang = "";

        $data = []; //array data insert/update
        $fieldunik = []; //array for cek unik data

        $data["stoknotready"] = "T";
        $data["hargabelumset"] = "T";
        $data["sdhadadidetail"] = "T";
        $data["adadibuktilain"] = "T";

        $data["ketstoknotready"] = "";
        $data["kethargabelumset"] = "";
        $data["ketsdhadadetail"] = "";
        $data["ketadadibuktilain"] = "";

        $idbarang = $dtpaket["idbarang"];

        if ($idbarang == "" || $idbarang == "kosong") {
            $data["stoknotready"] = "Y";
            $data["ketstoknotready"] = "Opsi Jasa Belum diinput";

            $idbarang = "";
        }

        $qty = $dtpaket["qty"];
        $harga = $dtpaket["harga"];
        $u = $this->db->query("select idsatuan from $tabelacuan where id='$idbarang'")->row_array();

        $dtbarang = SGShowOne($idbarang);
        $namabarang = $dtbarang["barang"];
        $idkategori = $dtbarang["idkategori"];
        $idtype = $dtbarang["idtype"];
        $data["idkategori"] = $idkategori;
        $data["idtype"] = $idtype;
        $justbarang = $dtbarang["justbarang"];
        $idsatuaninput = $u["idsatuan"];

        $dtharga = getHargaJualLC($idbarang);
        $hpp = $dtharga["hpp"];

        if ($Sukses == "Y") {
            if ($harga == "" || $harga == "0.00") {
                $Sukses = "T";
                $Pesan = "Harga Jual $justbarang Untuk belum disetting";

                if ($action == "edit") {
                    $Sukses = "T";

                }

            }
        }

        // foreach ($items as $k) { //menginisialisasi value per colom dan cek unik data
        //     $field          = $k['nm'];
        //     $value          = $this->input->post("$field");
        //     $jenis          = $k['jns'];
        //     $nilai          = valtodb($jenis,$value);
        //     $data["$field"] = $nilai;
        //     $unik           = $k['unik'];
        //     $label          = $k['label'];

        //     if($field=="qty"){
        //         $qty = $nilai;
        //     }

        //     if($unik=="Y"){
        //         $dt['kolom'] = $field;
        //         $dt['label'] = $label; //fungsinya buat nanti show
        //         $dt['value'] = $this->input->post("$field");
        //         $fieldunik[] = $dt;
        //     }
        // }

        // $idsatuan    = $this->input->post("idsatuan");
        if ($Sukses == "Y") {

            $total = floatval($qty) * floatval($harga);
            $data["total"] = $total;
            $data["idsatuan"] = $idsatuaninput;
            $data["qty"] = $qty;
            $data["harga"] = $harga;
            $data["hpp"] = $hpp;

            //setting new
            $data["ytpaket"] = $dtpaket["ytpaket"];
            $data["idbarang"] = $dtpaket["idbarang"];
            $data["ytopsional"] = $dtpaket["ytopsional"];
            $data["idpaket"] = $dtpaket["idpaket"];
            $data["iddetailpaket"] = $dtpaket["iddetailpaket"];
            $data["idkategori"] = $dtpaket["idkategori"];
            $data["idtype"] = $dtpaket["idtype"];
            $data["jenisitem"] = $jenisitem;
            //end of setting new

            if ($action == "add") {
                $data["urutpaket"] = $dtpaket["urutpaket"];
                $data["status"] = "O";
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
            //cek ketersediaan stok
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
                    $dt = getinfoLC($value);
                    $item = $dt["kode"] . "-" . $dt["nama"];

                } else {
                    $item = $value;
                }
                $Pesan = ($Sukses == "T") ? "$label : $item Sudah ada didalam Detail" : "";

                if ($ada > 0) {
                    $data["stoknotready"] = "Y";
                    $data["ketstoknotready"] = $Pesan;

                    if ($action == "edit") {
                        $Sukses = "T";
                        break;
                    }
                    break;
                }
            }
        }

        if ($Sukses == "Y") {
            //eksekusi
            $data["idsatuan"] = $idsatuaninput;
            if ($action == "add") {
                $this->db->set('id', 'UUID()', false);
                $this->db->insert("$tabel", $data);
            } elseif ($action == "edit") {
                $this->db->where("id", $id);
                $this->db->update("$tabel", $data);
            }

            $rekapTotal = rekapTotalPenjualan($tabelmaster, $tabel, $temp_id);

            $total = $rekapTotal["total"];
            $dpp = $rekapTotal["dpp"];
            $potonganpenjualan = $rekapTotal["potonganpenjualan"];
            $service_charge = $rekapTotal["service_charge"];
            $pajak = $rekapTotal["pajak"];
            $grandtotal = $rekapTotal["grandtotal"];
            $ongkoskirim = $rekapTotal["ongkoskirim"];
            $grandakhir = $rekapTotal["grandakhir"];
            $inputbayar = $rekapTotal["inputbayar"];
            $totaljasaorang = $rekapTotal["totaljasaorang"];
            $kembalian = $rekapTotal["kembalian"];
            $terbilang = $rekapTotal["terbilang"];

            $Pesan = "Berhasil";

        }

        $this->db->trans_commit();
        $hasil = array('Sukses' => $Sukses,
            'Pesan' => $Pesan,
            "data" => array("transaksi" => "barangjasa",
                "total" => convMoneyCustom($total, 0),
                "dpp" => convMoneyCustom($dpp, 0),
                "service_charge" => convMoneyCustom($service_charge, 0),
                "pajak" => convMoneyCustom($pajak, 0),
                "grandtotal" => convMoneyCustom($grandtotal, 0),
                "grandakhir" => convMoneyCustom($grandakhir, 0),
                "inputbayar" => convMoneyCustom($inputbayar, 0),
                "totaljasaorang" => convMoneyCustom($totaljasaorang, 0),
                "kembalian" => convMoneyCustom($kembalian, 0),
                "terbilang" => $terbilang,
            ),
            "disablemaster" => ["transaksi" => $master["controller"],
                "content" => [["id" => "idpelanggan", "enable" => "T"]],
            ],
        );
        return $hasil;

    }

    public function savepaketdetail($master, $dtpaket)
    {

        $this->db->trans_begin();;
        $Sukses = "Y";
        $Pesan = "";
        $jenisitem = "barang";
        $tabelacuan = "m_barang";

        // print_r($dtpaket);

        $tabel = $master['tabeldet'];
        $tabelmaster = $master['tabel'];
        $iddivisi = $this->session->userdata("iddivisi");
        $action = $dtpaket["action"]; // $this->input->post("action");
        $statusaddpaket = ($action == "add") ? true : false;
        $temp_id = $this->input->post("temp_id");
        $id_name = $master["id_name"];
        $id = $this->input->post("$id_name");

        $total = 0;
        $pajak = 0;
        $grandtotal = 0;
        $grandakhir = 0;
        $service_charge = 0;
         $inputbayar = 0;
        $totaljasaorang = 0;
        $kembalian = 0;
        $dpp = 0;
        $terbilang = "";

        $data = []; //array data insert/update
        $fieldunik = []; //array for cek unik data

        $data["stoknotready"] = "T";
        $data["hargabelumset"] = "T";
        $data["sdhadadidetail"] = "T";
        $data["adadibuktilain"] = "T";

        $data["ketstoknotready"] = "";
        $data["kethargabelumset"] = "";
        $data["ketsdhadadetail"] = "";
        $data["ketadadibuktilain"] = "";

        $idbarang = $dtpaket["idbarang"];

        if ($idbarang == "" || $idbarang == "kosong") {
            $data["stoknotready"] = "Y";
            $data["ketstoknotready"] = "Opsi Barang Cafe Belum diinput";

            $idbarang = "";
        }

        $yy = getAkumBarang($idbarang, $iddivisi);
        $qty = $dtpaket["qty"];
        $harga = $dtpaket["harga"];
        $total = floatval($qty) * floatval($harga);
        $u = $this->db->query("select idsatuan from $tabelacuan where id='$idbarang'")->row_array();
        $idsatuaninput = $u["idsatuan"];

        $dtbarang = barangShowOne($idbarang);
        $namabarang = $dtbarang["barang"];
        $idkategori = $dtbarang["idkategori"];
        $idtype = $dtbarang["idtype"];
        $data["idkategori"] = $idkategori;
        $data["idtype"] = $idtype;
        $justbarang = $dtbarang["justbarang"];

        if ($Sukses == "Y") {
            if ($harga == "" || $harga == "0.00") {
                $Pesan = "Harga Jual $justbarang Untuk dipaket belum disetting";
                $data["hargabelumset"] = "Y";
                $data["kethargabelumset"] = $Pesan;

                if ($action == "edit") {
                    $Sukses = "T";

                }

                $harga = 0;
            }
        }

        // $idsatuan    = $this->input->post("idsatuan");
        if ($Sukses == "Y") {

            //hitung total
            $total = floatval($qty) * floatval($harga);
            $data["qty"] = $qty;
            $data["total"] = $total;
            $data["harga"] = $harga;
            $data["idsatuan"] = $idsatuaninput;

            //setting new
            $data["ytpaket"] = $dtpaket["ytpaket"];
            $data["idbarang"] = $dtpaket["idbarang"];
            $data["ytopsional"] = $dtpaket["ytopsional"];
            $data["idpaket"] = $dtpaket["idpaket"];
            $data["iddetailpaket"] = $dtpaket["iddetailpaket"];
            $data["idkategori"] = $dtpaket["idkategori"];
            $data["idtype"] = $dtpaket["idtype"];
            $data["jenisitem"] = $jenisitem;

            //end of setting new

            if ($action == "add") {
                $data["urutpaket"] = $dtpaket["urutpaket"];
                $data["status"] = "O";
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

            //cek ketersediaan stok

            $qtyinput = $qty;

            $xx = $this->db->query("select b.nobukti, a.* from $tabel a left join $tabelmaster b on a.temp_id=b.temp_id where a.isdeleted=0 and a.idbarang='$idbarang' and a.status='O'
                                and b.isdeleted=0 and a.temp_id<>$temp_id")->result_array();

            $qtysedanginput = 0;
            foreach ($xx as $x) {
                $idbarangX = $x["idbarang"];
                if (JENISAPLIKASI == "TOKOBESI") {
                    $idsatuansdginput = $x["idsatuan"];
                } else {
                    $u = $this->db->query("select idsatuan from $tabelacuan where id='$idbarangX'")->row_array();
                    $idsatuansdginput = $u["idsatuan"];
                }

                $qtysdginput = $x["qty"];

                $qtysedanginput += convInputan($idbarangX, $idsatuaninput, $idsatuansdginput, $qtysdginput);
            }

            $stokready = $yy["s_akhir"];
            $stokreadyconvert = ConvInputanReady($idbarang, $stokready, $idsatuaninput);

            $sisa = floatval($stokreadyconvert) - floatval($qtysedanginput) - floatval($qtyinput);

            if ($sisa < 0 && $idbarang != "") {
                // echo "idbarang $idbarang";
                $ux = $this->db->query("select satuan from m_satuanbarang where id='$idsatuaninput'")->row_array();
                $satuannya = $ux["satuan"];
                // $Sukses = "T";
                $Pesan = "Sisa Stok $namabarang Tidak mencukupi, Saldo Akhir = $stokreadyconvert $satuannya, Sedang Input = $qtysedanginput, Akan Input = $qtyinput";
                $data["stoknotready"] = "Y";
                $data["ketstoknotready"] = $Pesan;

                if ($action == "edit") {
                    $Sukses = "T";

                }
            }

        }

        if ($Sukses == "Y") {
            foreach ($fieldunik as $e) { //inisialisasi data valid ,
                $kolom = $e['kolom'];
                $label = $e['label'];
                $value = $e['value'];

                $kondisi = ($action == "add") ? "and ytpaket='Y'" : " id<>'$id' and ytpaket='Y'";
                $ada = $this->db->query("select $kolom from $tabel where $kolom='$value' and temp_id=$temp_id and isdeleted=0 $kondisi")->num_rows();

                $Sukses = ($ada > 0) ? "T" : "Y";
                if ($kolom == "idbarang") {
                    $dt = getInfoBarang($value);
                    $item = $dt["kode"] . "-" . $dt["nama"];

                } else {
                    $item = $value;
                }
                $Pesan = ($Sukses == "T") ? "$label : $item Sudah ada didalam Detail" : "";
                if ($Sukses == "T") {
                    $data["sdhadadidetail"] = "Y";
                    $data["ketsdhadadetail"] = $Pesan;

                    if ($action == "edit") {
                        $Sukses = "T";
                        break;
                    }
                    break;
                }
            }
        }

        if ($Sukses == "Y") {
            //eksekusi
            $data["idsatuan"] = $idsatuaninput;
            if ($action == "add") {
                $this->db->set('id', 'UUID()', false);
                $this->db->insert("$tabel", $data);
            } elseif ($action == "edit") {
                $this->db->where("id", $id);
                $this->db->update("$tabel", $data);
            }

            //   echo $this->db->last_query();

            $rekapTotal = rekapTotalPenjualan($tabelmaster, $tabel, $temp_id);

            $total = $rekapTotal["total"];
            $dpp = $rekapTotal["dpp"];
            $potonganpenjualan = $rekapTotal["potonganpenjualan"];
            $service_charge = $rekapTotal["service_charge"];
            $pajak = $rekapTotal["pajak"];
            $grandtotal = $rekapTotal["grandtotal"];
            $ongkoskirim = $rekapTotal["ongkoskirim"];
            $grandakhir = $rekapTotal["grandakhir"];
            $inputbayar = $rekapTotal["inputbayar"];
            $totaljasaorang = $rekapTotal["totaljasaorang"];
            $kembalian = $rekapTotal["kembalian"];
            $terbilang = $rekapTotal["terbilang"];

            $Pesan = "Berhasil";
        }

        $this->db->trans_commit();
        $hasil = array('Sukses' => $Sukses,
            'Pesan' => $Pesan,
            "data" => array("transaksi" => "barangjasa",
                "total" => convMoneyCustom($total, 0),
                "dpp" => convMoneyCustom($dpp, 0),
                "service_charge" => convMoneyCustom($service_charge, 0),
                "pajak" => convMoneyCustom($pajak, 0),
                "grandtotal" => convMoneyCustom($grandtotal, 0),
                "grandakhir" => convMoneyCustom($grandakhir, 0),
                "inputbayar" => convMoneyCustom($inputbayar, 0),
                "totaljasaorang" => convMoneyCustom($totaljasaorang, 0),
                "kembalian" => convMoneyCustom($kembalian, 0),
                "terbilang" => $terbilang,
            ),
            "disablemaster" => ["transaksi" => $master["controller"],
                "content" => [["id" => "idpelanggan", "enable" => "T"]],
            ],
        );
        return $hasil;

    }

    public function savemasterfirst($master, $items, $temp_id)
    {
        $this->db->trans_begin();;
        $tabel = $master['tabel'];
        $iddivisi = $master['iddivisi'];
        $user = $master['user'];
        $iduser = $master['iduser'];

        // $iddivisi = $this->session->userdata("iddivisi");
        $cek = $this->db->query("select id,temp_id from $tabel where temp_id=$temp_id");
        $grandtotal = 0;
        $grandakhir = 0;
        $potonganpenjualan = 0;
        $ongkoskirim = 0;
        $ongkospotong = 0;
        $total = 0;
        $totaljasaorang = 0;
        $pajak = 0;
        $service_charge = 0;
        $inputbayar = 0;
        $totaljasaorang = 0;
        $kembalian = 0;

        $data = []; //array data insert/update

        $ketentuan_input = getKetentuanInput();

        $ytplat = $ketentuan_input["ytplat"];
        $yttypemotor = $ketentuan_input["yttypemotor"];
        $yttampilnama = $ketentuan_input["yttampilnama"];
        $ythandphone = $ketentuan_input["ythandphone"];
        $ytinputjenispelanggan = $ketentuan_input["ytinputjenispelanggan"];

       

        //jika belum ada -> buat otomatis untuk default pelanggan 
        $cek1 = $this->db->query("select * from m_pelanggan where iddivisi='$iddivisi' and iddefault='Y'");
       
        if($cek1->num_rows()==0){
            $data = [];
            $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from m_pelanggan where isdeleted=0")->row_array();
            $divisi = getDivisiById($iddivisi);
         
            $maxnum = $k["maxnum"];
            $kode = "PL".fourDigit($maxnum);
            $data["kode"]         = $kode;
            $data["namalengkap"]  = "PLG UMUM ".$divisi;
            $data["num"]        = $k["maxnum"]; 
            $data['isdeleted']  = 0;
            $data['useri']      = "sistem";
            $data['iduseri']    = "sistem";
            $data['ytsistem']    = "1";
            $data['created']    = date('Y-m-d H:i:s'); 
            $data['iddefault']    = "Y";
            $data['iddivisi']    = $iddivisi;

            $idjenis = getIdTypeHarga("Harga Umum");


            $data['idjenis']    = $idjenis;
            $this->db->set('id', 'UUID()', FALSE); 

            $this->db->insert("m_pelanggan",$data);
        }

        $nobukti = getNobuktiNew("JO", $iddivisi);

        $iddef = $this->db->query("select a.id,b.type from m_pelanggan a left join m_typeharga b on a.idjenis=b.id where iddefault='Y' and a.iddivisi='$iddivisi'")->row_array();
        $iddefaultpelanggan = $iddef["id"];
        $defaultpelanggan = $iddef["type"];

        $idbayar = getIdBayar("TUNAI");

        $data = [];
        $data["idpelanggan"]    = $iddefaultpelanggan; // $datakirim["idpelanggan"];
        $data["jenispelanggan"] = $defaultpelanggan;
        $data["idbayar"]        = $idbayar;
        $data["ytpajak"]        = "T";
        $data["iddivisi"]       = $iddivisi;
        $data["nobukti"]        = $nobukti;
        $data['isdeleted']      = 0;
        $data['useri']          = $user;
        $data['iduseri']        = $iduser;
        $data['created']        = date('Y-m-d H:i:s');
        $data["status"]         = "O";
        $data["ytsetor"]        = "O";
        $data["temp_id"] = $temp_id;
        $data["tglinvoice"] = date("Y-m-d");
        

        $data["potonganpenjualan"] = $potonganpenjualan;
        $data["ongkoskirim"] = $ongkoskirim;
        $data["ongkospotong"] = $ongkospotong;
        $data["pajak"] = $pajak;
        $data["total"] = $total;
        $data["totaljasaorang"] = $totaljasaorang;
        $data["grandtotal"] = $grandtotal;
        $data["grandakhir"] = $grandakhir;
        $data["service_charge"] = $service_charge;
        $data["inputbayar"] = $inputbayar;
        $data["kembalian"] = $kembalian;

        $terbilang = terbilang($grandtotal);
        $data["terbilang"] = $terbilang;

        $this->db->set('id', 'UUID()', false);
        $this->db->insert("$tabel", $data);

        $this->db->trans_commit();

    }

    public function updateTypeHarga($idpelangganbaru, $temp_id)
    {
        $Sukses = "Y";
        $Pesan = "";
        $ketentuan_input = getKetentuanInput();

        $this->db->trans_begin();;

        $total = 0;
        $dpp = 0;
        $potonganpenjualan = 0;
        $pajak = 0;
        $grandtotal = 0;
        $ongkoskirim = 0;
        $grandakhir = 0;
        $service_charge = 0;
        $inputbayar = 0;
        $totaljasaorang = 0;
        $kembalian = 0;

        /*
         "plat" => $plat,
                "idserieskendaraan" => $idserieskendaraan,
                "handphone" => $handphone,
                "typeharga" => $typeharga,

        */

        $plat = "";
        $idserieskendaraan = "";
        $handphone = "";
        $typeharga = "";

        $terbilang = "";
        $last = "";
        $master = $this->master;

        $tabelmaster = "t_penjualan";
        $tabeldetail = "t_penjualandet";

        $all = $this->db->query("select a.*,c.id as idtypeharga,c.type from $tabelmaster a
                                        left join m_pelanggan b
                                        on a.idpelanggan=b.id
                                        left join m_typeharga c
                                        on b.idjenis=c.id
                                        where a.temp_id=$temp_id")->row_array();

        $status = $all["status"];

        //    echo "ini status $status";
        if ($status != "O") {
            $Sukses = "T";
            $Pesan = "Status Bukan O, Tidak Bisa Ubah";
        }

        $typeharga = "";

        if ($Sukses == "Y") {
            $idpelangganlama = $all["idpelanggan"];
            $cek = $this->db->query("select a.idjenis,b.id as idtypeharga,b.type from m_pelanggan a
                                            left join m_typeharga b
                                            on a.idjenis=b.id where a.id='$idpelangganbaru'")->row_array();

            $idtypeharga = $cek["idtypeharga"];
            $typeharga = $cek["type"];
            $dtdetail = $this->db->query("select * from $tabeldetail where
                                      temp_id=$temp_id and ytpaket='T' and jenisitem='barang'
                                      and isdeleted=0 ")->result_array();

            foreach ($dtdetail as $d) {
                $idbarang = $d["idbarang"];
                $idsatuaninput = $d["idsatuan"];
                $harga = getHargaJual($idbarang, $idtypeharga, $idsatuaninput);
                $dtbarang = barangShowOne($idbarang);
                $justbarang = $dtbarang["justbarang"];

                if ($harga == "" || $harga == "0.00") {
                    $Sukses = "T";
                    $Pesan = "Harga Jual $justbarang Untuk $typeharga belum disetting";
                    break;
                }

            }
        }

        if ($Sukses == "Y") {

            foreach ($dtdetail as $d) {
                $iddetail = $d["id"];
                $qty = $d["qty"];
                $idbarang = $d["idbarang"];
                $idsatuaninput = $d["idsatuan"];
                $harga = getHargaJual($idbarang, $idtypeharga, $idsatuaninput);
                $dtbarang = barangShowOne($idbarang);
                $justbarang = $dtbarang["justbarang"];

                $total = $harga * $qty;
                $data = [];
                $data["harga"] = $harga;
                $data["total"] = $total;
                $data["modified"] = date("Y-m-d H:i:s");

                $this->db->where("id", $iddetail);
                $this->db->update("$tabeldetail", $data);

            }

            

           

            $ytplat = $ketentuan_input["ytplat"];
            $yttypemotor = $ketentuan_input["yttypemotor"];
            $yttampilnama = $ketentuan_input["yttampilnama"];
            $ythandphone = $ketentuan_input["ythandphone"];
            $ytinputjenispelanggan = $ketentuan_input["ytinputjenispelanggan"];
    
            //cek data pelanggan default
            $idpelanggandefault = $idpelangganbaru;
            $dtpelanggan = $this->db->query("select * from m_pelanggan where id='$idpelanggandefault'")->row_array();

           
            $dataX = [];
            $dataX["idpelanggan"] = $idpelanggandefault;
            $dataX["jenispelanggan"] = $typeharga;

            /*
             $idserieskendaraan = "";
        $handphone = "";
        $typeharga = "";

            */

            if($ytplat=="Y"){
                $dataX["plat"] = $dtpelanggan["plat"];
                $plat = $dtpelanggan["plat"];
            }
    
            if($yttypemotor=="Y"){
                $dataX["idserieskendaraan"] = $dtpelanggan["idserieskendaraan"];
                $idserieskendaraan = $dtpelanggan["idserieskendaraan"];
            }
    
            if($yttampilnama=="Y"){
                $dataX["nama"] = $dtpelanggan["nama"];
            }
    
            if($ythandphone=="Y"){
                $dataX["handphone"] = $dtpelanggan["hp"];
                $handphone = $dtpelanggan["hp"];
            }

            $this->db->where("temp_id",$temp_id);
            $this->db->update("$tabelmaster",$dataX);

        }

        if ($Sukses == "Y") {
            $rekapTotal = rekapTotalPenjualan($tabelmaster, $tabeldetail, $temp_id);
            $total = $rekapTotal["total"];
            $dpp = $rekapTotal["dpp"];
            $potonganpenjualan = $rekapTotal["potonganpenjualan"];
            $service_charge = $rekapTotal["service_charge"];
            $pajak = $rekapTotal["pajak"];
            $grandtotal = $rekapTotal["grandtotal"];
            $ongkoskirim = $rekapTotal["ongkoskirim"];
            $grandakhir = $rekapTotal["grandakhir"];
            $inputbayar = $rekapTotal["inputbayar"];
            $totaljasaorang = $rekapTotal["totaljasaorang"];
            $kembalian = $rekapTotal["kembalian"];
            $terbilang = $rekapTotal["terbilang"];
        }

        $this->db->trans_commit();

        $hasil = array('Sukses' => $Sukses,
                'Pesan' => $Pesan,
                "idpelangganlama" => $idpelangganlama,
                "idpelangganbaru" => $idpelangganbaru,
                "data" => array("transaksi" => "barangjasa",
                "total" => convMoneyCustom($total, 0),
                "service_charge" => convMoneyCustom($service_charge, 0),
                "dpp" => convMoneyCustom($dpp, 0),
                "pajak" => convMoneyCustom($pajak, 0),
                "grandtotal" => convMoneyCustom($grandtotal, 0),
                "grandakhir" => convMoneyCustom($grandakhir, 0),
                "inputbayar" => convMoneyCustom($inputbayar, 0),
                "totaljasaorang" => convMoneyCustom($totaljasaorang, 0),
                "kembalian" => convMoneyCustom($kembalian, 0),
                "potonganpenjualan" => convMoneyCustom($potonganpenjualan, 0),
                "ongkoskirim" => convMoneyCustom($ongkoskirim, 0),
                "terbilang" => $terbilang,
                "plat" => $plat,
                "idserieskendaraan" => $idserieskendaraan,
                "handphone" => $handphone,
                "typeharga" => $typeharga,

            ),
            "disablemaster" => ["transaksi" => $master["controller"],
                "content" => [["id" => "idpelanggan", "enable" => "T"]],
            ],
        );
        return $hasil;

    }

    public function returpenjualanbarangjasaOtomatis($master,$temp_id)
    {
        $this->db->trans_begin();;
        $Sukses = "Y";
        $Pesan = "Berhasil";
        $tabel = $master["tabel"];
        $tabeldetail = $master["tabeldet"];
        // $temp_id = $this->input->post("temp_id");

        $post = postingReturJual($Sukses,$temp_id,"new");
        $Sukses = $post["Sukses"];
        $Pesan = $post["Pesan"];
        if ($Sukses == "Y") {
            $this->db->trans_commit();
        } else {
            $this->db->trans_rollback();
        }

        $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan);

        return $hasil;

    }


    public function returpenjualanbarangjasa($master)
    {
        $this->db->trans_begin();
        $Sukses = "Y";
        $Pesan = "Berhasil";
        $tabel = $master["tabel"];
        $tabeldetail = $master["tabeldet"];
        $temp_id = $this->input->post("temp_id");

        $post = postingReturJual($Sukses,$temp_id,"new");
        $Sukses = $post["Sukses"];
        $Pesan = $post["Pesan"];

        if ($Sukses == "Y") {
            $this->db->trans_commit();
        } else {
            $this->db->trans_rollback();
        }

        $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan);

        return $hasil;

    }

    public function savemaster($master, $items, $mode,$from,$iddivisi,$username,$idusername,$temp_id)
    {
        /*
        Cek HArga sudah diset -> njagani kalau ganti pelanggan
        Jik Bayar EDC , EDC harus dipilih

         */
        $this->db->trans_begin();;
        $tabel = $master['tabel'];
        $tabeldetail = $master["tabeldet"];

        $Sukses = "Y";
        $Pesan = "";

        $cek = $this->db->query("select * from $tabel where temp_id=$temp_id");
        $ceknya = $cek->row_array();
        $ada = $cek->num_rows();
        $status = $ceknya["status"];
        $grandtotal = 0;
        $grandakhir = 0;
        $total = 0;
        $pajak = 0;

        if ($ada == 0) {
            $action = "add";
            $id = "";
            $nobukti = getNobuktiNew("JL", $iddivisi);
            $status = "O";
        } else {
            $action = "edit";
            $kd = $cek->row_array();
            $id = $kd["id"];
            $nobukti = $ceknya["nobukti"];
            $status = $ceknya["status"];
        }

        $data = []; //array data insert/update
        $fieldunik = []; //array for cek unik data
        foreach ($items as $k) { //menginisialisasi value per colom dan cek unik data
            $field = $k['nm'];
            $value = ($from=="android") ? $ceknya["$field"] : $this->input->post("$field");
            $jenis = $k['jns'];
            if($jenis=="formatmoney"){
                $value = str_replace(".00","",$value);
            }
            $data["$field"] = valtodb($jenis, $value);
            $unik = $k['unik'];
            $label = $k['label'];
            if ($unik == "Y") {
                $dt['kolom'] = $field;
                $dt['label'] = $label; //fungsinya buat nanti show
                $dt['value'] = ($from=="android") ? $ceknya["$field"] : $this->input->post("$field");
                $fieldunik[] = $dt;
            }
        }

        if ($action == "add") {
            $data["iddivisi"] = $iddivisi;
            $data["nobukti"] = $nobukti;
            $data['isdeleted'] = 0;
            $data['useri'] = $username;
            $data['iduseri'] = $idusername;
            $data['created'] = date('Y-m-d H:i:s');
            $data["status"] = "O";
            $data["temp_id"] = $temp_id;
            $data["tglinvoice"] = date("Y-m-d");
        } elseif ($action == "edit") {
            $data['usere'] = $username;
            $data['idusere'] = $idusername;
            $data['modified'] = date('Y-m-d H:i:s');
        }

        if ($action == "edit" && $status != "O") {
            $Sukses = "T";
            $Pesan = "Status bukan O, Gagal Edit";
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

        //cek apakah sdh ada inputan? 
        if($action=="edit"){
            //cek status 
            $st = $this->db->query("select status from $tabel where temp_id=$temp_id")->row_array();
            $statusinput = $st["status"];
            if($statusinput!="O"){
                $Sukses = "T";
                $Pesan  = "Penjualan sudah diposting, Reload Halaman";
            }
        }

        if ($Sukses == "Y") {
            //eksekusi
            if ($action == "add") {
                $this->db->set('id', 'UUID()', false);
                $this->db->insert("$tabel", $data);
            } elseif ($action == "edit") {
                unset($data["tglinvoice"]);

                $date_transaction = $this->config->item("date_transaction");
                $data["date_transaction"] = $date_transaction;
                
                $this->db->where("id", $id);
                $this->db->update("$tabel", $data);
            }

            //setting dpp,potongan,ongkoskirim,pajak,grandtotal
            $rekapTotal = rekapTotalPenjualan($tabel, $tabeldetail, $temp_id);
            $sdhbayar = $rekapTotal["sdhbayar"];
            $blmbayar = $rekapTotal["blmbayar"];

            $databukti = $this->db->query("select *,YEAR(tglinvoice) as tahun,MONTH(tglinvoice) as bulan from $tabel where temp_id=$temp_id")->row_array();
            $datadetailpaket = $this->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0 and ytpaket='Y'")->result_array();

            //data pelangagn
            $idpelanggan = $databukti["idpelanggan"];

            $dtpelanggan = getInfoPelanggan($idpelanggan);
            $pelanggan = $dtpelanggan["kode"] . " - " . $dtpelanggan["namalengkap"];

            //update data pelanggan 
            if($action=="edit"){
                $idpelanggan = ($from == "android") ? $databukti["idpelanggan"] : $this->input->post("idpelanggan");
                $plg = [];
                $plg["plat"] = ($from == "android") ? $databukti["plat"] :$this->input->post("plat");
                $plg["idserieskendaraan"] = ($from == "android") ? $databukti["idserieskendaraan"] :$this->input->post("idserieskendaraan");
                $plg["hp"] = ($from == "android") ? $databukti["handphone"] :$this->input->post("handphone");

                $this->db->where("id",$idpelanggan);
                $this->db->update("m_pelanggan",$plg);

                $pj = [];
                $pj["handphone"] = ($from == "android") ? $databukti["handphone"] : $this->input->post("handphone");
                $pj["idserieskendaraan"] = ($from == "android") ? $databukti["idserieskendaraan"] :$this->input->post("idserieskendaraan");
                $pj["plat"] = ($from == "android") ? $databukti["plat"] : $this->input->post("plat");

                $this->db->where("id", $id);
                $this->db->update("$tabel", $pj);
            }

            if ($mode == "posting") {

                if ($Sukses == "Y") { // cek sdh ada detail belum
                    $ky = $this->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0 ");
                    if ($ky->num_rows() == 0) {
                        $Sukses = "T";
                        $Pesan = "Gagal Posting, Belum ada Detail";
                    }
                }

                if($Sukses=="Y"){
                    $post = postingPenjualanOutlet($Sukses,$temp_id,"new");
                    $Sukses = $post["Sukses"];
                    $Pesan = $post["Pesan"];
                }
              
            } else {
                $Pesan = "Berhasil";
            }
        }

        if ($Sukses == "Y") {
            $this->db->trans_commit();
        } elseif ($Sukses == "T") {
            $this->db->trans_rollback();
        }

        // $terbilang = terbilang($totaldebet);

        $terbilang = "Rp " . number_format($grandakhir, 2, ",", ".") . " == " . terbilang($grandakhir) . " ==";
        //start
        //setting dpp,potongan,ongkoskirim,pajak,grandtotal
        $rekapTotal = rekapTotalPenjualan($tabel, $tabeldetail, $temp_id);

        $total = $rekapTotal["total"];
        $dpp = $rekapTotal["dpp"];
        $service_charge = $rekapTotal["service_charge"];
        $potonganpenjualan = $rekapTotal["potonganpenjualan"];
        $pajak = $rekapTotal["pajak"];
        $grandtotal = $rekapTotal["grandtotal"];
        $ongkoskirim = $rekapTotal["ongkoskirim"];
        $grandakhir = $rekapTotal["grandakhir"];
        $inputbayar = $rekapTotal["inputbayar"];
        $totaljasaorang = $rekapTotal["totaljasaorang"];
        $kembalian = $rekapTotal["kembalian"];
        $terbilang = $rekapTotal["terbilang"];

        $hasil = array('Sukses' => $Sukses,
                        'Pesan' => $Pesan,
                        'temp_id' => $temp_id,
                        "data" => array("transaksi" => "barangjasa",
                        "total" => convMoneyCustom($total, 0),
                        "status" => $status,
                        "dpp" => convMoneyCustom($dpp, 0),
                        "service_charge" => convMoneyCustom($service_charge, 0),
                        "pajak" => convMoneyCustom($pajak, 0),
                        "grandtotal" => convMoneyCustom($grandtotal, 0),
                        "grandakhir" => convMoneyCustom($grandakhir, 0),
                        "inputbayar" => convMoneyCustom($inputbayar, 0),
                        "totaljasaorang" => convMoneyCustom($totaljasaorang, 0),
                        "kembalian" => convMoneyCustom($kembalian, 0),
                        "terbilang" => $terbilang,
            ),
            "disablemaster" => ["transaksi" => $master["controller"],
                "content" => [["id" => "idpelanggan", "enable" => "T"]],
            ],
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

            $total = 0;
            $pajak = 0;
            $grandtotal = 0;

            //$c1 = $this->db->query("select ytpajak from $tabelmaster where temp_id=$temp_id");
            $c1 = $this->db->query("select ytpajak,ifnull(ongkoskirim,0) as ongkir,ifnull(potonganpenjualan,0) as pot from $tabelmaster where temp_id=$temp_id");
            $cp = $c1->num_rows();
            if ($cp == 0) {
                $ytpajak = "T";
            } else {
                $kj = $c1->row_array();
                $ytpajak = $kj["ytpajak"];
            }

            $su = $this->db->query("select ifnull(sum(total),0) as total from $tabeldetail where temp_id=$temp_id and isdeleted=0");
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

            $dmaster = $c1->row_array();
            $potonganpenjualan = $dmaster["pot"];
            $ongkoskirim = $dmaster["ongkir"];
            $grandakhir = $grandtotal + $ongkoskirim - $potonganpenjualan;
            $new["grandakhir"] = $grandakhir;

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
                    "content" => [["id" => "idpelanggan", "enable" => $disable]],
                ],
                "data" => array("transaksi" => "storepesanbaru",
                    "total" => convMoney($total),
                    "pajak" => convMoney($pajak),
                    "grandtotal" => convMoney($grandtotal),
                    "grandakhir" => convMoney($grandakhir),
                    "terbilang" => $terbilang,
                ),
            );

        }
        $this->db->trans_commit();
        return $hasil;
    }

    public function hapusdatadetailbarangjasa($tabeldetail, $tabelmaster, $syarathapus, $id, $temp_id, $controller)
    {
        //cek syarat hapus dulu.
        $Sukses = "Y";
        $Pesan = "";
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

            $rekapTotal = rekapTotalPenjualan($tabelmaster, $tabeldetail, $temp_id);

            $total = $rekapTotal["total"];
            $dpp = $rekapTotal["dpp"];
            $potonganpenjualan = $rekapTotal["potonganpenjualan"];
            $service_charge = $rekapTotal["service_charge"];
            $pajak = $rekapTotal["pajak"];
            $grandtotal = $rekapTotal["grandtotal"];
            $ongkoskirim = $rekapTotal["ongkoskirim"];
            $grandakhir = $rekapTotal["grandakhir"];
            $inputbayar = $rekapTotal["inputbayar"];
            $totaljasaorang = $rekapTotal["totaljasaorang"];
            $kembalian = $rekapTotal["kembalian"];
            $terbilang = $rekapTotal["terbilang"];

            $hasil = array('Sukses' => $Sukses,
                'Pesan' => $Pesan,
                "data" => array("transaksi" => "barangjasa",
                    "total" => convMoneyCustom($total, 0),
                    "dpp" => convMoneyCustom($dpp, 0),
                    "service_charge" => convMoneyCustom($service_charge, 0),
                    "pajak" => convMoneyCustom($pajak, 0),
                    "grandtotal" => convMoneyCustom($grandtotal, 0),
                    "grandakhir" => convMoneyCustom($grandakhir, 0),
                    "inputbayar" => convMoneyCustom($inputbayar, 0),
                    "totaljasaorang" => convMoneyCustom($totaljasaorang, 0),
                    "kembalian" => convMoneyCustom($kembalian, 0),
                    "terbilang" => $terbilang,
                ),
                "disablemaster" => []
            );

        }
        $this->db->trans_commit();
        return $hasil;
    }
    public function hapuspaket($tabeldetail, $tabelmaster, $syarathapus, $id, $temp_id, $controller)
    {
        //cek syarat hapus dulu.
        $Sukses = "Y";
        $Pesan = "";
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
            $kondisi = array("idpaket"=>$id,"temp_id"=>$temp_id);
            $this->db->where($kondisi);
            $data["isdeleted"] = "1";
            $data["userd"] = $this->session->userdata("username");
            $data["iduserd"] = $this->session->userdata("iduser");
            $data["deleted"] = date("Y-m-d H:i:s");

            $this->db->update("$tabeldetail", $data);

            $rekapTotal = rekapTotalPenjualan($tabelmaster, $tabeldetail, $temp_id);

            $total = $rekapTotal["total"];
            $dpp = $rekapTotal["dpp"];
            $service_charge = $rekapTotal["service_charge"];
            $potonganpenjualan = $rekapTotal["potonganpenjualan"];
            $pajak = $rekapTotal["pajak"];
            $grandtotal = $rekapTotal["grandtotal"];
            $ongkoskirim = $rekapTotal["ongkoskirim"];
            $grandakhir = $rekapTotal["grandakhir"];
            $inputbayar = $rekapTotal["inputbayar"];
            $totaljasaorang = $rekapTotal["totaljasaorang"];
            $kembalian = $rekapTotal["kembalian"];
            $terbilang = $rekapTotal["terbilang"];

            $hasil = array('Sukses' => $Sukses,
                'Pesan' => $Pesan,
                "data" => array("transaksi" => "barangjasa",
                    "total" => convMoneyCustom($total, 0),
                    "dpp" => convMoneyCustom($dpp, 0),
                    "service_charge" => convMoneyCustom($service_charge, 0),
                    "pajak" => convMoneyCustom($pajak, 0),
                    "grandtotal" => convMoneyCustom($grandtotal, 0),
                    "grandakhir" => convMoneyCustom($grandakhir, 0),
                    "inputbayar" => convMoneyCustom($inputbayar, 0),
                    "totaljasaorang" => convMoneyCustom($totaljasaorang, 0),
                    "kembalian" => convMoneyCustom($kembalian, 0),
                    "terbilang" => $terbilang,
                ),
                "disablemaster" => []
            );

        }
        $this->db->trans_commit();
        return $hasil;
    }
}