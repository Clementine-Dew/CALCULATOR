<?php
    // Nombre affiché à l'écran
    $screen = "0";
    // Premier nombre (avant l'encodage de l'opération)
    $memory = "";
    // Opération choisie
    $operation = "";
    // true = le prochain chiffre remplace notre screen
    $new_number = true;
    $result = 0.0;

    // On traite au click seulement si un bouton a été pressé
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['touche'])) {
        // Récupérer l'état précédent
        $screen = $_POST["screen"];
        $memory = $_POST["memory"];
        $operation = $_POST["operation"];
        $new_number = $_POST["new_number"];
        $touche = $_POST["touche"];

        // Button C = CLEAR
        if ($touche === 'C') {
            $screen = "0";
            $memory = "";
            $operation = "";
            $new_number = true;
        }

        // Touches numériques
        elseif ($touche === "0" || $touche === "1" || $touche === "2" || $touche === "3" || $touche === "4" || $touche === "5" || $touche === "6" || $touche === "7" || $touche === "8" || $touche === "9") {
            if ($new_number) {
                // On démarre un nouveau nombre
                $screen = $touche;
            } else {
                // On ajoute le chifrre à la fin
                $screen .= $touche;
            }

            $new_number = false;
        }

        // Décimal
        elseif ($touche === ".") {
            if ($new_number) {
                $screen = "0.";
            }
            elseif (strpos($screen, ".") === false) {
                $screen = $screen . ".";
            }

            $new_number = false;
        }

        // Opérateurs
        elseif ($touche === "+" || $touche === "-" || $touche === "*" || $touche === "/" || $touche === "**") {
            $memory = $screen;
            $operation = $touche;

            $new_number = true;
        }

        // Racine carrée
        elseif ($touche === "sqrt(") {
            $numb_1 = floatval($screen);
            $result = sqrt($numb_1);
            $screen = (string)$result;

            $new_number = true;
        }

        // Calculer le résultat
        elseif ($touche === "=") {
            // Seulement si présence d'un premier nombre
            if ($memory !== "" && $operation !== "") {
                $numb_1 = floatval($memory);
                $numb_2 = floatval($screen);
                $error = false;

                // Caculer selon opérateur
                if ($operation === "+") {
                    $result = $numb_1 + $numb_2;
                }
                elseif ($operation === "-") {
                    $result = $numb_1 - $numb_2;
                }
                elseif ($operation === "*") {
                    $result = $numb_1 * $numb_2;
                }
                elseif ($operation === "**") {
                    $result = $numb_1 ** $numb_2;
                }
                elseif ($operation === "/") {
                    if ($numb_2 == 0) {
                        $error = true;
                    }
                    else {
                        $result = $numb_1 / $numb_2;
                    }
                }

                // Afficher résultat
                if ($error) {
                    $screen = "ERROR 💥";
                }
                else {
                    $screen = (string)$result;
                }

                // On vide la mémoire après le calcul
                $memory = "";
                $operation = "";
                $new_number = true;
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="fr-be">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CALCULATOR</title>

    <link rel="stylesheet" href="./styles/main.css">
    <link rel="icon" href="./assets/favicon/calculatrice.png">
    <script src="https://kit.fontawesome.com/da59700047.js" crossorigin="anonymous"></script>
    
</head>

<body>
    <form method="POST">
        <div class="calculator_container">
            <input type="text" class="screen_container" id=screen readonly value=<?php echo $screen ?>>

            </input>

            <div id="hidden">
                <input type="hidden" name="screen" value=<?php echo $screen ?>>
                <input type="hidden" name="memory" value=<?php echo $memory ?>>
                <input type="hidden" name="operation" value=<?php echo $operation ?>>
                <input type="hidden" name="new_number" value=<?php echo $new_number ? '1' : '0' ?>>
            </div>

            <div class="calc_btns_container">
                <div class="row_items line_1">
                    <button type="submit" name="touche" class="case symb ope" value="**"><i class="fa-solid fa-superscript"></i></button>
                    <button type="submit" name="touche" class="case symb ope" value="%"><i class="fa-solid fa-percent"></i></button>
                    <button type="submit" name="touche" class="case symb" value="C"><i class="fa-solid fa-c"></i></button>
                    <button type="submit" name="touche" class="case symb" value="DEL"><i class="fa-solid fa-trash-can"></i></button>
                </div>

                <div class="row_items line_2">
                    <button type="submit" name="touche" class="case symb ope operator" value="sqrt&#40;"><i class="fa-solid fa-square-root-variable"></i></button>
                    <button type="submit" name="touche" class="case symb operator" value="&#40;">&#40;</button>
                    <button type="submit" name="touche" class="case symb operator" value="&#41;">&#41;</button>
                    <button type="submit" name="touche" class="case ope operator" value="/"><i class="fa-solid fa-divide"></i></button>
                </div>

                <div class="row_items line_3">
                    <button type="submit" name="touche" class="case numb" value="7"><i class="fa-solid fa-7"></i></button>
                    <button type="submit" name="touche" class="case numb" value="8"><i class="fa-solid fa-8"></i></button>
                    <button type="submit" name="touche" class="case numb" value="9"><i class="fa-solid fa-9"></i></button>
                    <button type="submit" name="touche" class="case ope operator" value="*"><i class="fa-solid fa-xmark"></i></button>
                </div>

                <div class="row_items line_4">
                    <button type="submit" name="touche" class="case numb" value="4"><i class="fa-solid fa-4"></i></button>
                    <button type="submit" name="touche" class="case numb" value="5"><i class="fa-solid fa-5"></i></button>
                    <button type="submit" name="touche" class="case numb" value="6"><i class="fa-solid fa-6"></i></button>
                    <button type="submit" name="touche" class="case ope operator" value="-"><i class="fa-solid fa-minus"></i></button>
                </div>

                <div class="row_items line_5">
                    <button type="submit" name="touche" class="case numb" value="1"><i class="fa-solid fa-1"></i></button>
                    <button type="submit" name="touche" class="case numb" value="2"><i class="fa-solid fa-2"></i></button>
                    <button type="submit" name="touche" class="case numb" value="3"><i class="fa-solid fa-3"></i></button>
                    <button type="submit" name="touche" class="case ope operator" value="+"><i class="fa-solid fa-plus"></i></button>
                </div>

                <div class="row_items line_6">
                    <button type="submit" name="touche" class="case symb ope switch" value="switch"><i class="fa-solid fa-plus-minus"></i></button>
                    <button type="submit" name="touche" class="case numb" value="0"><i class="fa-solid fa-0"></i></button>
                    <button type="submit" name="touche" class="case symb ope numb" value=".">•</button>
                    <button type="submit" name="touche" class="case ope operator" value="="><i class="fa-solid fa-grip-lines"></i></button>
                </div>
            </div>
        </div>
    </form>
    
</body>
</html>