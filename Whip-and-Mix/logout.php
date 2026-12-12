<?php
require_once __DIR__ . '/includes/bootstrap.php';
requirePost();
unset($_SESSION['customer']);
session_regenerate_id(true);
flash('You have been logged out.');
redirectTo('index.php');
