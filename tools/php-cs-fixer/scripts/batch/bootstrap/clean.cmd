@echo off

REM ================================
REM Clean old PHP-CS-Fixer folder
REM ================================

call tools\common\batch\directory\clean.cmd storage\tools\php-cs-fixer
