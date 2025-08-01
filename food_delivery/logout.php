<?php
require 'config.php';

session_unset();      // Xoá toàn bộ biến trong session
session_destroy();    // Huỷ session

header("Location: index.php");
exit();
