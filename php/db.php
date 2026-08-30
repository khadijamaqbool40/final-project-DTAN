<?php
require_once __DIR__ . '/../includes/db.php';

function getDb(): PDO
{
    return getDbConnection();
}
