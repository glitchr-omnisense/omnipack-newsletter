<?php

namespace Base\Newsletter\Tests\Kernel;

use Base\Newsletter\Service\NewsletterMailer;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;

/**
 * omnipack/newsletter 3.0 presumes no provider: the persistence bridge (omnibridge/doctrine or
 * omnibridge/eloquent) is the site's choice, suggested. The bundle names neither and boots on the core.
 */
final class WithoutSuggestedPackagesTest extends TestCase
{
    private static function composer(): array
    {
        return json_decode((string) file_get_contents(\dirname(__DIR__, 2).'/composer.json'), true, flags: \JSON_THROW_ON_ERROR);
    }

    public function testThePersistenceIsSuggestedNotRequired(): void
    {
        $composer = self::composer();
        self::assertArrayNotHasKey('omnibridge/doctrine', $composer['require'], 'not required');
        self::assertArrayHasKey('omnibridge/doctrine', $composer['suggest'], 'suggested');
        self::assertArrayHasKey('omnibridge/doctrine', $composer['require-dev'], 'there for the bundle\'s own suite');
    }

    public function testTheSourceNamesNoPersistence(): void
    {
        $named = [];
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(\dirname(__DIR__, 2).'/src', \FilesystemIterator::SKIP_DOTS)) as $file) {
            if ('php' === $file->getExtension() && preg_match_all('/^use (Doctrine\\\\(?:ORM|DBAL|Persistence|Bundle)\\\\|Omnibridge\\\\Doctrine\\\\)\S+;/m', (string) file_get_contents($file->getPathname()), $m)) {
                $named[] = $file->getFilename().': '.implode(', ', $m[0]);
            }
        }
        self::assertSame([], $named);
    }

    /**
     * @runInSeparateProcess
     *
     * @preserveGlobalState disabled
     */
    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testTheBundleBootsWithItsCoreOnly(): void
    {
        if (!class_exists('App\\Kernel')) {
            self::markTestSkipped('Needs a host application (its kernel).');
        }
        $kernel = new WithoutSuggestedPackagesKernel('test', true);
        ob_start(); // omnibase's cache warmers say what they warm
        try {
            $kernel->boot();
        } finally {
            ob_end_clean();
        }
        try {
            $container = $kernel->getContainer();
            if (!$container->hasParameter('newsletter.min_delay')) {
                self::markTestSkipped('The host application does not load omnipack/newsletter.');
            }
            self::assertInstanceOf(NewsletterMailer::class, $container->get('test.service_container')->get(NewsletterMailer::class));
        } finally {
            $kernel->shutdown();
            (new \Symfony\Component\Filesystem\Filesystem())->remove($kernel->getCacheDir());
        }
    }
}
