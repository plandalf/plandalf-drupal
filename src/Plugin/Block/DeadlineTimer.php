<?php

namespace Drupal\plandalf\Plugin\Block;

use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * Provides the Plandalf Deadline timer block.
 */
#[Block(
  id: 'plandalf_timer',
  admin_label: new TranslatableMarkup('Deadline timer'),
  category: new TranslatableMarkup('Plandalf'),
)]
final class DeadlineTimer extends PlandalfBlock {

  protected const ELEMENT = 'promo';
  protected const FRAMES = ['inline', 'bar', 'banner'];

}
