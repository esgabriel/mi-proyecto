## Project structure
- [ER Diagram](https://app.diagrams.net/#G1pTK07VQDbrGrAtn0xPQJRtdy2ap1gCLv)

## Requirements
- Docker
- NodeJS
- Webpack

## Create development stage

- Install npm packages: ``$ npm install``
- Compile docker image: ``$ docker-compose build``
- Up Docker server: ``$ docker-compose up -d``

### Compile assets and vue components
``npm run build``	It will create a dist folder & copy all compiled & minimized files into it for production ready.
``npm run watch``  It will compile all assets and vue components and keep listening for changes


### Create database
Before to start use the project, you need populate the database with dummy data using laravel migrations
1. Open a terminal and go to docker php container console
   `` $ docker exec -it hangar-php bash``
2. Execute artisan migration
   `` $ php artisan migrate ``
3. Create main admin user
`` $ php artisan db:seed --class=AdminUserSeeder `` This command will create a new admin user with the following credentials 
~~~
user: admin@demo.com
pass: 12345678
~~~

## Files configuration
The project use S3 to save files, so need S3 credentials SDK to work, sed this environment vars into your .env files x
~~~~
AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false
~~~~


### supervisorctl
Para poder ejecutar los jobs en el servidor se utiliza el servicio supervisorctl de Ubuntu, 
Dicha configuración está en el directorio: cd /etc/supervisor/conf.d/laravel-worker.conf

~~~
[program:laravel-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/html/hangar/artisan queue:work --sleep=3 --tries=1 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=ubuntu
numprocs=8
redirect_stderr=true
stdout_logfile=/var/www/html/hangar/storage/logs/worker.log
stopwaitsecs=3600

~~~

Puede validar el status con el siguiente comando: 
`sudo supervisorctl status laravel-worker`




