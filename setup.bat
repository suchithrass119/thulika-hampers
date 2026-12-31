@echo off
setlocal
cd /d "%~dp0"
powershell -NoProfile -File "%~dp0setup.ps1" %*
exit /b %ERRORLEVEL%
