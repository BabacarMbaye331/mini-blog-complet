<?php
require_once('src/controllers/accueil.php');

if (isset($_GET['action']) && $_GET['action'] !== '') {
    echo 'bonjour';
} else {
    accueil_Page();
}
