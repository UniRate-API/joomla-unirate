set -e
URL="$1"
export DEBIAN_FRONTEND=noninteractive
apt-get update -qq >/dev/null; apt-get install -y -qq mariadb-server unzip curl libzip-dev libpng-dev libjpeg-dev libicu-dev >/dev/null 2>&1
docker-php-ext-install -j4 mysqli pdo_mysql zip gd intl >/dev/null 2>&1
service mariadb start >/dev/null 2>&1 || (mysqld_safe >/dev/null 2>&1 &) ; sleep 5
mysql -uroot -e "CREATE DATABASE j; CREATE USER 'j'@'127.0.0.1' IDENTIFIED BY 'jpass12345'; GRANT ALL ON j.* TO 'j'@'127.0.0.1'; CREATE USER 'j'@'localhost' IDENTIFIED BY 'jpass12345'; GRANT ALL ON j.* TO 'j'@'localhost';"
mkdir -p /site && cd /site && curl -fsSL -o j.zip "$URL" && unzip -q j.zip && rm j.zip
php installation/joomla.php install -n --site-name=T --admin-user=Admin --admin-username=admin --admin-password='Adminpass123456' --admin-email=a@example.com --db-type=mysqli --db-host=127.0.0.1 --db-user=j --db-pass='jpass12345' --db-name=j --db-prefix=jt_ --db-encryption=0 >/tmp/inst.log 2>&1 || { tail -20 /tmp/inst.log; exit 1; }
echo JOOMLA_INSTALLED $(grep -o "RELEASE = '[^']*'\|MAJOR_VERSION = [0-9]*" libraries/src/Version.php | tr '\n' ' ')
cp -r /src/mod_unirate /tmp/mod_unirate
php /src/.mkzip.php /tmp/mod_unirate /tmp/mod_unirate.zip
php cli/joomla.php extension:install --path=/tmp/mod_unirate.zip -vvv 2>&1 | tail -8
mysql -uroot -N j -e "SELECT extension_id,element,enabled FROM jt_extensions WHERE element='mod_unirate'"
ID=$(mysql -uroot -N j -e "SELECT id FROM jt_modules WHERE module='mod_unirate' LIMIT 1")
if [ -z "$ID" ]; then mysql -uroot j -e "INSERT INTO jt_modules (title,position,published,module,access,showtitle,params,client_id,language) VALUES ('Rates','sidebar-right',1,'mod_unirate',1,1,'{}',0,'*')"; ID=$(mysql -uroot -N j -e "SELECT id FROM jt_modules WHERE module='mod_unirate' LIMIT 1"); fi
P="{\"api_key\":\"$UNIRATE_API_KEY\",\"base\":\"EUR\",\"targets\":\"USD,GBP,JPY,XXX9\",\"decimals\":\"3\",\"cache_minutes\":\"5\",\"show_credit\":\"1\"}"
mysql -uroot j -e "UPDATE jt_modules SET position='sidebar-right',published=1,params='$P' WHERE id=$ID; INSERT IGNORE INTO jt_modules_menu VALUES ($ID,0);"
chown -R www-data /site 2>/dev/null || true
(php -S 127.0.0.1:8080 -t /site >/tmp/srv.log 2>&1 &) ; sleep 2
curl -s http://127.0.0.1:8080/index.php > /tmp/p1.html
echo "--- render 1"; sed -n '/mod-unirate/,/<\/div>/p' /tmp/p1.html | grep -v '^\s*$' | head -20
curl -s http://127.0.0.1:8080/index.php > /tmp/p2.html
echo "--- render 2 (cached) same=$(diff <(sed -n '/mod-unirate/,/<\/div>/p' /tmp/p1.html) <(sed -n '/mod-unirate/,/<\/div>/p' /tmp/p2.html) >/dev/null && echo yes || echo no)"
mysql -uroot j -e "UPDATE jt_modules SET params='{\"api_key\":\"badkey\",\"base\":\"USD\"}' WHERE id=$ID"
curl -s http://127.0.0.1:8080/index.php | grep -o 'mod-unirate__error">[^<]*'
mysql -uroot j -e "UPDATE jt_modules SET params='{}' WHERE id=$ID"
curl -s http://127.0.0.1:8080/index.php | grep -o 'mod-unirate__error">[^<]*'
grep -i 'fatal\|warning\|deprecated' /tmp/srv.log | grep -i unirate | head -5
echo "key-in-html=$(grep -c "$UNIRATE_API_KEY" /tmp/p1.html /tmp/p2.html | tr "\n" " ")"
echo ITEST_DONE
