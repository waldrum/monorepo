<?php

declare(strict_types=1);

namespace Waldrum\Wurzel\Tests\Contracts;

use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionNamedType;
use Waldrum\Wurzel\Contracts\Package;

final class PackageContractTest extends TestCase
{
    public function testPackageIsAnInterface(): void
    {
        $this->assertTrue((new ReflectionClass(Package::class))->isInterface());
    }

    public function testPackageContractMethodReturnTypes(): void
    {
        $this->assertMethodReturnType('slug', 'string', false);
        $this->assertMethodReturnType('title', 'string', false);
        $this->assertMethodReturnType('version', 'string', true);
    }

    private function assertMethodReturnType(string $method, string $type, bool $allowsNull): void
    {
        $reflection = new ReflectionClass(Package::class);

        $this->assertTrue($reflection->hasMethod($method));

        $returnType = $reflection->getMethod($method)->getReturnType();

        $this->assertInstanceOf(ReflectionNamedType::class, $returnType);
        $this->assertSame($type, $returnType->getName());
        $this->assertSame($allowsNull, $returnType->allowsNull());
    }
}