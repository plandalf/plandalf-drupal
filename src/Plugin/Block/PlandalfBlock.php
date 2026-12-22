<?php

namespace Drupal\plandalf\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\plandalf\Sdk;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Shared configuration and render metadata for Plandalf blocks.
 */
abstract class PlandalfBlock extends BlockBase implements ContainerFactoryPluginInterface {

  protected const FRAMES = [];
  protected const ELEMENT = '';

  /**
   * Configuration factory.
   */
  protected ConfigFactoryInterface $settingsFactory;

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition): static {
    $block = new static($configuration, $plugin_id, $plugin_definition);
    $block->settingsFactory = $container->get('config.factory');
    return $block;
  }

  /**
   * {@inheritdoc}
   */
  protected function baseConfigurationDefaults(): array {
    // The block's name is for editors, so leave it off the page by default.
    return ['label_display' => '0'] + parent::baseConfigurationDefaults();
  }

  /**
   * {@inheritdoc}
   */
  public function defaultConfiguration(): array {
    $defaults = ['slug' => ''];
    if (static::FRAMES) {
      $defaults['frame'] = static::FRAMES[0];
    }
    if (static::ELEMENT !== 'promo') {
      $defaults['mode'] = '';
    }
    return $defaults;
  }

  /**
   * {@inheritdoc}
   */
  public function blockForm($form, FormStateInterface $form_state): array {
    $timer = static::ELEMENT === 'promo';
    $form['slug'] = [
      '#type' => 'textfield',
      '#title' => $timer ? $this->t('Deadline timer slug') : $this->t('Checkout slug'),
      '#description' => $timer ? $this->t('Set your shop’s own host in Plandalf settings for Deadline timers.') : '',
      '#required' => TRUE,
    ];
    if (!$timer) {
      $form['mode'] = [
        '#type' => 'select',
        '#title' => $this->t('Mode'),
        '#options' => [
          '' => $this->t('Site default'),
          'test' => $this->t('Test'),
          'live' => $this->t('Live'),
        ],
      ];
    }
    if (static::FRAMES) {
      $form['frame'] = [
        '#type' => 'select',
        '#title' => $this->t('Frame'),
        '#options' => array_combine(static::FRAMES, array_map('ucfirst', static::FRAMES)),
      ];
    }
    foreach ($this->defaultConfiguration() as $key => $default) {
      $form[$key]['#default_value'] = $this->configuration[$key] ?? $default;
    }
    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function blockSubmit($form, FormStateInterface $form_state): void {
    foreach ($this->defaultConfiguration() as $key => $default) {
      $this->configuration[$key] = trim($form_state->getValue($key, $default));
    }
  }

  /**
   * {@inheritdoc}
   */
  public function build(): array {
    $settings = $this->settingsFactory->get('plandalf.settings');
    $build = ['#cache' => ['tags' => $settings->getCacheTags()]];
    $slug = trim($this->configuration['slug']);
    if ($slug === '' || !Sdk::url((string) $settings->get('host'))) {
      return $build;
    }
    $attributes = ['data-plandalf-' . static::ELEMENT => $slug];
    if (static::ELEMENT !== 'promo') {
      $mode = $this->configuration['mode'];
      $mode = in_array($mode, ['test', 'live'], TRUE) ? $mode : $settings->get('mode');
      $attributes['data-plandalf-mode'] = $mode === 'live' ? 'live' : 'test';
    }
    if (static::FRAMES) {
      $frame = $this->configuration['frame'];
      $attributes['data-plandalf-frame'] = in_array($frame, static::FRAMES, TRUE) ? $frame : static::FRAMES[0];
    }
    return $build + [
      // Layout Builder moves top-level attributes onto the block wrapper.
      'element' => [
        '#type' => 'html_tag',
        '#tag' => 'div',
        '#attributes' => $attributes,
      ],
      '#attached' => ['library' => ['plandalf/sdk']],
    ];
  }

}
