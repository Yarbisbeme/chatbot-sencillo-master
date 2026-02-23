<?php
// Conexión exacta que funcionó en tu test_db.php
$conn = mysqli_connect("localhost", "root", "", "IA");

if(isset($_POST['text'])){
    $getMesg = mysqli_real_escape_string($conn, $_POST['text']);
    
    // Consulta a la tabla con tus 15 registros
    $check_data = "SELECT replies FROM chatbot WHERE queries LIKE '%$getMesg%' LIMIT 1";
    $run_query = mysqli_query($conn, $check_data);

    if (mysqli_num_rows($run_query) > 0) {
        $fetch_data = mysqli_fetch_assoc($run_query);
        echo $fetch_data['replies'];
    } else {
        echo "Lo siento, no tengo esa respuesta en mi base de datos de IA.";
    }
}
?>