<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Host extends CI_Controller
{
    public function index()
    {
        $this->load->model('Questions_model');

        $qna = $this->session->userdata('qna');
        $teams = $this->session->userdata('teams_data');

        $data = [
            'qna' => $qna,
            'teams' => $teams
        ];

        $this->load->view('host', $data);
    }
}
