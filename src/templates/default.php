<!DOCTYPE html>
<html lang="fr">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700;800&family=Instrument+Sans:wght@400;600&family=JetBrains+Mono:wght@700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="assets/css/style.css">
	<?php if (!empty($css)) { ?>
		<link rel="stylesheet" href="assets/css/<?= $css ?>.css">
	<?php } ?>
	<title>Capsule temporelle<?= isset($title) ? ' - ' . $title : '' ?></title>
</head>

<body>
	<?php render('partials/header', true); ?>
	<main>
		<?= $content ?>
	</main>
	<?php render('partials/footer', true); ?>
	<script src="assets/js/nav.js"></script>
</body>

</html>
