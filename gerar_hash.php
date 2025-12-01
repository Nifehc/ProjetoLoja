<?php
$senhaPlano = "senhaAdmin123"; 
$hash = password_hash($senhaPlano, PASSWORD_DEFAULT);
echo "Hash gerado para a senha '{$senhaPlano}':\n";
echo $hash . "\n";
?>