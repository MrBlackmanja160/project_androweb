<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_laporanfotoactivitysmd extends CI_Model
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

    private $fotoTypeIds = null;

    /**
     * Ambil ID jenis foto Before/After dari master (m_fotoactivitysmd),
     * cache di property agar query hanya sekali per request.
     * Fallback: kalau nama kurang pas, coba pakai LIKE dan/atau num.
     */
    public function getFotoTypeIds()
    {
        if ($this->fotoTypeIds !== null) {
            return $this->fotoTypeIds;
        }

        $rows = $this->db->select("LOWER(nama) AS nm, id, num")
            ->from("m_fotoactivitysmd")
            ->where("isdeleted", 0)
            ->where_in("LOWER(nama)", ["foto before", "foto after"])
            ->get()->result();

        $before = null;
        $after  = null;
        foreach ($rows as $r) {
            if ($r->nm === 'foto before') $before = $r->id;
            if ($r->nm === 'foto after')  $after  = $r->id;
        }

        if (!$before || !$after) {
            $likeRows = $this->db->select("LOWER(nama) AS nm, id, num")
                ->from("m_fotoactivitysmd")
                ->where("isdeleted", 0)
                ->group_start()
                ->like("LOWER(nama)", "foto before")
                ->or_like("LOWER(nama)", "foto after")
                ->group_end()
                ->order_by("num", "asc")
                ->get()->result();
            foreach ($likeRows as $r) {
                if (!$before && strpos($r->nm, 'foto before') !== false) $before = $r->id;
                if (!$after  && strpos($r->nm, 'foto after')  !== false)  $after  = $r->id;
            }
        }

        $this->fotoTypeIds = ['before' => $before, 'after' => $after];
        return $this->fotoTypeIds;
    }

    private function _get_datatables_query()
    {
        // Hilangkan ONLY_FULL_GROUP_BY agar group by fleksibel
        $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");

        $this->db->select("
        b.id,
        b.tglinvoice,
        b.regional,
        b.area,
        b.teamleader,
        b.nama,
        c.nama as toko,
        c.kode as kodetoko,
        c1.nama as grouptoko,
        c2.nama as jenisphoto,
        d.nama as kelurahan,
        e.nama as kecamatan,
        f.nama as kabupaten,
        g.nama as provinsi,
        a.foto,
        a.lokasi,
        a.remark,
        a.qty,
        a.idproduk,
        a.temp_id,
        b.jabatan,
        h.nama as lokasidisplay,
        mjn.nama as rak,
        i.nama as brand,
        j.nama as produk,
        k.nama as dctoko,
        l.nama as typetoko,
        a.foto_rak_ndb            AS foto_rak_ndb_before,
        a.foto_rak_ndb            AS foto_rak_ndb_after,
        a.keterangan_rak_ndb      AS keterangan_rak_ndb_before,
        a.keterangan_rak_ndb      AS keterangan_rak_ndb_after
    ")
            ->from($this->tabel) // PASTIKAN $this->tabel sudah ber-ALIAS "a" (contoh: "t_fotoactivitysmddet a")
            ->join("t_fotoactivitysmd b", "a.temp_id = b.temp_id", "left")
            ->join("m_toko c", "b.idpelanggan = c.id", "left")
            ->join("m_grouptoko c1", "c.idgrouptoko = c1.id", "left")
            ->join("m_fotoactivitysmd c2", "a.idjenisphoto = c2.id", "left")
            ->join("m_kelurahan d", "c.idkelurahan = d.id", "left")
            ->join("m_kecamatan e", "c.idkecamatan = e.id", "left")
            ->join("m_kabupaten f", "c.idkabupaten = f.id", "left")
            ->join("m_provinsi g", "c.idprovinsi = g.id", "left")
            ->join("m_lokasidisplay h", "a.idlokasi = h.id", "left")
            ->join("m_jenisnds mjn", "a.idjenisnds = mjn.id", "left")
            ->join("m_brand i", "a.idbrand = i.id", "left")
            ->join("m_barang j", "a.idproduk = j.id", "left")
            ->join("m_dctoko k", "c.iddctoko = k.id", "left")
            ->join("m_typetoko l", "c.idtypetoko = l.id", "left")
            ->where("a.isdeleted", "0")
            ->where("b.status", "C")
            ->where("b.isdeleted", "0");

        // group by wajib supaya tidak duplikat data
        $this->db->group_by("a.idproduk");
        $this->db->group_by("b.idsales_asdivisi");
        $this->db->group_by("b.idpelanggan");
        $this->db->group_by("b.tglinvoice");

        // filter idjenisphoto (optional)
        if (!empty($this->filter["idjenisphoto"])) {
            $this->db->where("a.idjenisphoto", $this->filter["idjenisphoto"]);
        }

        // filter tanggal (aman jika kosong supaya tidak jadi 'IS NULL')
        if (!empty($this->filter["datefrom"])) {
            $this->db->where("b.tglinvoice >=", $this->filter["datefrom"]);
        }
        if (!empty($this->filter["dateto"])) {
            $this->db->where("b.tglinvoice <=", $this->filter["dateto"]);
        }

        // Filters
        if (($this->filter["opsitampil"] ?? "") == "team") {
            if (!empty($this->filter['idregional'])) {
                $this->db->where("b.idregional", $this->filter['idregional']);
            }
            if (!empty($this->filter['idarea'])) {
                $this->db->where("b.idarea", $this->filter['idarea']);
            }
            if (!empty($this->filter['idteamleader'])) {
                $this->db->where("b.idteamleader", $this->filter['idteamleader']);
            }
            if (!empty($this->filter['idsales'])) {
                $this->db->where("b.idsales_asdivisi", $this->filter['idsales']);
            }
        } elseif (($this->filter["opsitampil"] ?? "") == "wilayah") {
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

        // User specific
        $iduser    = $this->session->iduser;
        $idlevel   = $this->session->idlevel;
        $idjabatan = $this->session->idjabatan;

        $team_info  = getTeam($idjabatan, $iduser);
        $kode_level = getKodeLevel($idlevel);
        $idregional = $team_info["idregional"];
        $idarea     = $team_info["idarea"];

        switch ($kode_level) {
            case "RS":
                $this->db->where("b.idregional", $idregional);
                break;
            case "AS":
                $this->db->where("b.idarea", $idarea);
                break;
            case "TL":
                $this->db->where("b.idteamleader", $iduser);
                break;
        }

        // --- Datatables: search & order (pakai guard supaya tidak Notice) ---
        $post = $this->input->post(NULL, TRUE) ?: [];

        $searchValue = '';
        if (isset($post['search']) && is_array($post['search'])) {
            $searchValue = trim($post['search']['value'] ?? '');
        }

        $i = 0;
        foreach ($this->column_search as $item) // loop column
        {
            if ($searchValue !== '') // if datatable send POST for search
            {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $searchValue);
                } else {
                    $this->db->or_like($item, $searchValue);
                }

                if (count($this->column_search) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }

        if (isset($post['order'][0]['column'], $post['order'][0]['dir'])) {
            $idx = (int)$post['order'][0]['column'];
            $dir = strtolower($post['order'][0]['dir']) === 'asc' ? 'ASC' : 'DESC';
            $this->db->order_by($this->column_order[$idx], $dir);
        } else {
            $this->db->order_by("
                b.created,
                b.regional,
                b.area,
                b.teamleader,
                b.nama,
                c.nama
            ");
        }
    }

    public function get_datatables_png()
    {
        // Query utama (mirip _get_datatables_query, tapi khusus untuk PNG dan tanpa LIMIT)
        $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");

        $this->db->select("
            b.id, b.tglinvoice, b.regional, b.area, b.teamleader, b.nama,
            c.nama as toko, c.kode as kodetoko, c1.nama as grouptoko,
            c2.nama as jenisphoto, d.nama as kelurahan, e.nama as kecamatan,
            f.nama as kabupaten, g.nama as provinsi, a.foto, a.lokasi,
            a.remark, a.qty, a.idproduk, a.temp_id, b.jabatan,
            h.nama as lokasidisplay, mjn.nama as rak, i.nama as brand,
            j.nama as produk, k.nama as dctoko, l.nama as typetoko,
            a.foto_rak_ndb         AS foto_rak_ndb_before,
            a.foto_rak_ndb         AS foto_rak_ndb_after,
            a.keterangan_rak_ndb   AS keterangan_rak_ndb_before,
            a.keterangan_rak_ndb   AS keterangan_rak_ndb_after
        ");
        $this->db->from($this->tabel); // "t_fotoactivitysmddet a"
        $this->db->join("t_fotoactivitysmd b",  "a.temp_id = b.temp_id", "left");
        $this->db->join("m_toko c",            "b.idpelanggan = c.id", "left");
        $this->db->join("m_grouptoko c1",      "c.idgrouptoko = c1.id", "left");
        $this->db->join("m_fotoactivitysmd c2", "a.idjenisphoto = c2.id", "left");
        $this->db->join("m_kelurahan d",       "c.idkelurahan = d.id", "left");
        $this->db->join("m_kecamatan e",       "c.idkecamatan = e.id", "left");
        $this->db->join("m_kabupaten f",       "c.idkabupaten = f.id", "left");
        $this->db->join("m_provinsi g",        "c.idprovinsi = g.id", "left");
        $this->db->join("m_lokasidisplay h",   "a.idlokasi = h.id", "left");
        $this->db->join("m_jenisnds mjn",      "a.idjenisnds = mjn.id", "left");
        $this->db->join("m_brand i",           "a.idbrand = i.id", "left");
        $this->db->join("m_barang j",          "a.idproduk = j.id", "left");
        $this->db->join("m_dctoko k",          "c.iddctoko = k.id", "left");
        $this->db->join("m_typetoko l",        "c.idtypetoko = l.id", "left");

        $this->db->where("a.isdeleted", "0");
        $this->db->where("b.status", "C");
        $this->db->where("b.isdeleted", "0");

        $this->db->group_by("a.idproduk");
        $this->db->group_by("b.idsales_asdivisi");
        $this->db->group_by("b.idpelanggan");
        $this->db->group_by("b.tglinvoice");

        // Filter khusus (berdasarkan form filter yang dikirim dari frontend)
        if (!empty($this->filter["idjenisphoto"])) {
            $this->db->where("a.idjenisphoto", $this->filter["idjenisphoto"]);
        }
        if (!empty($this->filter["datefrom"])) {
            $this->db->where("b.tglinvoice >=", $this->filter["datefrom"]);
        }
        if (!empty($this->filter["dateto"])) {
            $this->db->where("b.tglinvoice <=", $this->filter["dateto"]);
        }

        if (($this->filter["opsitampil"] ?? "") == "team") {
            if (!empty($this->filter['idregional'])) {
                $this->db->where("b.idregional", $this->filter['idregional']);
            }
            if (!empty($this->filter['idarea'])) {
                $this->db->where("b.idarea", $this->filter['idarea']);
            }
            if (!empty($this->filter['idteamleader'])) {
                $this->db->where("b.idteamleader", $this->filter['idteamleader']);
            }
            if (!empty($this->filter['idsales'])) {
                $this->db->where("b.idsales_asdivisi", $this->filter['idsales']);
            }
        } elseif (($this->filter["opsitampil"] ?? "") == "wilayah") {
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

        // Filter security / level user
        $iduser    = $this->session->iduser;
        $idlevel   = $this->session->idlevel;
        $idjabatan = $this->session->idjabatan;

        $team_info  = getTeam($idjabatan, $iduser);
        $kode_level = getKodeLevel($idlevel);
        $idregional = $team_info["idregional"];
        $idarea     = $team_info["idarea"];

        switch ($kode_level) {
            case "RS":
                $this->db->where("b.idregional", $idregional);
                break;
            case "AS":
                $this->db->where("b.idarea", $idarea);
                break;
            case "TL":
                $this->db->where("b.idteamleader", $iduser);
                break;
        }

        // ====== DataTables global search (jika parameter search dikirim) ======
        $search      = $this->input->post('search');
        $searchValue = '';
        if (is_array($search) && isset($search['value'])) {
            $searchValue = trim($search['value']);
        }

        if ($searchValue !== '' && !empty($this->column_search)) {
            $this->db->group_start();
            $i = 0;
            foreach ($this->column_search as $item) {
                if ($item === null || $item === '') {
                    continue;
                }
                if ($i === 0) {
                    $this->db->like($item, $searchValue);
                } else {
                    $this->db->or_like($item, $searchValue);
                }
                $i++;
            }
            $this->db->group_end();
        }

        // DataTables ordering (jika parameter order dikirim)
        $orderReq = $this->input->post('order');

        if (is_array($orderReq) && isset($orderReq[0]['column'])) {
            $colIdx = (int)$orderReq[0]['column'];
            $dir    = isset($orderReq[0]['dir']) && strtolower($orderReq[0]['dir']) === 'desc' ? 'DESC' : 'ASC';

            if (isset($this->column_order[$colIdx]) && $this->column_order[$colIdx] !== null) {
                $this->db->order_by($this->column_order[$colIdx], $dir);
            }
        } else {
            $this->db->order_by("
                b.created, b.regional, b.area,
                b.teamleader, b.nama, c.nama
            ");
        }

        // Tidak ada LIMIT: laporan PNG harus mengambil semua baris yang lolos filter
        $query = $this->db->get();
        $list  = $query->result();

        if (empty($list)) {
            return [];
        }

        // Ambil ID jenis foto before/after
        $idsJenis       = $this->getFotoTypeIds();
        $ID_FOTO_BEFORE = (int)($idsJenis['before'] ?? 1);
        $ID_FOTO_AFTER  = (int)($idsJenis['after']  ?? 2);

        // Kumpulkan temp_id & idproduk unik dari hasil utama
        $tempIds = [];
        $prodIds = [];

        foreach ($list as $row) {
            if (!empty($row->temp_id) && !empty($row->idproduk)) {
                $tempIds[] = $row->temp_id;
                $prodIds[] = $row->idproduk;
            }
        }

        $tempIds = array_values(array_unique($tempIds));
        $prodIds = array_values(array_unique($prodIds));

        if (empty($tempIds) || empty($prodIds)) {
            return $list;
        }

        // Query ke t_fotoactivitysmddet untuk semua kombinasi before + after sekaligus (hindari N+1)
        $this->db->select('
            id,
            temp_id,
            idproduk,
            idjenisphoto,
            qty,
            foto,
            foto_rak_ndb,
            keterangan_rak_ndb
        ');
        $this->db->from('t_fotoactivitysmddet');
        $this->db->where('isdeleted', 0);
        $this->db->where_in('temp_id', $tempIds);
        $this->db->where_in('idproduk', $prodIds);
        $this->db->where_in('idjenisphoto', [$ID_FOTO_BEFORE, $ID_FOTO_AFTER]);
        $this->db->order_by('temp_id', 'ASC');
        $this->db->order_by('idproduk', 'ASC');
        $this->db->order_by('idjenisphoto', 'ASC');
        $this->db->order_by('id', 'DESC'); // id terbesar = terbaru

        $det = $this->db->get()->result();

        // Bangun map: "temp_id|idproduk" => ['before'=>..., 'after'=>...]
        $fotoMap = [];

        foreach ($det as $r) {
            $key = $r->temp_id . '|' . $r->idproduk;

            if (!isset($fotoMap[$key])) {
                $fotoMap[$key] = [
                    'before' => null,
                    'after'  => null,
                ];
            }

            if ((int)$r->idjenisphoto === $ID_FOTO_BEFORE) {
                if ($fotoMap[$key]['before'] === null) {
                    $fotoMap[$key]['before'] = [
                        'qty'                => $r->qty,
                        'foto'               => $r->foto,
                        'foto_rak_ndb'       => $r->foto_rak_ndb,
                        'keterangan_rak_ndb' => $r->keterangan_rak_ndb,
                    ];
                }
            } elseif ((int)$r->idjenisphoto === $ID_FOTO_AFTER) {
                if ($fotoMap[$key]['after'] === null) {
                    $fotoMap[$key]['after'] = [
                        'qty'                => $r->qty,
                        'foto'               => $r->foto,
                        'foto_rak_ndb'       => $r->foto_rak_ndb,
                        'keterangan_rak_ndb' => $r->keterangan_rak_ndb,
                    ];
                }
            }
        }

        // Tempelkan detail before/after ke tiap row
        foreach ($list as &$row) {
            $key = ($row->temp_id ?? '') . '|' . ($row->idproduk ?? '');
            $row->before_detail = $fotoMap[$key]['before'] ?? null;
            $row->after_detail  = $fotoMap[$key]['after']  ?? null;
        }
        unset($row);

        return $list;
    }

    function get_datatables()
    {
        $this->_get_datatables_query();
        $post   = $this->input->post(NULL, TRUE) ?: [];
        $length = isset($post['length']) ? (int)$post['length'] : 10;
        $start  = isset($post['start'])  ? (int)$post['start']  : 0;
        if ($length !== -1) $this->db->limit($length, $start);
        return $this->db->get()->result();
    }

    function get_datatables_excel()
    {
        $this->_get_datatables_query();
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
        $kondisi = array("a.isdeleted" => "0", "a.temp_id" => $this->temp_id);

        $this->db->select("a.*,CONCAT(d.nokat, c.urut, '.', b.noakun,' - ',b.akun) AS nomor");
        $this->db->from($this->tabelDet);
        $this->db->join("m_akun b", "a.idsubakun=b.id", "left");
        $this->db->join("m_urutbb c", "c.id=b.idurut", "left");
        $this->db->join("m_kategoribb d", "d.id=c.idkat", "left");
        $this->db->where($kondisi);
        $i = 0;

        foreach ($this->column_searchDet as $item) {
            if ($_POST['search']['value']) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if (count($this->column_searchDet) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }

        if (isset($_POST['order'])) {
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
        $Sukses = "Y";
        $Pesan  = "T";

        if ($idsuplieryangdipakai == "Tidak Ada") {
            $Sukses = "T";
            $Pesan  = "Tidak ada Suplier yang dipilih";
        }

        if ($Sukses == "Y") {
            $kk = $this->db->query("select * from m_suplier where isdeleted=0")->result_array();
            foreach ($kk as $k) {
                $idsup = $k["id"];
                $harga = isset($_POST["harga_$idsup"]) ? $this->input->post("harga_$idsup") : "0";
                $harga = ($harga == "") ? "0" : $harga;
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
        $action    = $this->input->post("action");
        $temp_id   = $this->input->post("temp_id");
        $id_name   = $master["id_name"];
        $id        = $this->input->post("$id_name");
        $Sukses  = "Y";
        $Pesan   = "";
        $grandtotal = 0;
        $terbilang = "";

        $data      = [];
        $fieldunik = [];
        $qty = null;
        $harga = null;

        foreach ($items as $k) {
            $field          = $k['nm'];
            $value          = $this->input->post("$field");
            $jenis          = $k['jns'];
            $nilai          = valtodb($jenis, $value);
            $data["$field"] = $nilai;
            $unik           = $k['unik'];
            $label          = $k['label'];

            if ($unik == "Y") {
                $dt['kolom'] = $field;
                $dt['label'] = $label;
                $dt['value'] = $this->input->post("$field");
                $fieldunik[]   = $dt;
            }
        }

        if ($action == "add") {
            $data['isdeleted']  = 0;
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
            foreach ($fieldunik as $e) {
                $kolom  = $e['kolom'];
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
            if ($action == "add") {
                $this->db->set('id', 'UUID()', FALSE);
                $this->db->insert("$tabel", $data);
            } elseif ($action == "edit") {
                $this->db->where("id", $id);
                $this->db->update("$tabel", $data);
            }

            $su = $this->db->query("select ifnull(sum(grandtotal),0) as grandtotal from $tabel where temp_id=$temp_id and isdeleted=0");
            if ($su->num_rows() > 0) {
                $suk   = $su->row_array();
                $grandtotal = $suk["grandtotal"];
            }

            $new["grandtotal"] = $grandtotal;
            $terbilang = terbilang($grandtotal);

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
                $fieldunik[]   = $dt;
            }
        }

        if ($action == "add") {
            $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from $tabel where isdeleted=0")->row_array();
            $data["num"]        = $k["maxnum"];
            $data["iddivisi"]   = $iddivisi;
            $data["nobukti"]    = $nobukti;
            $data['isdeleted']  = 0;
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
            foreach ($fieldunik as $e) {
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
            if ($action == "add") {
                $this->db->set('id', 'UUID()', FALSE);
                $this->db->insert("$tabel", $data);
            } elseif ($action == "edit") {
                unset($data["tglinvoice"]);
                $this->db->where("id", $id);
                $this->db->update("$tabel", $data);
            }

            $total = 0;
            $su = $this->db->query("select ifnull(sum(grandtotal),0) as grandtotal from $tabeldetail where temp_id=$temp_id and isdeleted=0");
            if ($su->num_rows() > 0) {
                $suk   = $su->row_array();
                $total = $suk["grandtotal"];
            }

            $new["grandtotal"] = $total;

            $this->db->where(array("temp_id" => $temp_id, "isdeleted" => "0"));
            $this->db->update("$tabel", $new);

            if ($mode == "posting") {
                $databukti = $this->db->query("select * from $tabel where temp_id=$temp_id")->row_array();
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
        $id_name   = $master['id_name'];
        $id        = $this->input->post("$id_name");
        $action    = $this->input->post('action');
        $tabel     = $master['tabel'];
        $data      = [];
        $fieldunik = [];
        foreach ($items as $k) {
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
                $dt['label'] = $label;
                $dt['value'] = $this->input->post("$field");
                $fieldunik[]   = $dt;
            }
        }

        if ($action == "add") {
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

        foreach ($fieldunik as $e) {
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

            $su = $this->db->query("select ifnull(sum(grandtotal),0) as grandtotal from $tabeldetail where temp_id=$temp_id and isdeleted=0")->row_array();
            $grandtotal        = $su["grandtotal"];
            $new["grandtotal"] = $grandtotal;
            $terbilang = terbilang($grandtotal);

            $this->db->where(array("temp_id" => $temp_id, "isdeleted" => "0"));
            $this->db->update("$tabelmaster", $new);

            $yz = $this->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0")->num_rows();
            $disable = ($yz == 0) ? "Y" : "T";

            $hasil = array(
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

    /**
     * PERBAIKAN FILTER:
     * - ikut periode datefrom/dateto jika dikirim
     * - ikut status C & isdeleted=0 agar selaras dengan laporan
     * - ikut pembatasan level user (RS/AS/TL)
     * - like tidak ambiguous & OR tidak membobol WHERE
     * - aman kalau idregional/idarea belum di-set
     */

    function getRegional($filter)
    {
        $datefrom = $filter["datefrom"] ?? "";
        $dateto   = $filter["dateto"] ?? "";
        $q        = $filter["q"] ?? "";

        // Security / level user
        $iduser    = $this->session->iduser;
        $idlevel   = $this->session->idlevel;
        $idjabatan = $this->session->idjabatan;

        $team_info  = getTeam($idjabatan, $iduser);
        $kode_level = getKodeLevel($idlevel);
        $myRegional = $team_info["idregional"] ?? null;
        $myArea     = $team_info["idarea"] ?? null;

        $this->db
            ->select("a.idregional AS id, b.nama as text")
            ->from("t_fotoactivitysmd a")
            ->join("m_regional b", "a.idregional = b.id", "left")
            ->where("a.isdeleted", 0)
            ->where("a.status", "C");

        if (!empty($datefrom)) $this->db->where("a.tglinvoice >=", $datefrom);
        if (!empty($dateto))   $this->db->where("a.tglinvoice <=", $dateto);

        // Restrict sesuai level user
        switch ($kode_level) {
            case "RS":
            case "AS":
            case "TL":
                if (!empty($myRegional)) $this->db->where("a.idregional", $myRegional);
                break;
        }

        if ($q !== "") {
            $this->db->like("b.nama", $q);
        }

        $this->db->group_by("a.idregional");

        return $this->db->get()->result();
    }

    function getArea($filter)
    {
        $idregional = $filter["idregional"] ?? "";
        $datefrom   = $filter["datefrom"] ?? "";
        $dateto     = $filter["dateto"] ?? "";
        $q          = $filter["q"] ?? "";

        // Jika belum pilih regional, kembalikan kosong (agar tidak jadi WHERE idregional IS NULL)
        if ($idregional === "" || $idregional === null) {
            return [];
        }

        // Security / level user
        $iduser    = $this->session->iduser;
        $idlevel   = $this->session->idlevel;
        $idjabatan = $this->session->idjabatan;

        $team_info  = getTeam($idjabatan, $iduser);
        $kode_level = getKodeLevel($idlevel);
        $myRegional = $team_info["idregional"] ?? null;
        $myArea     = $team_info["idarea"] ?? null;

        $this->db
            ->select("a.idarea AS id, b.nama AS text")
            ->from("t_fotoactivitysmd a")
            ->join("m_area b", "a.idarea = b.id", "left")
            ->where("a.isdeleted", 0)
            ->where("a.status", "C")
            ->where("a.idregional", $idregional);

        if (!empty($datefrom)) $this->db->where("a.tglinvoice >=", $datefrom);
        if (!empty($dateto))   $this->db->where("a.tglinvoice <=", $dateto);

        // Restrict sesuai level user
        switch ($kode_level) {
            case "RS":
                if (!empty($myRegional)) $this->db->where("a.idregional", $myRegional);
                break;
            case "AS":
            case "TL":
                // AS/TL hanya boleh area dirinya
                if (!empty($myArea)) $this->db->where("a.idarea", $myArea);
                break;
        }

        if ($q !== "") {
            $this->db->like("b.nama", $q);
        }

        $this->db->group_by("a.idarea");

        return $this->db->get()->result();
    }

    function getTeamLeader($filter)
    {
        $idarea   = $filter["idarea"] ?? "";
        $datefrom = $filter["datefrom"] ?? "";
        $dateto   = $filter["dateto"] ?? "";
        $q        = $filter["q"] ?? "";

        if ($idarea === "" || $idarea === null) {
            return [];
        }

        // Security / level user
        $iduser    = $this->session->iduser;
        $idlevel   = $this->session->idlevel;
        $idjabatan = $this->session->idjabatan;

        $team_info  = getTeam($idjabatan, $iduser);
        $kode_level = getKodeLevel($idlevel);
        $myArea     = $team_info["idarea"] ?? null;

        $this->db
            ->select("a.idteamleader AS id, CONCAT(b.namadepan, ' ', b.namabelakang) AS text", false)
            ->from("t_fotoactivitysmd a")
            ->join("m_user b", "a.idteamleader = b.id", "left")
            ->where("a.isdeleted", 0)
            ->where("a.status", "C")
            ->where("a.idarea", $idarea);

        if (!empty($datefrom)) $this->db->where("a.tglinvoice >=", $datefrom);
        if (!empty($dateto))   $this->db->where("a.tglinvoice <=", $dateto);

        // Restrict sesuai level user
        switch ($kode_level) {
            case "AS":
            case "TL":
                if (!empty($myArea)) $this->db->where("a.idarea", $myArea);
                break;
        }

        if ($q !== "") {
            // IMPORTANT: group_start agar OR tidak membobol WHERE
            $this->db->group_start()
                ->like("b.namadepan", $q)
                ->or_like("b.namabelakang", $q)
                ->group_end();
        }

        $this->db->group_by("a.idteamleader");

        return $this->db->get()->result();
    }

    function getSales($filter)
    {
        $idteamleader = $filter["idteamleader"] ?? "none";
        $datefrom     = $filter["datefrom"] ?? "";
        $dateto       = $filter["dateto"] ?? "";
        $q            = $filter["q"] ?? "";

        // Security / level user
        $iduser    = $this->session->iduser;
        $idlevel   = $this->session->idlevel;
        $idjabatan = $this->session->idjabatan;

        $team_info  = getTeam($idjabatan, $iduser);
        $kode_level = getKodeLevel($idlevel);
        $myArea     = $team_info["idarea"] ?? null;

        $this->db
            ->select("a.idsales_asdivisi AS id, CONCAT(b.namadepan, ' ', b.namabelakang) AS text", false)
            ->from("t_fotoactivitysmd a")
            ->join("m_user b", "a.idsales_asdivisi = b.id", "left")
            ->where("a.isdeleted", 0)
            ->where("a.status", "C");

        if (!empty($datefrom)) $this->db->where("a.tglinvoice >=", $datefrom);
        if (!empty($dateto))   $this->db->where("a.tglinvoice <=", $dateto);

        // Cascade: jika dipilih TL tertentu
        if ($idteamleader !== "none" && $idteamleader !== "" && $idteamleader !== null) {
            $this->db->where("a.idteamleader", $idteamleader);
        }

        // Restrict sesuai level user
        switch ($kode_level) {
            case "AS":
                if (!empty($myArea)) $this->db->where("a.idarea", $myArea);
                break;
            case "TL":
                // TL hanya lihat sales di bawah dirinya (teamleader = iduser)
                $this->db->where("a.idteamleader", $iduser);
                break;
        }

        if ($q !== "") {
            // concat() harus escape=false
            $this->db->like("CONCAT(b.namadepan,' ',b.namabelakang)", $q, 'both', false);
        }

        $this->db->group_by("a.idsales_asdivisi");

        return $this->db->get()->result();
    }

    function getJenisPhoto($filter)
    {
        $this->db
            ->select("id, nama as text")
            ->from("m_fotoactivitysmd");

        if (isset($filter["q"])) {
            $this->db->like("nama", $filter["q"]);
        }

        $q = $this->db->get()->result();
        return $q;
    }
}
