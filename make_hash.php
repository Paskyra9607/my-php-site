<?php
$password = 'test1234'; //admin password
echo password_hash($password, PASSWORD_DEFAULT);