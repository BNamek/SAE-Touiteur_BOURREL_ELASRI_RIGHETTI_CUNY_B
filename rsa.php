<?php

function expmod(int $x,int $e,int $n):int{
    //Le résultat final
    $resultat = 1;
    while($e != 0){
        //On récupere le reste qui vas servir a savoir si on le reduis de modulo n
        $reste = $e % 2;
        if($reste === 1){
            //on multiplie le resultat par x
            $resultat = $resultat *$x;
            //Puis on fais sont modulo
            $resultat = $resultat%$n;
        }
        //On passe a le nombre a la puissance suivante
        $x = $x * $x;
        //On recuper résultat de x modulo n
        $x = $x%$n;
        //On reduis l'exposant de 2 a chaque tour
        $e=intdiv($e,2);
    }
    return $resultat;
}

echo "<br> ".expmod(2,30,9);


function gcd(int $a,int $b):int{
    while($b!=0){
        $reste = $a % $b;
        $a = $b;
        $b = $reste;
    }
    return $a;
}
echo "<br> ".gcd(12,26);

function inverseMod(int $e,int $f):?int{
    $r0 = $e;
    $u0 = 1;
    $r1 = $f;
    $u1 = 0;

    while($r1>0){
        $q = intdiv($r0,$r1);
        $c1 = $r0 - ($q*$r1);
        $c2 = $u0 - ($q*$u1);
        $r0 = $r1;
        $u0 = $u1;
        $r1 = $c1;
        $u1 = $c2;
    }
    if($r0 != 1){
        return null;
    }else{
        return (($u0 % $f) + $f) % $f;
    }
}

function RSAencrypt($x,$e,$n){
    $res = expmod($x,$e,$n);
    return $res;
}

echo "<br>".RSAencrypt(3,5,85);

function RSAdecrypt($y,$e,$p,$q){
    $n = $p*$q;
    $euler = ($p-1)*($q-1);
    $d = inverseMod($e,$euler);
    $res = expmod($y,$d,$n);
    return $res;
}

echo "<br>".RSAencrypt(3,5,85);
echo "<br>".RSAdecrypt(2,5,5,17);
