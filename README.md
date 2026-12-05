<p align="center">
  <a href="https://laravel.com" target="_blank">
    <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" height="80" alt="Laravel Logo" align="middle">
  </a>
  &nbsp;&nbsp;&nbsp;+&nbsp;&nbsp;&nbsp;
  <a href="https://vuejs.org" target="_blank">
    <img src="https://raw.githubusercontent.com/vuejs/art/master/logo.png" height="80" alt="Vue.js Logo" align="middle">
  </a>
</p>

## Description

Full stack application for manage contact. User can register & login, create contacts and add addresses for each contact.

## Tech Stack

Laravel, Vue.js, MySQL

## API Specification

Look at docs directory, there are specifications for all API

## Project Setup

```bash
# install laravel dependencies
$ composer install

# install frontend dependencies
$ npm install

# generate application key
$ php artisan key:generate

# make one database in mysql

# set database connection at .env

# run migration
$ php artisan migrate

# run project
$ composer run dev
```

## Project Structure

### Logic

```
app
└── Http
    └── Controllers
        ├── ContactController.php
        └── AddressController.php
```

### Component

```
resources
└── js
    ├── pages
    │   └── Contact.vue
    └── components
        ├── contact
        │   ├── ContactAdd.vue
        │   ├── ContactEdit.vue
        │   └── ContactDelete.vue
        └── address
            ├── Address.vue
            ├── AddressAdd.vue
            ├── AddressEdit.vue
            └── AddressDelete.vue
```