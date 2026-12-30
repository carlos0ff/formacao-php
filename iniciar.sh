#!/bin/sh
set -eu
cd "$(dirname "$0")"
export XDEBUG_MODE=develop
exec php -d html_errors=1 -S 127.0.0.1:8080 -t .
