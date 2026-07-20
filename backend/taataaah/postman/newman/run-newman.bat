@echo off
REM ============================================================
REM  Taataaah API - Newman Workflow Test Runner
REM  Usage: run-newman.bat
REM
REM  Prerequisites:
REM    npm install -g newman
REM
REM  This runs the full workflow test suite against your local API.
REM  Make sure the Laravel server is running first:
REM    php artisan serve
REM ============================================================

echo.
echo ========================================
echo  Taataaah API - Newman Workflow Tests
echo ========================================
echo.

where newman >nul 2>nul
if %ERRORLEVEL% neq 0 (
    echo [ERROR] Newman is not installed.
    echo Install it with: npm install -g newman
    exit /b 1
)

echo Running workflow tests...
echo.

newman run "%~dp0taataaah-workflow.postman_collection.json" -e "%~dp0local.postman_environment.json" --color on

echo.
echo ========================================
echo  Tests Complete
echo ========================================
