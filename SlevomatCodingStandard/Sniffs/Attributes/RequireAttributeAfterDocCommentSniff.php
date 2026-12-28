<?php declare(strict_types = 1);

namespace SlevomatCodingStandard\Sniffs\Attributes;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Sniffs\Sniff;
use SlevomatCodingStandard\Helpers\AttributeHelper;
use SlevomatCodingStandard\Helpers\FixerHelper;
use SlevomatCodingStandard\Helpers\TokenHelper;
use const T_ATTRIBUTE;
use const T_ATTRIBUTE_END;
use const T_DOC_COMMENT_OPEN_TAG;
use const T_WHITESPACE;

class RequireAttributeAfterDocCommentSniff implements Sniff
{

	public const CODE_ATTRIBUTE_BEFORE_DOC_COMMENT = 'AttributeBeforeDocComment';

	/**
	 * @return array<int, (int|string)>
	 */
	public function register(): array
	{
		return [T_ATTRIBUTE];
	}

	public function process(File $phpcsFile, int $attributeOpenerPointer): void
	{
		if (!AttributeHelper::isValidAttribute($phpcsFile, $attributeOpenerPointer)) {
			return;
		}

		$tokens = $phpcsFile->getTokens();

		$docCommentOpenerPointer = TokenHelper::findNextExcluding(
			$phpcsFile,
			T_WHITESPACE,
			$tokens[$attributeOpenerPointer]['attribute_closer'] + 1,
		);

		if ($tokens[$docCommentOpenerPointer]['code'] !== T_DOC_COMMENT_OPEN_TAG) {
			return;
		}

		$firstAttributeOpenerPointer = $attributeOpenerPointer;
		do {
			$nonWhitespacePointerBefore = TokenHelper::findPreviousNonWhitespace($phpcsFile, $firstAttributeOpenerPointer - 1);

			if ($tokens[$nonWhitespacePointerBefore]['code'] !== T_ATTRIBUTE_END) {
				break;
			}

			$firstAttributeOpenerPointer = $tokens[$nonWhitespacePointerBefore]['attribute_opener'];
		} while (true);

		$fix = $phpcsFile->addFixableError(
			'Attribute should be placed after documentation comment.',
			$attributeOpenerPointer,
			self::CODE_ATTRIBUTE_BEFORE_DOC_COMMENT,
		);

		if (!$fix) {
			return;
		}

		$docCommentCloserPointer = $tokens[$docCommentOpenerPointer]['comment_closer'];

		if (
			$this->isFirstOnLine($phpcsFile, $firstAttributeOpenerPointer)
			&& $this->isFirstOnLine($phpcsFile, $docCommentOpenerPointer)
			&& $this->isLastOnLine($phpcsFile, $docCommentCloserPointer)
		) {
			$attributeStartPointer = TokenHelper::findFirstTokenOnLine($phpcsFile, $firstAttributeOpenerPointer);
			$docCommentStartPointer = TokenHelper::findFirstTokenOnLine($phpcsFile, $docCommentOpenerPointer);
			$docCommentEndPointer = TokenHelper::findLastTokenOnLine($phpcsFile, $docCommentCloserPointer);
			$docComment = TokenHelper::getContent($phpcsFile, $docCommentStartPointer, $docCommentEndPointer);
		} else {
			$attributeStartPointer = $firstAttributeOpenerPointer;
			$docCommentStartPointer = $tokens[$attributeOpenerPointer]['attribute_closer'] + 1;
			$docCommentEndPointer = $docCommentCloserPointer;
			$docComment = TokenHelper::getContent($phpcsFile, $docCommentOpenerPointer, $docCommentCloserPointer) . ' ';
		}

		$phpcsFile->fixer->beginChangeset();

		FixerHelper::addBefore($phpcsFile, $attributeStartPointer, $docComment);

		FixerHelper::removeBetweenIncluding($phpcsFile, $docCommentStartPointer, $docCommentEndPointer);

		$phpcsFile->fixer->endChangeset();
	}

	private function isFirstOnLine(File $phpcsFile, int $pointer): bool
	{
		return TokenHelper::findFirstNonWhitespaceOnLine($phpcsFile, $pointer) === $pointer;
	}

	private function isLastOnLine(File $phpcsFile, int $pointer): bool
	{
		$tokens = $phpcsFile->getTokens();
		$nextPointer = TokenHelper::findNextNonWhitespace($phpcsFile, $pointer + 1);

		return $nextPointer === null || $tokens[$nextPointer]['line'] !== $tokens[$pointer]['line'];
	}

}
