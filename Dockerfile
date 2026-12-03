FROM php:8.3-cli-alpine
WORKDIR /app
# Ce qui change rarement d'abord, le code en dernier (cache des couches)
ENV DATA_DIR=/app/data \
 APP_VERSION=1.0
COPY data ./data
COPY src ./src
COPY public ./public
EXPOSE 8000
CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]