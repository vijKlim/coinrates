<?php

namespace App\DependencyInjection\Compiler;

use App\Provider\ProviderRateAllocator;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;

class ProviderRateCompilerPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container): void
    {
        if (!$container->has(ProviderRateAllocator::class)) {
            return;
        }

        $definition = $container->findDefinition(ProviderRateAllocator::class);

        foreach ($container->findTaggedServiceIds('app.provider_rate') as $id => $tags) {
            $definition->addMethodCall('addProvider', [new Reference($id)]);
        }
    }
}
