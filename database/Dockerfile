FROM mysql:8.0
COPY init.sql /docker-entrypoint-initdb.d/
EXPOSE 3306
ENV MYSQL_ROOT_PASSWORD=admin123
ENV MYSQL_DATABASE=customers
ENV MYSQL_USER=admin
ENV MYSQL_PASSWORD=admin123
