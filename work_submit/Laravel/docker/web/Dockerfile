FROM nginx:1.20-alpine

ENV TZ Asia/Tokyo

COPY ./docker/web/default.conf /etc/nginx/conf.d/default.conf

RUN ln -s /usr/share/nginx/html/storage /usr/share/nginx/html/storage