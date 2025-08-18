<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_dashboardmotoris extends CI_Model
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

    private function _get_datatables_query()
    {
        $this->db->select("
            a.*,
            concat(b.namadepan,' ',b.namabelakang) as sales,
            c.nama as toko
            ")
            ->from("m_log a")
            ->join("m_user b", "a.idsales_asdivisi = b.id")
            ->join("m_toko c", "a.idtoko = c.id")
            ->where("a.date_check_in BETWEEN '" . $this->filter["datefrom"] . "' AND '" . $this->filter["dateto"] . "'")
            ->where("a.isdeleted", "0")
            ->where("b.isdeleted", "0")
            ->where("c.isdeleted", "0");
            // ->where("a.qty", "0");


        // Filters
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
                a.date_check_in,
                b.namadepan,
                c.nama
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

    // ------------------
    // BOKI
    // ------------------
    function getRegional($filter)
    {
        // $this->db
        //     ->select("a.idregional AS id, b.nama as text")
        //     ->from("t_penjualanproduk a")
        //     ->join("m_regional b", "a.idregional = b.id")
        //     ->where("a.tglinvoice BETWEEN '" . $filter["datefrom"] . "' AND '" . $filter["dateto"] . "'")
        //     ->where([
        //         "a.isdeleted" => 0,
        //     ]);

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

        // $this->db->group_by("a.idregional");
        $q = $this->db->get()->result();

        return $q;
    }

    function getArea($filter)
    {
        // $this->db
        //     ->select("a.idarea AS id, b.nama AS text")
        //     ->from("t_penjualanproduk a")
        //     ->join("m_area b", "a.idarea = b.id")
        //     ->where("a.tglinvoice BETWEEN '" . $filter["datefrom"] . "' AND '" . $filter["dateto"] . "'")
        //     ->where([
        //         "a.isdeleted" => 0,
        //     ]);

        $this->db
            ->select("c.id, c.nama AS text")
            ->from("m_regionaldet a")
            ->join("m_regional b", "b.temp_id=a.temp_id","left")
            ->join("m_area c", "c.id=a.idarea","left")
            ->where("b.id", $filter["idregional"])
            ->where([
                "c.isdeleted" => 0,
            ]);

        // if (!empty($filter["idregional"])) {
        //     $this->db->where("a.idregional", $filter["idregional"]);
        // }

        // Search
        if (isset($filter["q"])) {
            $this->db->like("c.nama", $filter["q"]);
        }

        // $this->db->group_by("a.idarea");

        $q = $this->db->get()->result();
        return $q;
    }

    function getTeamLeader($filter)
    {
        // $this->db
        //     ->select("a.idteamleader AS id, CONCAT(b.namadepan, ' ', b.namabelakang) AS text")
        //     ->from("t_penjualanproduk a")
        //     ->join("m_user b", "a.idteamleader = b.id")
        //     ->where("a.tglinvoice BETWEEN '" . $filter["datefrom"] . "' AND '" . $filter["dateto"] . "'")
        //     ->where([
        //         "a.isdeleted" => 0,
        //     ]);
        
        $this->db
            ->select("a.idteamleader AS id, CONCAT(b.namadepan, ' ', b.namabelakang) AS text")
            ->from("m_areateamdet a")
            ->join("m_area c", "a.temp_id = c.temp_id","left")
            ->join("m_user b", "a.idteamleader = b.id","left")
            // ->join("m_user c", "c.id = b.id")
            // ->where("a.tglinvoice BETWEEN '" . $filter["datefrom"] . "' AND '" . $filter["dateto"] . "'")
            ->where("c.id", $filter["idarea"])
            ->where([
                "a.isdeleted" => 0,
            ]);

        // if (!empty($filter["idregional"])) {
        //     $this->db->where("a.idregional", $filter["idregional"]);
        // }
        // if (!empty($filter["idarea"])) {
        //     $this->db->where("a.idarea", $filter["idarea"]);
        // }

        // Search
        if (isset($filter["q"])) {
            $this->db->group_start();
            $this->db->like("b.namadepan", $filter["q"]);
            $this->db->or_like("b.namabelakang", $filter["q"]);
            $this->db->group_end();
        }

        // $this->db->group_by("a.idteamleader");

        $q = $this->db->get()->result();
        return $q;
    }

    function getSales($filter)
    {
        // $this->db
        //     ->select("a.idsales_asdivisi AS id, CONCAT(b.namadepan, ' ', b.namabelakang) AS text")
        //     ->from("t_penjualanproduk a")
        //     ->join("m_user b", "a.idsales_asdivisi = b.id")
        //     ->where("a.tglinvoice BETWEEN '" . $filter["datefrom"] . "' AND '" . $filter["dateto"] . "'");

        $this->db
            ->select("a.idsales AS id, CONCAT(b.namadepan, ' ', b.namabelakang) AS text")
            ->from("m_teamleaderdet a")
            ->join("m_teamleader c", "a.temp_id = c.temp_id","left")
            ->join("m_user b", "a.idsales = b.id","left")
            ->where(["c.idteamleader" => $filter["idteamleader"]])
            ->where(["a.isdeleted" => 0]);

        // if ($filter["idteamleader"] == "none") {
        // } else {
        //     $this->db->where([
        //         "a.isdeleted" => 0,
        //         "a.idteamleader" => $filter["idteamleader"],
        //     ]);
        // }

        // Search
        if (isset($filter["q"])) {
            $this->db->group_start();
            $this->db->like("b.namadepan", $filter["q"]);
            $this->db->or_like("b.namabelakang", $filter["q"]);
            $this->db->group_end();
        }

        // $this->db->group_by("a.idsales_asdivisi");

        $q = $this->db->get()->result();
        return $q;
    }

    function getProduk($filter)
    {
        $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");

        $this->db
            ->select("a.idbarang AS id, c.nama as text")
            ->from("t_penjualanprodukdet a")
            ->join("t_penjualanproduk b", "a.temp_id = b.temp_id")
            ->join("m_barang c", "a.idbarang = c.id")
            ->where("b.tglinvoice BETWEEN '" . $filter["datefrom"] . "' AND '" . $filter["dateto"] . "'")
            ->where([
                "a.isdeleted" => 0,
                "c.isdeleted" => 0,
            ]);

        // Search
        if (isset($filter["q"])) {
            $this->db->like("c.nama", $filter["q"]);
        }

        $this->db->group_by("a.idtoko");
        $q = $this->db->get()->result();

        return $q;
    }

    // // ------------------
    function getPenjualanNasional($filter, $mode)
    {
        $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");

        // Query
        $this->db->from("t_penjualanprodukdet a")
            ->join("t_penjualanproduk b", "a.temp_id = b.temp_id")
            ->join("m_toko c", "b.idpelanggan = c.id")
            ->join("m_kelurahan d", "c.idkelurahan = d.id")
            ->join("m_kecamatan e", "c.idkecamatan = e.id")
            ->join("m_kabupaten f", "c.idkabupaten = f.id")
            ->join("m_provinsi g", "c.idprovinsi = g.id")
            ->join("m_barang h", "a.idbarang = h.id")
            ->where("b.tglinvoice BETWEEN '" . $filter["datefrom"] . "' AND '" . $filter["dateto"] . "'")
            ->where("a.status", "C")
            ->where("a.isdeleted", "0")
            ->where("b.isdeleted", "0")
            ->where("h.isdeleted", "0");

        // Filters
        if ($filter["opsitampil"] == "team") {
            if (!empty($filter['idregional'])) {
                $this->db->where("b.idregional", $filter['idregional']);
            }
            if (!empty($filter['idarea'])) {
                $this->db->where("b.idarea", $filter['idarea']);
            }
            if (!empty($filter['idteamleader'])) {
                $this->db->where("b.idteamleader", $filter['idteamleader']);
            }
            if (!empty($filter['idsales'])) {
                $this->db->where("b.idsales_asdivisi", $filter['idsales']);
            }
        } elseif ($filter["opsitampil"] == "wilayah") {
            if (!empty($filter['idprovinsi'])) {
                $this->db->where("c.idprovinsi", $filter['idprovinsi']);
            }
            if (!empty($filter['idkabupaten'])) {
                $this->db->where("c.idkabupaten", $filter['idkabupaten']);
            }
            if (!empty($filter['idkecamatan'])) {
                $this->db->where("c.idkecamatan", $filter['idkecamatan']);
            }
            if (!empty($filter['idkelurahan'])) {
                $this->db->where("c.idkelurahan", $filter['idkelurahan']);
            }
        }

        switch ($mode) {
            case "penjualan_by_qty":
                $this->db->select("date_format(b.tglinvoice, '%d %b %y') as x");
                $this->db->select("sum(a.qty) as y");
                $this->db->group_by("b.tglinvoice");
                $this->db->order_by("b.tglinvoice asc");
                break;
            case "penjualan_by_nominal":
                $this->db->select("date_format(b.tglinvoice, '%d %b %y') as x");
                $this->db->select("sum(a.total) as y");
                $this->db->group_by("b.tglinvoice");
                $this->db->order_by("b.tglinvoice asc");
                break;

            case "ranking_by_produk":
                $this->db->select("h.nama as x");
                $this->db->select("sum(a.total) as y");
                $this->db->group_by("a.idbarang");
                $this->db->order_by("y desc");
                break;
            case "penjualan_produk_by_qty":
                $this->db->select("date_format(b.tglinvoice, '%d %b %y') as x");
                $this->db->select("sum(a.qty) as y");
                $this->db->group_by("b.tglinvoice");
                $this->db->order_by("b.tglinvoice asc");
                $this->db->where("a.idbarang", $filter["idbarang"]);
                break;
            case "penjualan_produk_by_nominal":
                $this->db->select("date_format(b.tglinvoice, '%d %b %y') as x");
                $this->db->select("sum(a.total) as y");
                $this->db->group_by("b.tglinvoice");
                $this->db->order_by("b.tglinvoice asc");
                $this->db->where("a.idbarang", $filter["idbarang"]);
                break;

            case "penjualan_sales_qty_per_produk":
                $this->db->select("b.tglinvoice as x");
                $this->db->select("sum(a.qty) as y");
                $this->db->where("a.idbarang", $filter["idbarang"]);
                $this->db->group_by("b.tglinvoice");
                $this->db->group_by("a.idbarang");
                $this->db->order_by("b.tglinvoice asc");
                break;
            case "penjualan_sales_nominal_per_produk":
                $this->db->select("b.tglinvoice as x");
                $this->db->select("sum(a.total) as y");
                $this->db->where("a.idbarang", $filter["idbarang"]);
                $this->db->group_by("b.tglinvoice");
                $this->db->group_by("a.idbarang");
                $this->db->order_by("b.tglinvoice asc");
                break;
        }

        return $this->db->get()->result();
    }

    // ------------------
    function getCheckinPerSales($filter)
    {
        $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");

        // Query
        $this->db
            ->from("m_log a")
            ->join("m_toko b", "a.idtoko = b.id")
            ->join("m_user c", "a.idsales_asdivisi = c.id")
            ->where("a.date_check_in BETWEEN '" . $filter["datefrom"] . "' AND '" . $filter["dateto"] . "'")
            ->where([
                "a.isdeleted" => 0,
                "b.isdeleted" => 0,
                "c.isdeleted" => 0,
            ]);
        
        // Filters
        if (!empty($filter['idregional'])) {
            $this->db->where("a.idregional", $filter['idregional']);
        }
        if (!empty($filter['idarea'])) {
            $this->db->where("a.idarea", $filter['idarea']);
        }
        if (!empty($filter['idteamleader'])) {
            $this->db->where("a.idteamleader", $filter['idteamleader']);
        }
        if (!empty($filter['idsales'])) {
            $this->db->where("a.idsales_asdivisi", $filter['idsales']);
        }

        // $this->db->select("date_format(a.date_check_in, '%d %b %y') as x");
        $this->db->select("c.namadepan x");
        $this->db->select("count(*) as y");
        $this->db->group_by("a.idsales_asdivisi");
        // $this->db->limit(10);
        $this->db->order_by("y desc");

        return $this->db->get()->result();
    }

    function getDistribusi($filter)
    {
        $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");

        // Query
        $this->db->select("
            b.`tglinvoice`,
            a.`idbarang`,
            SUM(CASE WHEN a.yt_product = 'Y' THEN 1 ELSE 0 END) AS check_prod,
            SUM(CASE WHEN a.yt_competitor1 = 'Y' THEN 1 ELSE 0 END) AS check_comp1,
            SUM(CASE WHEN a.yt_competitor2 = 'Y' THEN 1 ELSE 0 END) AS check_comp2,
            SUM(CASE WHEN a.yt_competitor3 = 'Y' THEN 1 ELSE 0 END) AS check_comp3,
            SUM(CASE WHEN a.yt_competitor4 = 'Y' THEN 1 ELSE 0 END) AS check_comp4,
            SUM(CASE WHEN a.yt_competitor5 = 'Y' THEN 1 ELSE 0 END) AS check_comp5,
            d.nama,
            d.`competitor1`,
            d.`competitor2`,
            d.`competitor3`,
            d.`competitor4`,
            d.`competitor5`
        ");
        $this->db->from("t_checklistdistribusidet a")
            ->join("t_checklistdistribusi b", "a.temp_id = b.temp_id")
            ->join("m_toko c", "b.idpelanggan = c.id")
            ->join("m_barang d", "a.idbarang = d.id")
            ->where("b.tglinvoice BETWEEN '" . $filter["datefrom"] . "' AND '" . $filter["dateto"] . "'")
            ->where("a.isdeleted", "0")
            ->where("b.status", "C")
            ->where("b.isdeleted", "0")
            ->where("c.isdeleted", "0")
            ->where("d.isdeleted", "0")
            ->group_by("a.idbarang");
            
        // Filters
        if ($filter["opsitampil"] == "team") {
            if (!empty($filter['idregional'])) {
                $this->db->where("b.idregional", $filter['idregional']);
            }
            if (!empty($filter['idarea'])) {
                $this->db->where("b.idarea", $filter['idarea']);
            }
            // if (!empty($filter['idteamleader'])) {
            //     $this->db->where("b.idteamleader", $filter['idteamleader']);
            // }
            // if (!empty($filter['idsales'])) {
            //     $this->db->where("b.idsales_asdivisi", $filter['idsales']);
            // }
        } elseif ($filter["opsitampil"] == "wilayah") {
            if (!empty($filter['idprovinsi'])) {
                $this->db->where("c.idprovinsi", $filter['idprovinsi']);
            }
            if (!empty($filter['idkabupaten'])) {
                $this->db->where("c.idkabupaten", $filter['idkabupaten']);
            }
            if (!empty($filter['idkecamatan'])) {
                $this->db->where("c.idkecamatan", $filter['idkecamatan']);
            }
            if (!empty($filter['idkelurahan'])) {
                $this->db->where("c.idkelurahan", $filter['idkelurahan']);
            }
        }

        return $this->db->get()->result();
    }
}
