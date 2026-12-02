<?php

declare(strict_types=1);

namespace Feedivo\Typo3;

/** Extension identity. */
final class Extension
{
    public const KEY = 'feedivo';
    public const VERSION = '1.0.1';

    public static function client(): string
    {
        return 'typo3/' . self::VERSION;
    }
}
