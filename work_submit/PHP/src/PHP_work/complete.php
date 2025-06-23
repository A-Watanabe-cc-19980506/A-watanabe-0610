<?php
if($_SERVER['REQUEST_METHOD'] !=='POST'){
    header('Location: work.html');
    exit();
}

header('Location: complete.html');
    exit();