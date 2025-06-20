FROM nginx:1.20-alpine

ENV TZ Asia/Tokyo

COPY ./docker/web/default.conf /etc/nginx/conf.d/default.conf

RUN mkdir -p /app/storage /app/bootstrap/cache \
 && chmod -R 777 /app/storage /app/bootstrap/cache

CMD ["nginx", "-g", "daemon off;"]
