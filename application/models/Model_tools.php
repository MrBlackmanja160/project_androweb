<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_tools extends CI_Model{

    public function getSelectAjax(){
        // $search = $this->input->post("search");
        $search = $this->input->get("q");
        $query  = $this->input->get("query");
        // echo $query;
        $source_kolom = $this->input->get("source_kolom");
        $query .= " AND $source_kolom like '%$search%'";

        echo $query;
        
        return $this->db->query($query)->result_array();
    }
}