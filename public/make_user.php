<?php
$passwords = [
  'admin1234',
  'user1234',
  'user2234'
];

foreach ($passwords as $p) {
  echo $p . ' : ' . password_hash($p, PASSWORD_DEFAULT) . "<br>";
}