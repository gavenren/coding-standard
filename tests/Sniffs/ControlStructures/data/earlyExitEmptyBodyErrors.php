<?php

function () {
	if (true) {
		throw new \Exception();
	} else {}
};

function ($a) {
	if ($a) {} else {
		return true;
	}

	echo $a;
};

function ($values) {
	foreach ($values as $value) {
		if ($value) {}
	}
};
