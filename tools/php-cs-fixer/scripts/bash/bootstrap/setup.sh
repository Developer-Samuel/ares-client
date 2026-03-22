#!/bin/bash
set -e

# ────────────── Load common functions ──────────────
source tools/common/bash/directory/create.sh

# ────────────── Ensure 'tools' directory in 'storage' exists ──────────────
create_directory "storage/tools"

# ────────────── Ensure PHP-CS-Fixer tools directory exists ──────────────
create_directory "storage/tools/php-cs-fixer"
