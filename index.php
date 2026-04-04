<?php

$request = $_SERVER['REQUEST_URI'];

if (strpos($request, '/nombres') !== false) {

    // Funcion quitar acentos
    function quitarAcentos($texto) {
        $buscar = ['á','é','í','ó','ú','Á','É','Í','Ó','Ú','ñ','Ñ'];
        $reemplazar = ['a','e','i','o','u','A','E','I','O','U','n','N'];
        return str_replace($buscar, $reemplazar, $texto);
    }

    // 100 nombres
    $nombres = [
        "Juan","Carlos","Luis","Miguel","Pedro","Jorge","Andres","Fernando","Ricardo","Diego",
        "Antonio","Manuel","Jose","Francisco","Raul","Alberto","Hugo","Sergio","Eduardo","Mario",
        "Roberto","Arturo","Julio","Ernesto","Adrian","Ivan","Cesar","Victor","Ruben","Guillermo",
        "Angel","Oscar","Emilio","Leonardo","Tomas","Gabriel","Ismael","Rafael","Salvador","Esteban",
        "Daniel","Sebastian","Matias","Bruno","Axel","Damian","Fabian","Gerardo","Ignacio","Joel",
        "Kevin","Lorenzo","Mauricio","Nicolas","Orlando","Pablo","Quentin","Ramon","Saul","Ulises",
        "Valentin","Wilmer","Xavier","Yahir","Zaid","Elias","Noe","Efrain","Cristian","Benjamin",
        "Agustin","Baltazar","Camilo","Dario","Emanuel","Facundo","Gustavo","Hernan","Iker","Jacobo",
        "Karla","Laura","Maria","Ana","Sofia","Valeria","Daniela","Paola","Fernanda","Gabriela",
        "Lucia","Elena","Patricia","Veronica","Claudia","Andrea","Alejandra","Silvia","Teresa","Rosa"
    ];

    // 100 apellidos
    $apellidos = [
        "Hernandez","Garcia","Martinez","Lopez","Gonzalez","Perez","Rodriguez","Sanchez","Ramirez","Cruz",
        "Flores","Gomez","Morales","Vazquez","Reyes","Jimenez","Torres","Diaz","Castillo","Ortiz",
        "Ruiz","Alvarez","Romero","Herrera","Medina","Aguilar","Vargas","Ramos","Mendoza","Castro",
        "Guerrero","Ortega","Delgado","Rojas","Navarro","Campos","Silva","Vega","Cabrera","Salazar",
        "Fuentes","Pena","Contreras","Soto","Cortes","Bravo","Paredes","Valdez","Sandoval","Mejia",
        "Escobar","Nunez","Luna","Valencia","Marin","Padilla","Zamora","Miranda","Acosta","Leon",
        "Arias","Reyna","Ochoa","Esquivel","Montoya","Corona","Cervantes","Galindo","Solis","Calderon",
        "Bautista","Velasco","Figueroa","Cuevas","Mora","Rosales","Cisneros","Carvajal","Trejo","Zavala",
        "Villanueva","Arellano","Beltran","Chavez","Dominguez","Estrada","Franco","Ibarra","Juarez","Maldonado"
    ];

    $resultado = [];

    while (count($resultado) < 1000) {

        $nombre1 = $nombres[array_rand($nombres)];
        $nombre2 = $nombres[array_rand($nombres)];
        $apellido1 = $apellidos[array_rand($apellidos)];
        $apellido2 = $apellidos[array_rand($apellidos)];

        $nombreCompleto = "$nombre1 $nombre2 $apellido1 $apellido2";

        // array para quitar acentos porque no s muestran en el git
        $nombreCompleto = quitarAcentos($nombreCompleto);

        if (!in_array($nombreCompleto, $resultado)) {
            $resultado[] = $nombreCompleto;
        }
    }

    // Mostrar en tabla
    echo "<h2 style='font-family: Arial;'>Lista de 1000 nombres generados</h2>";

    echo "<table style='border-collapse: collapse; width: 100%; font-family: Arial;'>";

    echo "<tr style='background-color: #4CAF50; color: white;'>
            <th style='padding:10px;'>#</th>
            <th style='padding:10px;'>Nombre completo</th>
          </tr>";

    foreach ($resultado as $index => $nombre) {
        echo "<tr style='text-align:center;'>
                <td style='padding:8px;'>".($index + 1)."</td>
                <td style='padding:8px;'>$nombre</td>
              </tr>";
    }

    echo "</table>";

} else {
    echo "Ruta no encontrada. Usa /nombres";
}