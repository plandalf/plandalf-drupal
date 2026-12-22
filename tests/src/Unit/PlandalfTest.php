<?php

namespace Drupal\Tests\plandalf\Unit;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Config\ImmutableConfig;
use Drupal\plandalf\Plugin\Block\BuyButton;
use Drupal\plandalf\Plugin\Block\DeadlineTimer;
use Drupal\plandalf\Plugin\Block\InlineCheckout;
use Drupal\plandalf\Sdk;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/**
 * Tests SDK host validation and block render arrays.
 */
final class PlandalfTest extends TestCase {

  /**
   * Checks hostname boundaries.
   */
  public function testHost(): void {
    foreach (['admin', 'shop-1', 'shop.eu'] as $subdomain) {
      $host = $subdomain . '.plandalf.dev';
      self::assertSame("https://$host/js/plandalf-sdk.js", Sdk::url($host));
    }
    $invalid = [
      '',
      'plandalf.dev',
      '.plandalf.dev',
      'evilplandalf.dev',
      'x.plandalf.dev.evil',
      'x.plandalf.dev:80',
      'evil/@x.plandalf.dev',
      'a".plandalf.dev',
      '-x.plandalf.dev',
    ];
    foreach ($invalid as $host) {
      self::assertNull(Sdk::url($host));
    }
  }

  /**
   * Exercises inherited settings, invalid frames and optional fields.
   */
  public function testBlocks(): void {
    $settings = $this->createStub(ImmutableConfig::class);
    $settings->method('get')->willReturnMap([
      ['host', 'admin.plandalf.dev'],
      ['mode', 'test'],
    ]);
    $settings->method('getCacheTags')->willReturn(['config:plandalf.settings']);
    $factory = $this->createStub(ConfigFactoryInterface::class);
    $factory->method('get')->willReturn($settings);
    $container = new ContainerBuilder();
    $container->set('config.factory', $factory);
    $definition = ['provider' => 'plandalf'];
    $config = ['slug' => 'abc', 'frame' => 'unknown'];
    $buy = BuyButton::create($container, $config + ['caption' => '<b>', 'timer' => 'sale'], 'plandalf_buy', $definition)->build();
    self::assertSame('modal', $buy['element']['#attributes']['data-plandalf-frame']);
    self::assertSame(['button', 'button--primary'], $buy['element']['#attributes']['class']);
    self::assertSame('sale', $buy['element']['#attributes']['data-plandalf-apply-promo']);
    self::assertArrayNotHasKey('data-plandalf-size', $buy['element']['#attributes']);
    self::assertSame('&lt;b&gt;', (string) $buy['element']['#value']);
    self::assertSame('test', $buy['element']['#attributes']['data-plandalf-mode']);
    $inline = InlineCheckout::create($container, $config + ['mode' => 'live'], 'plandalf_inline', $definition)->build();
    self::assertSame('live', $inline['element']['#attributes']['data-plandalf-mode']);
    self::assertSame('abc', $inline['element']['#attributes']['data-plandalf-mount']);
    $timer = DeadlineTimer::create($container, $config, 'plandalf_timer', $definition)->build();
    self::assertSame(['data-plandalf-promo' => 'abc', 'data-plandalf-frame' => 'inline'], $timer['element']['#attributes']);
    foreach ([$buy, $inline, $timer] as $build) {
      self::assertSame(['plandalf/sdk'], $build['#attached']['library']);
      self::assertSame(['config:plandalf.settings'], $build['#cache']['tags']);
    }
    self::assertArrayNotHasKey('#attached', BuyButton::create($container, [], 'plandalf_buy', $definition)->build());
  }

}
