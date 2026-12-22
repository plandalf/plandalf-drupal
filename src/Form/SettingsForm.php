<?php

namespace Drupal\plandalf\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\plandalf\Sdk;

/**
 * Configures the browser SDK.
 */
final class SettingsForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'plandalf_settings';
  }

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames(): array {
    return ['plandalf.settings'];
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['host'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Plandalf host'),
      '#description' => $this->t('Use admin.plandalf.dev or your shop’s subdomain of plandalf.dev. Deadline timers require your shop’s own host.'),
      '#required' => TRUE,
      '#config_target' => 'plandalf.settings:host',
    ];
    $form['mode'] = [
      '#type' => 'select',
      '#title' => $this->t('Default mode'),
      '#options' => ['live' => $this->t('Live'), 'test' => $this->t('Test')],
      '#config_target' => 'plandalf.settings:mode',
    ];
    $form['sitewide'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Load on every page'),
      '#config_target' => 'plandalf.settings:sitewide',
    ];
    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state): void {
    if (!Sdk::url($form_state->getValue('host'))) {
      $form_state->setErrorByName('host', $this->t('Enter a subdomain of plandalf.dev without a protocol, port or path.'));
    }
    parent::validateForm($form, $form_state);
  }

}
