<?php

$nome = addslashes($_POST["nome"]);
$email = addslashes($_POST["email"]);
$telefone = addslashes($_POST["telefone"]);


$para = "houseroxin@gmail.com";
$assunto = "Coleta de dados - roxin house";

$corpo = "Nome: ".$nome."\n"."Email: ".$email."\n"."Telefone: ".$telefone;

$cabeca = "from: roxohouse08 @gmail.com"."\n"."reply-to: ".$email."\n"."X=Mailer:PHP/".phpversion();

if(mail($para,$assunto,$corpo,$cabeca)){
    echo("E-mail enviado comsucesso!");
}else{
    echo("Houve um erro ao enviar o E-mail!...");
}

?>