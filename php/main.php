
<?php

// En PHP, PDO (PHP Data Objects) es una forma segura de conectar tu aplicación con bases de datos.

// Crea una conexión a una base de datos MySQL llamada inventario, ubicada en el host localhost, usando el usuario root sin contraseña.

// $pdo será el objeto para ejecutar consultas.
//Conexion con la base de datos
function conexión()
{
    $pdo = new PDO('mysql:host=localhost;dbname=inventario', 'root', '');
    return $pdo;
}

// verificar datos

function verificar_datos($filtro, $cadena)
{
    if (preg_match("/^" . $filtro . "$/", $cadena)) {
        // Esta línea usa la función preg_match, que es como un detector de patrones súper inteligente. Aquí va explicado de forma simple:

        // preg_match("/^" . $filtro . "$/", $cadena)
        // $filtro: Es la regla o patrón que queremos seguir (como "debe ser solo números" o "debe empezar con una A").
        // $cadena: Es el texto que queremos revisar (como un nombre, número, o lo que quieras).

        // Los símbolos especiales:
        // /^: Significa "comienza desde el principio". El patrón debe coincidir desde el inicio del texto.
        // $: Significa "termina aquí". El patrón debe coincidir hasta el final del texto.

        return false;
        // ¿Qué hace?
        // Revisa si toda la cadena cumple exactamente con el patrón. Si es así:

        // Devuelve true (1): La cadena cumple el patrón.
        // Devuelve false (0): No cumple el patrón
    } else {
        return true;
    }
}

//Ejemplo
// $nombre = "Carlos";

// if (verificar_datos("[a-zA-Z]{6,10}", $nombre)){
//     // si esta funcion que esta me devuelve false 
//     //me arroja esto
//     echo "Los datos no coinciden";
// }

//Limpiar cadenas de texto

function limpiar_cadena($cadena)
{
    //Esto sirve para eliminar el espacio en las cadenas de texto.
    $cadena = trim($cadena);
    $cadena = stripslashes($cadena);
    // En resumen, stripslashes() elimina las barras invertidas que escapaban caracteres especiales.
    $cadena = str_ireplace("<script>", "", $cadena);
    // str_ireplace("buscar", "reemplazar", $texto);
    $cadena = str_ireplace("<script>", "", $cadena);
    $cadena = str_ireplace("</script>", "", $cadena);
    $cadena = str_ireplace("<script src", "", $cadena);
    // Lo que hace el script es eliminar ciertas etiquetas de código HTML (etiquetas <script> y <script src>) dentro de la cadena de texto $cadena. Estas etiquetas suelen usarse para incluir scripts en una página web, y el código las elimina para evitar que se ejecuten.
    $cadena = str_ireplace("<script type=", "", $cadena);
    $cadena = str_ireplace("SELECT * FROM", "", $cadena);
    $cadena = str_ireplace("DELETE FROM", "", $cadena);
    $cadena = str_ireplace("INSERT INTO", "", $cadena);
    $cadena = str_ireplace("DROP TABLE", "", $cadena);
    $cadena = str_ireplace("DROP DATABASE", "", $cadena);
    $cadena = str_ireplace("TRUNCATE TABLE", "", $cadena);
    $cadena = str_ireplace("SHOW TABLES;", "", $cadena);
    $cadena = str_ireplace("SHOW DATABASES;", "", $cadena);
    $cadena = str_ireplace("<?php", "", $cadena);
    $cadena = str_ireplace("?>", "", $cadena);
    $cadena = str_ireplace("--", "", $cadena);
    $cadena = str_ireplace("^", "", $cadena);
    $cadena = str_ireplace("<", "", $cadena);
    $cadena = str_ireplace("[", "", $cadena);
    $cadena = str_ireplace("]", "", $cadena);
    $cadena = str_ireplace("==", "", $cadena);
    $cadena = str_ireplace(";", "", $cadena);
    $cadena = str_ireplace("::", "", $cadena);
    $cadena = trim($cadena);
    $cadena = stripslashes($cadena);
    return $cadena;
}
// Ejemplo:
// $texto="<script> Hola mundo </script>";
// echo limpiar_cadena($texto);//Esto nos arroja de forma limpia Hola mundo



// Funcion para ronmbrar foto


# Funcion renombrar fotos #
function renombrar_fotos($nombre)
{
    $nombre = str_ireplace(" ", "_", $nombre);
    $nombre = str_ireplace("/", "_", $nombre);
    $nombre = str_ireplace("#", "_", $nombre);
    $nombre = str_ireplace("-", "_", $nombre);
    $nombre = str_ireplace("$", "_", $nombre);
    $nombre = str_ireplace(".", "_", $nombre);
    $nombre = str_ireplace(",", "_", $nombre);
    $nombre = $nombre . "_" . rand(0, 100);
    // El código $nombre = $nombre . "_" . rand(0, 100); hace lo siguiente:

    // Toma el valor de la variable $nombre.
    // Añade un guion bajo (_).
    // Luego agrega un número aleatorio entre 0 y 100, generado por rand(0, 100).
    // Por ejemplo, si $nombre es "Juan", el resultado podría ser algo como "Juan_56", donde 56 es un número aleatorio.

    return $nombre;
}
//Ejemplo
// $foto = "Play Station 5 black/edition";
// echo renombrar_fotos($foto)




