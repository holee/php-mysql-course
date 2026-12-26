<?php
$hash = password_hash('Kh0mput3r-2026', PASSWORD_DEFAULT);

var_dump(password_verify('Kh0mput3r-2026', $hash));
var_dump(password_verify('wrong', $hash));
var_dump($hash === password_hash('Kh0mput3r-2026', PASSWORD_DEFAULT));
