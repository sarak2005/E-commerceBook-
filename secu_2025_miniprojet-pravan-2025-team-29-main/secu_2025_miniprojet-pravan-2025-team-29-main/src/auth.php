<?php
session_start();


function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        
        die("Vous devez être connecté pour accéder à cette page.");
    }
}


function requireAdmin() {
    requireLogin();
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        die("Accès refusé : Admin uniquement.");
    }
}


function currentUserId() {
    if (!isset($_SESSION['user_id'])) {
        die("Utilisateur non connecté");
    }
    return (int) $_SESSION['user_id'];
}





























