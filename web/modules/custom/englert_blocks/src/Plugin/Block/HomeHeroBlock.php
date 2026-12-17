<?php

namespace Drupal\englert_blocks\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Render\Markup;

/**
 * Provides a hero banner block for the homepage.
 *
 * @Block(
 *   id = "home_hero_block",
 *   admin_label = @Translation("Homepage Hero Banner"),
 *   category = @Translation("Englert")
 * )
 */
class HomeHeroBlock extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function defaultConfiguration() {
    return [
      'title' => 'Metal Roofing & Gutter Solutions',
      'subtitle' => 'That Stand the Test of Time',
      'cta_text' => 'Scroll to advantage section',
      'cta_link' => '#EnglertAdvantage',
      'background_image' => '/themes/custom/englert_theme/images/homepage-banner.jpg',
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function blockForm($form, FormStateInterface $form_state) {
    $config = $this->getConfiguration();

    $form['title'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Main title'),
      '#default_value' => $config['title'],
    ];
    $form['subtitle'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Subtitle'),
      '#default_value' => $config['subtitle'],
    ];
    $form['cta_text'] = [
      '#type' => 'textfield',
      '#title' => $this->t('CTA text'),
      '#default_value' => $config['cta_text'],
    ];
    $form['cta_link'] = [
      '#type' => 'textfield',
      '#title' => $this->t('CTA link'),
      '#default_value' => $config['cta_link'],
    ];
    $form['background_image'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Background image path'),
      '#default_value' => $config['background_image'],
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function blockSubmit($form, FormStateInterface $form_state) {
    $this->configuration['title'] = $form_state->getValue('title');
    $this->configuration['subtitle'] = $form_state->getValue('subtitle');
    $this->configuration['cta_text'] = $form_state->getValue('cta_text');
    $this->configuration['cta_link'] = $form_state->getValue('cta_link');
    $this->configuration['background_image'] = $form_state->getValue('background_image');
  }

  /**
   * {@inheritdoc}
   */
  public function build() {
    $config = $this->getConfiguration();
    $markup = '<section id="HPAniBanner" aria-label="Homepage banner">';
    $markup .= '<div class="banner-holder active banner-1" style="background-image: linear-gradient(90deg, rgba(12, 23, 33, 0.72), rgba(12, 23, 33, 0.52)), url(\'' . $config['background_image'] . '\');"></div>';
    $markup .= '<div class="banner-holder banner-2"></div>';
    $markup .= '<div class="banner-holder banner-3"></div>';
    $markup .= '<div class="banner-content"><div class="container"><div class="text-wrapper"><h1>' . $config['title'] . '<br>' . $config['subtitle'] . '</h1></div></div></div>';
    $markup .= '<div class="pagescroll-arrow"><a href="' . $config['cta_link'] . '" class="smooth-scroll" aria-label="Scroll to advantage section"><img src="/themes/custom/englert_theme/images/pagescroll-downarrow.svg" alt="Down Arrow" width="37" height="60"></a></div>';
    $markup .= '</section>';

    return ['#markup' => Markup::create($markup)];
  }

}
