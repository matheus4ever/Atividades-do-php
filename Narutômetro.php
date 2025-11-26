<?php

$porcentagem = 0;

print("Esse é um quiz para determinar o quão fã de naruto você é!");
$nome = readline("\nPrimeiro me diga o seu nome:\n");
$resposta1 = readline("Certo $nome, agora me diga, qual o nome do pai do naruto?");
if($resposta1 == "Minato" || $resposta1 == "minato"){
    $porcentagem = $porcentagem + 20;
}
else{
    print("\nVocê errou...\n");
    $porcentagem + 0;
}
$resposta2 = readline("Quem era o treinador do naruto na infância?");
if($resposta2 == "Iruka" || $resposta2 == "iruka"){
    $porcentagem = $porcentagem + 20;
}
else{
    print("\nVocê errou...\n");
    $porcentagem + 0;
}
$resposta3 = readline("Quem era o melhor amigo do naruto na infância?");
if($resposta3 == "Shikamaru" || $resposta3 == "shikamaru"){
    $porcentagem = $porcentagem + 20;
}
else{
    print("\nVocê errou...\n");
    $porcentagem + 0;
}
$resposta4 = readline("Qual o nome da Bijuu do naruto?");
if($resposta4 == "Kurama" || $resposta4 == "kurama"){
    $porcentagem = $porcentagem + 20;
}
else{
    print("\nVocê errou...\n");
    $porcentagem + 0;
}
$resposta5 = readline("Quem é o maior rival do Naruto?");
if($resposta5 == "Sasuke" || $resposta5 == "sasuke"){
    $porcentagem = $porcentagem + 20;
}
else{
    print("\nVocê errou...\n");
    $porcentagem + 0;
}
print("\nParabéns, você respondeu todas as perguntas!\n");
print("Você é $porcentagem% fã de naruto!");
