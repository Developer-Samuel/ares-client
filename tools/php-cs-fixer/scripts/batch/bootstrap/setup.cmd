@echo off

REM ────────────── Ensure 'tools' directory in 'storage' exists ──────────────
call tools\common\batch\directory\create.cmd storage\tools

REM ────────────── Setup PHP-CS-Fixer tools directory ──────────────
call tools\common\batch\directory\create.cmd storage\tools\php-cs-fixer
