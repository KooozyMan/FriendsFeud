<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Main extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['Questions_model']);
    }

    public function index()
    {
        $qna = $this->Questions_model->get_question_and_answers();
        $this->session->set_userdata(['qna' => $qna]);
        $teams = $this->session->userdata('teams_data');

        if (empty($teams)) {
            $teams = [
                'first_team_name' => 'Team 1',
                'first_team_score' => 0,
                'second_team_name' => 'Team 2',
                'second_team_score' => 0
            ];
        }

        $this->session->set_userdata(['teams_data' => $teams]);

        $data = [
            'qna' => $qna,
            'teams' => $teams
        ];

        $this->load->view('main', $data);
    }

    public function addScore()
    {
        $score = $this->input->get('score');
        $team = $this->input->get('winning_team');

        $teams = $this->session->userdata('teams_data');
        $teams[$team] = (int) $score;
        $this->session->set_userdata(['teams_data' => $teams]);
        redirect('Main');
    }

    public function destroy_sess()
    {
        $this->session->sess_destroy();
        redirect('Main');
    }
}
