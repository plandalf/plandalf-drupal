<?php

namespace Drupal\plandalf\Plugin\Block;

use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * Provides the Plandalf Inline Checkout block.
 */
#[Block(
  id: 'plandalf_inline',
  admin_label: new TranslatableMarkup('Inline Checkout'),
  category: new TranslatableMarkup('Plandalf'),
)]
final class InlineCheckout extends PlandalfBlock {

  protected const ELEMENT = 'mount';

}
