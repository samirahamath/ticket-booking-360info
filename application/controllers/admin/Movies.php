<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Movies extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Movie_model');
    }

    public function index()
    {
        $data['title'] = 'Manage Movies';
        $data['movies'] = $this->Movie_model->all();
        $this->load->view('admin/movies/index', $data);
    }

    public function create()
    {
        $this->load->view('admin/movies/create', array('title' => 'Add Movie'));
    }

    public function store()
    {
        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('duration_minutes', 'Duration', 'required|integer');

        if ($this->form_validation->run() === false) {
            $this->create();
            return;
        }

        $this->Movie_model->insert(array(
            'title' => $this->input->post('title', true),
            'description' => $this->input->post('description', true),
            'duration_minutes' => (int) $this->input->post('duration_minutes'),
            'poster_url' => $this->input->post('poster_url', true),
            'status' => (int) $this->input->post('status')
        ));

        redirect('admin/movies');
    }

    public function edit($id)
    {
        $movie = $this->Movie_model->find($id);
        if (!$movie) {
            show_404();
        }

        $this->load->view('admin/movies/edit', array('title' => 'Edit Movie', 'movie' => $movie));
    }

    public function update($id)
    {
        $movie = $this->Movie_model->find($id);
        if (!$movie) {
            show_404();
        }

        $this->Movie_model->update($id, array(
            'title' => $this->input->post('title', true),
            'description' => $this->input->post('description', true),
            'duration_minutes' => (int) $this->input->post('duration_minutes'),
            'poster_url' => $this->input->post('poster_url', true),
            'status' => (int) $this->input->post('status')
        ));

        redirect('admin/movies');
    }

    public function delete($id)
    {
        $this->Movie_model->delete($id);
        redirect('admin/movies');
    }
}
