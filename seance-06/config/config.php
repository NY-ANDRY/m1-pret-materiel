<?php

const RACINE = __DIR__ . '/..';

$dbFile = getenv('DB_FILE');
if (!$dbFile) {
    $dbFile = __DIR__ . '/../data/pret.sqlite';
}
define('DB_FILE', $dbFile);

const NOM_APPLICATION = "Prêt de matériel";
