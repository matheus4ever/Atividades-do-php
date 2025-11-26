<?php 

$chute = 0;
$tentativas = 5;
$resposta = random_int(1,30);
$pontos = 0;

print("Olá, você está no jogo do chute!!\n");
print("Você terá que acertar o número escolhido entre 1 e 30 em 5 tentativas para ganhar.\n");

while($chute != $resposta){
    $chute = readline("Dê o seu chute\n");

    if($chute == $resposta){
    print("Você acertou a resposta!!\n");
    $pontos = $tentativas*5;
    print("Você fez $pontos pontos");
    break;
    }

    else if($chute > $resposta){
        print("Numero errado, a resposta é menor!\n");
        $tentativas--;
        print("Você tem $tentativas tentativas.\n");
        
    }

    else{
        print("Numero errado, a resposta é maior!\n");
        $tentativas--;
        print("Você tem $tentativas tentativas.\n");
        
    }
   if($tentativas == 0){
    print("Suas tentativas acabaram... O número certo era $resposta");
    break;
   }
    
}