<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_directnasional extends CI_Model
{
    // ------------------
    // BOKI
    // ------------------
    function getRegional($filter)
    {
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
            $this->db->like("b.nama", $filter["q"]);
        }

        $this->db->group_by("a.idregional");
        $q = $this->db->get()->result();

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
            ]);

        if (!empty($filter["idregional"])) {
            $this->db->where("a.idregional", $filter["idregional"]);
        }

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
            ]);

        if (!empty($filter["idregional"])) {
            $this->db->where("a.idregional", $filter["idregional"]);
        }
        if (!empty($filter["idarea"])) {
            $this->db->where("a.idarea", $filter["idarea"]);
        }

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
            ->select("a.idsales_asdivisi AS id, CONCAT(b.namadepan, ' ', b.namabelakang) AS text")
            ->from("t_penjualanproduk a")
            ->join("m_user b", "a.idsales_asdivisi = b.id");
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
            $this->db->like("b.namadepan", $filter["q"]);
            $this->db->or_like("b.namabelakang", $filter["q"]);
            $this->db->group_end();
        }

        $this->db->group_by("a.idsales_asdivisi");

        $q = $this->db->get()->result();
        return $q;
    }

    // ------------------
    // function getRankingNasional($filter)
    // {
    //     $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");

    //     $this->db->select("
    //         regional as x,
    //         sum(grandakhir) as y,
    //     ");
    //     $this->db->from("t_penjualanproduk");
    //     $this->db->where("!isdeleted");
    //     $this->db->where("status", "C");
    //     $this->db->where("tglinvoice BETWEEN '" . $filter["datefrom"] . "' AND '" . $filter["dateto"] . "'");

    //     $this->db->group_by("idregional");
    //     $this->db->order_by("y DESC");

    //     if (!empty($filter["limit"])) {
    //         $this->db->limit($filter["limit"]);
    //     }

    //     return $this->db->get()->result();
    // }

    function getRankingNasional($filter)
    {
        $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");

        $this->db->select("
                            COALESCE(SUM(if(ytmaindistributor=1,grandakhir,0 )),0) as direct,
                            COALESCE(SUM(if(ytmaindistributor=0,grandakhir,0 )),0) as subdist,
                            COALESCE(SUM(grandakhir)) as total,
                            ");
        $this->db->from("t_penjualanproduk");
        $this->db->where("!isdeleted");
        $this->db->where("status", "C");
        $this->db->where("tglinvoice BETWEEN '" . $filter["datefrom"] . "' AND '" . $filter["dateto"] . "'");

        // $this->db->group_by("idregional");
        // $this->db->order_by("y DESC");

        // if (!empty($filter["limit"])) {
        //     $this->db->limit($filter["limit"]);
        // }

        $data = $this->db->get()->row_array();
        $series = [];

        if(!empty($data)){
            $row = [];
            $row["name"] = "Nasional";
            $row["data"] = array($data["direct"],$data["subdist"]);
            $series[] = $row;

            $total = $data["total"];
            $direct = $data["direct"];
            $subdist = $data["subdist"];

            $persen_direct = ($direct/$total) * 100;
            $persen_subdist = ($subdist/$total) * 100;

            $persen = array($persen_direct,$persen_subdist);


        }else{
            $row = [];
            $row["name"] = "Nasional";
            $row["data"] = array(0,0);
            $series[] = $row;


            $total = 0;
            $persen = array(0,0);


        }

        //categori 
        $categories = array("Direct","Subdist");
        $hasil = array("series"=>$series,"categories"=>$categories,"total"=>$total,"persen"=>$persen);


        // return $this->db->get()->result();
        return $hasil;
    }

    function getRankingRegional($filter)
    {
        $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");

        $this->db->select("
            area as x,
            sum(grandakhir) as y,
        ");
        $this->db->from("t_penjualanproduk");
        $this->db->where("!isdeleted");
        $this->db->where("status", "C");
        $this->db->where("tglinvoice BETWEEN '" . $filter["datefrom"] . "' AND '" . $filter["dateto"] . "'");
        $this->db->where("idregional", $filter["idregional"]);

        $this->db->group_by("idarea");
        $this->db->order_by("y DESC");

        if (!empty($filter["limit"])) {
            $this->db->limit($filter["limit"]);
        }

        return $this->db->get()->result();
    }

    function getRankingArea($filter)
    {
        $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");

        $this->db->select("
            teamleader as x,
            sum(grandakhir) as y,
        ");
        $this->db->from("t_penjualanproduk");
        $this->db->where("!isdeleted");
        $this->db->where("status", "C");
        $this->db->where("tglinvoice BETWEEN '" . $filter["datefrom"] . "' AND '" . $filter["dateto"] . "'");
        $this->db->where("idarea", $filter["idarea"]);

        $this->db->group_by("idteamleader");
        $this->db->order_by("y DESC");

        if (!empty($filter["limit"])) {
            $this->db->limit($filter["limit"]);
        }

        return $this->db->get()->result();
    }

    function getRankingTeamLeader($filter)
    {
        $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");

        $this->db->select("
            nama as x,
            sum(grandakhir) as y,
        ");
        $this->db->from("t_penjualanproduk");
        $this->db->where("!isdeleted");
        $this->db->where("status", "C");
        $this->db->where("tglinvoice BETWEEN '" . $filter["datefrom"] . "' AND '" . $filter["dateto"] . "'");
        $this->db->where("idteamleader", $filter["idteamleader"]);

        $this->db->group_by("idsales_asdivisi");
        $this->db->order_by("y DESC");

        if (!empty($filter["limit"])) {
            $this->db->limit($filter["limit"]);
        }

        return $this->db->get()->result();
    }

    function getRankingAllSalesNasional($filter)
    {
        $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");

        $this->db->select("
            nama as x,
            sum(grandakhir) as y,
            teamleader as z,
        ");
        $this->db->from("t_penjualanproduk");
        $this->db->where("!isdeleted");
        $this->db->where("status", "C");
        $this->db->where("tglinvoice BETWEEN '" . $filter["datefrom"] . "' AND '" . $filter["dateto"] . "'");

        $this->db->group_by("idsales_asdivisi");
        $this->db->order_by("y DESC");

        if (!empty($filter["limit"])) {
            $this->db->limit($filter["limit"]);
        } else {
            $this->db->limit(5);
        }

        return $this->db->get()->result();
    }
}
