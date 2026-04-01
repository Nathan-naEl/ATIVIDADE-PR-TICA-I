<?php
session_start();

if (!isset($_SESSION["logado"])) {
    header("Location: index.php");
    exit();
}

if (!isset($_SESSION["posts"])) {
    $_SESSION["posts"] = [];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $texto = trim($_POST["post"]);

    if (!empty($texto)) {
        array_unshift($_SESSION["posts"], $texto);
    }

    header("Location: feed.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>JagTalk</title>
<link rel="stylesheet" href="css/estilo.css">
</head>

<body>

<aside class="axis">
    <div class="logo-box">
        <img src="img/logo.png" class="logo" height="55">
    </div>

    <nav class="nav-core">
        <button class="nav-item active">🏠 <span>Início</span></button>
        <button class="nav-item">🔎 <span>Pesquisa</span></button>
        <button class="nav-item">➕ <span>Postar</span></button>
        <button class="nav-item">👤 <span>Perfil</span></button>
    </nav>
</aside>

<main class="stream">

<header class="identity">
    <img src="img/natcamargos.jpeg" class="avatar-lg">

    <div class="meta">
        <label class="display-name">Natanael Camargos</label>
        <label class="handle">@natcamargos</label>
    </div>

    <a href="index.php">
        <button class="ghost-btn">Sair</button>
    </a>
</header>

<section class="composer">
    <form method="POST">
        <input type="text" name="post" placeholder="Compartilhe algo...">
        <button type="submit">Postar</button>
    </form>
</section>

<section class="flow">

<?php foreach ($_SESSION["posts"] as $p): ?>
<div class="node">
    <div class="node-head">
        <img src="img/natcamargos.jpeg" class="avatar-sm">
        <div>
            <label class="display-name">Natanael Camargos</label>
            <label class="handle">@natcamargos</label>
        </div>
    </div>

    <label class="content-text">
        <?php echo htmlspecialchars($p); ?>
    </label>

    <div class="node-actions">

        <button class="action" onclick="curtir(this)">
            <svg viewBox="0 0 24 24">
                <path d="M12 21s-7-4.5-7-10a4 4 0 017-2 4 4 0 017 2c0 5.5-7 10-7 10z"/>
            </svg>
            <span>0</span>
        </button>

        <button class="action">
            <svg viewBox="0 0 24 24">
                <path d="M21 15a4 4 0 01-4 4H8l-5 3V7a4 4 0 014-4h10a4 4 0 014 4z"/>
            </svg>
            <span>Comentar</span>
        </button>

        <button class="action">
            <svg viewBox="0 0 24 24">
                <circle cx="18" cy="5" r="3"/>
                <circle cx="6" cy="12" r="3"/>
                <circle cx="18" cy="19" r="3"/>
                <line x1="8.5" y1="13.5" x2="15.5" y2="17.5"/>
                <line x1="15.5" y1="6.5" x2="8.5" y2="10.5"/>
            </svg>
            <span>Compartilhar</span>
        </button>

    </div>
</div>
<?php endforeach; ?>

<div class="node">
    <div class="node-head">
        <img src="img/malu.png" class="avatar-sm">
        <div>
            <label class="display-name">Maria Laura</label>
            <label class="handle">@malu</label>
        </div>
    </div>

    <label class="content-text">
        O Natanael merece total por este trabalho!
    </label>

    <div class="node-actions">

        <button class="action" onclick="curtir(this)">
            <svg viewBox="0 0 24 24">
                <path d="M12 21s-7-4.5-7-10a4 4 0 017-2 4 4 0 017 2c0 5.5-7 10-7 10z"/>
            </svg>
            <span>28</span>
        </button>

        <button class="action">
            <svg viewBox="0 0 24 24">
                <path d="M21 15a4 4 0 01-4 4H8l-5 3V7a4 4 0 014-4h10a4 4 0 014 4z"/>
            </svg>
            <span>Comentar</span>
        </button>

        <button class="action">
            <svg viewBox="0 0 24 24">
                <circle cx="18" cy="5" r="3"/>
                <circle cx="6" cy="12" r="3"/>
                <circle cx="18" cy="19" r="3"/>
                <line x1="8.5" y1="13.5" x2="15.5" y2="17.5"/>
                <line x1="15.5" y1="6.5" x2="8.5" y2="10.5"/>
            </svg>
            <span>Compartilhar</span>
        </button>

    </div>
</div>

</section>

</main>

<script>
function curtir(btn){
    let span = btn.querySelector("span");
    span.innerText = parseInt(span.innerText) + 1;
}
</script>

</body>
</html>