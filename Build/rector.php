<?php

declare(strict_types=1);

// Src: https://github.com/sabbelasichon/typo3-rector/blob/main/templates/rector.php.dist

use Rector\Config\RectorConfig;
use Rector\Set\ValueObject\SetList;
use Rector\TypeDeclaration\Rector\ClassMethod\AddVoidReturnTypeWhereNoReturnRector;
use Rector\ValueObject\PhpVersion;
use Ssch\TYPO3Rector\Set\Typo3LevelSetList;
use Ssch\TYPO3Rector\Set\Typo3SetList;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/../Classes',
        __DIR__ . '/../Configuration',
        __DIR__ . '/../ext_localconf.php',
    ])
    ->withPhpVersion(PhpVersion::PHP_83)
    ->withPhpSets()
    ->withSets([
        // Rector rules
        SetList::CODE_QUALITY,

        Typo3SetList::CODE_QUALITY,
        Typo3SetList::GENERAL,
        Typo3LevelSetList::UP_TO_TYPO3_14,
    ])
    ->withImportNames(true, true, false, true)
    ->withRules([
        AddVoidReturnTypeWhereNoReturnRector::class,
    ])
    ->withSkip([
        Ssch\TYPO3Rector\TYPO313\v4\MigratePluginContentElementAndPluginSubtypesRector::class, // already done
        Ssch\TYPO3Rector\CodeQuality\General\GeneralUtilityMakeInstanceToConstructorPropertyRector::class, // breaking changes
        Rector\CodeQuality\Rector\Expression\InlineIfToExplicitIfRector::class, // not compatible with TYPO3 coding guidelines
        \Ssch\TYPO3Rector\Notifications\Christmas2026::class,
    ]);
