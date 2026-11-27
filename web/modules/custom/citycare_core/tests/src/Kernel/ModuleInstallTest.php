<?php

declare(strict_types=1);

namespace Drupal\Tests\citycare_core\Kernel;

use Drupal\KernelTests\KernelTestBase;

/**
 * Checks that the CityCare base module installs cleanly.
 *
 * @group citycare_core
 */
final class ModuleInstallTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['system', 'user', 'citycare_core'];

  /**
   * The module is enabled and Drupal knows where it lives.
   */
  public function testModuleIsInstalled(): void {
    $module_handler = $this->container->get('module_handler');
    $this->assertTrue($module_handler->moduleExists('citycare_core'));
    $this->assertSame(
      'modules/custom/citycare_core',
      $module_handler->getModule('citycare_core')->getPath(),
    );
  }

}
