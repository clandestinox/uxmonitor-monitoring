# UX Monitor — Plataforma de Monitoreo Centralizado

> Respaldo técnico del proyecto, generado el 2026-12-06.

Stack de observabilidad y gestión de infraestructura basado en Zabbix 7.0, PostgreSQL, Grafana y GLPI. Centraliza métricas, alertas, paneles de visualización y el inventario de activos del entorno UX.

## Contenido

- [Arquitectura](#arquitectura)
- [Estructura del proyecto](#estructura-del-proyecto)
- [Requisitos](#requisitos)
- [Despliegue](#despliegue)
- [Variables de entorno](#variables-de-entorno)
- [Operación](#operación)
- [Seguridad y datos excluidos](#seguridad-y-datos-excluidos)

## Arquitectura

| Servicio | Imagen / Build | Puertos | Depende de |
|---|---|---|---|
| `postgres-server` | `postgres:15-alpine` | — | — |
| `zabbix-server` | `zabbix/zabbix-server-pgsql:alpine-7.0-latest` | 10051:10051 | postgres-server |
| `zabbix-web` | `zabbix/zabbix-web-nginx-pgsql:alpine-7.0-latest` | 8080:8080 | postgres-server, zabbix-server |
| `grafana` | `grafana/grafana:latest` | 3000:3000 | zabbix-web |
| `glpi-db` | `mariadb:10.11` | — | — |
| `glpi-app` | `glpi/glpi:10.0.28` | 8081:80 | glpi-db |

**Características principales**

- Zabbix Server y Web 7.0 sobre PostgreSQL 15
- Grafana con plugin oficial de Zabbix
- GLPI sobre MariaDB para inventario y mesa de ayuda
- Red interna dedicada `monitoring-net`

## Estructura del proyecto

```text
├── glpi/  (15 archivos)
├── README.md
├── docker-compose.yml
```

## Requisitos

- Docker Engine 24 o superior
- Docker Compose v2 (`docker compose`)
- Acceso a las imágenes y registros utilizados por los servicios

## Despliegue

```bash
# 1. Preparar variables de entorno
# revisar y crear .env si el compose lo requiere

# 2. Levantar el stack
docker compose up -d

# 3. Verificar estado y logs
docker compose ps
docker compose logs -f --tail=100
```

## Variables de entorno

El proyecto no incluye un archivo `.env.example`. Revisar el compose para detectar variables requeridas.

## Operación

```bash
docker compose restart <servicio>   # reiniciar un servicio
docker compose pull && docker compose up -d   # actualizar imágenes
docker compose down                # detener el stack (conserva volúmenes)
```

## Seguridad y datos excluidos

Este repositorio fue preparado como respaldo de código y configuración. Se excluyeron deliberadamente:

- Bases de datos, dumps SQL, archivos SQLite y volúmenes de datos (`volumes/`, `db_data/`, `pgdata/`, etc.).
- Archivos `.env` reales, certificados, claves privadas y material criptográfico.
- Credenciales y secretos embebidos en archivos de configuración; los valores fueron reemplazados por `CHANGE_ME`.
- Directorios de runtime (`data/`, `uploads/`, `logs/`, `storage/`, `node_modules/`, artefactos de build).

Antes de desplegar, completar las variables en `.env` con las credenciales del entorno y rotar cualquier secreto que haya estado expuesto.

## Origen

- **Host:** `10.250.10.17`
- **Ruta original:** `/opt/monitoring`
- **Fecha de respaldo:** 2026-12-06

---
_Respaldo técnico de proyecto interno. Todos los derechos reservados._
