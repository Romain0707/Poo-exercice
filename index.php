<?php 
    include ("Voiture.php");
    include ("Pokemon.php");
 ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<p style="font-size: 30px;">
<?php 

    $salameche = new Pokemon("Salameche", 200, rand(10,20), rand (10, 20), rand (50, 100), "feu");
    $bulbizarre = new Pokemon("Bulbizarre", 200, rand(10,20), rand (10, 20), rand (50, 100), "plante");
    $carapuce = new Pokemon("Carapuce", 200, rand(10,20), rand (10, 20), rand (50, 100), "eau");

    function arene(Pokemon $pokemon1, Pokemon $pokemon2) {
        echo "Début du combat entre {$pokemon1->getName()} et {$pokemon2->getName()}<br><br>";

        while ($pokemon1->getHp() > 0 && $pokemon2->getHp() > 0) :
            echo "<strong>Nouveau Round</strong><br><br>";
            if ($pokemon1->getInitiative() > $pokemon2->getInitiative()) :

                echo "{$pokemon1->getName()} attaque en premier !<br>";
                $pokemon2->receiveAttack($pokemon1->getAttack(), $pokemon1->getType());
                echo "{$pokemon2->getName()} a {$pokemon2->getHp()} HP restants<br><br>";

                if ($pokemon2->getHp() <= 0) break;

                echo "{$pokemon2->getName()} contre-attaque !<br>";
                $pokemon1->receiveAttack($pokemon2->getAttack(), $pokemon2->getType());
                echo "{$pokemon1->getName()} a {$pokemon1->getHp()} HP restants<br><br>";

            elseif ($pokemon2->getInitiative() > $pokemon1->getInitiative()) :
                echo "{$pokemon2->getName()} attaque en premier !<br>";
                $pokemon1->receiveAttack($pokemon2->getAttack(), $pokemon2->getType());
                echo "{$pokemon1->getName()} a {$pokemon1->getHp()} HP restants<br><br>";

                if ($pokemon1->getHp() <= 0) break;

                echo "{$pokemon1->getName()} contre-attaque !<br>";
                $pokemon2->receiveAttack($pokemon1->getAttack(), $pokemon1->getType());
                echo "{$pokemon2->getName()} a {$pokemon2->getHp()} HP restants<br><br>";

            else :
                echo "Égalité d'initiative !<br>";

                $pokemon2->receiveAttack($pokemon1->getAttack(), $pokemon1->getType());
                echo "{$pokemon1->getName()} attaque → {$pokemon2->getHp()} HP<br>";

                if ($pokemon2->getHp() <= 0) break;

                $pokemon1->receiveAttack($pokemon2->getAttack(), $pokemon2->getType());
                echo "{$pokemon2->getName()} attaque → {$pokemon1->getHp()} HP<br><br>";

            endif;
            
        endwhile;

            echo "<strong>Vainqueur : ";
            echo $pokemon1->getHp() > 0 ? $pokemon1->getName() : $pokemon2->getName();
            echo "</strong><br>";
    }

    arene($salameche, $carapuce);
   

?>
</p>
</body>
</html>