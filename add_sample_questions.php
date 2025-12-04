<?php
require_once 'config/config.php';
$db = Database::getInstance()->getConnection();

$exam_id = 3; // UGC NET mock test

$questions = [
    [
        'question_text' => 'What is the primary goal of Yoga?',
        'question_type' => 'mcq',
        'option_a' => 'Physical fitness',
        'option_b' => 'Mental peace and self-realization',
        'option_c' => 'Entertainment',
        'option_d' => 'Competition',
        'correct_answer' => 'B',
        'explanation' => 'Yoga aims for holistic development including physical, mental, and spiritual well-being.',
        'marks' => 1
    ],
    [
        'question_text' => 'Which of the following is a Pranayama technique?',
        'question_type' => 'mcq',
        'option_a' => 'Surya Namaskar',
        'option_b' => 'Anulom Vilom',
        'option_c' => 'Shavasana',
        'option_d' => 'Dhanurasana',
        'correct_answer' => 'B',
        'explanation' => 'Anulom Vilom is a breathing exercise (Pranayama), while others are Asanas.',
        'marks' => 1
    ],
    [
        'question_text' => 'Yoga originated in India.',
        'question_type' => 'true_false',
        'correct_answer' => 'True',
        'explanation' => 'Yoga has ancient roots in Indian philosophy and practices.',
        'marks' => 1
    ],
    [
        'question_text' => 'Name one benefit of regular Yoga practice.',
        'question_type' => 'short_answer',
        'correct_answer' => 'Improved flexibility',
        'explanation' => 'Yoga improves flexibility, strength, balance, and mental health.',
        'marks' => 1
    ],
    [
        'question_text' => 'Hatha Yoga focuses on physical postures.',
        'question_type' => 'true_false',
        'correct_answer' => 'True',
        'explanation' => 'Hatha Yoga emphasizes physical practices including Asanas and Pranayama.',
        'marks' => 1
    ]
];

foreach ($questions as $q) {
    $stmt = $db->prepare("
        INSERT INTO exam_questions (
            exam_paper_id, question_text, question_type,
            option_a, option_b, option_c, option_d,
            correct_answer, explanation, marks
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    $stmt->execute([
        $exam_id,
        $q['question_text'],
        $q['question_type'],
        $q['option_a'] ?? '',
        $q['option_b'] ?? '',
        $q['option_c'] ?? '',
        $q['option_d'] ?? '',
        $q['correct_answer'],
        $q['explanation'],
        $q['marks']
    ]);
}

echo "Added " . count($questions) . " sample questions to UGC NET mock test.\n";
?>
