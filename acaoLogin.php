<?php
    $acao = '';
    if (isset($_GET["acao"]))
          $acao = $_GET["acao"];

    if ($acao == "logoff"){
        session_start();
        session_destroy();
        header("location:login.php");    
    } else {
        if (isset($_POST["acao"])){
            $acao = $_POST["acao"];
            if ($acao == "Login"){
                $user = $_POST['user'];
                $pass = $_POST['pass'];
                logar($user, $pass);
            }
        }
    }
    function logar($user, $pass){
        $pass = sha1($pass);
        // Senha 'admin' em sha1: d033e22ae348aeb5660fc2140aec35850c4da997
        if ($pass == 'd033e22ae348aeb5660fc2140aec35850c4da997' and $user == 'admin'){
            session_start();
            $_SESSION['user'] = $user;
            $_SESSION['name'] = 'Admin';
            header("location:home.php");    
        } else {
            header("location:login.php?msg=Usuário ou Senha Incorretos!");                        
        }
    }
?>
