<?php
function redirectTo($path)
{
	header('Location: ' . $path);
}

function render($path, $template = false, $data = [])
{
	extract($data);
	if ($template) {
		require "templates/$path.php";
	} else {
		require "views/$path.php";
	}
}

function isOpen($date){
    // 2026-12-08
    // date('Y-m-d')
    if (date('Y-m-d') >= $date){
        return true;
    }
    return false;
}

function timeLeft($date)
{
    $diff = date_diff(date_create('today'), date_create($date));

    if ($diff->y) return "dans $diff->y an" . ($diff->y > 1 ? 's' : '');
    if ($diff->m) return "dans $diff->m mois";
    return "dans $diff->d jour" . ($diff->d > 1 ? 's' : '');
}
