<?php

/**
 * @file
 * Load the module under test alongside the site's Drupal dependencies.
 */

$loader = require getenv('PLANDALF_VENDOR') . '/autoload.php';
$loader->addPsr4('Drupal\\plandalf\\', dirname(__DIR__) . '/src', TRUE);
