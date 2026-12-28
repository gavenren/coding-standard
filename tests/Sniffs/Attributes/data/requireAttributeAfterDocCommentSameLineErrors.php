<?php // lint >= 8.0

#[Attribute1] /** Class comment */
class Whatever
{

	#[Attribute1] #[Attribute2] /** @var int */ public $property;

	public function __construct(#[Attribute1] /** @var int */ private $promoted)
	{
	}

	public function method(#[Attribute1]
		/** @param int $parameter */
		$parameter, #[Attribute1] /** @param int $other */ #[Attribute2] $other)
	{
	}

}
