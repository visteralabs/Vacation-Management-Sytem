<?php

$conn = mysqli_connect("localhost", "root", "", "vms");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
} 