#!/bin/bash
set -e

# ────────────── Clean old PHP-CS-Fixer folder ──────────────
source tools/common/bash/directory/clean.sh
clean_directory "storage/tools/php-cs-fixer"
