<?php
/*--== Wstaw twarde spacje ==--
  Copyright (c)by Jan T. Biernat
  -
  Wstawienie twardej spacji polega
  na umieszczeniu jej symbolu
  (tj. &nbsp;) pomiędzy
  pojedynczym znakiem a wyrazem.

  Na przykład: Idę z kina. 
                Po wstawieniu twardej
                spacji, ciąg znaków
                ma postać: Idę z&nbsp;kina.

  Znaki twardej spacji (tj. &nbsp;) powodują przeniesienie
  do następnego wiersza pojedynczego znaku i połączonego twardą
  spacją wyrazu występującego zaraz za pojedynczym znakiem
  (np. z&nbsp;kina).
 */
function wstawTwardeSpacje($T) {
//[wTS] wstawTwardeSpacje.
  $_T = ""; $I = 0;
  $T = " ".$T;
  for($I = 1; $I < strlen($T); $I++) {
    if(($T[$I-2] == ' ') && ($T[$I-1] != ' ')
    && ($T[$I] == ' ')) {
      $_T = $_T."&nbsp;";
    } else { $_T = $_T.$T[$I]; }
  }
  return $_T;
}
//
//Wywołanie funkcji wstawiające twarde spacje.
echo "Wywołanie funkcji wstawiające twarde spacje. <BR /><BR /> \n \n";
  $Dane = "Ciekawy jestem, czy ten program działa? I tak to ma działać, i już, a i to jasne jest, ze działa a i z czym do ludzi? Idę z kina, a później do domu. 6 grudnia 2026 roku. I już. ABC a b c.";
  echo "Przed:<BR /> $Dane <BR /><BR />Po:<BR />";
  echo wstawTwardeSpacje($Dane);
 ?>