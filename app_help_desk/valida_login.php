<?php 

    //variavel que identifica se autenticacao foi realizada
    $usuario_autenticado = false;


    //usuarios do sistema
    $usuarios_app = [
        ['email' => 'adm@teste.com.br', 'senha' => '1234'],
        ['email' => 'user@teste.com.br', 'senha' => 'abcd'],
    ];

    /*
    echo '<pre>';
    print_r($usuarios_app);
    echo '</pre>';
    */


    foreach($usuarios_app as $user) {

        if($user['email'] == $_POST['email'] && $user['senha'] == $_POST['senha']) {
            $usuario_autenticado = true;
        }  
    }

    if($usuario_autenticado) {
        echo 'Usuário autenticado.';
    } else {
        echo 'Usuário não autenticado.';
    }


   /* print_r($_GET);

    echo '<br />';

    echo $_GET['email'];
    echo '<br />';
    echo $_GET['senha'];
    */

    /*
    print_r($_POST);

    echo '<br />';

    echo $_POST['email'];
    echo '<br />';
    echo $_POST['senha'];
    */

?>