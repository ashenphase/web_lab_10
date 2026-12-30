@echo off
cd /d "%~dp0"
title PHP - Lab 10
start "" "http://127.0.0.1:8310/"
php -S 127.0.0.1:8310
if errorlevel 1 pause
