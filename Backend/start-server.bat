@echo off
REM Start the FastAPI ML Backend Server
REM This script will run the ML backend on localhost:5000

cd /d "%~dp0"

echo.
echo ======================================================
echo  FastAPI ML Backend Server
echo ======================================================
echo.
echo Starting server on http://localhost:5000
echo.
echo Interactive API Documentation:
echo   - Swagger UI: http://localhost:5000/docs
echo   - ReDoc: http://localhost:5000/redoc
echo.
echo Press Ctrl+C to stop the server.
echo ======================================================
echo.

python.exe run.py

pause
