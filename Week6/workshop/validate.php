<?php
const LEVELS = ['Beginner', 'Intermediate', 'Advanced'];

function cleanCourse(array $in): array {
    return [
        'title'       => trim($in['title'] ?? ''),
        'description' => trim($in['description'] ?? ''),
        'subject'     => trim($in['subject'] ?? ''),
        'level'       => trim($in['level'] ?? ''),
        'length'      => trim($in['length'] ?? ''),
    ];
}

function validateCourse(array $c): array {
    $errors = [];

    if ($c['title'] === '' || mb_strlen($c['title']) > 150) {
        $errors[] = 'Title is required and must be 150 characters or fewer.';
    }
    if (mb_strlen($c['description']) > 2000) {
        $errors[] = 'Description must be 2000 characters or fewer.';
    }
    if ($c['subject'] === '' || mb_strlen($c['subject']) > 50) {
        $errors[] = 'Subject is required and must be 50 characters or fewer.';
    }
    if (!in_array($c['level'], LEVELS, true)) {
        $errors[] = 'Please choose a valid level.';
    }
    if ($c['length'] === '' || mb_strlen($c['length']) > 30) {
        $errors[] = 'Length is required and must be 30 characters or fewer (e.g. 8 weeks).';
    }

    return $errors;
}