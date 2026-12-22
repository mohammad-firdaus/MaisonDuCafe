@echo off
setlocal EnableExtensions DisableDelayedExpansion
rem =====================================================
rem Maison Du Cafe - local database backup and restore
rem
rem   backup-database.bat                         Back up (double-click)
rem   backup-database.bat backup                  Back up, no pause
rem   backup-database.bat restore FILE            Restore to the test database
rem   backup-database.bat restore FILE DATABASE   Restore to a named database
rem
rem Full restoration procedure: see the top of database.sql
rem =====================================================

rem --- Settings: keep in step with config.php. An environment
rem --- variable of the same name overrides the value here.
if not defined DB_HOST set "DB_HOST=localhost"
if not defined DB_PORT set "DB_PORT=3306"
if not defined DB_USER set "DB_USER=root"
if not defined DB_PASS set "DB_PASS="
if not defined DB_NAME set "DB_NAME=coffee_shop_db"
if not defined MYSQL_BIN set "MYSQL_BIN=C:\xampp\mysql\bin"

rem Keep backups OUTSIDE htdocs: they hold customer data, and Apache
rem would let anyone download them from inside the project folder.
if not defined BACKUP_DIR set "BACKUP_DIR=C:\xampp\backups\MaisonDuCafe"

set "TEST_DB=%DB_NAME%_test"
set "CONN=--host=%DB_HOST% --port=%DB_PORT% --user=%DB_USER% --default-character-set=utf8mb4"
rem Passed by environment so the password is not on the command line.
set "MYSQL_PWD=%DB_PASS%"

if not exist "%MYSQL_BIN%\mysqldump.exe" (
    echo ERROR: mysqldump.exe not found in "%MYSQL_BIN%".
    set "RC=1"
    goto finish
)
"%MYSQL_BIN%\mysql.exe" %CONN% -e "SELECT 1" >nul
if errorlevel 1 (
    echo ERROR: Cannot connect to MySQL. Start it in the XAMPP Control Panel and check the settings.
    set "RC=1"
    goto finish
)

if "%~1"=="" goto backup
if /i "%~1"=="backup" goto backup
if /i "%~1"=="restore" goto restore
echo Usage: %~nx0 [backup]
echo        %~nx0 restore FILE [DATABASE]
set "RC=1"
goto finish

:backup
call :dump "%DB_NAME%"
set "RC=%ERRORLEVEL%"
goto finish

:restore
set "RC=1"
set "FILE=%~f2"
set "TARGET=%~3"
if "%~2"=="" (
    echo ERROR: Name the backup file to restore.
    goto finish
)
if not exist "%FILE%" (
    echo ERROR: File not found: "%FILE%"
    goto finish
)
if not defined TARGET set "TARGET=%TEST_DB%"
set "BADNAME="
for /f "delims=abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789_" %%A in ("%TARGET%") do set "BADNAME=1"
if defined BADNAME (
    echo ERROR: Database names may only use letters, digits and underscores.
    goto finish
)
call :validate "%FILE%"
if errorlevel 1 goto finish

rem The test database is disposable. Any other existing database is
rem confirmed by name and backed up before it is replaced.
if /i "%TARGET%"=="%TEST_DB%" goto load
"%MYSQL_BIN%\mysql.exe" %CONN% -e "USE `%TARGET%`" >nul 2>&1
if errorlevel 1 goto load
echo WARNING: This replaces ALL data in the existing database "%TARGET%".
set "ANSWER="
set /p "ANSWER=Type the database name to continue: "
if not defined ANSWER goto cancelled
set "ANSWER=%ANSWER:"=%"
if not "%ANSWER%"=="%TARGET%" goto cancelled
echo Making a safety backup first...
call :dump "%TARGET%"
if errorlevel 1 (
    echo ERROR: Safety backup failed. Nothing was restored.
    goto finish
)

:load
echo Restoring "%FILE%" to "%TARGET%"...
"%MYSQL_BIN%\mysql.exe" %CONN% -e "DROP DATABASE IF EXISTS `%TARGET%`; CREATE DATABASE `%TARGET%` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci"
if errorlevel 1 goto loadfailed
"%MYSQL_BIN%\mysql.exe" %CONN% "%TARGET%" < "%FILE%"
if errorlevel 1 goto loadfailed
echo Restore complete. Rows per table in "%TARGET%":
for /f "usebackq delims=" %%T in (`""%MYSQL_BIN%\mysql.exe" %CONN% -N -B -e "SHOW TABLES" "%TARGET%""`) do (
    for /f "usebackq delims=" %%C in (`""%MYSQL_BIN%\mysql.exe" %CONN% -N -B -e "SELECT COUNT(*) FROM `%%T`" "%TARGET%""`) do echo   %%T: %%C
)
set "RC=0"
goto finish

:cancelled
echo Cancelled. Nothing was changed.
goto finish

:loadfailed
echo ERROR: Restore failed. "%TARGET%" may be incomplete; restore again from a good backup.
goto finish

:finish
if "%~1"=="" pause
exit /b %RC%

rem ----- :dump DATABASE - write and check a timestamped backup -----
:dump
if not exist "%BACKUP_DIR%\" mkdir "%BACKUP_DIR%"
if not exist "%BACKUP_DIR%\" (
    echo ERROR: Cannot create "%BACKUP_DIR%".
    exit /b 1
)
set "STAMP="
for /f %%T in ('powershell -NoProfile -Command "Get-Date -Format yyyy-MM-dd_HHmmss"') do set "STAMP=%%T"
if not defined STAMP (
    echo ERROR: Could not read the date and time.
    exit /b 1
)
set "OUT=%BACKUP_DIR%\%~1_%STAMP%.sql"
rem Write to .partial so an interrupted run never looks like a good backup.
"%MYSQL_BIN%\mysqldump.exe" %CONN% --single-transaction --routines --triggers --events --hex-blob --result-file="%OUT%.partial" "%~1"
if errorlevel 1 goto dumpfailed
call :validate "%OUT%.partial"
if errorlevel 1 goto dumpfailed
move /y "%OUT%.partial" "%OUT%" >nul
if errorlevel 1 goto dumpfailed
echo Backup created: "%OUT%"
exit /b 0

:dumpfailed
if exist "%OUT%.partial" del "%OUT%.partial"
echo ERROR: Backup of "%~1" failed. No backup file was kept.
exit /b 1

rem ----- :validate FILE - complete dump, with tables, for one database -----
:validate
findstr /b /c:"-- Dump completed" "%~1" >nul
if errorlevel 1 (
    echo ERROR: Not a complete backup made by this script: "%~1"
    exit /b 1
)
findstr /b /c:"CREATE TABLE" "%~1" >nul
if errorlevel 1 (
    echo ERROR: The backup contains no tables: "%~1"
    exit /b 1
)
rem These statements would redirect a test restore to another database.
findstr /i /b /c:"USE " /c:"CREATE DATABASE" "%~1" >nul
if not errorlevel 1 (
    echo ERROR: The file selects its own database, so it is not safe to restore: "%~1"
    exit /b 1
)
exit /b 0
