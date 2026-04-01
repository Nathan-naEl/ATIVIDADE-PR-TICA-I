<?php
session_start();

$erro = "";
$emailDigitado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $senha = $_POST["senha"];

    $emailDigitado = $email;

    if (empty($email) || empty($senha)) {
        $erro = "Preencha todos os campos.";
    } 
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = "Email inválido.";
    } 
    else {
        // Login simulado
        $emailCorreto = "teste@email.com";
        $senhaCorreta = "123456";

        if ($email === $emailCorreto && $senha === $senhaCorreta) {

            // 🔥 ESSA PARTE RESOLVE TUDO
            $_SESSION["logado"] = true;

            header("Location: feed.php");
            exit();

        } else {
            $erro = "Email ou senha incorretos.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login - JagTalk</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body style="display:flex; justify-content:center; align-items:center; height:100vh;">

    <div style="background:white; padding:40px; border-radius:16px; width:350px; box-shadow:0 10px 30px rgba(0,0,0,0.1);">

        <h2 style="margin-bottom:20px;">Entrar no JagTalk</h2>

        <?php if ($erro != ""): ?>
            <div style="color:red; margin-bottom:15px;">
                <?php echo $erro; ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <input 
                type="text" 
                name="email" 
                placeholder="Email"
                value="<?php echo $emailDigitado; ?>"
                style="width:100%; padding:12px; margin-bottom:15px; border-radius:10px; border:1px solid #ccc;"
            >

            <input 
                type="password" 
                name="senha" 
                placeholder="Senha"
                style="width:100%; padding:12px; margin-bottom:20px; border-radius:10px; border:1px solid #ccc;"
            >

            <button 
                type="submit"
                style="width:100%; padding:12px; background:#ff7a00; color:white; border:none; border-radius:10px; cursor:pointer;"
            >
                Entrar
            </button>

        </form>

        <p style="margin-top:15px; text-align:center;">
            Não tem conta? 
            <a href="cadastro.php">Cadastre-se</a>
        </p>

    </div>

</body>
</html>