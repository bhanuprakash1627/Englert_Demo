<?php

namespace Drupal\englert_blocks\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Render\Markup;

/**
 * Provides a resource card block for the homepage.
 *
 * @Block(
 *   id = "home_resource_block",
 *   admin_label = @Translation("Homepage Resource Card"),
 *   category = @Translation("Englert")
 * )
 */
class HomeResourceBlock extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function defaultConfiguration() {
    return [
      'heading' => 'Resource Center',
      'body' => 'Explore product information, references, and tools to help your next project move forward with confidence.',
      'link_text' => 'View resources',
      'link_url' => '#',
      'image' => '/themes/custom/englert_theme/images/resource-center.jpg',
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function blockForm($form, FormStateInterface $form_state) {
    $config = $this->getConfiguration();
    $form['heading'] = ['#type' => 'textfield', '#title' => $this->t('Heading'), '#default_value' => $config['heading']];
    $form['body'] = ['#type' => 'textarea', '#title' => $this->t('Body'), '#default_value' => $config['body']];
    $form['link_text'] = ['#type' => 'textfield', '#title' => $this->t('Link text'), '#default_value' => $config['link_text']];
    $form['link_url'] = ['#type' => 'textfield', '#title' => $this->t('Link URL'), '#default_value' => $config['link_url']];
    $form['image'] = ['#type' => 'textfield', '#title' => $this->t('Image path'), '#default_value' => $config['image']];
    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function blockSubmit($form, FormStateInterface $form_state) {
    foreach (['heading', 'body', 'link_text', 'link_url', 'image'] as $field) {
      $this->configuration[$field] = $form_state->getValue($field);
    }
  }

  /**
   * {@inheritdoc}
   */
  public function build() {
    $config = $this->getConfiguration();
    $markup = '<article class="resource-card"><div class="resource-image" style="background-image: url(\'' . $config['image'] . '\');"></div><div class="resource-copy"><h3>' . $config['heading'] . '</h3><p>' . $config['body'] . '</p><a href="' . $config['link_url'] . '">' . $config['link_text'] . '</a></div></article>';

    return ['#markup' => Markup::create($markup)];
  }

}
