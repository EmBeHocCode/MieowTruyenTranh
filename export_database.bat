@echo off
echo Exporting database...
"C:\xampp\mysql\bin\mysqldump.exe" -u root shoptruyen > database_export.sql
echo Done! File saved as database_export.sql
pause
