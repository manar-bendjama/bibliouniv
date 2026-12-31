<?php
// À appeler en haut de chaque page protégée : exigerRole('etudiant') ou exigerRole('admin')
function exigerRole(string $role): void
{
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (($_SESSION['role'] ?? '') !== $role) {
        header('Location: ../auth/login.php');
        exit;
    }
}