<?php

namespace Drupal\plandalf\Plugin\Block;

use Drupal\Core\Block\Attribute\Block;
use Drupal\Component\Utility\Html;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Render\Markup;
use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * Provides the Plandalf Buy button block.
 */
#[Block(
  id: 'plandalf_buy',
  admin_label: new TranslatableMarkup('Buy button'),
  category: new TranslatableMarkup('Plandalf'),
)]
final class BuyButton extends PlandalfBlock {

  protected const ELEMENT = 'present';
  protected const FRAMES = ['modal', 'slideout', 'bottom', 'fullscreen'];

  /**
   * {@inheritdoc}
   */
  public function defaultConfiguration(): array {
    return parent::defaultConfiguration() + ['caption' => 'Buy now', 'size' => '', 'timer' => ''];
  }

  /**
   * {@inheritdoc}
   */
  public function blockForm($form, FormStateInterface $form_state): array {
    $form = parent::blockForm($form, $form_state);
    $form['caption'] += [
      '#type' => 'textfield',
      '#title' => $this->t('Button text'),
      '#required' => TRUE,
    ];
    $form['size'] += [
      '#type' => 'textfield',
      '#title' => $this->t('Checkout size'),
    ];
    $form['timer'] += [
      '#type' => 'textfield',
      '#title' => $this->t('Deadline timer slug'),
      '#description' => $this->t('Deadline timers require your shop’s own host in Plandalf settings.'),
    ];
    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function build(): array {
    $build = parent::build();
    if (isset($build['element']['#tag'])) {
      $build['element']['#tag'] = 'button';
      $build['element']['#attributes']['type'] = 'button';
      // Themes style these core classes, so the button matches the site.
      $build['element']['#attributes']['class'] = ['button', 'button--primary'];
      $build['element']['#value'] = Markup::create(Html::escape($this->configuration['caption']));
      foreach (['size' => 'size', 'timer' => 'apply-promo'] as $key => $attribute) {
        if ($this->configuration[$key] !== '') {
          $build['element']['#attributes']['data-plandalf-' . $attribute] = $this->configuration[$key];
        }
      }
    }
    return $build;
  }

}
