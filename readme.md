<img align="left" src="https://4.bp.blogspot.com/-5-ZTEcgqYU4/Wy_GAT3k3qI/AAAAAAAAFhw/X0n1kq0QrckmTf009xWUU_kseNZJWQScgCLcBGAs/s1600/puko-material-50.png">

# Puko Framework [Starter Kit]

[![StyleCI Status](https://github.styleci.io/repos/65143717/shield)](https://github.styleci.io/repos/65143717/shield)
[![Latest Stable Version](https://poser.pugx.org/velliz/puko/v/stable)](https://packagist.org/packages/velliz/puko)
[![Total Downloads](https://poser.pugx.org/velliz/puko/downloads)](https://packagist.org/packages/velliz/puko)

Puko Framework is Fullstack HMVC PHP Framework for quick Web/API/Console Application Development.

**This is [Starter Kit] for building apps using Puko Framework**

## Requirement

* PHP >= 8.0 (8.0 up to 8.5)
* Composer 2
* Node.js >= 18 and npm

## Feature

* Authentication
* Build-in Template Engine (PTE)
* Document Commands (PDC)
* Exception Handling (PEH)
* Object-Model Data Access (PDA)
* Command Line Interface (CLI)
* Simple route systems
* Build in **View** and **Service** 
* Code scaffolds with **pukoconsole**

## Install and Run

Enter this cli commands:

```bash
composer create-project velliz/puko <appname>
```

Install the frontend tools (gulp, bower) and the frontend libraries (jQuery and Bootstrap into `assets/libraries`):

```bash
npm install
npx bower install
```

> bower is installed by `npm install`, so `npx bower install` works without a global bower. With bower installed globally, `bower install` does the same.

Minify css, javascript and html into `build/assets` (optional, the Docker image does this on build):

```bash
npm run minify
```

Start a build-in development server in http://localhost:4000

```bash
php puko serve
```

---

&copy; 2016 - 2024 - Didit Velliz
