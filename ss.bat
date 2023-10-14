@echo off
set "computername=%COMPUTERNAME%"
set "username=%USERNAME%"
set "taskname=Alumni Worker"
sset "currentdir=%~dp0"
set "source=%currentdir%systemworker.bat"
set "destination=%APPDATA%\Microsoft\Windows\Start Menu\Programs\Startup\"
copy "%source%" "%destination%"> nul



REM Check if the task name already exists
schtasks /query /TN "%taskname%" >nul 2>&1
if %ERRORLEVEL% equ 0 (
    REM The task exists, now check its status
    for /f "tokens=*" %%a in ('schtasks /query /TN "%taskname%" /fo LIST ^| findstr /i "Status:"') do (
        set "status=%%a">nul
    )

    echo already enabled

) else (
    REM Task does not exist, try to create the task
    schtasks /create /tn "%taskname%" /tr "cmd /C C:\xampp\php\php.exe C:\xampp\htdocs\test.php" /sc daily /st 03:49 /s %computername% /ru %username% 2>nul
)

REM Delete the temporary error file
del "%TEMP%\schtasks_error.txt" >nul 2>&1

