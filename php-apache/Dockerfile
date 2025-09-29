FROM php:7.3-apache
COPY ./www /var/www/html

# Instala utilidades necesarias
RUN apt-get update && apt-get install -y \
    wget \
    ca-certificates \
    libzip-dev \
    unzip \
    && rm -rf /var/lib/apt/lists/*

# Crear carpeta para openrasp
WORKDIR /opt/openrasp

# --- DESCARGA DE OPENRASP (nota: revisa release y sustituye la URL si cambia) ---
# Aquí usamos una URL genérica como ejemplo. En caso de fallo, revisa:
# https://github.com/baidu/openrasp/releases o la doc oficial rasp.baidu.com
# y reemplaza OPENRASP_PHP_TARBALL_URL por la URL correcta del paquete php (rasp-php-linux*.tar.bz2)
ARG OPENRASP_PHP_TARBALL_URL="https://github.com/baidu/openrasp/releases/download/v1.1/rasp-php-linux.tar.bz2"
# Si la URL anterior falla, visita el repositorio y toma la versión adecuada. :contentReference[oaicite:2]{index=2}

RUN wget -O openrasp-php.tar.bz2 "${OPENRASP_PHP_TARBALL_URL}" || true \
    && if [ -f openrasp-php.tar.bz2 ]; then \
         tar -xjf openrasp-php.tar.bz2 -C /opt/openrasp || true; \
       else \
         echo "OpenRASP tarball not found at build time. You may need to download and place the correct package in php-apache/openrasp/ before building."; \
       fi

# Copia archivos web (si quieres incluir en la imagen; también usamos volume)
COPY www/ /var/www/html/

# Ajustes de permisos
RUN chown -R www-data:www-data /var/www/html

# Configuración de php.ini para cargar la extensión rasp (si rasp.so existe)
# La ubicación exacta de rasp.so puede variar según paquete. Buscamos posible rasp extension.
RUN if [ -f /opt/openrasp/rasp.so ]; then \
      mkdir -p /usr/local/lib/php/extensions && cp /opt/openrasp/rasp.so /usr/local/lib/php/extensions/; \
      echo "extension=rasp.so" > /usr/local/etc/php/conf.d/openrasp.ini; \
    fi

# Configuración mínima OpenRASP (se pueden agregar más flags según docs)
# Habilitamos en modo monitor por defecto (no bloquea) para pruebas.
RUN printf "\n; OpenRASP minimal config\nopenrasp.enable=1\nopenrasp.action=0\nopenrasp.app_id=test_app\n" >> /usr/local/etc/php/conf.d/openrasp.ini || true

EXPOSE 80
CMD ["apache2-foreground"]
