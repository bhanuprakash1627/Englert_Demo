<?php

namespace Drupal\englert_blocks\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Render\Markup;
use Drupal\file\Entity\File;
use Drupal\node\NodeInterface;

/**
 * Provides a Blog Banner Block.
 *
 * @Block(
 *   id = "blog_banner_block",
 *   admin_label = @Translation("Blog Banner Block"),
 *   category = @Translation("Custom")
 * )
 */
class BlogBannerBlock extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function blockForm($form, FormStateInterface $form_state) {
    $config = $this->getConfiguration();

    $form['banner_image'] = [
      '#type' => 'managed_file',
      '#title' => $this->t('Custom Banner Image (Optional)'),
      '#description' => $this->t('Leave empty to use the default blog-inner-pages-banner.jpg.'),
      '#upload_location' => 'public://blog-banners/',
      '#default_value' => $config['banner_image'] ?? '',
      '#upload_validators' => [
        'file_validate_extensions' => ['png jpg jpeg webp'],
      ],
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function blockSubmit($form, FormStateInterface $form_state) {
    $banner_image = $form_state->getValue('banner_image');
    $this->configuration['banner_image'] = $banner_image;

    if (!empty($banner_image[0])) {
      $file = File::load($banner_image[0]);
      if ($file) {
        $file->setPermanent();
        $file->save();
      }
    }
  }

  /**
   * {@inheritdoc}
   */
  public function build() {
    $config = $this->getConfiguration();
    $node = \Drupal::routeMatch()->getParameter('node');

    $title = ($node instanceof NodeInterface)
      ? htmlspecialchars($node->getTitle(), ENT_QUOTES, 'UTF-8')
      : 'Englert Blog';

    $image_url = '/themes/custom/englert_theme/images/blog-inner-pages-banner.jpg';

    if (!empty($config['banner_image'][0])) {
      $file = File::load($config['banner_image'][0]);
      if ($file) {
        $image_url = \Drupal::service('file_url_generator')->generateAbsoluteString($file->getFileUri());
      }
    }

    $markup = '
<section class="blog-banner-section">
  <div class="blog-hero-bg" style="background-image: url(\'' . $image_url . '\');"></div>

  <svg width="0" height="0" aria-hidden="true" style="position: absolute;">
    <defs>
      <clipPath id="blog-banner-path" clipPathUnits="objectBoundingBox">
        <path d="M0,0 H1 V0.68 L0.22,0.97 Q0.18,0.99 0.14,0.96 L0,0.82 Z"></path>
      </clipPath>
    </defs>
  </svg>
</section>

<div class="container">
  <nav class="blog-breadcrumb" aria-label="Breadcrumb">
    <a href="/">Home</a>
    <span class="sep">/</span>
    <a href="/articles">Articles</a>
    <span class="sep">/</span>
    <span class="current">' . $title . '</span>
  </nav>
</div>';

    return [
      '#markup' => Markup::create($markup),
      '#cache' => ['contexts' => ['url.path']],
    ];
  }

}
