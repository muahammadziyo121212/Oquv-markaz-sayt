FROM php:8.2-apache

RUN apt-get update && apt-get install -y --no-install-recommends python3 python3-venv libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

COPY . /src

RUN set -e; R=/var/www/html; cd /src; \
    mkdir -p $R/includes $R/admin $R/api $R/data $R/uploads $R/assets/css $R/assets/js $R/assets/img; \
    for f in header footer db functions course_card enroll_form; do mv "$f.php" $R/includes/; done; \
    for f in auth login logout dashboard leads categories teachers posts settings export _crud _layout; do mv "$f.php" $R/admin/; done; \
    for f in courses*.php; do if grep -q "crud('courses'" "$f"; then mv "$f" $R/admin/courses.php; else mv "$f" $R/courses.php; fi; done; \
    for f in index*.php; do if grep -q 'class="hero"' "$f"; then mv "$f" $R/index.php; fi; done; \
    for f in about blog contact course-detail submit config; do mv "$f.php" $R/; done; \
    mv style.css admin.css $R/assets/css/; \
    mv main.js animations.js admin.js $R/assets/js/; \
    mv logo.svg $R/assets/img/; \
    mv api.py requirements.txt $R/api/; \
    python3 -m venv /opt/venv; \
    /opt/venv/bin/pip install --no-cache-dir -r $R/api/requirements.txt; \
    chown -R www-data:www-data $R/data $R/uploads

RUN printf '<Directory /var/www/html/data>\n  Require all denied\n</Directory>\n' > /etc/apache2/conf-available/app.conf \
    && a2enconf app \
    && sed -i 's/Listen 80/Listen ${PORT}/' /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/' /etc/apache2/sites-available/000-default.conf

ENV PORT=10000
EXPOSE 10000
CMD ["apache2-foreground"]
