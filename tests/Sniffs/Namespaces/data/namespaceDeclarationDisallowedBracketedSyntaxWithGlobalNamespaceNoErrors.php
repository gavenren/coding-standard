<?php

namespace Foo {
	const BOO = true;
}

namespace {
	echo \Foo\BOO;
}
