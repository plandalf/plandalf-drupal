#!/bin/sh
set -eu
cd "$(dirname "$0")"
export PLANDALF_VENDOR="${PLANDALF_VENDOR:-$PWD/.sandbox/site/vendor}"
"$PLANDALF_VENDOR/bin/phpunit" --do-not-cache-result --bootstrap tests/bootstrap.php tests/src
"$PLANDALF_VENDOR/bin/phpcs" --standard=Drupal,DrupalPractice --extensions=php,module,yml src config tests plandalf.*
