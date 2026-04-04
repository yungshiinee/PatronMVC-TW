<?php

// Simular ruta tipo GET /nombres
$request = $_SERVER['REQUEST_URI'];

if ($request == '/nombres') {

    // 100 nombres
    $nombres = [
        "Juan","Carlos","Luis","Miguel","Pedro","Jorge","Andrés","Fernando","Ricardo","Diego",
        "Antonio","Manuel","José","Francisco","Raúl","Alberto","Hugo","Sergio","Eduardo","Mario",
        "Roberto","Arturo","Julio","Ernesto","Adrián","Iván","César","Víctor","Rubén","Guillermo",
        "Ángel","Óscar","Emilio","Leonardo","Tomás","Gabriel","Ismael","Rafael","Salvador","Esteban",
        "Daniel","Sebastián","Matías","Bruno","Axel","Damián","Fabián","Gerardo","Ignacio","Joel",
        "Kevin","Lorenzo","Mauricio","Nicolás","Orlando","Pablo","Quentin","Ramón","Saúl","Ulises",
        "Valentín","Wilmer","Xavier","Yahir","Zaid","Elías","Noé","Efraín","Cristian","Benjamín",
        "Agustín","Baltazar","Camilo","Dario","Emanuel","Facundo","Gustavo","Hernán","Iker","Jacobo",
        "Karla","Laura","María","Ana","Sofía","Valeria","Daniela","Paola","Fernanda","Gabriela",
        "Lucía","Elena","Patricia","Verónica","Claudia","Andrea","Alejandra","Silvia","Teresa","Rosa"
    ];

    // 100 apellidos
    $apellidos = [
        "Hernández","García","Martínez","López","González","Pérez","Rodríguez","Sánchez","Ramírez","Cruz",
        "Flores","Gómez","Morales","Vázquez","Reyes","Jiménez","Torres","Díaz","Castillo","Ortiz",
        "Ruiz","Álvarez","Romero","Herrera","Medina","Aguilar","Vargas","Ramos","Mendoza","Castro",
        "Guerrero","Ortega","Delgado","Rojas","Navarro","Campos","Silva","Vega","Cabrera","Salazar",
        "Fuentes","Peña","Contreras","Soto","Cortés","Bravo","Paredes","Valdez","Sandoval","Mejía",
        "Escobar","Núñez","Luna","Valencia","Marín","Padilla","Zamora","Miranda","Acosta","León",
        "Arias","Reyna","Ochoa","Esquivel","Montoya","Corona","Cervantes","Galindo","Solís","Calderón",
        "Bautista","Velasco","Figueroa","Cuevas","Mora","Rosales","Cisneros","Carvajal","Trejo","Zavala",
        "Villanueva","Arellano","Beltrán","Chávez","Domínguez","Estrada","Franco","Ibarra","Juárez","Maldonado"
    ];

    $resultado = [];

    while (count($resultado) < 1000) {

        $nombre1 = $nombres[array_rand($nombres)];
        $nombre2 = $nombres[array_rand($nombres)];
        $apellido1 = $apellidos[array_rand($apellidos)];
        $apellido2 = $apellidos[array_rand($apellidos)];

        $nombreCompleto = "$nombre1 $nombre2 $apellido1 $apellido2";

        // Evitar duplicados
        if (!in_array($nombreCompleto, $resultado)) {
            $resultado[] = $nombreCompleto;
        }
    }

    // Mostrar resultado en JSON
    header('Content-Type: application/json');
    echo json_encode($resultado, JSON_PRETTY_PRINT);

} else {
    echo "Ruta no encontrada. Usa /nombres";
}