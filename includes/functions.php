<?php

// XSS (Cross-Site Scripting) hujumidan himoyalanish uchun funksiya.

function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
?>