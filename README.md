# MyCitizenAlert — Backend

API REST sécurisée pour la plateforme citoyenne de signalement d'alertes.
Projet DWWM — Moulins 2026 — Abdel Fiddah

## Stack technique

- PHP 8.3 + Symfony 7.4
- MySQL 8.0 + Doctrine ORM
- LexikJWT RS256 — authentification asymétrique
- NelmioApiDoc — Swagger UI 25 endpoints
- Docker multi-stage — PHP 8.3 Alpine
- GitHub Actions — CI/CD automatique
- Rate Limiter — 5 tentatives/min
- NelmioCors — origines par environnement

## Securite — 5 niveaux

- JWT RS256 — clés asymétriques, impossible de forger
- Rate Limiting — protection brute force
- Headers HTTP — CSP, HSTS, X-Frame-Options automatiques
- CORS — origines autorisées par environnement
- Anonymat RGPD — violence familiale : reporter_id NULL

## Base de données — 14 tables

- users, alert, categories, priorities, tenants
- institutions, alert_history, alert_comments
- alert_audits, alertes_population
- institution_category, votes
- messenger_messages, doctrine_migration_versions

## API — Endpoints principaux

- POST   /api/auth/login
- POST   /api/auth/register
- GET    /api/auth/me
- GET    /api/alerts
- POST   /api/alerts
- PATCH  /api/alerts/{id}/status
- POST   /api/alerts/{id}/vote
- GET    /api/alerts/{id}/history
- POST   /api/alertes-population
- GET    /health

Documentation complète : http://localhost:8000/api/doc

## Installation

composer install
cp .env .env.local
php bin/console lexik:jwt:generate-keypair
php bin/console doctrine:migrations:migrate
symfony serve

## Compte demo

Email    : admin@mycityzenalert.fr
Password : Admin1234!

## Frontend

https://github.com/abdelazizfiddah-beep/MyCitizenAlert

## Auteur

Abdel Fiddah — Formation DWWM Moulins 2026
