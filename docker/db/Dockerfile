ARG MYSQL_TAG=8.4

FROM mysql:${MYSQL_TAG}

ARG MYSQL_CHARACTER_SET_SERVER=utf8mb4
ARG MYSQL_COLLATION_SERVER=utf8mb4_bin

COPY ./my.cnf /tmp/my.cnf

RUN sed \
    -e "s|@@MYSQL_CHARACTER_SET_SERVER@@|${MYSQL_CHARACTER_SET_SERVER}|g" \
    -e "s|@@MYSQL_COLLATION_SERVER@@|${MYSQL_COLLATION_SERVER}|g" \
    /tmp/my.cnf > /etc/mysql/conf.d/my.cnf && \
    rm /tmp/my.cnf
