<?php

function () {
	if (true) {
		throw new \Exception();
	}

};

function ($a) {
	if (!$a) {
		return true;
	}


	echo $a;
};

function ($values) {
	foreach ($values as $value) {
		if (!$value) {
			continue;
		}

	}
};
