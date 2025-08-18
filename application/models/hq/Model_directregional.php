<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_directregional extends CI_Model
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

    function getRankingRegional($filter)
    {
        $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");

        $this->db->select("COALESCE(SUM(a.grandakhir)) as total");
        $this->db->from("t_penjualanproduk a");
        $this->db->join("m_regional b","a.idregional=b.id","left");
        $this->db->where("!a.isdeleted");
        $this->db->where("a.status", "C");
        $this->db->where("a.tglinvoice BETWEEN '" . $filter["datefrom"] . "' AND '" . $filter["dateto"] . "'");


        $dttotal = $this->db->get()->row();
        $alltotal = !empty($dttotal) ? $dttotal->total : 0;


        $this->db->select("a.idregional,b.nama,
                            COALESCE(SUM(if(a.ytmaindistributor=1,a.grandakhir,0 )),0) as direct,
                            COALESCE(SUM(if(a.ytmaindistributor=0,a.grandakhir,0 )),0) as subdist,
                            COALESCE(SUM(a.grandakhir)) as totalall,
                            ");
        $this->db->from("t_penjualanproduk a");
        $this->db->join("m_regional b","a.idregional=b.id","left");
        $this->db->where("!a.isdeleted");
        $this->db->where("a.status", "C");
        $this->db->where("a.tglinvoice BETWEEN '" . $filter["datefrom"] . "' AND '" . $filter["dateto"] . "'");

        $this->db->group_by("a.idregional");
        $this->db->order_by("COALESCE(SUM(a.grandakhir)) DESC");


        $data = $this->db->get()->result();

        $categories = [];

        $directs =[];
        $subdists =[];

        foreach($data as $dt){
            $name = $dt->nama;
            $direct = $dt->direct;
            $subdist = $dt->subdist;

            $categories[] = $name;
            $directs[]    = $direct;
            $subdists[]   = $subdist;
            
        }

        $dt_directs = array (
                        "name" => "Direct",
                        "data" => $directs
                      );
        $dt_subdist = array (
                        "name" => "Subdist",
                        "data" => $subdists
                      );
        $series = [];
        $series[] = $dt_directs;
        $series[] = $dt_subdist;



        //categori 
        // $categories = array("Direct","Subdist");
        $hasil = array("series"=>$series,"categories"=>$categories,"total"=>$alltotal,"persens"=>[]);


        // return $this->db->get()->result();
        return $hasil;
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
