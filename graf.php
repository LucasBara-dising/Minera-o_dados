<?php
$arquivo = fopen("go.csv", "r");
$totais = [];
$gorjetas = [];

$header = fgetcsv($arquivo);

while (($linha = fgetcsv($arquivo, 1000, ",")) !== FALSE) {

	$total = (float)$linha[0];
	$gorjeta = (float)$linha[1];

	$totais[] = $total;
	$gorjetas[] = $gorjeta;
}

fclose($arquivo);
?>

<!DOCTYPE html>
<html lang="pt-br"
<head>
	<meta charset="UTF-8">
	<title>Gráfico de Gorjetas</title>
	<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
	<h2>Relação entre o valor da conta e as gorjetas</h2>
	<canvas id="grafico"></canvas>

	<script>
		const ctx = document.getElementById('grafico').getContext('2d');
		const grafico = new Chart(ctx, {
			type: 'bar',
			data: {
				labels: <?php echo json_encode($totais); ?>,
				datasets: [{
					label: 'Gorjeta (R$)',
					data: <?php echo json_encode($gorjetas); ?>
					backgroundColor: 'rgba(54, 162, 235, 0.6)',
					borderColor: 'rgba(54, 162, 235, 1)',
					borderWidth: 1
				}]
			},
			options: {
				scales: {
					x: {
						title: {
							display: true,
							text: 'Valor Total da Conta (R$)'
						}
					},
					y: {
						title: {
							display: true,
							text: "Gorjetas (R$)'
						},
						beginAtZero: true
					}
				}
			}
		});