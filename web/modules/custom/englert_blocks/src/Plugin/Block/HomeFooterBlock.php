<?php

namespace Drupal\englert_blocks\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Render\Markup;

/**
 * Provides the homepage footer block.
 *
 * @Block(
 *   id = "home_footer_block",
 *   admin_label = @Translation("Homepage Footer"),
 *   category = @Translation("Englert")
 * )
 */
class HomeFooterBlock extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function defaultConfiguration() {
    return [
      'phone' => '1.800.ENGLERT',
      'phone_url' => 'tel:18003645378',
      'cta_text' => 'Contact Us',
      'cta_link' => '#',
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function blockForm($form, FormStateInterface $form_state) {
    $config = $this->getConfiguration();
    $form['phone'] = ['#type' => 'textfield', '#title' => $this->t('Phone'), '#default_value' => $config['phone']];
    $form['phone_url'] = ['#type' => 'textfield', '#title' => $this->t('Phone link'), '#default_value' => $config['phone_url']];
    $form['cta_text'] = ['#type' => 'textfield', '#title' => $this->t('CTA text'), '#default_value' => $config['cta_text']];
    $form['cta_link'] = ['#type' => 'textfield', '#title' => $this->t('CTA link'), '#default_value' => $config['cta_link']];
    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function blockSubmit($form, FormStateInterface $form_state) {
    foreach (['phone', 'phone_url', 'cta_text', 'cta_link'] as $field) {
      $this->configuration[$field] = $form_state->getValue($field);
    }
  }

  /**
   * {@inheritdoc}
   */
  public function build() {
    $config = $this->getConfiguration();
    $phone = htmlspecialchars($config['phone'] ?? '1.800.ENGLERT', ENT_QUOTES, 'UTF-8');
    $phone_url = htmlspecialchars($config['phone_url'] ?? 'tel:18003645378', ENT_QUOTES, 'UTF-8');
    $cta_text = htmlspecialchars($config['cta_text'] ?? 'Contact Us', ENT_QUOTES, 'UTF-8');
    $cta_link = htmlspecialchars($config['cta_link'] ?? '#', ENT_QUOTES, 'UTF-8');

    $markup = <<<HTML
<footer class="site-footer">
  <!-- Top 110px Curved Strip -->
  <div class="footer-desktop-bg" style="clip-path: url(#footer-desktop-path); -webkit-clip-path: url(#footer-desktop-path);">
    <svg class="svg" width="0" height="0" aria-hidden="true">
      <clipPath id="footer-desktop-path" clipPathUnits="objectBoundingBox">
        <path d="M1,0,0.189,0.907 S0.177,0.926,0.165,0.915 s-0.022,-0.052,-0.022,-0.052 L0,0.371 V1 H1"></path>
      </clipPath>
    </svg>
  </div>

  <!-- Full-Width Dark Gray Wrapper for Links & CTA -->
  <div class="footer-main-body">
    <div class="container footer-content-wrap">
      <!-- Tier 1: 6-Column Navigation Grid -->
      <div class="footer-nav-grid">
        <div class="footer-col">
          <h3>Company</h3>
          <ul>
            <li><a href="/about">About Englert</a></li>
            <li><a href="#">Locations</a></li>
            <li><a href="#">Careers</a></li>
            <li><a href="/contact">Contact</a></li>
            <li><a href="#">About Great Day Improvements</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h3>Solutions</h3>
          <ul>
            <li><a href="#">Contractors</a></li>
            <li><a href="#">Architects</a></li>
            <li><a href="#">Business / Home Owners</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h3>Roofing &amp; Panels</h3>
          <ul>
            <li><a href="#">Metal Roofing</a></li>
            <li><a href="#">Metal Wall Panels</a></li>
            <li><a href="#">Perimeter Systems</a></li>
            <li><a href="#">Soffits</a></li>
            <li><a href="#">Roofing Accessories</a></li>
            <li><a href="#">Retrofit Framing</a></li>
            <li><a href="#">Roofing Coil</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h3>Gutters</h3>
          <ul>
            <li><a href="#">K-Style</a></li>
            <li><a href="#">RainPro</a></li>
            <li><a href="#">MicroGuard</a></li>
            <li><a href="#">SureGuard</a></li>
            <li><a href="#">LeafGuard</a></li>
            <li><a href="#">Gutter Coil</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h3>Machines</h3>
          <ul>
            <li><a href="#">Roofing Machines</a></li>
            <li><a href="#">Gutter Machines</a></li>
            <li><a href="#">Folding &amp; Shearing</a></li>
            <li><a href="#">Machine Repair</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h3>Resources</h3>
          <ul>
            <li><a href="#">Resource Center</a></li>
            <li><a href="#">Photo Gallery</a></li>
            <li><a href="#">Visualizer</a></li>
            <li><a href="#">Certifications &amp; Courses</a></li>
            <li><a href="#">Catalogs</a></li>
            <li><a href="/articles/difference-between-galvalume-and-galvanized-metal-roofing-projects">Articles</a></li>
            <li><a href="#">Technical Details Center</a></li>
          </ul>
        </div>
      </div>

      <!-- Tier 2: Warranties, Call Us, CTA Button & Socials -->
      <div class="footer-cta-row">
        <div class="cta-block">
          <h3>Warranties</h3>
          <a href="#">Warranty Center</a>
        </div>

        <div class="cta-block">
          <h3>Call Us</h3>
          <a href="{$phone_url}" class="phone-link">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 011 1V20a1 1 0 01-1 1C10.07 21 3 13.93 3 5a1 1 0 011-1h3.5a1 1 0 011 1c0 1.25.2 2.46.57 3.58a1 1 0 01-.25 1.01l-2.2 2.2z"/>
            </svg>
            {$phone}
          </a>
        </div>

        <div class="cta-block cta-button-wrap">
          <a href="{$cta_link}" class="btn-pill-red">{$cta_text}</a>
        </div>

        <div class="cta-block">
          <h3>Connect With Us</h3>
          <div class="social-circles">
            <a href="#" aria-label="Facebook">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
            </a>
            <a href="#" aria-label="YouTube">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
            </a>
            <a href="#" aria-label="Instagram">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
            </a>
            <a href="#" aria-label="Pinterest">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.162-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.099.12.112.225.085.345-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.401.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.354-.629-2.758-1.379l-.749 2.848c-.269 1.045-1.004 2.352-1.498 3.146 1.123.345 2.306.535 3.55.535 6.607 0 11.985-5.365 11.985-11.987C23.97 5.39 18.592.026 11.985.026L12.017 0z"/></svg>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Tier 3: Bottom Bar -->
  <div class="footer-bottom">
    <div class="container footer-bottom-inner">
      <div class="footer-logos">
        <img src="/themes/custom/englert_theme/images/englert-logo-white.svg" alt="Englert" width="140" height="26">
      </div>
      <span class="copyright">COPYRIGHT 2026 - ENGLERT INC. - ALL RIGHTS RESERVED</span>
      <div class="footer-meta">
        <a href="#">Accessibility Statement</a>
        <a href="#">Sitemap</a>
        <a href="#">Terms &amp; Privacy</a>
        <a href="#">Cookie List</a>
        <a href="#">Cookie Preferences</a>
      </div>
    </div>
  </div>
</footer>
HTML;

    return [
      '#markup' => Markup::create($markup),
      '#cache' => ['max-age' => 0],
    ];
  }

}
