<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Shows extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('Show_model', 'Movie_model'));
    }

    public function index()
    {
        $data['title'] = 'Manage Show Timings';
        $data['shows'] = $this->Show_model->all_with_movie();
        $this->load->view('admin/shows/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Add Show Timing';
        $data['movies'] = $this->Movie_model->all();
        $this->load->view('admin/shows/create', $data);
    }

    public function store()
    {
        $this->form_validation->set_rules('movie_id', 'Movie', 'required|integer');
        $this->form_validation->set_rules('show_time', 'Show Time', 'required');
        $this->form_validation->set_rules('price', 'Price', 'required|numeric');

        if ($this->form_validation->run() === false) {
            $this->create();
            return;
        }

        $this->Show_model->insert(array(
            'movie_id' => (int) $this->input->post('movie_id'),
            'show_time' => date('Y-m-d H:i:s', strtotime($this->input->post('show_time'))),
            'price' => (float) $this->input->post('price')
        ));

        redirect('admin/shows');
    }

    public function delete($id)
    {
        $this->Show_model->delete($id);
        redirect('admin/shows');
    }
}
