<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit;

use Magento\Framework\Component\ComponentRegistrar;
use PHPUnit\Framework\TestCase;

class RegistrationTest extends TestCase
{
    public function testModuleIsRegisteredWithItsDirectory(): void
    {
        $property = new \ReflectionProperty(ComponentRegistrar::class, 'paths');
        $original = $property->getValue();
        $paths = $original;
        unset($paths[ComponentRegistrar::MODULE]['Eadesigndev_Pdfgenerator']);
        $property->setValue(null, $paths);
        try {
            include dirname(__DIR__, 2) . '/registration.php';
            $registered = (new ComponentRegistrar())->getPath(ComponentRegistrar::MODULE, 'Eadesigndev_Pdfgenerator');
        } finally {
            $property->setValue(null, $original);
        }

        $this->assertSame(str_replace('\\', '/', dirname(__DIR__, 2)), $registered);
    }
}
