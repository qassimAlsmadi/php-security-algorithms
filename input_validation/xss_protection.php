<?php
/**
 * Prevent XSS attacks by escaping output.
 */

function escape(string $data): string {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}