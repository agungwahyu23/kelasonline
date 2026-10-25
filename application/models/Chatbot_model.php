<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Chatbot_model extends CI_Model
{
    protected $table = 'chatbot_faq';

    /**
     * Shift existing sort_order values to make room for a new item.
     */
    public function updateSortOrder($sortOrder = 0)
    {
        $sortOrder = (int) $sortOrder;

        if ($sortOrder <= 0) {
            $latest = $this->db
                ->select_max('sort_order')
                ->get($this->table)
                ->row();

            $sortOrder = $latest && isset($latest->sort_order)
                ? (int) $latest->sort_order + 1
                : 1;
        }

        $rows = $this->db
            ->select('id, sort_order')
            ->from($this->table)
            ->where('sort_order >=', $sortOrder)
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->get()
            ->result();

        foreach ($rows as $row) {
            $this->db
                ->where('id', $row->id)
                ->update($this->table, [
                    'sort_order' => (int) $row->sort_order + 1
                ]);
        }

        return $sortOrder;
    }

    /**
     * Minimum similarity score.
     */
    protected $minimumScore = 35;

    /**
     * Find the best FAQ answer based on similarity.
     */
    public function findBestAnswer(string $question)
    {
        $questionNormalized = $this->normalizeText($question);

        if ($questionNormalized === '') {
            return null;
        }

        $faqs = $this->db
            ->select('id, question, answer, keywords')
            ->from($this->table)
            ->where('is_active', 1)
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->get()
            ->result_array();

        if (empty($faqs)) {
            return null;
        }

        $bestFaq = null;
        $bestScore = 0;

        foreach ($faqs as $faq) {
            $score = $this->calculateSimilarity(
                $questionNormalized,
                $faq
            );

            if ($score > $bestScore) {
                $bestScore = $score;
                $bestFaq = $faq;
            }
        }

        if ($bestFaq === null || $bestScore < $this->minimumScore) {
            return null;
        }

        $bestFaq['score'] = $bestScore;

        return $bestFaq;
    }

    /**
     * Calculate similarity score.
     *
     * Score consists of:
     * - Exact phrase
     * - Keyword matching
     * - Word/token matching
     * - Similar text
     */
    private function calculateSimilarity(string $question, array $faq): float
    {
        $faqQuestion = $this->normalizeText($faq['question']);
        $faqKeywords = $this->normalizeText($faq['keywords'] ?? '');

        $score = 0;

        /*
         * 1. Exact phrase matching.
         */
        if ($question === $faqQuestion) {
            return 100;
        }

        /*
         * 2. Question contains FAQ question.
         */
        if (
            $faqQuestion !== '' &&
            strpos($question, $faqQuestion) !== false
        ) {
            $score += 50;
        }

        /*
         * 3. Keyword matching.
         */
        $keywordScore = $this->calculateKeywordScore(
            $question,
            $faqKeywords
        );

        $score += $keywordScore * 0.35;

        /*
         * 4. Token similarity.
         */
        $tokenScore = $this->calculateTokenSimilarity(
            $question,
            $faqQuestion
        );

        $score += $tokenScore * 0.35;

        /*
         * 5. PHP similar_text().
         */
        similar_text(
            $question,
            $faqQuestion,
            $similarityPercent
        );

        $score += $similarityPercent * 0.30;

        return round(min($score, 100), 2);
    }

    /**
     * Calculate keyword matching percentage.
     */
    private function calculateKeywordScore(
        string $question,
        string $keywords
    ): float {
        if ($keywords === '') {
            return 0;
        }

        $questionWords = $this->tokenize($question);
        $keywordWords = $this->tokenize($keywords);

        if (empty($keywordWords)) {
            return 0;
        }

        $matched = 0;

        foreach ($keywordWords as $keyword) {
            if (in_array($keyword, $questionWords, true)) {
                $matched++;
            }
        }

        return ($matched / count($keywordWords)) * 100;
    }

    /**
     * Calculate token/word similarity.
     */
    private function calculateTokenSimilarity(
        string $question,
        string $faqQuestion
    ): float {
        $questionWords = array_unique($this->tokenize($question));
        $faqWords = array_unique($this->tokenize($faqQuestion));

        if (empty($questionWords) || empty($faqWords)) {
            return 0;
        }

        $intersection = array_intersect(
            $questionWords,
            $faqWords
        );

        $union = array_unique(
            array_merge($questionWords, $faqWords)
        );

        if (empty($union)) {
            return 0;
        }

        return (count($intersection) / count($union)) * 100;
    }

    /**
     * Normalize text before comparison.
     */
    private function normalizeText(string $text): string
    {
        $text = mb_strtolower($text, 'UTF-8');

        // Remove HTML
        $text = strip_tags($text);

        // Replace punctuation with spaces
        $text = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $text);

        // Normalize whitespace
        $text = preg_replace('/\s+/u', ' ', $text);

        return trim($text);
    }

    /**
     * Convert text into meaningful tokens.
     */
    private function tokenize(string $text): array
    {
        $words = preg_split('/\s+/u', $text);

        if (!$words) {
            return [];
        }

        /*
         * Stopwords bahasa Indonesia sederhana.
         *
         * Bisa dikembangkan nanti.
         */
        $stopwords = [
            'yang',
            'dan',
            'di',
            'ke',
            'dari',
            'untuk',
            'dengan',
            'saya',
            'ingin',
            'bagaimana',
            'apa',
            'cara',
            'apakah',
            'bisa',
            'kah',
            'nya',
        ];

        $words = array_filter($words, function ($word) use ($stopwords) {
            return $word !== ''
                && !in_array($word, $stopwords, true)
                && mb_strlen($word, 'UTF-8') > 2;
        });

        return array_values($words);
    }

    /**
     * Get suggested FAQ questions for the widget.
     */
    public function getSuggestedQuestions(int $limit = null): array
    {
        // $limit = max(1, $limit);

        $rows = $this->db
            ->select('question, answer')
            ->from($this->table)
            ->where('is_active', 1)
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->limit($limit)
            ->get()
            ->result_array();

        return $rows ?? [];
    }

    /**
     * Simpan percakapan chatbot ke arsip
     * 
     * @param int $user_id User yang menyimpan arsip
     * @param string $content Isi percakapan (JSON/formatted text)
     * @return int|bool ID arsip yang baru dibuat atau FALSE jika gagal
     */
    public function saveArchive(int $user_id, string $content)
    {
        if ($user_id <= 0 || empty(trim($content))) {
            return false;
        }

        $data = [
            'user_id' => $user_id,
            'chat_content' => $content,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $this->db->insert('chatbot_archives', $data);

        if ($this->db->affected_rows() > 0) {
            return $this->db->insert_id();
        }

        return false;
    }

    /**
     * Ambil data arsip berdasarkan ID
     * 
     * @param int $id ID arsip
     * @return object|null Data arsip atau NULL jika tidak ditemukan
     */
    public function getArchiveById(int $id)
    {
        return $this->db
            ->where('id', $id)
            ->get('chatbot_archives')
            ->row();
    }

    /**
     * Ambil semua arsip milik user
     * 
     * @param int $user_id User ID
     * @return array Data arsip
     */
    public function getArchivesByUser(int $user_id)
    {
        return $this->db
            ->where('user_id', $user_id)
            ->order_by('created_at', 'DESC')
            ->get('chatbot_archives')
            ->result_array();
    }

    /**
     * Hapus arsip
     * 
     * @param int $id ID arsip
     * @return bool TRUE jika sukses, FALSE jika gagal
     */
    public function deleteArchive(int $id): bool
    {
        $this->db
            ->where('id', $id)
            ->delete('chatbot_archives');

        return $this->db->affected_rows() > 0;
    }
}