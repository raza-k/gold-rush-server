# Overview

This page describes the general structure of the GoldRush:Battles API.

## API Key
Based on the deployment you are required to use an API key with each API that must be passed in `x-api-key` header.

## Deployments
At the moment we have two deployments

### Development
Development deployment is available at http://dev-api.goldrushbattles.com its completely disjointed from production and you can use
http://dev-admin.goldrushbattles.com to view or modify users on this environment.

### Production
Production environment is available at https://api.goldrushbattles.com.

## Authentication Tokens
Some user specific API calls require a `JWT` auth token. Client is required to make a login request to get the token and include the token as 
`Bearer` token in subsequent requests. See API doc for examples.

