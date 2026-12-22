<?php

namespace Drupal\plandalf;

/**
 * Restricts script sources even when configuration is imported.
 */
final class Sdk {

  /**
   * Returns an HTTPS script URL for a valid Plandalf subdomain.
   */
  public static function url(string $host): ?string {
    if (str_ends_with($host, '.plandalf.dev') && filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) {
      return 'https://' . $host . '/js/plandalf-sdk.js';
    }
    return NULL;
  }

}
