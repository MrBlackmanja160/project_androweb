@echo on
for /f "tokens=2 delims==" %%a in ('wmic OS Get localdatetime /value') do set "dt=%%a"
set "YY=%dt:~2,2%" & set "YYYY=%dt:~0,4%" & set "MM=%dt:~4,2%" & set "DD=%dt:~6,2%"
set "HH=%dt:~8,2%" & set "Min=%dt:~10,2%" & set "Sec=%dt:~12,2%"

set "datestamp=%YYYY%%MM%%DD%" & set "timestamp=%HH%%Min%%Sec%"
set "fullstamp=%YYYY%_%MM%_%DD%_%HH%_%Min%_%Sec%"
set "folderbackup=E:\backupnew\%YYYY%\%MM%\%DD%"

:: cek folder tahun
if not exist "E:\backupnew\%YYYY%" mkdir E:\backupnew\%YYYY%
:: cek folder bulan
if not exist "E:\backupnew\%YYYY%\%MM%" mkdir E:\backupnew\%YYYY%\%MM%
:: cek folder tanggal
if not exist "E:\backupnew\%YYYY%\%MM%\%DD%" mkdir E:\backupnew\%YYYY%\%MM%\%DD%

set Arr[0]=u7643336_adtour
::set Arr[1]=blesscom_campina
::set Arr[2]=blesscom_cms
::set Arr[3]=blesscom_combiphar
::set Arr[4]=blesscom_elleair
::set Arr[5]=blesscom_gsk-md
::set Arr[6]=blesscom_gsk-spg
::set Arr[7]=blesscom_gsk-wh
::set Arr[8]=blesscom_indordesa
::set Arr[9]=blesscom_mundi
::set Arr[10]=blesscom_royalcanin
::set Arr[11]=blesscom_sika
::set Arr[12]=blesscom_survey
::set Arr[13]=blesscom_thomson
::set Arr[14]=blesscom_uha
::set Arr[15]=blesscom_urc
::set Arr[16]=blesscom_inventory
::set Arr[17]=ajarbakul2

set "username=u7643336_adtour"
set "password=Kenzy2907"
set "ipaddress=192.168.200.200"



D:
cd xampp\mysql\bin\

set "x=0"

:SymLoop

:SymLoop
if not defined Arr[%x%] goto :endLoop
call set db=%%Arr[%x%]%%
call set filename=%folderbackup%\%db%_%fullstamp%.sql.7z

mysqldump.exe -u%username% -p%password% -h%ipaddress% %db% | 7z a -si %filename%

REM do your stuff VAL
SET /a "x+=1"
GOTO :SymLoop

:endLoop
echo "Backup Selesai %fullstamp%"




pause


