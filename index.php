<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            font-family: sans-serif;
        }

        table {
            margin: 20px;
            border: 2px solid #ccc;
            border-collapse: collapse; /* Mantiene i bordi puliti */
        }

        td, th {
            padding: 12px 16px;       /* Distanza identica interna in tutte le celle */
            border: 1px solid #ccc;  /* Bordi delle celle */
            text-align: center;      /* Testo centrato nelle celle */
        }
    </style>

</head>
<body>

    <?php
    /*
        from con sei campi di input:
        - hp
        - def
        - atk

        ti porta in una pagina che restituisce i pokemon più vicini

    */

        $file = fopen("asset/pokemon.csv", "r");
        
        if(!$file){
            die("Errore nell'apertura del File");
        }

        echo "<table>";
        while(!feof($file)){
            $riga = fgets($file);
            $elemento = explode("," , $riga);

            echo "<tr>";
            for ($i = 0; $i < count($elemento); $i++){
                if($elemento[0] === "#"){
                    echo "<th>" . $elemento[$i] . "</th>";
                }else{
                    echo "<td>" . $elemento[$i] . "</td>";
                }   
            }
            echo "</tr>";
        }
        echo "</table>";

        fclose($file);
        
    ?>




    <form action="dataset.php" method="post">

        <label for="hp">Inserisci l'HP:</label>
        <input type="number" id="hp" name="hp">

        <label for="attack">Inserisci l'Attack:</label>
        <input type="number" id="attack" name="attack">

        <label for="defense">Inserisci il Defense:</label>
        <input type="number" id="defense" name="defense">

        <label for="spatk">Inserisci il Sp. Atk:</label>
        <input type="number" id="spatk" name="spatk">

        <label for="spdef">Inserisci il Sp. Def:</label>
        <input type="number" id="spdef" name="spdef">

        <label for="speed">Inserisci la Speed:</label>
        <input type="number" id="speed" name="speed">

    </form>
    
</body>
</html>