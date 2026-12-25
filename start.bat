@echo off
cd /d "%~dp0"
if not exist "web\index.php" (
  echo Copy start.bat into the basic folder first.
  pause
  exit /b 1
)
title Tropa - PHP 8.1 - Ctrl+C to stop
start "" /min cmd /c "timeout /t 2 /nobreak >nul & start http://127.0.0.1:8080/"
"C:\OSPanel\modules\php\PHP_8.1\php.exe" -S 127.0.0.1:8080 -t web
pause
