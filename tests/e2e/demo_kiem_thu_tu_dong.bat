@echo off
chcp 65001 >nul
cd /d "%~dp0"
echo ========================================================
echo   DEMO KIEM THU TU DONG (PLAYWRIGHT E2E) - WANDERLUST
echo ========================================================
if not exist "node_modules" (
    echo [1/2] Dang cai dat Playwright lan dau (chi mat ~30 giay)...
    call npm init -y >nul 2>&1
    call npm install -D @playwright/test
    call npx playwright install chromium
)
echo [2/2] Dang chay kiem thu tu dong tren trinh duyet...
call npx playwright test --headed
pause
