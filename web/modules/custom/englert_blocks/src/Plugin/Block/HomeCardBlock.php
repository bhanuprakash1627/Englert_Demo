<?php

namespace Drupal\englert_blocks\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Render\Markup;

/**
 * Provides a homepage audience card block.
 *
 * @Block(
 *   id = "home_card_block",
 *   admin_label = @Translation("Homepage Audience Card"),
 *   category = @Translation("Englert")
 * )
 */
class HomeCardBlock extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function defaultConfiguration() {
    return [
      'heading' => 'Contractors',
      'body' => 'As a contractor working on a roofing project, you think about a lot of details: product quality, installation issues, material availability, costs and permits. At Englert, our commitment to contractors starts with the quality and sustainability of our products, matched by our excellent customer service.',
      'link_text' => 'Learn More',
      'link_url' => '#',
      'image' => '/themes/custom/englert_theme/images/contracts.jpg',
      'style_class' => 'contractors-section',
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
    $form['image'] = ['#type' => 'textfield', '#title' => $this->t('Background image'), '#default_value' => $config['image']];
    $form['style_class'] = ['#type' => 'select', '#title' => $this->t('Section style'), '#options' => ['contractors-section' => 'Contractors', 'architects-section' => 'Architects', 'owners-section' => 'Home & Business Owners'], '#default_value' => $config['style_class']];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function blockSubmit($form, FormStateInterface $form_state) {
    foreach (['heading', 'body', 'link_text', 'link_url', 'image', 'style_class'] as $field) {
      $this->configuration[$field] = $form_state->getValue($field);
    }
  }

  /**
   * {@inheritdoc}
   */
  public function build() {
    $config = $this->getConfiguration();
    $markup = '<a href="' . $config['link_url'] . '" class="each-section ' . $config['style_class'] . '" style="background-image: url(\'' . $config['image'] . '\');">';
    $markup .= '<div class="description"><h2>' . $config['heading'] . '</h2><div class="desc-content"><p>' . $config['body'] . '</p><div class="primary-btn"><span class="arrow">→</span><span class="learn-mr">' . $config['link_text'] . '</span></div></div></div></a>';

    return ['#markup' => Markup::create($markup)];
  }

}
