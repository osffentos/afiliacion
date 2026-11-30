php artisan config:cache
php artisan config:clear
php artisan cache:clear
php artisan route:cache
php artisan clear-compiled

php artisan optimize

php artisan migrate:fresh --seed

php artisan migrate:fresh --seed --force 
php artisan config:cache && php artisan config:clear && php artisan cache:clear && php artisan route:cache && php artisan clear-compiled && php artisan optimize

----

IMPORTACION MAESTRO:
convertir .dbf directamente con office a .csv
borrar tablas de abm (3)

DESCARGA DATOS:
pscp -r -P 22 -l forge -i C:\private.ppk 198.58.103.154:/home/forge/default/storage/app C:\descarga

# BACKUP DATABASE
### system mysqldump --no-tablespaces -u marcelo -p123456 obrasocial > obrasocial.sql
mysqldump --no-tablespaces -u marcelo -p123456 obrasocial > obrasocial.sql
pscp -r -P 22 -l forge -i E:\code\putty\obra_private.ppk 198.58.103.154:/home/forge/obrasocial.sql C:\descargas

################

Buscar para EMAIL
# afiliadoToSend

BUSCAR LO SIGUIENTE! :
// Reglas de delegaciones