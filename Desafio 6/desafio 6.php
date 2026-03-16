<?php
// ============================================================
//  Arquivo  : funcionalidade.php
//  Local    : htdocs/Exerfunc/funcionalidade.php
//  Assunto  : Exercício de Funções PHP – 4 Níveis
// ============================================================

// ============================================================
// NÍVEL 1 – SEM RETORNO / SEM PARÂMETRO
// ============================================================
function exibirCabecalho() {
    echo "<h1>Sistema de Gestão Escolar</h1>";
}
function exibirLog() {
    echo "Log: O sistema iniciou com sucesso em: " . date('d/m/Y');
}
function exibirDivisor() {
    echo str_repeat("-", 50);
}
function exibirCopyright() {
    echo "&copy; 2024 - Desenvolvido por [Seu Nome]";
}

// ============================================================
// NÍVEL 2 – SEM RETORNO / COM PARÂMETROS
// ============================================================
function exibirSaudacao($nome) {
    echo "Olá, <strong>$nome</strong>, seja bem-vindo ao painel!";
}
function exibirAreaTriangulo($base, $altura) {
    $area = ($base * $altura) / 2;
    echo "A área do triângulo é: <strong>$area</strong>";
}
function exibirMoeda($valor) {
    $formatado = number_format($valor, 2, ',', '.');
    echo "Valor: <strong>R$ $formatado</strong>";
}
function exibirListaCompras($itens) {
    echo "<ul class='lista-compras'>";
    foreach ($itens as $item) {
        echo "<li>$item</li>";
    }
    echo "</ul>";
}

// ============================================================
// NÍVEL 3 – COM RETORNO / SEM PARÂMETRO
// ============================================================
function obterVersao() {
    return "v1.0.2";
}
function gerarCupom() {
    return rand(1000, 9999);
}
function verificarConexao() {
    $conexao = true;
    return $conexao;
}
function obterFusoHorario() {
    return date_default_timezone_get();
}

// ============================================================
// NÍVEL 4 – COM RETORNO / COM PARÂMETROS
// ============================================================
function calcularIdade($anoNascimento) {
    return (int) date('Y') - $anoNascimento;
}
function aplicarDesconto($preco, $percentual) {
    return $preco - ($preco * ($percentual / 100));
}
function validarEmail($email) {
    return str_contains($email, '@');
}
function celsiusParaFahrenheit($celsius) {
    return ($celsius * 9 / 5) + 32;
}

