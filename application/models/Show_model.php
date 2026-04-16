<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Show_model extends CI_Model
{
    private $table = 'shows';

    public function all_with_movie()
    {
        return $this->db
            ->select('shows.*, movies.title as movie_title')
            ->from($this->table)
            ->join('movies', 'movies.id = shows.movie_id')
            ->order_by('show_time', 'DESC')
            ->get()
            ->result_array();
    }

    public function find($id)
    {
        return $this->db
            ->select('shows.*, movies.title as movie_title')
            ->from($this->table)
            ->join('movies', 'movies.id = shows.movie_id')
            ->where('shows.id', $id)
            ->get()
            ->row_array();
    }

    public function insert($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function delete($id)
    {
        return $this->db->where('id', $id)->delete($this->table);
    }
}
