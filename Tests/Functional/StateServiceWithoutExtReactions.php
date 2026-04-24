<?php

namespace SBUERK\ExtDemoReactions\Tests\Functional;

use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

final class StateServiceWithoutExtReactions extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = [
        'typo3/cms-install',
    ];

    protected array $testExtensionsToLoad = [
        'sbuerk/tf-ext-demo-reactions',
    ];

    #[Test]
    public function verifySystemExtReactionIsLoaded(): void
    {
        $this->assertFalse(ExtensionManagementUtility::isLoaded('reactions'));
    }
}