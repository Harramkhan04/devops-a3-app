FROM mysql:8.2.0
ENV MYSQL_ROOT_PASSWORD=rootpass MYSQL_DATABASE=appdb
COPY schema.sql /docker-entrypoint-initdb.d/
