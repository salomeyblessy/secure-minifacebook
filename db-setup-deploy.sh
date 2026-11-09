sudo mysql < database.sql
sudo cp db_config.php /var/www
sudo chown root:www-data /var/www/db_config.php 
sudo chmod 640 /var/www/db_config.php
sudo mkdir -p /var/www/html/minifacebook
sudo cp src/*.php /var/www/html/minifacebook
