<?php

declare(strict_types=1);

use Feedivo\Typo3\Service\ExtensionSettings;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\Directive;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\Mutation;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\MutationCollection;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\MutationMode;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\Scope;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\UriValue;
use TYPO3\CMS\Core\Type\Map;
use TYPO3\CMS\Core\Utility\GeneralUtility;

$origins = ['https://feedivo.de', 'https://cdn.feedivo.de'];
try {
    $origins = GeneralUtility::makeInstance(ExtensionSettings::class)->cspOrigins();
} catch (\Throwable) {
}

$feedivo = array_map(static fn (string $origin): UriValue => new UriValue($origin), $origins);

return Map::fromEntries([
    Scope::frontend(),
    new MutationCollection(
        new Mutation(MutationMode::Extend, Directive::ScriptSrc, ...$feedivo),
        new Mutation(MutationMode::Extend, Directive::StyleSrc, ...$feedivo),
        new Mutation(MutationMode::Extend, Directive::ConnectSrc, ...$feedivo),
        new Mutation(MutationMode::Extend, Directive::ImgSrc, ...$feedivo),
        new Mutation(MutationMode::Extend, Directive::MediaSrc, ...$feedivo),
        new Mutation(MutationMode::Extend, Directive::FrameSrc, new UriValue('https://www.youtube-nocookie.com')),
    ),
]);
