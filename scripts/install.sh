#!/usr/bin/env bash
# Installs CityCare from config when config/sync has been exported,
# otherwise does a first standard install and exports config.
# Run inside DDEV: ddev exec scripts/install.sh   (or: ddev install)
set -euo pipefail

if ls config/sync/*.yml >/dev/null 2>&1; then
  echo "Installing from existing config in config/sync ..."
  drush site:install --existing-config --yes --account-name=admin
else
  echo "No exported config yet: doing a first standard install, then exporting config ..."
  drush site:install standard --yes --site-name="CityCare Hospital" --account-name=admin
  drush config:export --yes
  echo "Config exported to config/sync. Commit it so the next install runs from config."
fi

drush cache:rebuild
drush user:login --uri="${DDEV_PRIMARY_URL:-https://citycare.ddev.site}"
