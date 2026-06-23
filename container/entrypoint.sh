#!/bin/sh

if [ -z "${APP_ENV}" ]; then
    echo "Fatal missing APP_ENV environment variable"
    exit 1
fi

echo Starting container for ${APP_ENV} ...

generateSecureFile() {
    if [ "${APP_ENV}" = "local" ]; then
      echo "Generating file using cp ..."
      cp -v ${1} ${2}
    else
      echo "Generating files using secmgr ..."
      python3 -m secmgr -f "${1}" > "${2}"
      if [ $? -gt 0 ]; then
        echo "Failed to generate file from ${1}"
        exit 2
      fi
      echo "Generated file ${2}";
    fi
}

generateSecureFile "/app/environment/.env.${APP_ENV}" "/app/.env"
generateSecureFile "/etc/nginx/htpasswd/admin.htpasswd.${APP_ENV}" "/etc/nginx/htpasswd/admin.htpasswd"
generateSecureFile "/etc/nginx/htpasswd/docs.htpasswd.${APP_ENV}" "/etc/nginx/htpasswd/docs.htpasswd"

if [ -z "$1" ]; then
    /usr/bin/supervisord -c /etc/supervisor/supervisord.conf
else
    $*
fi
