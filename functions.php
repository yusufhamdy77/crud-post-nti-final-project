<?php
function e($str){ return htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function is_logged_in(){ return !empty($_SESSION['user']); }
function current_user(){ return $_SESSION['user'] ?? null; }

function csrf_token(){
    if(empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf_token'];
}
function check_csrf($token){
    return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
