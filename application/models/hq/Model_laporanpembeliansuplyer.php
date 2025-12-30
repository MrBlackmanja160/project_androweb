<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_laporanpembeliansuplyer extends CI_Model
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

        $q = $this->db->select("LOWER(nama) AS nm, id, num")
            ->from("m_fotoactivitysmd")
            ->where("isdeleted", 0)
            ->where_in("LOWER(nama)", ["foto before", "foto after"])
            ->get();

        // FIX: jangan result() kalau query gagal
        if ($q === false) {
            $err = $this->db->error();
            log_message('error', 'getFotoTypeIds() DB ERROR: ' . json_encode($err));
            log_message('error', 'getFotoTypeIds() Last Query: ' . $this->db->last_query());
            $this->fotoTypeIds = ['before' => null, 'after' => null];
            return $this->fotoTypeIds;
        }

        $rows = $q->result();

        $before = null;
        $after  = null;
        foreach ($rows as $r) {
            if ($r->nm === 'foto before') $before = $r->id;
            if ($r->nm === 'foto after')  $after  = $r->id;
        }

        if (!$before || !$after) {
            $q2 = $this->db->select("LOWER(nama) AS nm, id, num")
                ->from("m_fotoactivitysmd")
                ->where("isdeleted", 0)
                ->group_start()
                ->like("LOWER(nama)", "foto before")
                ->or_like("LOWER(nama)", "foto after")
                ->group_end()
                ->order_by("num", "asc")
                ->get();

            if ($q2 === false) {
                $err = $this->db->error();
                log_message('error', 'getFotoTypeIds() LIKE DB ERROR: ' . json_encode($err));
                log_message('error', 'getFotoTypeIds() LIKE Last Query: ' . $this->db->last_query());
            } else {
                $likeRows = $q2->result();
                foreach ($likeRows as $r) {
                    if (!$before && strpos($r->nm, 'foto before') !== false) $before = $r->id;
                    if (!$after  && strpos($r->nm, 'foto after')  !== false)  $after  = $r->id;
                }
            }
        }

        $this->fotoTypeIds = ['before' => $before, 'after' => $after];
        return $this->fotoTypeIds;
    }

    /**
     * QUERY UTAMA DATATABLES
     *
     * DIUBAH DATAFLOW-NYA:
     * - DULU: t_fotoactivitysmddet a JOIN t_fotoactivitysmd b ...
     * - SEKARANG: t_pembeliansuplyer_d a JOIN t_pembeliansuplyer_h b ...
     *
     * Catatan kompatibilitas engine:
     * - Tetap pakai alias a (detail) & b (header) agar column_search/column_order yang
     *   sudah ada bisa tetap dipakai setelah kamu menyesuaikan di controller.
     * - Beberapa field "lama" (regional/area/teamleader/dll) disediakan sebagai placeholder
     *   supaya tidak fatal bila masih ada view/controller yang belum selesai dimodifikasi.
     */
    private function _get_datatables_query()
    {
        // Hilangkan ONLY_FULL_GROUP_BY agar query builder fleksibel
        $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");

        // ----------------------------------------------------------
        // LEGACY COMPAT:
        // jika UI lama masih mengirim filter idjenisphoto, sekarang dianggap sebagai kode_supplier
        // (jadi tidak ada logic "nembak fungsi" di idjenisphoto; hanya mapping value)
        // ----------------------------------------------------------
        if (is_array($this->filter)) {
            if (empty($this->filter["kode_supplier"]) && !empty($this->filter["idjenisphoto"])) {
                $this->filter["kode_supplier"] = $this->filter["idjenisphoto"];
            }
        }

        // ----------------------------------------------------------
        // SOURCE BARU:
        // Header  : t_pembeliansuplyer_h (alias b)
        // Detail  : t_pembeliansuplyer_d (alias a)
        // JOIN     : a.idtransaksi = b.idtransaksi
        // Filter   : a.isdeleted=0, b.isdeleted=0
        // ----------------------------------------------------------
        // FIX: jangan hardcode b.no_pembelian kalau kolom belum ada.
        // Pakai COALESCE ke '' agar aman ketika controller pakai fallback builder.
        // (Kalau kolom memang ADA, tetap akan ikut select)
        $hasNoPembelian = true;
        try {
            // cek cepat (tanpa crash) apakah kolom no_pembelian ada
            $fields = $this->db->list_fields('t_pembeliansuplyer_h');
            $hasNoPembelian = is_array($fields) && in_array('no_pembelian', $fields);
        } catch (\Throwable $e) {
            $hasNoPembelian = false;
        }
        $selectNoPembelian = $hasNoPembelian ? "b.no_pembelian," : "'' AS no_pembelian,";

        // =========================
        // NEW: Sales ID + Nama Sales untuk grid/filter
        // - sumber sales di transaksi pembelian supplier ada di HEADER (t_pembeliansuplyer_h)
        // - pakai b.iduser sebagai idsales (karena data dari Flutter disimpan per transaksi)
        // - join m_user untuk nama sales
        // - handle variasi kolom m_user (namadepan/namabelakang/user/username/nama)
        // =========================
        $userFields = [];
        try {
            $userFields = $this->db->list_fields('m_user');
        } catch (\Throwable $e) {
            $userFields = [];
        }
        $userFields = is_array($userFields) ? $userFields : [];

        $hasNamaDepan   = in_array('namadepan', $userFields);
        $hasNamaBelakang= in_array('namabelakang', $userFields);
        $hasNama        = in_array('nama', $userFields);
        $hasUser        = in_array('user', $userFields);
        $hasUsername    = in_array('username', $userFields);

        $salesExprParts = [];
        if ($hasNamaDepan || $hasNamaBelakang) {
            $salesExprParts[] =
                "NULLIF(TRIM(CONCAT(" .
                ($hasNamaDepan ? "IFNULL(usales.namadepan,'')" : "''") .
                ", ' ', " .
                ($hasNamaBelakang ? "IFNULL(usales.namabelakang,'')" : "''") .
                ")), '')";
        }
        if ($hasNama)     $salesExprParts[] = "NULLIF(usales.nama,'')";
        if ($hasUser)     $salesExprParts[] = "NULLIF(usales.user,'')";
        if ($hasUsername) $salesExprParts[] = "NULLIF(usales.username,'')";

        $salesExpr = "''";
        if (!empty($salesExprParts)) {
            $salesExpr = "COALESCE(" . implode(", ", $salesExprParts) . ", '')";
        }

        $this->db->select("
            b.id,
            b.idtransaksi,
            b.idsuplyer,

            /* =========================
             * NEW: ambil no_pembelian supaya controller bisa tampilkan langsung
             * ========================= */
            {$selectNoPembelian}

            /* =========================
             * NEW: Sales ID + Nama Sales untuk grid/filter
             * - idsales dipakai untuk filter (select2)
             * - sales dipakai untuk tampilan kolom
             * ========================= */
            b.iduser AS idsales,
            {$salesExpr} AS sales,

            b.kode_supplier,
            b.nama_supplier,
            b.alamat,
            b.kategori,
            b.sub_kategori,
            b.tanggal_pembelian,
            b.status,
            b.created,
            b.grand_total,

            a.id            AS iddetail,
            a.idbarang,
            a.nama_produk,
            a.qty,
            a.harga,
            a.total,
            a.foto_bukti,

            /* ===== placeholder field lama (engine) ===== */
            b.tanggal_pembelian AS tglinvoice,
            '' AS regional,
            '' AS area,
            '' AS teamleader,
            b.nama_supplier AS nama,
            '' AS jabatan,
            '' AS toko,
            b.kode_supplier AS kodetoko,
            b.kategori AS grouptoko,
            '' AS jenisphoto,
            '' AS kelurahan,
            '' AS kecamatan,
            '' AS kabupaten,
            '' AS provinsi,
            a.foto_bukti AS foto,
            '' AS lokasi,
            '' AS remark,
            '' AS temp_id,
            '' AS lokasidisplay,
            '' AS rak,
            '' AS brand,
            a.nama_produk AS produk,
            '' AS dctoko,
            b.sub_kategori AS typetoko,
            '' AS foto_rak_ndb_before,
            '' AS foto_rak_ndb_after,
            '' AS keterangan_rak_ndb_before,
            '' AS keterangan_rak_ndb_after
        ", false);

        // Gunakan $this->tabel jika sudah dikirim dari controller,
        // tetapi untuk sinkron pembelian supplier, pastikan alias "a".
        // Idealnya controller set: $this->tabel = "t_pembeliansuplyer_d a";
        $from = $this->tabel ?: "t_pembeliansuplyer_d a";

        $this->db->from($from);

        // FIX: collation issue -> pakai BINARY pada join UUID/varchar
        $this->db->join("t_pembeliansuplyer_h b", "BINARY a.idtransaksi = BINARY b.idtransaksi", "left", false);
        $this->db->join("m_user usales", "BINARY usales.id = BINARY b.iduser", "left", false);

        $this->db->where("a.isdeleted", "0");
        $this->db->where("b.isdeleted", "0");

        // ----------------------------------------------------------
        // FILTER DASAR (sesuaikan dengan form filter kamu)
        // ----------------------------------------------------------
        // Filter tanggal: gunakan b.tanggal_pembelian
        if (!empty($this->filter["datefrom"])) {
            $this->db->where("b.tanggal_pembelian >=", $this->filter["datefrom"]);
        }
        if (!empty($this->filter["dateto"])) {
            $this->db->where("b.tanggal_pembelian <=", $this->filter["dateto"]);
        }

        // Filter status (optional)
        if (!empty($this->filter["status"])) {
            $this->db->where("b.status", $this->filter["status"]);
        }

        // Filter supplier (optional)
        if (!empty($this->filter["idsuplyer"])) {
            $this->db->where("b.idsuplyer", $this->filter["idsuplyer"]);
        }

        // Filter kode supplier (optional)
        if (!empty($this->filter["kode_supplier"])) {
            $this->db->where("b.kode_supplier", $this->filter["kode_supplier"]);
        }

        // Filter nama supplier (optional)
        if (!empty($this->filter["nama_supplier"])) {
            $this->db->like("b.nama_supplier", $this->filter["nama_supplier"]);
        }

        // =========================
        // NEW: Filter Sales (idsales)
        // - sumbernya b.iduser (sales pencatat transaksi dari Flutter)
        // =========================
        if (!empty($this->filter["idsales"]) && strtolower((string)$this->filter["idsales"]) !== 'none') {
            $this->db->where("BINARY b.iduser = BINARY " . $this->db->escape($this->filter["idsales"]), null, false);
        }

        // ----------------------------------------------------------
        // Tetap biarkan filter "lama" (team/wilayah/idjenisphoto) ada,
        // tapi tidak dipakai untuk tabel pembelian supplier.
        // (Engine builder: jangan sampai menghapus pola filter.)
        // ----------------------------------------------------------
        // if (!empty($this->filter["idjenisphoto"])) { ... } // tidak relevan di pembelian supplier

        // ----------------------------------------------------------
        // DATATABLES: SEARCH & ORDER (guard anti notice)
        // ----------------------------------------------------------
        $post = $this->input->post(NULL, TRUE) ?: [];

        $searchValue = '';
        if (isset($post['search']) && is_array($post['search'])) {
            $searchValue = trim($post['search']['value'] ?? '');
        }

        $i = 0;
        foreach ($this->column_search as $item) // loop column
        {
            if ($searchValue !== '') {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $searchValue);
                } else {
                    $this->db->or_like($item, $searchValue);
                }

                if (count($this->column_search) - 1 == $i) {
                    $this->db->group_end();
                }
            }
            $i++;
        }

        if (isset($post['order'][0]['column'], $post['order'][0]['dir'])) {
            $idx = (int)$post['order'][0]['column'];
            $dir = strtolower($post['order'][0]['dir']) === 'asc' ? 'ASC' : 'DESC';

            if (isset($this->column_order[$idx]) && $this->column_order[$idx] !== null && $this->column_order[$idx] !== '') {
                $this->db->order_by($this->column_order[$idx], $dir);
            } else {
                // fallback order default
                $this->db->order_by("b.created", "DESC");
                $this->db->order_by("b.tanggal_pembelian", "DESC");
                $this->db->order_by("b.kode_supplier", "ASC");
                $this->db->order_by("a.nama_produk", "ASC");
            }
        } else {
            // fallback order default
            $this->db->order_by("b.created", "DESC");
            $this->db->order_by("b.tanggal_pembelian", "DESC");
            $this->db->order_by("b.kode_supplier", "ASC");
            $this->db->order_by("a.nama_produk", "ASC");
        }
    }

    /**
     * Khusus PNG:
     * Di sistem lama ada logic before/after dan join foto.
     * Untuk sinkron pembelian supplier, kita ambil semua baris tanpa LIMIT.
     * Tetap menyisipkan properti before_detail/after_detail agar controller lama tidak error
     * bila fungsi print_png dipanggil sebelum diadaptasi.
     */
    public function get_datatables_png()
    {
        // Query utama tanpa LIMIT
        $this->_get_datatables_query();

        $query = $this->db->get();

        // FIX: jangan result() kalau query gagal
        if ($query === false) {
            $err = $this->db->error();
            log_message('error', 'get_datatables_png() DB ERROR: ' . json_encode($err));
            log_message('error', 'get_datatables_png() Last Query: ' . $this->db->last_query());
            return false;
        }

        $list  = $query->result();

        if (empty($list)) {
            return [];
        }

        // =========================
        // UPDATED: laporan pembelian supplier
        // - hilangkan kebutuhan placeholder before/after (stok before/after, growth)
        // - siapkan field yang dipakai renderer baru:
        //   no_pembelian, foto_bukti_url, numeric qty/harga/total
        // - tetap sisakan fallback field lama minimal agar tidak fatal
        //   bila ada bagian lain yang masih referensi lama
        // =========================
        $mkUrlLampiran = function ($filename) {
            $v = trim((string)$filename);
            if ($v === '') return '';
            if (preg_match('~^https?://~i', $v)) return $v;
            return base_url('assets/images/lampiran/' . ltrim($v, '/'));
        };

        $buildNoPembelian = function ($row) {
            // Prioritas: no_pembelian (kalau sudah ada)
            if (isset($row->no_pembelian) && trim((string)$row->no_pembelian) !== '') {
                return (string)$row->no_pembelian;
            }

            // format: PB + yyyymmdd + 4 digit id (jika id numeric)
            $tgl = '';
            if (isset($row->tanggal_pembelian) && $row->tanggal_pembelian) $tgl = (string)$row->tanggal_pembelian;
            elseif (isset($row->created) && $row->created) $tgl = (string)$row->created;

            $ymd = '';
            if ($tgl !== '') {
                $ts = strtotime($tgl);
                if ($ts) $ymd = date('Ymd', $ts);
            }
            if ($ymd === '') $ymd = date('Ymd');

            $idPart = '';
            if (isset($row->id) && is_numeric($row->id)) {
                $idPart = str_pad((string)((int)$row->id), 4, '0', STR_PAD_LEFT);
            } elseif (isset($row->idtransaksi) && $row->idtransaksi) {
                $idPart = substr(preg_replace('/[^0-9]/', '', (string)$row->idtransaksi), 0, 4);
                if ($idPart === '') $idPart = substr(md5((string)$row->idtransaksi), 0, 4);
            } else {
                $idPart = '0000';
            }

            return 'PB' . $ymd . $idPart;
        };

        foreach ($list as &$row) {
            // no pembelian (ganti idtransaksi pada report)
            if (!isset($row->no_pembelian) || trim((string)$row->no_pembelian) === '') {
                $row->no_pembelian = $buildNoPembelian($row);
            }

            // foto bukti url
            $foto = '';
            if (isset($row->foto_bukti)) $foto = (string)$row->foto_bukti;
            elseif (isset($row->foto))   $foto = (string)$row->foto;

            $row->foto_bukti_url = $foto !== '' ? $mkUrlLampiran($foto) : '';

            // kompatibilitas (sebagian template/renderer lama pakai "foto")
            $row->foto = $row->foto_bukti_url;

            // pastikan numeric (renderer PNG biasanya butuh angka mentah)
            $row->qty   = isset($row->qty)   ? (float)$row->qty   : 0;
            $row->harga = isset($row->harga) ? (float)$row->harga : 0;
            $row->total = isset($row->total) ? (float)$row->total : 0;

            // fallback judul tanggal (jaga-jaga template pakai tglinvoice)
            if (!isset($row->tanggal_pembelian) || $row->tanggal_pembelian === '') {
                $row->tanggal_pembelian = isset($row->tglinvoice) ? (string)$row->tglinvoice : '';
            }

            // =========================
            // LEGACY SAFETY (minimal):
            // jangan hapus total, tapi pastikan tidak ada perhitungan growth
            // =========================
            if (!isset($row->before_detail)) $row->before_detail = [];
            if (!isset($row->after_detail))  $row->after_detail  = [];
            if (!isset($row->FotoBefore))    $row->FotoBefore = '';
            if (!isset($row->FotoAfter))     $row->FotoAfter  = '';
            if (!isset($row->stok_before_fmt)) $row->stok_before_fmt = '';
            if (!isset($row->stok_after_fmt))  $row->stok_after_fmt  = '';
            if (!isset($row->growth_fmt))      $row->growth_fmt      = '';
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

        if ($length !== -1) {
            $this->db->limit($length, $start);
        }

        $q = $this->db->get();

        // FIX: jangan result() kalau query gagal (bool false)
        if ($q === false) {
            $err = $this->db->error();
            log_message('error', 'get_datatables() DB ERROR: ' . json_encode($err));
            log_message('error', 'get_datatables() Last Query: ' . $this->db->last_query());
            return false;
        }

        return $q->result();
    }

    function get_datatables_excel()
    {
        $this->_get_datatables_query();
        $q = $this->db->get();

        // FIX: jangan result() kalau query gagal (bool false)
        if ($q === false) {
            $err = $this->db->error();
            log_message('error', 'get_datatables_excel() DB ERROR: ' . json_encode($err));
            log_message('error', 'get_datatables_excel() Last Query: ' . $this->db->last_query());
            return false;
        }

        return $q->result();
    }

    function count_filtered()
    {
        $this->_get_datatables_query();
        $q = $this->db->get();

        // FIX: jangan num_rows() kalau query gagal (bool false)
        if ($q === false) {
            $err = $this->db->error();
            log_message('error', 'count_filtered() DB ERROR: ' . json_encode($err));
            log_message('error', 'count_filtered() Last Query: ' . $this->db->last_query());
            return 0;
        }

        return $q->num_rows();
    }

    public function count_all()
    {
        // =========================
        // UPDATED: count_all harus ikut filter tetap (datefrom/dateto/status/dll)
        // supaya recordsTotal konsisten di DataTables
        // =========================

        // ----------------------------------------------------------
        // LEGACY COMPAT:
        // jika UI lama masih mengirim filter idjenisphoto, sekarang dianggap sebagai kode_supplier
        // ----------------------------------------------------------
        if (is_array($this->filter)) {
            if (empty($this->filter["kode_supplier"]) && !empty($this->filter["idjenisphoto"])) {
                $this->filter["kode_supplier"] = $this->filter["idjenisphoto"];
            }
        }

        $from = $this->tabel ?: "t_pembeliansuplyer_d a";
        $this->db->from($from);

        // FIX: collation issue -> pakai BINARY pada join UUID/varchar
        $this->db->join("t_pembeliansuplyer_h b", "BINARY a.idtransaksi = BINARY b.idtransaksi", "left", false);

        $this->db->where("a.isdeleted", "0");
        $this->db->where("b.isdeleted", "0");

        // Filter tanggal: gunakan b.tanggal_pembelian
        if (!empty($this->filter["datefrom"])) {
            $this->db->where("b.tanggal_pembelian >=", $this->filter["datefrom"]);
        }
        if (!empty($this->filter["dateto"])) {
            $this->db->where("b.tanggal_pembelian <=", $this->filter["dateto"]);
        }

        // Filter status (optional)
        if (!empty($this->filter["status"])) {
            $this->db->where("b.status", $this->filter["status"]);
        }

        // Filter supplier (optional)
        if (!empty($this->filter["idsuplyer"])) {
            $this->db->where("b.idsuplyer", $this->filter["idsuplyer"]);
        }

        // Filter kode supplier (optional)
        if (!empty($this->filter["kode_supplier"])) {
            $this->db->where("b.kode_supplier", $this->filter["kode_supplier"]);
        }

        // Filter nama supplier (optional)
        if (!empty($this->filter["nama_supplier"])) {
            $this->db->like("b.nama_supplier", $this->filter["nama_supplier"]);
        }

        // NEW: Filter Sales (idsales) ikut count_all
        if (!empty($this->filter["idsales"]) && strtolower((string)$this->filter["idsales"]) !== 'none') {
            $this->db->where("BINARY b.iduser = BINARY " . $this->db->escape($this->filter["idsales"]), null, false);
        }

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
            if (isset($_POST['search']['value']) && $_POST['search']['value']) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if (count($this->column_searchDet) - 1 == $i) {
                    $this->db->group_end();
                }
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
        if (isset($_POST['length']) && $_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $q = $this->db->get();

        if ($q === false) {
            $err = $this->db->error();
            log_message('error', 'get_datatablesDet() DB ERROR: ' . json_encode($err));
            log_message('error', 'get_datatablesDet() Last Query: ' . $this->db->last_query());
            return false;
        }

        return $q->result();
    }

    function count_filteredDet()
    {
        $this->_get_datatables_queryDet();
        $q = $this->db->get();

        if ($q === false) {
            $err = $this->db->error();
            log_message('error', 'count_filteredDet() DB ERROR: ' . json_encode($err));
            log_message('error', 'count_filteredDet() Last Query: ' . $this->db->last_query());
            return 0;
        }

        return $q->num_rows();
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
        // ====== BAGIAN INI TETAP SEPERTI PUNYA KAMU (legacy) ======
        // (model ini memang masih gabungan engine lain. Aman dibiarkan
        // selama tidak dipakai oleh laporan pembelian supplier.)
        // ----------------------------------------------------------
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
        // NEW: sumber regional di laporan pembelian supplier diambil dari relasi user (m_user)
        // dan hanya yang punya transaksi di periode (optional: datefrom/dateto)
        $userFields = [];
        try {
            $userFields = $this->db->list_fields('m_user');
        } catch (\Throwable $e) {
            $userFields = [];
        }
        $userFields = is_array($userFields) ? $userFields : [];

        if (!in_array('idregional', $userFields)) {
            return [];
        }

        $this->db
            ->select("u.idregional AS id, r.nama as text")
            ->from("t_pembeliansuplyer_h h")
            ->join("m_user u", "BINARY u.id = BINARY h.iduser", "left", false)
            ->join("m_regional r", "r.id = u.idregional", "left")
            ->where("IFNULL(h.isdeleted,0)=0", null, false);

        // Filter tanggal (optional)
        if (isset($filter["datefrom"]) && $filter["datefrom"] !== '') {
            $this->db->where("DATE(COALESCE(h.tanggal_pembelian, h.created)) >=", $filter["datefrom"]);
        }
        if (isset($filter["dateto"]) && $filter["dateto"] !== '') {
            $this->db->where("DATE(COALESCE(h.tanggal_pembelian, h.created)) <=", $filter["dateto"]);
        }

        // Search
        if (isset($filter["q"])) {
            $this->db->like("r.nama", $filter["q"]); // penyesuaian: kolom nama harus qualified
        }

        $this->db->where("u.idregional IS NOT NULL", null, false);
        $this->db->group_by("u.idregional");

        $q = $this->db->get();
        if ($q === false) {
            $err = $this->db->error();
            log_message('error', 'getRegional() DB ERROR: ' . json_encode($err));
            log_message('error', 'getRegional() Last Query: ' . $this->db->last_query());
            return [];
        }

        return $q->result();
    }

    function getArea($filter)
    {
        $userFields = [];
        try {
            $userFields = $this->db->list_fields('m_user');
        } catch (\Throwable $e) {
            $userFields = [];
        }
        $userFields = is_array($userFields) ? $userFields : [];

        if (!in_array('idarea', $userFields) || !in_array('idregional', $userFields)) {
            return [];
        }

        $this->db
            ->select("u.idarea AS id, a.nama AS text")
            ->from("t_pembeliansuplyer_h h")
            ->join("m_user u", "BINARY u.id = BINARY h.iduser", "left", false)
            ->join("m_area a", "a.id = u.idarea", "left")
            ->where("IFNULL(h.isdeleted,0)=0", null, false);

        if (isset($filter["idregional"])) {
            $this->db->where("u.idregional", $filter["idregional"]);
        }

        // Filter tanggal (optional)
        if (isset($filter["datefrom"]) && $filter["datefrom"] !== '') {
            $this->db->where("DATE(COALESCE(h.tanggal_pembelian, h.created)) >=", $filter["datefrom"]);
        }
        if (isset($filter["dateto"]) && $filter["dateto"] !== '') {
            $this->db->where("DATE(COALESCE(h.tanggal_pembelian, h.created)) <=", $filter["dateto"]);
        }

        // Search
        if (isset($filter["q"])) {
            $this->db->like("a.nama", $filter["q"]);
        }

        $this->db->where("u.idarea IS NOT NULL", null, false);
        $this->db->group_by("u.idarea");

        $q = $this->db->get();
        if ($q === false) {
            $err = $this->db->error();
            log_message('error', 'getArea() DB ERROR: ' . json_encode($err));
            log_message('error', 'getArea() Last Query: ' . $this->db->last_query());
            return [];
        }

        return $q->result();
    }

    function getTeamLeader($filter)
    {
        $userFields = [];
        try {
            $userFields = $this->db->list_fields('m_user');
        } catch (\Throwable $e) {
            $userFields = [];
        }
        $userFields = is_array($userFields) ? $userFields : [];

        if (!in_array('idteamleader', $userFields) || !in_array('idarea', $userFields)) {
            return [];
        }

        // Build text TL seperti sales: pakai namadepan/namabelakang lalu fallback user/username/nama
        $tlFields = $userFields;
        $hasNamaDepan   = in_array('namadepan', $tlFields);
        $hasNamaBelakang= in_array('namabelakang', $tlFields);
        $hasNama        = in_array('nama', $tlFields);
        $hasUser        = in_array('user', $tlFields);
        $hasUsername    = in_array('username', $tlFields);

        $tlExprParts = [];
        if ($hasNamaDepan || $hasNamaBelakang) {
            $tlExprParts[] =
                "NULLIF(TRIM(CONCAT(" .
                ($hasNamaDepan ? "IFNULL(tl.namadepan,'')" : "''") .
                ", ' ', " .
                ($hasNamaBelakang ? "IFNULL(tl.namabelakang,'')" : "''") .
                ")), '')";
        }
        if ($hasNama)     $tlExprParts[] = "NULLIF(tl.nama,'')";
        if ($hasUser)     $tlExprParts[] = "NULLIF(tl.user,'')";
        if ($hasUsername) $tlExprParts[] = "NULLIF(tl.username,'')";

        $tlExpr = "''";
        if (!empty($tlExprParts)) {
            $tlExpr = "COALESCE(" . implode(", ", $tlExprParts) . ", '')";
        }

        $this->db
            ->select("u.idteamleader AS id, {$tlExpr} AS text", false)
            ->from("t_pembeliansuplyer_h h")
            ->join("m_user u", "BINARY u.id = BINARY h.iduser", "left", false)
            ->join("m_user tl", "BINARY tl.id = BINARY u.idteamleader", "left", false)
            ->where("IFNULL(h.isdeleted,0)=0", null, false);

        if (isset($filter["idarea"])) {
            $this->db->where("u.idarea", $filter["idarea"]);
        }

        // Filter tanggal (optional)
        if (isset($filter["datefrom"]) && $filter["datefrom"] !== '') {
            $this->db->where("DATE(COALESCE(h.tanggal_pembelian, h.created)) >=", $filter["datefrom"]);
        }
        if (isset($filter["dateto"]) && $filter["dateto"] !== '') {
            $this->db->where("DATE(COALESCE(h.tanggal_pembelian, h.created)) <=", $filter["dateto"]);
        }

        // Search
        if (isset($filter["q"])) {
            $this->db->like($tlExpr, $filter["q"], 'both', false);
        }

        $this->db->where("u.idteamleader IS NOT NULL", null, false);
        $this->db->group_by("u.idteamleader");

        $q = $this->db->get();
        if ($q === false) {
            $err = $this->db->error();
            log_message('error', 'getTeamLeader() DB ERROR: ' . json_encode($err));
            log_message('error', 'getTeamLeader() Last Query: ' . $this->db->last_query());
            return [];
        }

        return $q->result();
    }

    function getSales($filter)
    {
        // NEW: Sales untuk laporan pembelian supplier:
        // id = h.iduser (sales pencatat transaksi), text = nama di m_user
        $userFields = [];
        try {
            $userFields = $this->db->list_fields('m_user');
        } catch (\Throwable $e) {
            $userFields = [];
        }
        $userFields = is_array($userFields) ? $userFields : [];

        $hasNamaDepan   = in_array('namadepan', $userFields);
        $hasNamaBelakang= in_array('namabelakang', $userFields);
        $hasNama        = in_array('nama', $userFields);
        $hasUser        = in_array('user', $userFields);
        $hasUsername    = in_array('username', $userFields);
        $hasIdTeamLeader= in_array('idteamleader', $userFields);

        $salesExprParts = [];
        if ($hasNamaDepan || $hasNamaBelakang) {
            $salesExprParts[] =
                "NULLIF(TRIM(CONCAT(" .
                ($hasNamaDepan ? "IFNULL(b.namadepan,'')" : "''") .
                ", ' ', " .
                ($hasNamaBelakang ? "IFNULL(b.namabelakang,'')" : "''") .
                ")), '')";
        }
        if ($hasNama)     $salesExprParts[] = "NULLIF(b.nama,'')";
        if ($hasUser)     $salesExprParts[] = "NULLIF(b.user,'')";
        if ($hasUsername) $salesExprParts[] = "NULLIF(b.username,'')";

        $salesExpr = "''";
        if (!empty($salesExprParts)) {
            $salesExpr = "COALESCE(" . implode(", ", $salesExprParts) . ", '')";
        }

        $this->db
            ->select("h.iduser AS id, {$salesExpr} AS text", false)
            ->from("t_pembeliansuplyer_h h")
            ->join("m_user b", "BINARY h.iduser = BINARY b.id", "left", false)
            ->where("IFNULL(h.isdeleted,0)=0", null, false);

        // Filter chain (optional)
        if (isset($filter["idteamleader"]) && $filter["idteamleader"] != "none" && $hasIdTeamLeader) {
            $this->db->where("BINARY b.idteamleader = BINARY " . $this->db->escape($filter["idteamleader"]), null, false);
        }

        // Filter tanggal (optional)
        if (isset($filter["datefrom"]) && $filter["datefrom"] !== '') {
            $this->db->where("DATE(COALESCE(h.tanggal_pembelian, h.created)) >=", $filter["datefrom"]);
        }
        if (isset($filter["dateto"]) && $filter["dateto"] !== '') {
            $this->db->where("DATE(COALESCE(h.tanggal_pembelian, h.created)) <=", $filter["dateto"]);
        }

        // Search
        if (isset($filter["q"])) {
            $this->db->like($salesExpr, $filter["q"], 'both', false);
        }

        $this->db->group_by("h.iduser");

        $q = $this->db->get();
        if ($q === false) {
            $err = $this->db->error();
            log_message('error', 'getSales() DB ERROR: ' . json_encode($err));
            log_message('error', 'getSales() Last Query: ' . $this->db->last_query());
            return [];
        }

        return $q->result();
    }

function getKodeSupplier($filter)
{
    // NEW: Kode Supplier untuk laporan pembelian supplier:
    // id = kode_supplier, text = kode_supplier (tanpa nama supplier)
    // sumber: t_pembeliansuplyer_h

    $this->db
        ->select("h.kode_supplier AS id, h.kode_supplier AS text", false)
        ->from("t_pembeliansuplyer_h h")
        ->where("IFNULL(h.isdeleted,0)=0", null, false);

    // jaga-jaga data kosong
    $this->db->where("h.kode_supplier IS NOT NULL", null, false);
    $this->db->where("TRIM(h.kode_supplier)<>''", null, false);

    // Filter tanggal (optional)
    if (isset($filter["datefrom"]) && $filter["datefrom"] !== '') {
        $this->db->where("DATE(COALESCE(h.tanggal_pembelian, h.created)) >=", $filter["datefrom"]);
    }
    if (isset($filter["dateto"]) && $filter["dateto"] !== '') {
        $this->db->where("DATE(COALESCE(h.tanggal_pembelian, h.created)) <=", $filter["dateto"]);
    }

    // Search
    if (isset($filter["q"]) && trim((string)$filter["q"]) !== '') {
        $this->db->like("h.kode_supplier", $filter["q"]);
    }

    $this->db->group_by("h.kode_supplier");
    $this->db->order_by("h.kode_supplier", "ASC");

    $q = $this->db->get();
    if ($q === false) {
        $err = $this->db->error();
        log_message('error', 'getKodeSupplier() DB ERROR: ' . json_encode($err));
        log_message('error', 'getKodeSupplier() Last Query: ' . $this->db->last_query());
        return [];
    }

    return $q->result();
}


    function getJenisPhoto($filter)
    {
        // =========================
        // UPDATED (sinkron pembaruan):
        // Endpoint "JenisPhoto" legacy sekarang dipakai untuk dropdown KODE SUPPLIER.
        // Alasannya: UI/controller lama masih memanggil getJenisPhoto(), tapi sumber filter
        // sudah bukan idjenisphoto melainkan kode_supplier dari transaksi pembelian supplier.
        // =========================
        $this->db
            ->select("h.kode_supplier AS id, CONCAT(h.kode_supplier,' - ',h.nama_supplier) AS text", false)
            ->from("t_pembeliansuplyer_h h")
            ->where("IFNULL(h.isdeleted,0)=0", null, false)
            ->where("h.kode_supplier IS NOT NULL", null, false)
            ->where("TRIM(h.kode_supplier) <> ''", null, false);

        // Filter tanggal (optional) -> supaya dropdown relevan dengan periode laporan
        if (isset($filter["datefrom"]) && $filter["datefrom"] !== '') {
            $this->db->where("DATE(COALESCE(h.tanggal_pembelian, h.created)) >=", $filter["datefrom"]);
        }
        if (isset($filter["dateto"]) && $filter["dateto"] !== '') {
            $this->db->where("DATE(COALESCE(h.tanggal_pembelian, h.created)) <=", $filter["dateto"]);
        }

        // Search
        if (isset($filter["q"])) {
            $qv = trim((string)$filter["q"]);
            if ($qv !== '') {
                $this->db->group_start();
                $this->db->like("h.kode_supplier", $qv);
                $this->db->or_like("h.nama_supplier", $qv);
                $this->db->group_end();
            }
        }

        $this->db->group_by("h.kode_supplier");
        $this->db->order_by("h.kode_supplier", "ASC");

        $q = $this->db->get();
        if ($q === false) {
            $err = $this->db->error();
            log_message('error', 'getJenisPhoto() DB ERROR: ' . json_encode($err));
            log_message('error', 'getJenisPhoto() Last Query: ' . $this->db->last_query());
            return [];
        }

        return $q->result();
    }
}
