<?php
session_start();
session_destroy(); // uništava sve sesije
header("Location: login"); // vraća na login
exit;