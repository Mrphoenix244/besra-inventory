<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class ArchitectureBoundaryTest extends TestCase
{
    public function test_business_layer_has_no_framework_or_eloquent_dependency(): void
    {
        $forbidden = ['Illuminate\\', 'App\\Models\\', 'DB::', 'Request', 'Response'];
        foreach ([__DIR__.'/../../app/Application', __DIR__.'/../../app/Domain'] as $directory) {
            $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));
            foreach ($files as $file) {
                if (!$file->isFile() || $file->getExtension() !== 'php') continue;
                $source = file_get_contents($file->getPathname());
                foreach ($forbidden as $needle) {
                    self::assertStringNotContainsString($needle, $source, "{$file->getPathname()} melanggar batas lapisan: {$needle}");
                }
            }
        }
    }

    public function test_controllers_do_not_access_models_or_database_facades(): void
    {
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__.'/../../app/Http/Controllers'));
        foreach ($files as $file) {
            if (!$file->isFile() || $file->getExtension() !== 'php') continue;
            $source = file_get_contents($file->getPathname());
            self::assertStringNotContainsString('App\\Models\\', $source);
            self::assertStringNotContainsString('DB::', $source);
        }
    }
}
