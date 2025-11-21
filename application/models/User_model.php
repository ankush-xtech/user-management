<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function get_all_users()
    {
        $query = $this->db->order_by('created_at', 'DESC')->get('users');
        return $query->result_array();
    }

    public function get_user_by_id($id)
    {
        $query = $this->db->get_where('users', array('id' => $id));
        return $query->row_array();
    }

    public function get_user_by_email($email){
        $query = $this->db->get_where('users',['email'=>$email]);
        return $query->row_array();
    }

    public function create_user($data)
    {
        return $this->db->insert('users', $data);
    }

    public function update_user($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('users', $data);
    }

    public function delete_user($id)
    {
        return $this->db->delete('users', array('id' => $id));
    }

    public function count_all_users(){
        return $this->db->count_all('users');
    }

    public function count_active_users(){
        $this->db->from('users');
        $this->db->where('status',1);
        return $this->db->count_all_results();
    }
}
