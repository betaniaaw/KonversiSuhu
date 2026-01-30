<?php include 'calculate.php'; ?>


<html>
    <head><title>Contoh</title></head>

    <body>
        <hr>

        <h1><?= $c; ?> <span>C</span></h1>
        <h1><?= $f; ?> <span>F</span></h1>
        <h1><?= $k; ?> <span>K</span></h1>
        <h1><?= $r; ?> <span>R</span></h1>
        <hr>

    <form action="" method="get">
        <label for="">Celcius</label>
    <input type="number" name="celcius"></label> 
    <input type="submit" name="dor" value="celci"> </label> 
    <br>
   
      <label for="">Farenheit</label>
     <input type="number" name="farenheit"></label> 
    <input type="submit"name="dor"  value="fare"> </label> 
    <br>

      <label for="">Kelvin</label>
     <input type="number" name="kelvin"></label> 
    <input type="submit"name="dor" value="kelv"> </label> 
    <br>

      <label for="">Reamur</label>
     <input type="number" name="reamur"></label> 
    <input type="submit" name="dor" value="rea"> </label> 
    <br>
</form>

<a href="index1.php">
    <button>Bersihkan</button>
</a>
    </body>
</html>