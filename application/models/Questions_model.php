<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Questions_model extends CI_Model
{

    public function get_question_and_answers()
    {
        $question = $this->db->select('question_id, question')
            ->from('questions')
            ->order_by('RAND()')
            ->get()->row_array();

        $answers = $this->db->select('answer, score')
            ->from('answers')
            ->where('question_id', $question['question_id'])
            ->get()->result_array();

        $qna[] = [
            'question' => $question['question'],
            'answers' => $answers
        ];

        return $qna;
    }

    public function add_question($category_id, $question, $answer, $score, $img, $ans_img)
    {
        return $this->db->insert('questions', [
            'category_id' => $category_id,
            'question' => $question,
            'answer' => $answer,
            'score' => $score,
            'img' => $img,
            'answer_img' => $ans_img
        ]);
    }

    public function get_questions_by_category($category_id)
    {
        $query100 = $this->db->select('question_id, question, answer, score, img, answer_img')
            ->from('questions')
            ->where('category_id', $category_id)
            ->where('score', 100)
            ->order_by('RAND()')
            ->limit('2')
            ->get()->result_array();

        $query200 = $this->db->select('question_id, question, answer, score, img, answer_img')
            ->from('questions')
            ->where('category_id', $category_id)
            ->where('score', 200)
            ->order_by('RAND()')
            ->limit('2')
            ->get()->result_array();

        $query300 = $this->db->select('question_id, question, answer, score, img, answer_img')
            ->from('questions')
            ->where('category_id', $category_id)
            ->where('score', 300)
            ->order_by('RAND()')
            ->limit('2')
            ->get()->result_array();

        return array_merge($query100, $query200, $query300);
    }

    public function get_random_question($typeId, $letter_id, $usedIds = [])
    {
        $this->db->select('question_id, question, answer')
            ->from('questions')
            ->where('type_id', $typeId)
            ->where('letter_id', $letter_id);

        if (!empty($usedIds)) {
            $this->db->where_not_in('question_id', $usedIds);
        }
        $this->db->order_by('RAND()');
        $this->db->limit(1);

        return $this->db->get()->row_array();
    }

    public function get_question($questionId)
    {
        return $this->db->select('question, answer')
            ->from('questions')
            ->where('question_id', $questionId)
            ->get()->row_array();
    }
}