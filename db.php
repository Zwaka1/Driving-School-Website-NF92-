<?php
    $dbhost = 'tuxa.sme.utc';
    $dbuser = 'nf92p012';
    $dbpass = 'RhZj5Smvk0fq';
    $dbname = 'nf92p012';
    $connect = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname) or die ('Error connecting to mysql');
    mysqli_set_charset($connect, 'utf8');
?>
