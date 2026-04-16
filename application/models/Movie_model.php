<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Movie_model extends CI_Model
{
    private $table = 'movies';

    public function all()
    {
        return $this->db->order_by('id', 'DESC')->get($this->table)->result_array();
    }

    public function active_with_shows()
    {
        $movies = $this->db->where('status', 1)->order_by('id', 'DESC')->get($this->table)->result_array();

        foreach ($movies as &$movie) {
            $movie['shows'] = $this->db
                ->where('movie_id', $movie['id'])
                ->where('show_time >=', date('Y-m-d H:i:s'))
                ->order_by('show_time', 'ASC')
                ->get('shows')
                ->result_array();
        }

        return $movies;
    }

    public function find($id)
    {
        return $this->db->where('id', $id)->get($this->table)->row_array();
    }

    public function insert($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data)
    {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function delete($id)
    {
        return $this->db->where('id', $id)->delete($this->table);
    }
}
