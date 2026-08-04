#!/bin/sh
set -e

# Disable extra MPM modules if enabled to prevent 'More than one MPM loaded' error
a2dismod mpm_event mpm_worker 2>/dev/null || true
a2enmod mpm_prefork 2>/dev/null || true

PORT="${PORT:-80}"
sed -i "s/80/$PORT/g" /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf 2>/dev/null || true

exec apache2-foreground
