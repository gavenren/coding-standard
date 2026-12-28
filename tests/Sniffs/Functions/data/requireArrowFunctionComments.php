<?php // lint >= 7.4

$a = function ($item) {
	// Comment before return
	return $item;
};

$a = function ($item) {
	return $item;
	// Comment after return
};

$a = function ($item) { // @phpstan-ignore missingType.parameter
	return $item;
};

$a = function ($item) /* Comment after parameters */ {
	return $item; // Comment on the same line
};