// ── Pre-compute values for modal use ──
$versao      = obterVersao();
$cupom       = gerarCupom();
$fuso        = obterFusoHorario();
$idade       = calcularIdade(2000);
$precoFinal  = number_format(aplicarDesconto(200, 15), 2, ',', '.');
$emailTeste  = "aluno@escola.com.br";
$emailValido = validarEmail($emailTeste) ? "válido ✓" : "inválido ✗";
$fahrenheit  = celsiusParaFahrenheit(100);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício de Funções PHP</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg:      #0d0f14;
            --card:    #181c27;
            --border:  #252a38;
            --a1:      #4f8ef7;
            --a2:      #1de9b6;
            --a3:      #f7c948;
            --a4:      #f7604f;
            --text:    #e8ecf5;
            --muted:   #6b7490;
            --tag-bg:  #1e2336;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Syne', sans-serif;
            padding-bottom: 80px;
            overflow-x: hidden;
        }

        /* ── HEADER ── */
        .site-header {
            position: relative;
            padding: 70px 40px 50px;
            text-align: center;
            overflow: hidden;
        }
        .site-header::before {
            content:'';
            position:absolute; inset:0;
            background:
                radial-gradient(ellipse 80% 60% at 50% -10%, #1a2d5a88, transparent),
                radial-gradient(ellipse 40% 40% at 80% 80%, #0e3a3088, transparent);
            pointer-events:none;
        }
        .header-badge {
            display:inline-block;
            font-family:'JetBrains Mono',monospace;
            font-size:.72rem; letter-spacing:.18em;
            color:var(--a2);
            background:#0e2e2688;
            border:1px solid #1de9b63a;
            padding:5px 16px; border-radius:999px;
            margin-bottom:22px;
            animation:fadeDown .6s ease both;
        }
        .site-header h1 {
            font-size:clamp(1.8rem,5vw,3.2rem);
            font-weight:800; line-height:1.1; letter-spacing:-.02em;
            animation:fadeDown .7s .1s ease both;
        }
        .site-header p {
            margin-top:14px; color:var(--muted); font-size:.95rem;
            animation:fadeDown .7s .2s ease both;
        }
        .header-line {
            width:60px; height:3px;
            background:linear-gradient(90deg,var(--a1),var(--a2));
            border-radius:99px; margin:28px auto 0;
            animation:fadeDown .7s .3s ease both;
        }
        .click-hint {
            margin-top:12px;
            font-family:'JetBrains Mono',monospace;
            font-size:.72rem; color:var(--muted);
            opacity:.7;
            animation:fadeDown .7s .4s ease both;
        }
        .click-hint span { color:var(--a1); }

        /* ── CONTAINER ── */
        .container { max-width:1100px; margin:0 auto; padding:0 24px; }

        /* ── LEVEL SECTION ── */
        .level-section { margin-top:56px; animation:fadeUp .6s ease both; }
        .level-section:nth-child(1){animation-delay:.1s}
        .level-section:nth-child(2){animation-delay:.2s}
        .level-section:nth-child(3){animation-delay:.3s}
        .level-section:nth-child(4){animation-delay:.4s}

        .level-header {
            display:flex; align-items:center; gap:16px;
            margin-bottom:28px; flex-wrap:wrap;
        }
        .level-badge {
            font-family:'JetBrains Mono',monospace;
            font-size:.7rem; font-weight:500; letter-spacing:.1em;
            padding:5px 12px; border-radius:6px; white-space:nowrap;
        }
        .level-1 .level-badge { background:#1a2d5a; color:var(--a1); border:1px solid #4f8ef740; }
        .level-2 .level-badge { background:#0e2e26; color:var(--a2); border:1px solid #1de9b640; }
        .level-3 .level-badge { background:#2e2a12; color:var(--a3); border:1px solid #f7c94840; }
        .level-4 .level-badge { background:#2e1a18; color:var(--a4); border:1px solid #f7604f40; }
        .level-title  { font-size:1.1rem; font-weight:700; }
        .level-divider{ flex:1; height:1px; background:var(--border); min-width:20px; }
        .level-subtitle{ font-family:'JetBrains Mono',monospace; font-size:.72rem; color:var(--muted); }

        /* ── CARDS GRID ── */
        .cards-grid {
            display:grid;
            grid-template-columns:repeat(auto-fill,minmax(230px,1fr));
            gap:16px;
        }
        .card {
            background:var(--card);
            border:1px solid var(--border);
            border-radius:14px;
            padding:24px 22px;
            position:relative; overflow:hidden;
            cursor:pointer;
            transition:transform .22s, border-color .22s, box-shadow .22s;
            user-select:none;
        }
        .card:hover { transform:translateY(-5px); }
        .level-1 .card:hover { border-color:#4f8ef760; box-shadow:0 16px 36px #4f8ef71a; }
        .level-2 .card:hover { border-color:#1de9b660; box-shadow:0 16px 36px #1de9b71a; }
        .level-3 .card:hover { border-color:#f7c94860; box-shadow:0 16px 36px #f7c9481a; }
        .level-4 .card:hover { border-color:#f7604f60; box-shadow:0 16px 36px #f7604f1a; }
        .card::before {
            content:''; position:absolute;
            top:-30px; right:-30px;
            width:80px; height:80px;
            border-radius:50%; opacity:.12;
        }
        .level-1 .card::before { background:var(--a1); }
        .level-2 .card::before { background:var(--a2); }
        .level-3 .card::before { background:var(--a3); }
        .level-4 .card::before { background:var(--a4); }

        .card-num {
            font-family:'JetBrains Mono',monospace;
            font-size:.68rem; letter-spacing:.1em;
            margin-bottom:10px; opacity:.5;
        }
        .level-1 .card-num { color:var(--a1); }
        .level-2 .card-num { color:var(--a2); }
        .level-3 .card-num { color:var(--a3); }
        .level-4 .card-num { color:var(--a4); }

        .card-title {
            font-size:.78rem; font-weight:700;
            letter-spacing:.04em; color:var(--muted);
            text-transform:uppercase; margin-bottom:16px;
        }
        .card-output {
            font-family:'JetBrains Mono',monospace;
            font-size:.83rem; color:var(--text); line-height:1.7;
        }
        .result-tag {
            display:inline-flex; align-items:center; gap:8px;
            background:var(--tag-bg); border:1px solid var(--border);
            border-radius:8px; padding:8px 14px;
            font-size:.82rem; font-family:'JetBrains Mono',monospace;
            flex-wrap:wrap;
        }
        .dot {
            width:7px; height:7px;
            border-radius:50%; flex-shrink:0;
        }
        .dot-blue  { background:var(--a1); }
        .dot-green { background:var(--a2); }
        .dot-yellow{ background:var(--a3); }
        .dot-red   { background:var(--a4); }

        .lista-compras { list-style:none; display:flex; flex-direction:column; gap:7px; margin-top:4px; }
        .lista-compras li { display:flex; align-items:center; gap:10px; font-size:.82rem; font-family:'JetBrains Mono',monospace; }
        .lista-compras li::before { content:'▸'; color:var(--a2); font-size:.75rem; }

        .status-ok {
            display:inline-flex; align-items:center; gap:8px;
            background:#0e2e26; color:var(--a2);
            border:1px solid #1de9b740;
            padding:6px 14px; border-radius:999px;
            font-size:.8rem; font-family:'JetBrains Mono',monospace;
        }
        .status-pulse {
            width:7px; height:7px; background:var(--a2);
            border-radius:50%; animation:pulse 1.5s infinite;
        }

        /* ── CLICK HINT on card ── */
        .card-hint {
            position:absolute; bottom:12px; right:14px;
            font-family:'JetBrains Mono',monospace;
            font-size:.62rem; opacity:.35;
            transition:opacity .2s;
        }
        .card:hover .card-hint { opacity:.7; }
        .level-1 .card-hint { color:var(--a1); }
        .level-2 .card-hint { color:var(--a2); }
        .level-3 .card-hint { color:var(--a3); }
        .level-4 .card-hint { color:var(--a4); }

        /* ════════════════════════════════════
           MODAL OVERLAY
        ════════════════════════════════════ */
        .modal-overlay {
            display:none;
            position:fixed; inset:0; z-index:999;
            background:rgba(8,10,15,.82);
            backdrop-filter:blur(6px);
            align-items:center; justify-content:center;
            padding:24px;
            animation:fadeIn .18s ease;
        }
        .modal-overlay.open { display:flex; }

        .modal {
            background:#13161e;
            border:1px solid var(--border);
            border-radius:20px;
            width:100%; max-width:640px;
            max-height:88vh;
            overflow-y:auto;
            padding:36px 36px 30px;
            position:relative;
            animation:slideUp .22s ease;
        }

        .modal-close {
            position:absolute; top:16px; right:18px;
            background:none; border:none;
            color:var(--muted); font-size:1.4rem;
            cursor:pointer; line-height:1;
            transition:color .15s;
            padding:4px 8px; border-radius:6px;
        }
        .modal-close:hover { color:var(--text); background:#252a38; }

        .modal-level-badge {
            font-family:'JetBrains Mono',monospace;
            font-size:.68rem; letter-spacing:.12em;
            padding:4px 12px; border-radius:5px;
            display:inline-block; margin-bottom:14px;
        }
        .modal-title {
            font-size:1.35rem; font-weight:800;
            margin-bottom:8px; letter-spacing:-.01em;
        }
        .modal-desc {
            color:var(--muted); font-size:.9rem; line-height:1.65;
            margin-bottom:24px;
        }

        /* code block */
        .code-block {
            background:#0d1117;
            border:1px solid #2a3040;
            border-radius:10px;
            padding:20px 22px;
            font-family:'JetBrains Mono',monospace;
            font-size:.8rem; line-height:1.75;
            overflow-x:auto;
            margin-bottom:20px;
            position:relative;
        }
        .code-label {
            position:absolute; top:10px; right:14px;
            font-family:'JetBrains Mono',monospace;
            font-size:.6rem; letter-spacing:.12em;
            opacity:.4; text-transform:uppercase;
        }
        .kw  { color:#c792ea; }  /* keyword  */
        .fn  { color:#82aaff; }  /* function */
        .str { color:#c3e88d; }  /* string   */
        .num { color:#f78c6c; }  /* number   */
        .cmt { color:#546e7a; font-style:italic; }  /* comment  */
        .var { color:#eeffff; }  /* variable */
        .op  { color:#89ddff; }  /* operator */

        /* output block */
        .output-block {
            background:#111827;
            border:1px solid #1e2a3a;
            border-left:3px solid;
            border-radius:10px;
            padding:16px 20px;
            font-family:'JetBrains Mono',monospace;
            font-size:.82rem; line-height:1.7;
            margin-bottom:20px;
        }
        .output-label {
            font-size:.65rem; letter-spacing:.15em;
            text-transform:uppercase; opacity:.5;
            margin-bottom:8px;
            font-family:'JetBrains Mono',monospace;
        }

        .modal-tags {
            display:flex; gap:8px; flex-wrap:wrap;
            margin-top:4px;
        }
        .mtag {
            font-family:'JetBrains Mono',monospace;
            font-size:.68rem; padding:4px 10px;
            border-radius:5px; letter-spacing:.05em;
        }

        /* ── FOOTER ── */
        .site-footer {
            margin-top:80px;
            border-top:1px solid var(--border);
            padding:32px 40px;
            text-align:center;
            color:var(--muted);
            font-size:.82rem;
            font-family:'JetBrains Mono',monospace;
        }
        .site-footer span { color:var(--a1); }

        /* ── ANIMATIONS ── */
        @keyframes fadeDown { from{opacity:0;transform:translateY(-18px)} to{opacity:1;transform:translateY(0)} }
        @keyframes fadeUp   { from{opacity:0;transform:translateY(24px)}  to{opacity:1;transform:translateY(0)} }
        @keyframes fadeIn   { from{opacity:0} to{opacity:1} }
        @keyframes slideUp  { from{opacity:0;transform:translateY(30px)} to{opacity:1;transform:translateY(0)} }
        @keyframes pulse    { 0%,100%{opacity:1} 50%{opacity:.3} }
    </style>
</head>
<body>

<!-- ════════ HEADER ════════ -->
<header class="site-header">
    <div class="header-badge">PHP &nbsp;·&nbsp; EXERCÍCIO DE FUNÇÕES</div>
    <h1>Sistema de Gestão Escolar</h1>
    <p>Demonstração prática dos 4 níveis de funções em PHP</p>
    <div class="header-line"></div>
    <p class="click-hint">&#9654; Clique em qualquer <span>card</span> para ver o exemplo detalhado</p>
</header>

<div class="container">

    <!-- ═══════════ NÍVEL 1 ═══════════ -->
    <section class="level-section level-1">
        <div class="level-header">
            <span class="level-badge">NÍVEL 01</span>
            <h2 class="level-title">Sem Retorno &middot; Sem Parâmetro</h2>
            <div class="level-divider"></div>
            <span class="level-subtitle">4 funções</span>
        </div>
        <div class="cards-grid">

            <div class="card" onclick="openModal('n1f1')">
                <div class="card-num">// func 01</div>
                <div class="card-title">Mensagem de Boas-Vindas</div>
                <div class="card-output">
                    <div class="result-tag"><span class="dot dot-blue"></span>Sistema de Gestão Escolar</div>
                </div>
                <div class="card-hint">ver exemplo →</div>
            </div>

            <div class="card" onclick="openModal('n1f2')">
                <div class="card-num">// func 02</div>
                <div class="card-title">Log Simples</div>
                <div class="card-output">
                    <div class="result-tag"><span class="dot dot-blue"></span><?php exibirLog(); ?></div>
                </div>
                <div class="card-hint">ver exemplo →</div>
            </div>

            <div class="card" onclick="openModal('n1f3')">
                <div class="card-num">// func 03</div>
                <div class="card-title">Divisor Visual</div>
                <div class="card-output">
                    <div class="result-tag" style="font-size:.7rem;word-break:break-all;"><span class="dot dot-blue"></span><?php exibirDivisor(); ?></div>
                </div>
                <div class="card-hint">ver exemplo →</div>
            </div>

            <div class="card" onclick="openModal('n1f4')">
                <div class="card-num">// func 04</div>
                <div class="card-title">Rodapé Fixo</div>
                <div class="card-output">
                    <div class="result-tag"><span class="dot dot-blue"></span><?php exibirCopyright(); ?></div>
                </div>
                <div class="card-hint">ver exemplo →</div>
            </div>

        </div>
    </section>

    <!-- ═══════════ NÍVEL 2 ═══════════ -->
    <section class="level-section level-2">
        <div class="level-header">
            <span class="level-badge">NÍVEL 02</span>
            <h2 class="level-title">Sem Retorno &middot; Com Parâmetros</h2>
            <div class="level-divider"></div>
            <span class="level-subtitle">4 funções</span>
        </div>
        <div class="cards-grid">

            <div class="card" onclick="openModal('n2f1')">
                <div class="card-num">// func 01</div>
                <div class="card-title">Saudação Personalizada</div>
                <div class="card-output">
                    <div class="result-tag"><span class="dot dot-green"></span><?php exibirSaudacao("Maria"); ?></div>
                </div>
                <div class="card-hint">ver exemplo →</div>
            </div>

            <div class="card" onclick="openModal('n2f2')">
                <div class="card-num">// func 02</div>
                <div class="card-title">Cálculo de Área</div>
                <div class="card-output">
                    <div class="result-tag"><span class="dot dot-green"></span><?php exibirAreaTriangulo(8, 5); ?></div>
                </div>
                <div class="card-hint">ver exemplo →</div>
            </div>

            <div class="card" onclick="openModal('n2f3')">
                <div class="card-num">// func 03</div>
                <div class="card-title">Formatação de Moeda</div>
                <div class="card-output">
                    <div class="result-tag"><span class="dot dot-green"></span><?php exibirMoeda(1500); ?></div>
                </div>
                <div class="card-hint">ver exemplo →</div>
            </div>

            <div class="card" onclick="openModal('n2f4')">
                <div class="card-num">// func 04</div>
                <div class="card-title">Lista de Compras</div>
                <div class="card-output">
                    <?php $compras = ["Arroz","Feijão","Macarrão","Óleo","Sal"]; exibirListaCompras($compras); ?>
                </div>
                <div class="card-hint">ver exemplo →</div>
            </div>

        </div>
    </section>

    <!-- ═══════════ NÍVEL 3 ═══════════ -->
    <section class="level-section level-3">
        <div class="level-header">
            <span class="level-badge">NÍVEL 03</span>
            <h2 class="level-title">Com Retorno &middot; Sem Parâmetro</h2>
            <div class="level-divider"></div>
            <span class="level-subtitle">4 funções</span>
        </div>
        <div class="cards-grid">

            <div class="card" onclick="openModal('n3f1')">
                <div class="card-num">// func 01</div>
                <div class="card-title">Versão do Sistema</div>
                <div class="card-output">
                    <div class="result-tag"><span class="dot dot-yellow"></span>Versão: <strong><?= $versao ?></strong></div>
                </div>
                <div class="card-hint">ver exemplo →</div>
            </div>

            <div class="card" onclick="openModal('n3f2')">
                <div class="card-num">// func 02</div>
                <div class="card-title">Gerador de Cupom</div>
                <div class="card-output">
                    <div class="result-tag"><span class="dot dot-yellow"></span>Cupom: <strong>#<?= $cupom ?></strong></div>
                </div>
                <div class="card-hint">ver exemplo →</div>
            </div>

            <div class="card" onclick="openModal('n3f3')">
                <div class="card-num">// func 03</div>
                <div class="card-title">Status do Banco</div>
                <div class="card-output">
                    <span class="status-ok"><span class="status-pulse"></span>Conectado</span>
                </div>
                <div class="card-hint">ver exemplo →</div>
            </div>

            <div class="card" onclick="openModal('n3f4')">
                <div class="card-num">// func 04</div>
                <div class="card-title">Fuso Horário</div>
                <div class="card-output">
                    <div class="result-tag"><span class="dot dot-yellow"></span><?= $fuso !== '' ? $fuso : 'UTC' ?></div>
                </div>
                <div class="card-hint">ver exemplo →</div>
            </div>

        </div>
    </section>

    <!-- ═══════════ NÍVEL 4 ═══════════ -->
    <section class="level-section level-4">
        <div class="level-header">
            <span class="level-badge">NÍVEL 04</span>
            <h2 class="level-title">Com Retorno &middot; Com Parâmetros</h2>
            <div class="level-divider"></div>
            <span class="level-subtitle">4 funções</span>
        </div>
        <div class="cards-grid">

            <div class="card" onclick="openModal('n4f1')">
                <div class="card-num">// func 01</div>
                <div class="card-title">Verificação de Idade</div>
                <div class="card-output">
                    <div class="result-tag"><span class="dot dot-red"></span>Você tem <strong><?= $idade ?> anos</strong></div>
                </div>
                <div class="card-hint">ver exemplo →</div>
            </div>

            <div class="card" onclick="openModal('n4f2')">
                <div class="card-num">// func 02</div>
                <div class="card-title">Calculadora de Desconto</div>
                <div class="card-output">
                    <div class="result-tag"><span class="dot dot-red"></span>R$&nbsp;200,00 &minus;15% = <strong>R$ <?= $precoFinal ?></strong></div>
                </div>
                <div class="card-hint">ver exemplo →</div>
            </div>

            <div class="card" onclick="openModal('n4f3')">
                <div class="card-num">// func 03</div>
                <div class="card-title">Validação de E-mail</div>
                <div class="card-output">
                    <div class="result-tag"><span class="dot dot-red"></span><?= $emailTeste ?> &rarr; <strong style="color:var(--a2)"><?= $emailValido ?></strong></div>
                </div>
                <div class="card-hint">ver exemplo →</div>
            </div>

            <div class="card" onclick="openModal('n4f4')">
                <div class="card-num">// func 04</div>
                <div class="card-title">Conversão de Temperatura</div>
                <div class="card-output">
                    <div class="result-tag"><span class="dot dot-red"></span>100°C = <strong><?= $fahrenheit ?>°F</strong></div>
                </div>
                <div class="card-hint">ver exemplo →</div>
            </div>

        </div>
    </section>

</div><!-- /container -->

<footer class="site-footer">
    <span>&copy; 2024</span> &mdash; Desenvolvido por [Seu Nome] &mdash; PHP <?= phpversion() ?>
</footer>

<!-- ════════════════════════════════════
     MODAL OVERLAY
════════════════════════════════════ -->
<div class="modal-overlay" id="modalOverlay" onclick="closeOnBg(event)">
    <div class="modal" id="modalBox">
        <button class="modal-close" onclick="closeModal()">&#10005;</button>
        <div id="modalContent"></div>
    </div>
</div>

<?php
// ── Modal data (PHP → JS) ──
$modals = [

// ─────────── NÍVEL 1 ───────────
'n1f1' => [
    'level'  => 'NÍVEL 01',
    'color'  => '#4f8ef7',
    'bg'     => '#1a2d5a',
    'title'  => 'exibirCabecalho()',
    'desc'   => 'Função sem retorno e sem parâmetros. Exibe diretamente na tela um título HTML com o nome do sistema usando echo.',
    'code'   =>
'<span class="kw">function</span> <span class="fn">exibirCabecalho</span>() {
    <span class="kw">echo</span> <span class="str">"&lt;h1&gt;Sistema de Gestão Escolar&lt;/h1&gt;"</span>;
}

<span class="cmt">// Chamada da função:</span>
<span class="fn">exibirCabecalho</span>();',
    'output' => '<h1 style="font-size:1.4rem;font-weight:800;margin:0">Sistema de Gestão Escolar</h1>',
    'tags'   => ['void','sem parâmetro','echo','HTML'],
],

'n1f2' => [
    'level'  => 'NÍVEL 01',
    'color'  => '#4f8ef7',
    'bg'     => '#1a2d5a',
    'title'  => 'exibirLog()',
    'desc'   => 'Imprime na tela uma mensagem de log com a data atual do servidor usando a função nativa date().',
    'code'   =>
'<span class="kw">function</span> <span class="fn">exibirLog</span>() {
    <span class="kw">echo</span> <span class="str">"Log: O sistema iniciou com sucesso em: "</span>
         . <span class="fn">date</span>(<span class="str">\'d/m/Y\'</span>);
}

<span class="fn">exibirLog</span>();',
    'output' => 'Log: O sistema iniciou com sucesso em: ' . date('d/m/Y'),
    'tags'   => ['void','date()','log','echo'],
],

'n1f3' => [
    'level'  => 'NÍVEL 01',
    'color'  => '#4f8ef7',
    'bg'     => '#1a2d5a',
    'title'  => 'exibirDivisor()',
    'desc'   => 'Gera uma linha visual de 50 hifens usando str_repeat(), útil para separar seções na saída do sistema.',
    'code'   =>
'<span class="kw">function</span> <span class="fn">exibirDivisor</span>() {
    <span class="kw">echo</span> <span class="fn">str_repeat</span>(<span class="str">"-"</span>, <span class="num">50</span>);
}

<span class="fn">exibirDivisor</span>();',
    'output' => str_repeat("-", 50),
    'tags'   => ['void','str_repeat()','separador visual'],
],

'n1f4' => [
    'level'  => 'NÍVEL 01',
    'color'  => '#4f8ef7',
    'bg'     => '#1a2d5a',
    'title'  => 'exibirCopyright()',
    'desc'   => 'Exibe um rodapé fixo com o símbolo de copyright, o ano e o nome do desenvolvedor.',
    'code'   =>
'<span class="kw">function</span> <span class="fn">exibirCopyright</span>() {
    <span class="kw">echo</span> <span class="str">"© 2024 - Desenvolvido por [Seu Nome]"</span>;
}

<span class="fn">exibirCopyright</span>();',
    'output' => '© 2024 - Desenvolvido por [Seu Nome]',
    'tags'   => ['void','rodapé','copyright'],
],

// ─────────── NÍVEL 2 ───────────
'n2f1' => [
    'level'  => 'NÍVEL 02',
    'color'  => '#1de9b6',
    'bg'     => '#0e2e26',
    'title'  => 'exibirSaudacao($nome)',
    'desc'   => 'Recebe o nome do usuário como parâmetro e imprime uma mensagem de boas-vindas personalizada diretamente com echo.',
    'code'   =>
'<span class="kw">function</span> <span class="fn">exibirSaudacao</span>(<span class="var">$nome</span>) {
    <span class="kw">echo</span> <span class="str">"Olá, <strong>$nome</strong>, seja bem-vindo ao painel!"</span>;
}

<span class="cmt">// Exemplos de chamada:</span>
<span class="fn">exibirSaudacao</span>(<span class="str">"Maria"</span>);
<span class="fn">exibirSaudacao</span>(<span class="str">"João"</span>);
<span class="fn">exibirSaudacao</span>(<span class="str">"Carlos"</span>);',
    'output' => 'Olá, <strong>Maria</strong>, seja bem-vindo ao painel!<br>Olá, <strong>João</strong>, seja bem-vindo ao painel!<br>Olá, <strong>Carlos</strong>, seja bem-vindo ao painel!',
    'tags'   => ['void','parâmetro $nome','interpolação'],
],

'n2f2' => [
    'level'  => 'NÍVEL 02',
    'color'  => '#1de9b6',
    'bg'     => '#0e2e26',
    'title'  => 'exibirAreaTriangulo($base, $altura)',
    'desc'   => 'Recebe base e altura de um triângulo, calcula a área pela fórmula (base × altura) ÷ 2 e exibe o resultado com echo.',
    'code'   =>
'<span class="kw">function</span> <span class="fn">exibirAreaTriangulo</span>(<span class="var">$base</span>, <span class="var">$altura</span>) {
    <span class="var">$area</span> <span class="op">=</span> (<span class="var">$base</span> <span class="op">*</span> <span class="var">$altura</span>) <span class="op">/</span> <span class="num">2</span>;
    <span class="kw">echo</span> <span class="str">"A área do triângulo é: <strong>$area</strong>"</span>;
}

<span class="fn">exibirAreaTriangulo</span>(<span class="num">8</span>, <span class="num">5</span>);
<span class="cmt">// base=8, altura=5 → (8×5)/2 = 20</span>',
    'output' => 'A área do triângulo é: <strong>20</strong>',
    'tags'   => ['void','2 parâmetros','cálculo','fórmula'],
],

'n2f3' => [
    'level'  => 'NÍVEL 02',
    'color'  => '#1de9b6',
    'bg'     => '#0e2e26',
    'title'  => 'exibirMoeda($valor)',
    'desc'   => 'Recebe um valor numérico e o exibe formatado como Real brasileiro usando number_format() com separador de milhar (.) e decimal (,).',
    'code'   =>
'<span class="kw">function</span> <span class="fn">exibirMoeda</span>(<span class="var">$valor</span>) {
    <span class="var">$formatado</span> <span class="op">=</span> <span class="fn">number_format</span>(<span class="var">$valor</span>, <span class="num">2</span>, <span class="str">","</span>, <span class="str">"."</span>);
    <span class="kw">echo</span> <span class="str">"Valor: <strong>R\$ $formatado</strong>"</span>;
}

<span class="fn">exibirMoeda</span>(<span class="num">1500</span>);    <span class="cmt">// R$ 1.500,00</span>
<span class="fn">exibirMoeda</span>(<span class="num">250.9</span>);  <span class="cmt">// R$ 250,90</span>',
    'output' => 'Valor: <strong>R$ 1.500,00</strong><br>Valor: <strong>R$ 250,90</strong>',
    'tags'   => ['void','number_format()','moeda','R$'],
],

'n2f4' => [
    'level'  => 'NÍVEL 02',
    'color'  => '#1de9b6',
    'bg'     => '#0e2e26',
    'title'  => 'exibirListaCompras($itens)',
    'desc'   => 'Recebe um array de itens e usa um foreach para imprimir cada um dentro de uma lista HTML <ul><li>.',
    'code'   =>
'<span class="kw">function</span> <span class="fn">exibirListaCompras</span>(<span class="var">$itens</span>) {
    <span class="kw">echo</span> <span class="str">"&lt;ul&gt;"</span>;
    <span class="kw">foreach</span> (<span class="var">$itens</span> <span class="kw">as</span> <span class="var">$item</span>) {
        <span class="kw">echo</span> <span class="str">"&lt;li&gt;$item&lt;/li&gt;"</span>;
    }
    <span class="kw">echo</span> <span class="str">"&lt;/ul&gt;"</span>;
}

<span class="var">$compras</span> <span class="op">=</span> [<span class="str">"Arroz"</span>, <span class="str">"Feijão"</span>, <span class="str">"Macarrão"</span>];
<span class="fn">exibirListaCompras</span>(<span class="var">$compras</span>);',
    'output' => '<ul style="margin:0;padding-left:20px;line-height:2">
                    <li>Arroz</li><li>Feijão</li>
                    <li>Macarrão</li><li>Óleo</li><li>Sal</li>
                 </ul>',
    'tags'   => ['void','array','foreach','HTML lista'],
],

// ─────────── NÍVEL 3 ───────────
'n3f1' => [
    'level'  => 'NÍVEL 03',
    'color'  => '#f7c948',
    'bg'     => '#2e2a12',
    'title'  => 'obterVersao()',
    'desc'   => 'Retorna (return) a string com a versão do sistema. O valor é armazenado em uma variável e depois exibido com echo.',
    'code'   =>
'<span class="kw">function</span> <span class="fn">obterVersao</span>() {
    <span class="kw">return</span> <span class="str">"v1.0.2"</span>;
}

<span class="cmt">// Armazena o retorno numa variável:</span>
<span class="var">$versao</span> <span class="op">=</span> <span class="fn">obterVersao</span>();
<span class="kw">echo</span> <span class="str">"Versão do sistema: <strong>$versao</strong>"</span>;',
    'output' => 'Versão do sistema: <strong>v1.0.2</strong>',
    'tags'   => ['return','string','sem parâmetro'],
],

'n3f2' => [
    'level'  => 'NÍVEL 03',
    'color'  => '#f7c948',
    'bg'     => '#2e2a12',
    'title'  => 'gerarCupom()',
    'desc'   => 'Usa rand() para gerar um número aleatório entre 1000 e 9999 e o retorna como código promocional.',
    'code'   =>
'<span class="kw">function</span> <span class="fn">gerarCupom</span>() {
    <span class="kw">return</span> <span class="fn">rand</span>(<span class="num">1000</span>, <span class="num">9999</span>);
}

<span class="var">$cupom</span> <span class="op">=</span> <span class="fn">gerarCupom</span>();
<span class="kw">echo</span> <span class="str">"Seu cupom promocional: #<strong>$cupom</strong>"</span>;',
    'output' => 'Seu cupom promocional: <strong>#' . $cupom . '</strong>',
    'tags'   => ['return','rand()','int','aleatório'],
],

'n3f3' => [
    'level'  => 'NÍVEL 03',
    'color'  => '#f7c948',
    'bg'     => '#2e2a12',
    'title'  => 'verificarConexao()',
    'desc'   => 'Retorna um booleano (true/false). O if fora da função interpreta o retorno e exibe a mensagem adequada.',
    'code'   =>
'<span class="kw">function</span> <span class="fn">verificarConexao</span>() {
    <span class="var">$conexao</span> <span class="op">=</span> <span class="kw">true</span>; <span class="cmt">// simulação</span>
    <span class="kw">return</span> <span class="var">$conexao</span>;
}

<span class="cmt">// Uso do retorno com if:</span>
<span class="kw">if</span> (<span class="fn">verificarConexao</span>()) {
    <span class="kw">echo</span> <span class="str">"Conectado"</span>;
} <span class="kw">else</span> {
    <span class="kw">echo</span> <span class="str">"Erro na conexão"</span>;
}',
    'output' => '<span style="color:#1de9b6;font-weight:700">● Conectado</span>',
    'tags'   => ['return','boolean','if/else','simulação'],
],

'n3f4' => [
    'level'  => 'NÍVEL 03',
    'color'  => '#f7c948',
    'bg'     => '#2e2a12',
    'title'  => 'obterFusoHorario()',
    'desc'   => 'Retorna o fuso horário configurado no servidor usando a função nativa date_default_timezone_get().',
    'code'   =>
'<span class="kw">function</span> <span class="fn">obterFusoHorario</span>() {
    <span class="kw">return</span> <span class="fn">date_default_timezone_get</span>();
}

<span class="var">$fuso</span> <span class="op">=</span> <span class="fn">obterFusoHorario</span>();
<span class="kw">echo</span> <span class="str">"Fuso horário: <strong>$fuso</strong>"</span>;',
    'output' => 'Fuso horário: <strong>' . ($fuso !== '' ? $fuso : 'UTC') . '</strong>',
    'tags'   => ['return','string','timezone','servidor'],
],

// ─────────── NÍVEL 4 ───────────
'n4f1' => [
    'level'  => 'NÍVEL 04',
    'color'  => '#f7604f',
    'bg'     => '#2e1a18',
    'title'  => 'calcularIdade($anoNascimento)',
    'desc'   => 'Recebe o ano de nascimento, subtrai do ano atual (obtido com date("Y")) e retorna a idade calculada.',
    'code'   =>
'<span class="kw">function</span> <span class="fn">calcularIdade</span>(<span class="var">$anoNascimento</span>) {
    <span class="var">$anoAtual</span> <span class="op">=</span> (<span class="kw">int</span>) <span class="fn">date</span>(<span class="str">\'Y\'</span>);
    <span class="kw">return</span> <span class="var">$anoAtual</span> <span class="op">-</span> <span class="var">$anoNascimento</span>;
}

<span class="var">$idade</span> <span class="op">=</span> <span class="fn">calcularIdade</span>(<span class="num">2000</span>);
<span class="kw">echo</span> <span class="str">"Você tem <strong>$idade</strong> anos"</span>;',
    'output' => 'Você tem <strong>' . $idade . ' anos</strong> (nascido em 2000)',
    'tags'   => ['return','int','parâmetro','date()'],
],

'n4f2' => [
    'level'  => 'NÍVEL 04',
    'color'  => '#f7604f',
    'bg'     => '#2e1a18',
    'title'  => 'aplicarDesconto($preco, $percentual)',
    'desc'   => 'Recebe o preço e a porcentagem de desconto. Calcula o valor do desconto e retorna o preço final reduzido.',
    'code'   =>
'<span class="kw">function</span> <span class="fn">aplicarDesconto</span>(<span class="var">$preco</span>, <span class="var">$percentual</span>) {
    <span class="var">$desconto</span> <span class="op">=</span> <span class="var">$preco</span> <span class="op">*</span> (<span class="var">$percentual</span> <span class="op">/</span> <span class="num">100</span>);
    <span class="kw">return</span> <span class="var">$preco</span> <span class="op">-</span> <span class="var">$desconto</span>;
}

<span class="cmt">// Produto R$200 com 15% de desconto:</span>
<span class="var">$final</span> <span class="op">=</span> <span class="fn">aplicarDesconto</span>(<span class="num">200</span>, <span class="num">15</span>);
<span class="kw">echo</span> <span class="str">"Preço final: R\$ <strong>"</span> . <span class="fn">number_format</span>(<span class="var">$final</span>, <span class="num">2</span>, <span class="str">","</span>, <span class="str">"."</span>) . <span class="str">"</strong>"</span>;',
    'output' => 'R$ 200,00 × 15% = R$ 30,00 de desconto<br>Preço final: <strong>R$ ' . $precoFinal . '</strong>',
    'tags'   => ['return','float','2 parâmetros','cálculo'],
],

'n4f3' => [
    'level'  => 'NÍVEL 04',
    'color'  => '#f7604f',
    'bg'     => '#2e1a18',
    'title'  => 'validarEmail($email)',
    'desc'   => 'Verifica se a string recebida contém um "@" usando str_contains() e retorna true ou false.',
    'code'   =>
'<span class="kw">function</span> <span class="fn">validarEmail</span>(<span class="var">$email</span>) {
    <span class="kw">return</span> <span class="fn">str_contains</span>(<span class="var">$email</span>, <span class="str">\'@\'</span>);
}

<span class="cmt">// Testes:</span>
<span class="fn">validarEmail</span>(<span class="str">"aluno@escola.com"</span>);  <span class="cmt">// true</span>
<span class="fn">validarEmail</span>(<span class="str">"alunoescola.com"</span>);   <span class="cmt">// false</span>',
    'output' => '"aluno@escola.com.br" → <strong style="color:#1de9b6">válido ✓</strong><br>"alunoescola.com" → <strong style="color:#f7604f">inválido ✗</strong>',
    'tags'   => ['return','bool','str_contains()','validação'],
],

'n4f4' => [
    'level'  => 'NÍVEL 04',
    'color'  => '#f7604f',
    'bg'     => '#2e1a18',
    'title'  => 'celsiusParaFahrenheit($celsius)',
    'desc'   => 'Recebe uma temperatura em Celsius e aplica a fórmula (C × 9/5) + 32 para retornar o equivalente em Fahrenheit.',
    'code'   =>
'<span class="kw">function</span> <span class="fn">celsiusParaFahrenheit</span>(<span class="var">$celsius</span>) {
    <span class="kw">return</span> (<span class="var">$celsius</span> <span class="op">*</span> <span class="num">9</span> <span class="op">/</span> <span class="num">5</span>) <span class="op">+</span> <span class="num">32</span>;
}

<span class="fn">celsiusParaFahrenheit</span>(<span class="num">0</span>);    <span class="cmt">// 32°F</span>
<span class="fn">celsiusParaFahrenheit</span>(<span class="num">100</span>);  <span class="cmt">// 212°F</span>
<span class="fn">celsiusParaFahrenheit</span>(<span class="num">37</span>);   <span class="cmt">// 98.6°F</span>',
    'output' => '0°C = <strong>32°F</strong><br>100°C = <strong>212°F</strong><br>37°C = <strong>98.6°F</strong>',
    'tags'   => ['return','float','fórmula','conversão'],
],

];
?>

<script>
const modals = <?= json_encode($modals, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;

function openModal(id) {
    const d = modals[id];
    if (!d) return;

    const tagHtml = d.tags.map(t =>
        `<span class="mtag" style="background:${d.bg};color:${d.color};border:1px solid ${d.color}44">${t}</span>`
    ).join('');

    document.getElementById('modalContent').innerHTML = `
        <div class="modal-level-badge" style="background:${d.bg};color:${d.color};border:1px solid ${d.color}44">${d.level}</div>
        <div class="modal-title">${d.title}</div>
        <div class="modal-desc">${d.desc}</div>

        <div class="code-block">
            <span class="code-label">PHP</span>
            ${d.code}
        </div>

        <div class="output-block" style="border-left-color:${d.color}">
            <div class="output-label" style="color:${d.color}">▸ saída no navegador</div>
            <div style="font-family:'JetBrains Mono',monospace;font-size:.85rem;color:#e8ecf5;line-height:1.8">${d.output}</div>
        </div>

        <div class="modal-tags">${tagHtml}</div>
    `;

    document.getElementById('modalOverlay').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('modalOverlay').classList.remove('open');
    document.body.style.overflow = '';
}

function closeOnBg(e) {
    if (e.target === document.getElementById('modalOverlay')) closeModal();
}

document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
</script>

</body>
</html>