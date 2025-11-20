echo "Cloning repo"
##git checkout -- .
##git checkout staging
echo "RUN Composer"
composer install
echo "RUN Migrations"
php artisan migrate

echo "Finish :D "
