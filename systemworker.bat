@echo off
set "computername=%COMPUTERNAME%"
set "username=%USERNAME%"
set "taskname=Alumni Worker"
set "source=%currentdir%systemworker.bat"
set "destination=%APPDATA%\Microsoft\Windows\Start Menu\Programs\Startup\"
copy "%source%" "%destination%"



REM Check if the task name already exists
schtasks /query /TN "%taskname%" >nul 2>&1
if %ERRORLEVEL% equ 0 (
    REM The task exists, now check its status
    for /f "tokens=*" %%a in ('schtasks /query /TN "%taskname%" /fo LIST ^| findstr /i "Status:"') do (
        set "status=%%a"
    )



    REM Check if the task is disabled or not running
    echo %status% | findstr /i "Disabled Running" >nul
    if %ERRORLEVEL% equ 0 (
        REM Task is disabled or not running, enable it
        schtasks /change /TN "%taskname%" /ENABLE
        echo Alumni Worker has been enabled.
    ) else (
        REM Task is enabled and running
        echo Alumni Worker is working.
    )

) else (
    REM Task does not exist, try to create the task
    schtasks /create /tn "%taskname%" /tr "cmd /C C:\xampp\php\php.exe C:\xampp\htdocs\test.php" /sc daily /st 03:49 /s %computername% /ru %username% 2>nul
    if %ERRORLEVEL% equ 0 (
        echo Alumni Worker has been installed and scheduled successfully.
    ) else (
        REM Check if access is denied
        findstr /i "access denied" "%TEMP%\schtasks_error.txt" >nul
        if %ERRORLEVEL% equ 0 (
            echo Access denied: Unable to install the Alumni Worker task.
        ) else (
            echo An unknown error occurred while installing the Alumni Worker task.
        )
    )
)

REM Delete the temporary error file
del "%TEMP%\schtasks_error.txt" >nul 2>&1
