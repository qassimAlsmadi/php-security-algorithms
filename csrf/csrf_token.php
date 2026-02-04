<?php
/**
 * CSRF token generation and validation.
 */

session_start();

function generateCsrfToken(): string {
    return $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function validateCsrfToken(string $token): bool {
    return hash_equals($_SESSION['csrf_token'], $token);
}