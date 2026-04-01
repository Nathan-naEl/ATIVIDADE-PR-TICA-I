<?php
$erro = "";
$sucesso = "";

$nome = "";
$username = "";
$email = "";
$data = "";
$genero = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $username = $_POST["username"];
    $email = $_POST["email"];
    $senha = $_POST["senha"];
    $confirmar = $_POST["confirmar"];
    $data = $_POST["data"];
    $genero = $_POST["genero"];

    // Validações

    if (empty($nome) || empty($username) || empty($email) || empty($senha) || empty($confirmar) || empty($data) || empty($genero)) {
        $erro = "Preencha todos os campos.";
    }

    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = "Email inválido.";
    }

    elseif (strlen($senha) < 6) {
        $erro = "A senha deve ter no mínimo 6 caracteres.";
    }

    elseif (!preg_match('/[A-Z]/', $senha)) {
        $erro = "A senha deve conter pelo menos uma letra maiúscula.";
    }

    elseif (!preg_match('/[0-9]/', $senha)) {
        $erro = "A senha deve conter pelo menos um número.";
    }

    elseif ($senha !== $confirmar) {
        $erro = "As senhas não coincidem.";
    }

    else {
        // Simulação de cadastro
        $sucesso = "Conta criada com sucesso! Redirecionando para login...";

        header("refresh:2;url=index.php");
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro - JagTalk</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body style="display:flex; justify-content:center; align-items:center; min-height:100vh;">

    <div style="background:white; padding:40px; border-radius:16px; width:400px; box-shadow:0 10px 30px rgba(0,0,0,0.1);">

        <h2 style="margin-bottom:20px;">Criar conta no JagTalk</h2>

        <?php if ($erro != ""): ?>
            <div style="color:red; margin-bottom:15px;">
                <?php echo $erro; ?>
            </div>
        <?php endif; ?>

        <?php if ($sucesso != ""): ?>
            <div style="color:green; margin-bottom:15px;">
                <?php echo $sucesso; ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <input type="text" name="nome" placeholder="Nome completo"
            value="<?php echo $nome; ?>"
            style="width:100%; padding:12px; margin-bottom:12px; border-radius:10px; border:1px solid #ccc;">

            <input type="text" name="username" placeholder="Usuário"
            value="<?php echo $username; ?>"
            style="width:100%; padding:12px; margin-bottom:12px; border-radius:10px; border:1px solid #ccc;">

            <input type="text" name="email" placeholder="Email"
            value="<?php echo $email; ?>"
            style="width:100%; padding:12px; margin-bottom:12px; border-radius:10px; border:1px solid #ccc;">

            <input type="password" name="senha" placeholder="Senha"
            style="width:100%; padding:12px; margin-bottom:12px; border-radius:10px; border:1px solid #ccc;">

            <input type="password" name="confirmar" placeholder="Confirmar senha"
            style="width:100%; padding:12px; margin-bottom:12px; border-radius:10px; border:1px solid #ccc;">

            <input type="date" name="data"
            value="<?php echo $data; ?>"
            style="width:100%; padding:12px; margin-bottom:12px; border-radius:10px; border:1px solid #ccc;">

            <select name="genero"
            style="width:100%; padding:12px; margin-bottom:20px; border-radius:10px; border:1px solid #ccc;">
                <option value="">Selecione o gênero</option>
                <option value="masculino" <?php if($genero=="masculino") echo "selected"; ?>>Masculino</option>
                <option value="feminino" <?php if($genero=="feminino") echo "selected"; ?>>Feminino</option>
                <option value="outro" <?php if($genero=="outro") echo "selected"; ?>>Outro</option>
            </select>

            <button type="submit"
            style="width:100%; padding:12px; background:#ff7a00; color:white; border:none; border-radius:10px; cursor:pointer;">
                Cadastrar
            </button>

        </form>

        <p style="margin-top:15px; text-align:center;">
            Já tem conta? <a href="index.php">Entrar</a>
        </p>

    </div>

</body>
</html>