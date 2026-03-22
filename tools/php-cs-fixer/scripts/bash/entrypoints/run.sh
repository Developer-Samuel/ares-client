#!/bin/bash
set -euo pipefail

# ────────────── Load Config ──────────────
source tools/php-cs-fixer/scripts/bash/config/php-cs-fixer.config.sh

# ────────────── Load Functions ──────────────
source tools/common/bash/bootstrap.sh
source tools/php-cs-fixer/scripts/bash/functions/php-cs-fixer.sh

# ────────────── Execute ──────────────
bootstrap
run_php_cs_fixer
