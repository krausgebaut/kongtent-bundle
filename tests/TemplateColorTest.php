<?php

declare(strict_types=1);

namespace Krausgebaut\KongtentBundle\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class TemplateColorTest extends TestCase
{
    // Not after a word character, a slash or an ampersand, so neither a fragment
    // in a URL nor an entity such as `&#8211;` counts.
    private const HEX_COLOR = '/(?<![\w\/&])#(?:[0-9a-f]{8}|[0-9a-f]{6}|[0-9a-f]{3,4})\b/i';

    #[DataProvider('templates')]
    public function testATemplateNamesItsColorsByToken(string $template): void
    {
        $source = (string) file_get_contents(self::templateDirectory().'/'.$template);

        self::assertDoesNotMatchRegularExpression(self::HEX_COLOR, $source, "{$template} carries a hex color; use its token.");
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function templates(): iterable
    {
        $directory = self::templateDirectory();
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS));

        foreach ($files as $file) {
            $template = substr($file->getPathname(), \strlen($directory) + 1);

            yield $template => [$template];
        }
    }

    private static function templateDirectory(): string
    {
        return \dirname(__DIR__).'/templates';
    }
}