// /**
//  * Función para generar un paginador de tablas en HTML basicamnete
//es un navegador abajo.
//  * Esta función crea un bloque de navegación con botones para moverse entre páginas.
//  *

function paginador_tablas($pagina, $Npaginas, $url, $botones)
{
    // Inicia la creación de la estructura de la paginación
    $tabla = '<nav class="pagination is-centered is-rounded" role="navigation" aria-label="pagination">';

    // Verifica si estamos en la primera página
    if ($pagina <= 1) {
        // Si es la primera página, el botón "Anterior" está deshabilitado
        $tabla .= '
        <a class="pagination-previous is-disabled" disabled >Anterior</a>
        <ul class="pagination-list">';
    } else {
        // Si no es la primera página, el botón "Anterior" es activo y lleva a la página anterior
        $tabla .= '
        <a class="pagination-previous" href="' . $url . ($pagina - 1) . '" >Anterior</a>
        <ul class="pagination-list">
        // Enlace a la primera página //
        <li><a class="pagination-link" href="' . $url . '1">1</a></li>
        Elipsis para indicar que hay más páginas //
        <li><span class="pagination-ellipsis">&hellip;</span></li>';
    }

    // Inicializa un contador para los botones de paginación
    $ci = 0;

    // Bucle para generar los enlaces numéricos de las páginas
    for ($i = $pagina; $i <= $Npaginas; $i++) {
        // Si se ha alcanzado el número máximo de botones, salir del bucle
        if ($ci >= $botones) {
            break;
        }

        // Si estamos en la página actual, la marca con una clase especial
        if ($pagina == $i) {
            $tabla .= '<li><a class="pagination-link is-current" href="' . $url . $i . '">' . $i . '</a></li>';
        } else {
            // Si no es la página actual, solo muestra el número de la página
            $tabla .= '<li><a class="pagination-link" href="' . $url . $i . '">' . $i . '</a></li>';
        }

        // Incrementa el contador de botones
        $ci++;
    }

    // Verifica si estamos en la última página
    if ($pagina == $Npaginas) {
        // Si es la última página, deshabilita el botón "Siguiente"
        $tabla .= '
        </ul>
        <a class="pagination-next is-disabled" disabled >Siguiente</a>
        ';
    } else {
        // Si no es la última página, el botón "Siguiente" es activo y lleva a la siguiente página
        $tabla .= '
        <li><span class="pagination-ellipsis">&hellip;</span></li>
        Enlace a la última página //
        <li><a class="pagination-link" href="' . $url . $Npaginas . '">' . $Npaginas . '</a></li>
        </ul>
        <a class="pagination-next" href="' . $url . ($pagina + 1) . '" >Siguiente</a>
        ';
    }

    // Cierra el contenedor de la paginación
    $tabla .= '</nav>';

    // Devuelve el HTML generado
    return $tabla;
}

// Parámetros: La función recibe 4 parámetros:

// $pagina: La página actual que se está visualizando.
// $Npaginas: El total de páginas disponibles.
// $url: La URL base que se usará para construir los enlaces de paginación.
// $botones: El número máximo de botones de página que se mostrarán.
// Creación del HTML:

// El código genera una estructura HTML utilizando clases de CSS (por ejemplo, pagination, pagination-previous, etc.) para aplicar un diseño de paginación centrado y redondeado.
// Botón "Anterior":

// Si la página es la primera, el enlace de "Anterior" está deshabilitado.
// Si no es la primera, se genera un enlace a la página anterior.
// Generación de botones numéricos:

// Los botones de página se generan en un bucle. Muestra el número de la página actual con una clase especial (is-current) y enlaza a las demás páginas de acuerdo con el parámetro $botones (máximo de botones mostrados).
// Botón "Siguiente":

// Si estamos en la última página, el botón "Siguiente" está deshabilitado.
// Si no es la última página, se genera un enlace a la página siguiente.
// Retorno del HTML:

// Finalmente, el código cierra la estructura HTML y devuelve el bloque generado con los enlaces de paginación.




// -------------------------------------------------------------------------------------------------------------------------
// -------------------------------------------------------------------------------------------------------------------------
// -------------------------------------------------------------------------------------------------------------------------

// Esto es un ejemplo de como insertar pero no es la manera correcta es para saber si funciona correctamente 
//la Conexion a la base de datos mysql

// Insertamos los datos correspondientes.
// Explicación breve:
// Este código usa el método query para insertar datos en la tabla categoria. Asegúrate de que los nombres de las columnas y la tabla coincidan con los de tu base de datos. 🚀

// $pdo->query("INSERT INTO categoria(categoria_nombre,categoria_ubicacion	) VALUES ('Prueba','Texto ubicacion')");

?>