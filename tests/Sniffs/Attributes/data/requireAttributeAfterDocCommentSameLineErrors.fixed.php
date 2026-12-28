<?php // lint >= 8.0

/** Class comment */ #[Attribute1]
class Whatever
{

	/** @var int */ #[Attribute1] #[Attribute2] public $property;

	public function __construct(/** @var int */ #[Attribute1] private $promoted)
	{
	}

	public function method(/** @param int $parameter */ #[Attribute1]
		$parameter, /** @param int $other */ #[Attribute1] #[Attribute2] $other)
	{
	}

}
