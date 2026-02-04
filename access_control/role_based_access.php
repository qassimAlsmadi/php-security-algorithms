<?php
/**
 * Basic Role-Based Access Control (RBAC).
 */

function authorize(string $requiredRole, string $userRole): bool {
    return $requiredRole === $userRole;
}