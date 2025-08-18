<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_homepenta extends CI_Model{
    var $tabel2;
    var $column_order;
    var $column_search;
    var $order;

    function set_variable($tabel2,$column_order,$column_search,$order) {
        $this->tabel2         = $tabel2;
        $this->column_order  = $column_order;
        $this->column_search = $column_search;
        $this->order         = $order;
    }

    private function _get_datatables_query()
    {   
    //     FROM form_ak3 a
	// LEFT JOIN a_kelurahan b ON a.idkecamatan=b.id
	// LEFT JOIN a_kecamatan c ON a.idkelurahan=c.id
	// WHERE a.status='C' AND a.isdeleted='0'")->result_array();
        
        $this->db->select("a.*,b.kelurahan,c.nama as kecamatan");
        $this->db->from($this->tabel2);
        $this->db->join("a_kelurahan b","a.idkecamatan=b.id","left");
        $this->db->join("a_kecamatan c"," ON a.idkelurahan=c.id","left");
        $this->db->where("a.status='C' AND a.isdeleted='0'");
        $i = 0;

     
        foreach ($this->column_search as $item) // loop column 
        {
            if($_POST['search']['value']) // if datatable send POST for search
            {
                 
                if($i===0) // first loop
                {
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_POST['search']['value']);
                }
                else
                {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
 
                if(count($this->column_search) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }
         
        if(isset($_POST['order'])) // here order processing
        {
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } 
        else if(isset($this->order))
        {
            $order = $this->order;
           // $this->db->order_by(key($order), $order[key($order)]);
           $this->db->order_by($order);
        }

    }
 
    function get_datatables()
    {
        $this->_get_datatables_query();
        if($_POST['length'] != -1)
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
}