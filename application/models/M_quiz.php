<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_quiz extends CI_Model {
    public function getData() 
    {
        $this->db->select('
            c.id as class_id,
            c.title as class_name,
            s.id as section_id,
            s.title as section_name,
            q.id as quiz_id,
            q.title as quiz_title,
            q.sort as quiz_order,
            q.description as quiz_description,
            q.passing_score,
            q.duration,
            q.max_attempts
        ');
        $this->db->from('quiz q');
        $this->db->join('sections s', 's.id = q.section_id', 'inner');
        $this->db->join('classes c', 'c.id = s.class_id', 'inner');
        $this->db->order_by('c.id', 'ASC');
        $this->db->order_by('s.no', 'ASC');
        $this->db->order_by('q.sort', 'ASC');
        
        $query = $this->db->get(); 

        return $query;
    }

    public function get_quiz_by_id($id)
    {
        $this->db->select('q.*, s.class_id');
        $this->db->from('quiz q');
        $this->db->join('sections s', 's.id = q.section_id');
        $this->db->where('q.id', $id);
        
        return $this->db->get()->row();
    }

    public function get_all_classes()
    {
        $this->db->select('id, title');
        $this->db->from('classes');
        
        return $this->db->get()->result();
    }

    public function get_sections_by_class($class_id)
    {
        $this->db->select('id, title, no');
        $this->db->from('sections');
        $this->db->where('class_id', $class_id);
        $this->db->order_by('no', 'ASC');
        
        return $this->db->get()->result();
    }

    public function get_next_sort_number($section_id)
    {
        $this->db->select_max('sort');
        $this->db->from('quiz');
        $this->db->where('section_id', $section_id);
        
        $result = $this->db->get()->row();
        return ($result->sort ?? 0) + 1;
    }
    
    public function get_questions_with_answers($quiz_id)
    {
        $this->db->select('
            qq.*,
            COUNT(qa.id) as total_answers
        ');
        $this->db->from('quiz_question qq');
        $this->db->join('question_answer qa', 'qa.quiz_question_id = qq.id', 'left');
        $this->db->where('qq.quiz_id', $quiz_id);
        $this->db->group_by('qq.id');
        $this->db->order_by('qq.sort', 'ASC');
        
        return $this->db->get()->result();
    }

    /**
     * Get answers by question
     */
    public function get_answers_by_question($question_id)
    {
        $this->db->select('*');
        $this->db->from('question_answer');
        $this->db->where('quiz_question_id', $question_id);
        $this->db->order_by('sort', 'ASC');
        
        return $this->db->get()->result();
    }

    /**
     * Get questions dengan jawaban dalam array
     */
    public function get_questions_with_answers_array($quiz_id)
    {
        $questions = $this->db->where('quiz_id', $quiz_id)
                             ->order_by('sort', 'ASC')
                             ->get('quiz_question')
                             ->result_array();
        // shuffle($questions);

        foreach ($questions as &$question) {
            $question['answers'] = $this->db->where('quiz_question_id', $question['id'])
                                           ->order_by('sort', 'ASC')
                                           ->get('question_answer')
                                           ->result_array();
        }

        return $questions;
    }

    /**
     * Get attempt dengan detail quiz
     */
    public function get_attempt_with_details($user_quiz_id)
    {
        $this->db->select('uq.*, q.title as quiz_title, q.passing_score');
        $this->db->from('user_quiz uq');
        $this->db->join('quiz q', 'q.id = uq.quiz_id');
        $this->db->where('uq.id', $user_quiz_id);
        
        return $this->db->get()->row();
    }
}