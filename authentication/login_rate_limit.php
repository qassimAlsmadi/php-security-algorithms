<?php
/**
 * Simple rate limiting to prevent brute-force login attacks.
 */

session_start();

function checkLoginAttempts(int $maxAttempts = 5): bool {
    $_SESSION['attempts'] = $_SESSION['attempts'] ?? 0;
    return $_SESSION['attempts'] < $maxAttempts;
}

function recordFailedAttempt(): void {
    $_SESSION['attempts']++;
}