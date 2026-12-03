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

            if($elemento[0] === "#"){
                $elemento[13] = "Immagine";
            }else{
                $elemento[13] = "<img src = 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/" . $elemento[0] . ".png'>";
            }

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
    
</body>
</html>