<?php

declare(strict_types=1);

namespace SBUERK\ExtDemoReactions\Tests\Functional;

use FGTCLB\AcademicPersons\Tests\Functional\AbstractAcademicPersonsTestCase;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

final class ExtensionLoadedTest extends FunctionalTestCase
{
    private const ALLOWED_MAJOR_VERSIONS = [13, 14];

    protected array $coreExtensionsToLoad = [
        'typo3/cms-install',
    ];

    protected array $testExtensionsToLoad = [
        'sbuerk/tf-ext-demo-reactions',
    ];

    #[Test]
    public function testCaseLoadsExtension(): void
    {
        $this->assertContains('sbuerk/tf-ext-demo-reactions', $this->testExtensionsToLoad);
    }

    #[Test]
    public function extensionIsLoaded(): void
    {
        $this->assertTrue(ExtensionManagementUtility::isLoaded('tf_ext_demo_reactions'));
    }

    #[Test]
    public function allowedMajorTypo3Version(): void
    {
        $this->assertContains((new Typo3Version())->getMajorVersion(), self::ALLOWED_MAJOR_VERSIONS);
    }

    #[Group('not-core-14')]
    #[Test]
    public function verifyCore13(): void
    {
        $this->assertSame(13, (new Typo3Version())->getMajorVersion());
    }

    #[Group('not-core-13')]
    #[Test]
    public function verifyCore14(): void
    {
        $this->assertSame(14, (new Typo3Version())->getMajorVersion());
    }
}
