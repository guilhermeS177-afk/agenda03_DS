<?php
// Ativa a exibição de erros no servidor PHP
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <title>Promoção de Aniversário - Madeira e Cia</title>
</head>
<body>

<div class="w3-container w3-teal">
    <h2>Madeira e Cia Ltda. - Promoção de Aniversário</h2>
</div>

<!-- Formulario que reenvia os dados para esta mesma pagina -->
<form class="w3-container w3-card-4 w3-light-grey w3-padding-16" style="max-width: 500px; margin: 20px auto;" method="post" action="promocao.php">
    <label class="w3-text-teal"><b>Nome do Cliente</b></label>
    <input class="w3-input w3-border w3-white" name="txtNome" type="text" required placeholder="Digite o seu nome">

    <label class="w3-text-teal"><b>Valor da Compra (R$)</b></label>
    <input class="w3-input w3-border w3-white" name="txtValorCompra" type="number" step="0.01" min="0.01" required placeholder="0.00">

    <label class="w3-text-teal"><b>Forma de Pagamento</b></label>
    <select class="w3-select w3-border w3-white" id="cmbPag" name="cmbPag" required>
        <option value="" disabled selected>Escolha a opção...</option>
        <option value="deposito">Depósito (10% de desconto)</option>
        <option value="boleto">Boleto (8% de desconto)</option>
        <option value="cartaoCredito">Cartão de Crédito (sem desconto)</option>
    </select>
    <br><br>

    <button class="w3-btn w3-blue-grey w3-block">Calcular Valor Final</button>
</form>

<?php
// Processamento dos dados enviando via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["txtNome"];
    $valorCompra = floatval($_POST["txtValorCompra"]);
    $formaPagamento = $_POST["cmbPag"];

    $desconto = 0;

    // Estrutura condicional para cálculo dos descontos
    if ($formaPagamento == "cartaoCredito") {
        $desconto = 0;
        $valorFinal = $valorCompra;
        $mensagem = "Olá $nome, sua compra de R$ " . number_format($valorCompra, 2, ',', '.') . " foi realizada com cartão de crédito. Não há desconto.<br><b>Valor final a pagar: R$ " . number_format($valorFinal, 2, ',', '.') . "</b>";
    } elseif ($formaPagamento == "boleto") {
        $desconto = $valorCompra * 0.08;
        $valorFinal = $valorCompra - $desconto;
        $mensagem = "Olá $nome, sua compra de R$ " . number_format($valorCompra, 2, ',', '.') . " foi realizada com boleto.<br>Seu desconto é de R$ " . number_format($desconto, 2, ',', '.') . ".<br><b>Valor final a pagar: R$ " . number_format($valorFinal, 2, ',', '.') . "</b>";
    } elseif ($formaPagamento == "deposito") {
        $desconto = $valorCompra * 0.10;
        $valorFinal = $valorCompra - $desconto;
        $mensagem = "Olá $nome, sua compra de R$ " . number_format($valorCompra, 2, ',', '.') . " foi realizada com depósito.<br>Seu desconto é de R$ " . number_format($desconto, 2, ',', '.') . ".<br><b>Valor final a pagar: R$ " . number_format($valorFinal, 2, ',', '.') . "</b>";
    } else {
        $mensagem = "Forma de pagamento inválida.";
    }

    // Exibição da mensagem estilizada com W3.CSS
    echo "<div class='w3-panel w3-green w3-padding-16' style='max-width: 500px; margin: 20px auto;'>$mensagem</div>";
}
?>

<!-- 
COMENTÁRIO REFLEXIVO:
1. Identificação dos Erros: O código original invertia a porcentagem do depósito e do boleto, não calculava a subtração do valor total e não aplicava a formatação de moeda.
2. Correções: Aplicação de 10% para depósito e 8% para boleto, cálculo do valor líquido ($valorCompra - $desconto) e formatação com number_format().
-->

</body>
</html>