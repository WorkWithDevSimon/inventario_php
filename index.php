<?php require "./inc/session_start.php" ?>
<!-- Vamos a estar llamdon en una sola linea el requiere -->
<!-- No, require no genera error si se llama dos veces, pero ejecutará el archivo cada vez que se invoque. Para evitar duplicados, usa require_once. -->

<!-- require detiene el script si falla; include lanza una advertencia y sigue ejecutando.
 -->
<!DOCTYPE html>
<html lang="es">

<head>
    <?php include "./inc/header.php"   ?>
</head>

<body>
    <?php
    // !isset($_GET['vista']) significa:
    // "¿La variable $_GET['vista'] NO está definida?"
    //es diferente a TRUE
    //Es decir no e puesto nada en la URL o en la url esta vacia  $_GET['vista'] == ""
    //Ojo vista espera un valor o algo si no se le entrega algo o o vacio viene 
    //a esta condicion esto es vista y esta en la URL ---> ?vista=algo
    //OJO EN EL NAVBAR.PHP la ruta ejemplo href="index.php?vista=user_new"
    //    Eso se va al la url del navegador y aqui lo capturamos
    if (!isset($_GET['vista']) || $_GET['vista'] == "") {
        // Cuando accedes ejemplo a http://tupagina.com sin especificar ?vista=algo:
        // En este caso, no existe $_GET['vista'], porque no has añadido un parámetro vista en la URL. es decir no existe yo pregunto por vista pero no existe.
        $_GET['vista'] = "login";
        // Como no está definida (!isset($_GET['vista'])) o 
        // está vacía ($_GET['vista'] == ""), el código asigna el 
        // valor "login" a $_GET['vista'].
    }
    //Aqui estas diciendo si existe el archivo
    if (
        // La línea verifica si existe un archivo PHP en la carpeta ./vistas/ cuyo nombre se pasa en el parámetro vista de la URL. Por ejemplo, si la URL tiene ?vista=login, buscará ./vistas/login.php.
        is_file("./vistas/" . $_GET['vista'] . ".php") &&
        // is_file("./vistas/" . $_GET['vista'] . "php") revisa si el archivo de vista especificado (por ejemplo, ./vistas/login.php) realmente está en el sistema antes de incluirlo, para evitar errores al intentar cargar un archivo inexistente.
        // is_file("./vistas/" . $_GET['vista'] . ".php"): Comprueba si existe un archivo PHP en el directorio ./vistas/ con el nombre especificado por el parámetro vista en la URL. Por ejemplo, si la URL contiene ?vista=home, se comprobaría si existe el archivo
        //EN RESUMAN PREGUNTA SI EXISTE EN LA CARPETA TAL ARCHIVO Y NOS TRUE O SINO ESTA ES FALSE OJO NO ES LA URL que yo ponga /vistas/login.hp eso esta malo en el navegador  sino mas vien comprueba en el codigo si existe tal archvio es muy importante esto
        //lo une que capturamos del navegador es esto  $_GET['vista'] nada mas
        $_GET['vista'] != "login" &&
        $_GET['vista'] != "404"
        // En resumen, el bloque de código evalúa si existe un archivo PHP válido en la carpeta ./vistas/ y si el parámetro vista no es igual a "login" ni "404". Si ambas condiciones son verdaderas, el código dentro del bloque if se ejecutará.
    ) {
        //------------------------------------
        // 1)Este paso fue el ultimo
        // Cerrar Session.
        //si la session no viene definida
        //Estamos diciendo si el id no viene definido
        //o es una cadena vacia 
        if ((!isset($_SESSION['id']) || $_SESSION['id'] == "") || 
        (!isset($_SESSION['usuario']) || $_SESSION['usuario'] == "")) {
            include "./vistas/logout.php";
            exit(); //
            // En PHP, exit(); detiene la ejecución del script inmediatamente.

            // Cualquier código después de exit(); no se ejecutará. Es útil para terminar un script en caso de errores o para evitar que continúe el procesamiento innecesario.
        }



        include "./inc/navbar.php";
        //Aqui vamos al archivo vistas y capturamos desde el navegador lo que esta despues 
        //del signo de interrogacion gracias al  $_GET['vista'] y esto nos ayuda a
        //Entrar basicamente al archvio y mostrar su codigo esto muy increible 
        include "./vistas/" . $_GET['vista'] . ".php";
        include "./inc/script.php";
        // Este sirve para la parte responsive   include "./inc/script.php"; poreso se realizo 
        //en javascript para que sea responsive la pagina
    } else {
        if ($_GET['vista'] == "login") {
            include "./vistas/login.php";
        } else {
            //Despues de especificar  ?vista=awdawdawd:No existe se viene aca 
            //pero primero pasa por arriba.
            include "./vistas/404.php";
        }
    }
    ?>
</body>

</html>