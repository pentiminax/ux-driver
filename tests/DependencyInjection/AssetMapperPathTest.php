<?php

declare(strict_types=1);

namespace Pentiminax\UX\Driver\Tests\DependencyInjection;

use Pentiminax\UX\Driver\DriverBundle;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;

/**
 * @internal
 */
final class AssetMapperPathTest extends TestCase
{
    #[Test]
    public function registers_the_asset_path_when_asset_mapper_ships_its_own_bundle(): void
    {
        $paths = $this->prependedAssetMapperPaths(['AssetMapperBundle' => ['path' => sys_get_temp_dir()]]);

        self::assertContains('@pentiminax/ux-driver', $paths);
    }

    #[Test]
    public function registers_nothing_without_asset_mapper(): void
    {
        $paths = $this->prependedAssetMapperPaths(['FrameworkBundle' => ['path' => sys_get_temp_dir()]]);

        self::assertSame([], $paths);
    }

    /**
     * @param array<string, array{path: string}> $bundlesMetadata
     *
     * @return list<string>
     */
    private function prependedAssetMapperPaths(array $bundlesMetadata): array
    {
        $builder = new ContainerBuilder();
        $builder->setParameter('kernel.bundles_metadata', $bundlesMetadata);
        $builder->setParameter('kernel.environment', 'test');
        $builder->setParameter('kernel.build_dir', sys_get_temp_dir());

        $extension = (new DriverBundle())->getContainerExtension();
        self::assertInstanceOf(PrependExtensionInterface::class, $extension);
        $extension->prepend($builder);

        $paths = [];
        foreach ($builder->getExtensionConfig('framework') as $config) {
            $paths = [...$paths, ...array_values($config['asset_mapper']['paths'] ?? [])];
        }

        return $paths;
    }
}
