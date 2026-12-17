<?php

namespace Drupal\englert_blocks\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Render\Markup;

/**
 * Provides a homepage advantage section block.
 *
 * @Block(
 *   id = "home_advantage_block",
 *   admin_label = @Translation("Homepage Advantage Section"),
 *   category = @Translation("Englert")
 * )
 */
class HomeAdvantageBlock extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function defaultConfiguration() {
    return [
      'heading' => 'The Englert Advantage',
      'description' => 'Englert Inc. is the gold standard for commercial and residential metal roofing and gutter systems. For over 50 years, we have been a leading metal roofing and gutter manufacturer, consistently innovating and improving the quality of our products to meet the ongoing challenges of a changing world.',
      'cta_text' => 'Learn More',
      'cta_link' => '#',
      'quality' => 'Quality',
      'scalability' => 'Scalability',
      'innovation' => 'Innovation',
      'support' => 'Support',
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function blockForm($form, FormStateInterface $form_state) {
    $config = $this->getConfiguration();

    $form['heading'] = ['#type' => 'textfield', '#title' => $this->t('Heading'), '#default_value' => $config['heading']];
    $form['description'] = ['#type' => 'textarea', '#title' => $this->t('Description'), '#default_value' => $config['description']];
    $form['cta_text'] = ['#type' => 'textfield', '#title' => $this->t('Button text'), '#default_value' => $config['cta_text']];
    $form['cta_link'] = ['#type' => 'textfield', '#title' => $this->t('Button link'), '#default_value' => $config['cta_link']];
    $form['quality'] = ['#type' => 'textfield', '#title' => $this->t('Quality label'), '#default_value' => $config['quality']];
    $form['scalability'] = ['#type' => 'textfield', '#title' => $this->t('Scalability label'), '#default_value' => $config['scalability']];
    $form['innovation'] = ['#type' => 'textfield', '#title' => $this->t('Innovation label'), '#default_value' => $config['innovation']];
    $form['support'] = ['#type' => 'textfield', '#title' => $this->t('Support label'), '#default_value' => $config['support']];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function blockSubmit($form, FormStateInterface $form_state) {
    foreach (['heading', 'description', 'cta_text', 'cta_link', 'quality', 'scalability', 'innovation', 'support'] as $field) {
      $this->configuration[$field] = $form_state->getValue($field);
    }
  }

  /**
   * {@inheritdoc}
   */
  public function build() {
    $config = $this->getConfiguration();
    $items = [];
    foreach (['quality', 'scalability', 'innovation', 'support'] as $key) {
      $items[] = '<div class="each-advantage"><div class="image-wrap"><i class="fa fa-check" aria-hidden="true"></i></div><span>' . $config[$key] . '</span></div>';
    }

    $markup = '<section id="EnglertAdvantage"><div class="container"><h2>' . $config['heading'] . '</h2><div class="advantage-wrap">' . implode('', $items) . '</div><p>' . $config['description'] . '</p><a href="' . $config['cta_link'] . '" class="primary-btn" role="link"><span class="arrow">→</span><span class="learn-mr">' . $config['cta_text'] . '</span></a></div></section>';

    return ['#markup' => Markup::create($markup)];
  }

}
