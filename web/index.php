<?php

/**
 * @file
 * The PHP page that serves all page requests on a Drupal installation.
 *
 * All Drupal code is released under the GNU General Public License.
 * See COPYRIGHT.txt and LICENSE.txt files in the "core" directory.
 */
    
// Normalize InfinityFree proxy & /web/ rewrite BEFORE Symfony reads globals
if (isset($_SERVER['HTTP_HOST']) && str_contains($_SERVER['HTTP_HOST'], 'englert-demoha.freedev.app')) {
  unset(
    $_SERVER['HTTP_X_FORWARDED_HOST'],
    $_SERVER['HTTP_X_FORWARDED_PORT'],
    $_SERVER['HTTP_X_FORWARDED_PROTO'],
    $_SERVER['HTTP_X_FORWARDED_FOR']
  );
  $_SERVER['HTTPS'] = 'on';
  $_SERVER['SERVER_PORT'] = 443;
  $_SERVER['HTTP_HOST'] = 'englert-demoha.freedev.app';
  $_SERVER['SERVER_NAME'] = 'englert-demoha.freedev.app';

  foreach (['SCRIPT_NAME', 'PHP_SELF', 'REQUEST_URI'] as $key) {
    if (isset($_SERVER[$key]) && str_starts_with($_SERVER[$key], '/web/')) {
      $_SERVER[$key] = substr($_SERVER[$key], 4);
    }
  }
}

use Drupal\Core\DrupalKernel;

require_once 'autoload_runtime.php';

return static function () {
  return new DrupalKernel('prod', require 'autoload.php');
};
